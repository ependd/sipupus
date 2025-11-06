<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel; // <-- IMPORT FACADE EXCEL
use App\Imports\AuthorImport;        // <-- IMPORT CLASS IMPORT ANDA

class AuthorController extends Controller
{
    /**
     * Menampilkan daftar semua Penulis (READ).
     */
    public function index()
    {
        $authors = Author::orderBy('name')->get();
        return view('authors.index', compact('authors'));
    }

    /**
     * Menampilkan form untuk menambah Penulis baru (CREATE).
     */
    public function create()
    {
        return view('authors.create');
    }

    /**
     * Menyimpan Penulis baru ke database (STORE).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:authors,name',
        ]);
        
        $validated['name'] = ucwords(strtolower($validated['name']));
        Author::create($validated);
        
        return redirect()->route('authors.index')
                         ->with('success', 'Data Penulis "' . $validated['name'] . '" berhasil ditambahkan.');
    }

    /**
     * Menampilkan form untuk mengedit Penulis (EDIT).
     */
    public function edit(Author $author)
    {
        return view('authors.edit', compact('author'));
    }

    /**
     * Memperbarui data Penulis di database (UPDATE).
     */
    public function update(Request $request, Author $author)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('authors', 'name')->ignore($author->id),
            ],
        ]);

        $validated['name'] = ucwords(strtolower($validated['name']));
        $author->update($validated);
        
        return redirect()->route('authors.index')
                         ->with('success', 'Data Penulis berhasil diperbarui.');
    }

    /**
     * Menghapus data Penulis (DELETE).
     */
    public function destroy(Author $author)
    {
        // Pengecekan relasi buku
        if ($author->books()->count() > 0) {
            return redirect()->route('authors.index')
                             ->with('error', 'Gagal menghapus! Penulis "' . $author->name . '" masih terhubung dengan buku.');
        }

        $author->delete();
        
        return redirect()->route('authors.index')
                         ->with('success', 'Penulis "' . $author->name . '" berhasil dihapus.');
    }

    /**
     * Memproses file Excel yang diunggah dari form 'create'.
     */
    public function storeImport(Request $request)
    {
        $request->validate([
            'author_file' => 'required|file|mimes:xls,xlsx'
        ]);

        try {
            Excel::import(new AuthorImport, $request->file('author_file'));
            
            return redirect()->route('authors.index')->with('success', 'Data penulis berhasil diimpor.');

        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
             $failures = $e->failures();
             $errorMessages = [];
             foreach ($failures as $failure) {
                 $errorMessages[] = "Baris " . $failure->row() . ": " . implode(', ', $failure->errors());
             }
             // KOREKSI: Redirect kembali ke 'authors.create' jika gagal
             return redirect()->route('authors.create')->with('error', 'Gagal mengimpor data: ' . implode(' | ', $errorMessages));
        } catch (\Exception $e) {
            return redirect()->route('authors.create')->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function massDestroy(Request $request)
    {
        $selectedIds = $request->input('selected_authors');

        if (empty($selectedIds)) {
            return redirect()->route('authors.index')->with('error', 'Tidak ada penulis yang dipilih untuk dihapus.');
        }

        // Cek relasi buku sebelum menghapus
        $authorsWithBooks = Author::whereIn('id', $selectedIds)->has('books')->pluck('name');

        if ($authorsWithBooks->isNotEmpty()) {
            return redirect()->route('authors.index')
                             ->with('error', 'Gagal menghapus! Penulis berikut masih terhubung dengan buku: ' . $authorsWithBooks->implode(', '));
        }

        // Hapus penulis yang dipilih
        Author::whereIn('id', $selectedIds)->delete();

        return redirect()->route('authors.index')->with('success', count($selectedIds) . ' data penulis berhasil dihapus.');
    }
}