<?php

namespace App\Http\Controllers;

use App\Models\Category; // Model Category
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel; // Import Facade Excel
use App\Imports\CategoryImport;        // Import Class Import

class CategoryController extends Controller
{
    /**
     * Menampilkan daftar semua Kategori (READ).
     */
    public function index()
    {
        $categories = Category::orderBy('name')->get();
        return view('categories.index', compact('categories'));
    }

    /**
     * Menampilkan form untuk menambah Kategori baru (CREATE).
     * Form ini juga akan berisi Form Impor.
     */
    public function create()
    {
        return view('categories.create');
    }

    /**
     * Menyimpan Kategori baru ke database (STORE).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
        ]);
        
        $validated['name'] = ucwords(strtolower($validated['name']));
        Category::create($validated);
        
        return redirect()->route('categories.index')
                         ->with('success', 'Kategori "' . $validated['name'] . '" berhasil ditambahkan.');
    }

    /**
     * Menampilkan form untuk mengedit Kategori (EDIT).
     */
    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    /**
     * Memperbarui data Kategori di database (UPDATE).
     */
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('categories', 'name')->ignore($category->id),
            ],
        ]);

        $validated['name'] = ucwords(strtolower($validated['name']));
        $category->update($validated);
        
        return redirect()->route('categories.index')
                         ->with('success', 'Kategori berhasil diperbarui.');
    }

    /**
     * Menghapus data Kategori (DELETE).
     */
    public function destroy(Category $category)
    {
        // Cek dulu apakah kategori ini masih terkait dengan buku
        if ($category->books()->count() > 0) {
            return redirect()->route('categories.index')
                             ->with('error', 'Gagal menghapus! Kategori "' . $category->name . '" masih terhubung dengan buku.');
        }

        $category->delete();
        
        return redirect()->route('categories.index')
                         ->with('success', 'Kategori "' . $category->name . '" berhasil dihapus.');
    }

    /*
    |--------------------------------------------------------------------------
    | FITUR IMPOR & HAPUS MASSAL
    |--------------------------------------------------------------------------
    */

    /**
     * Memproses file Excel yang diunggah.
     */
    public function storeImport(Request $request)
    {
        $request->validate([
            'category_file' => 'required|file|mimes:xls,xlsx'
        ]);

        try {
            Excel::import(new CategoryImport, $request->file('category_file'));
            
            return redirect()->route('categories.index')->with('success', 'Data kategori berhasil diimpor.');

        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
             $failures = $e->failures();
             $errorMessages = [];
             foreach ($failures as $failure) {
                 $errorMessages[] = "Baris " . $failure->row() . ": " . implode(', ', $failure->errors());
             }
             return redirect()->route('categories.create')->with('error', 'Gagal mengimpor data: ' . implode(' | ', $errorMessages));
        } catch (\Exception $e) {
            return redirect()->route('categories.create')->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Menghapus beberapa kategori sekaligus (Mass Delete).
     */
    public function massDestroy(Request $request)
    {
        $selectedIds = $request->input('selected_categories');

        if (empty($selectedIds)) {
            return redirect()->route('categories.index')->with('error', 'Tidak ada kategori yang dipilih untuk dihapus.');
        }

        $categoriesWithBooks = Category::whereIn('id', $selectedIds)->has('books')->pluck('name');

        if ($categoriesWithBooks->isNotEmpty()) {
            return redirect()->route('categories.index')
                             ->with('error', 'Gagal menghapus! Kategori berikut masih terhubung dengan buku: ' . $categoriesWithBooks->implode(', '));
        }

        Category::whereIn('id', $selectedIds)->delete();

        return redirect()->route('categories.index')->with('success', count($selectedIds) . ' data kategori berhasil dihapus.');
    }
}