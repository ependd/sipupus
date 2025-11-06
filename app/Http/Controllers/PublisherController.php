<?php

namespace App\Http\Controllers;

use App\Models\Publisher; // Model Publisher
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel; // Import Facade Excel
use App\Imports\PublisherImport;        // Import Class Import

class PublisherController extends Controller
{
    /**
     * Menampilkan daftar semua Penerbit (READ).
     */
    public function index()
    {
        $publishers = Publisher::orderBy('name')->get();
        return view('publishers.index', compact('publishers'));
    }

    /**
     * Menampilkan form untuk menambah Penerbit baru (CREATE).
     * Form ini juga akan berisi Form Impor.
     */
    public function create()
    {
        return view('publishers.create');
    }

    /**
     * Menyimpan Penerbit baru ke database (STORE).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:publishers,name',
        ]);
        
        $validated['name'] = ucwords(strtolower($validated['name']));
        Publisher::create($validated);
        
        return redirect()->route('publishers.index')
                         ->with('success', 'Penerbit "' . $validated['name'] . '" berhasil ditambahkan.');
    }

    /**
     * Menampilkan form untuk mengedit Penerbit (EDIT).
     */
    public function edit(Publisher $publisher)
    {
        return view('publishers.edit', compact('publisher'));
    }

    /**
     * Memperbarui data Penerbit di database (UPDATE).
     */
    public function update(Request $request, Publisher $publisher)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('publishers', 'name')->ignore($publisher->id),
            ],
        ]);

        $validated['name'] = ucwords(strtolower($validated['name']));
        $publisher->update($validated);
        
        return redirect()->route('publishers.index')
                         ->with('success', 'Penerbit berhasil diperbarui.');
    }

    /**
     * Menghapus data Penerbit (DELETE).
     */
    public function destroy(Publisher $publisher)
    {
        // Cek dulu apakah penerbit ini masih terkait dengan buku
        if ($publisher->books()->count() > 0) {
            return redirect()->route('publishers.index')
                             ->with('error', 'Gagal menghapus! Penerbit "' . $publisher->name . '" masih terhubung dengan buku.');
        }

        $publisher->delete();
        
        return redirect()->route('publishers.index')
                         ->with('success', 'Penerbit "' . $publisher->name . '" berhasil dihapus.');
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
            'publisher_file' => 'required|file|mimes:xls,xlsx'
        ]);

        try {
            Excel::import(new PublisherImport, $request->file('publisher_file'));
            
            return redirect()->route('publishers.index')->with('success', 'Data penerbit berhasil diimpor.');

        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
             $failures = $e->failures();
             $errorMessages = [];
             foreach ($failures as $failure) {
                 $errorMessages[] = "Baris " . $failure->row() . ": " . implode(', ', $failure->errors());
             }
             return redirect()->route('publishers.create')->with('error', 'Gagal mengimpor data: ' . implode(' | ', $errorMessages));
        } catch (\Exception $e) {
            return redirect()->route('publishers.create')->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Menghapus beberapa penerbit sekaligus (Mass Delete).
     */
    public function massDestroy(Request $request)
    {
        $selectedIds = $request->input('selected_publishers');

        if (empty($selectedIds)) {
            return redirect()->route('publishers.index')->with('error', 'Tidak ada penerbit yang dipilih untuk dihapus.');
        }

        $publishersWithBooks = Publisher::whereIn('id', $selectedIds)->has('books')->pluck('name');

        if ($publishersWithBooks->isNotEmpty()) {
            return redirect()->route('publishers.index')
                             ->with('error', 'Gagal menghapus! Penerbit berikut masih terhubung dengan buku: ' . $publishersWithBooks->implode(', '));
        }

        Publisher::whereIn('id', $selectedIds)->delete();

        return redirect()->route('publishers.index')->with('success', count($selectedIds) . ' data penerbit berhasil dihapus.');
    }
}