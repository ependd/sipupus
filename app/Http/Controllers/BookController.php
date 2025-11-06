<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Author;
use App\Models\Publisher;
use App\Models\Category;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\BookImport;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rule;

class BookController extends Controller
{
    // Daftar kategori yang diizinkan/diinginkan
    private $allowedCategories = [
        'Agama', 'Bahasa', 'Bisnis & Ekonomi', 'Computers', 'Filsafat & Psikologi', 
        'Geografi', 'Hukum', 'Ilmu - Ilmu Murni', 'Ilmu - Ilmu Sosial', 
        'Kesastraan', 'Kesehatan', 'Komputer & Teknologi', 'Pendidikan', 
        'Pertanian', 'Sejarah', 'Seni & Desain', 'Teknik'
    ];

    /**
     * Tampilkan semua data buku
     */
    public function index(Request $request)
    {
        // Ambil nilai filter dari request
        $categoryId = $request->get('category_id'); 
        $bookStatus = $request->get('status');
        
        $query = Book::with(['author', 'publisher', 'category'])
                     ->orderBy('title', 'asc'); 

        // Terapkan Filter Kategori
        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }
        
        // Terapkan Filter Status Buku
        if ($bookStatus) {
            $query->where('status', $bookStatus);
        }
        
        // Ambil SEMUA data tanpa pagination (biarkan DataTables yang handle)
        $books = $query->get();
                         
        // Ambil Kategori untuk dropdown filter
        $categories = Category::whereIn('name', $this->allowedCategories)
                            ->orderBy('name', 'asc')
                            ->get()
                            ->map(function ($category) {
                                $category->name = trim(str_replace('=', '', $category->name));
                                return $category;
                            });

        return view('books.index', compact('books', 'categories', 'categoryId', 'bookStatus')); 
    }

    /**
     * Form tambah buku
     */
    public function create()
    {
        // Dropdown diurutkan A-Z
        $authors = Author::orderBy('name', 'asc')->get();
        $publishers = Publisher::orderBy('name', 'asc')->get();
        
        // Ambil Kategori yang Diizinkan
        $categories = Category::whereIn('name', $this->allowedCategories)
                            ->orderBy('name', 'asc')
                            ->get();

        return view('books.create', compact('authors', 'publishers', 'categories'));
    }

    /**
     * Simpan buku baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'isbn' => 'required|unique:books,isbn',
            'title' => 'required|string|max:255',
            'author_id' => 'required|exists:authors,id',
            'publisher_id' => 'required|exists:publishers,id',
            'category_id' => 'required|exists:categories,id',
            'published_year' => 'required|integer',
            'stock' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
            'cover' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'shelf_location' => 'nullable|string|max:100',
            'status' => 'nullable|string'
        ]);

        $filename = null;
        if ($request->hasFile('cover')) {
            $file = $request->file('cover');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('covers', $filename, 'public'); 
        }

        Book::create([
            'isbn' => $validated['isbn'],
            'title' => $validated['title'],
            'author_id' => $validated['author_id'],
            'publisher_id' => $validated['publisher_id'],
            'category_id' => $validated['category_id'],
            'published_year' => $validated['published_year'],
            'stock' => $validated['stock'],
            'available' => $validated['stock'],
            'price' => $validated['price'],
            'shelf_location' => $validated['shelf_location'] ?? null,
            'cover' => $filename,
            'status' => $validated['status'] ?? 'Tersedia'
        ]);

        return redirect()->route('books.index')->with('success', 'Buku berhasil ditambahkan!');
    }

    /**
     * Tampilkan detail buku
     */
    public function show($id)
    {
        $book = Book::with(['author', 'publisher', 'category'])->findOrFail($id);
        return view('books.show', compact('book'));
    }

    /**
     * Form edit buku
     */
    public function edit($id)
    {
        $book = Book::findOrFail($id);
        
        // Dropdown diurutkan A-Z
        $authors = Author::orderBy('name', 'asc')->get();
        $publishers = Publisher::orderBy('name', 'asc')->get();
        
        // Ambil Kategori yang Diizinkan
        $categories = Category::whereIn('name', $this->allowedCategories)
                            ->orderBy('name', 'asc')
                            ->get();

        return view('books.edit', compact('book', 'authors', 'publishers', 'categories'));
    }

    /**
     * Update buku
     */
    public function update(Request $request, $id)
    {
        $book = Book::findOrFail($id);

        $validated = $request->validate([
            'isbn' => [
                'required',
                'string',
                Rule::unique('books', 'isbn')->ignore($book->id),
            ],
            'title' => 'required|string|max:255',
            'author_id' => 'required|exists:authors,id',
            'publisher_id' => 'required|exists:publishers,id',
            'category_id' => 'required|exists:categories,id',
            'published_year' => 'required|integer',
            'stock' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
            'cover' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'shelf_location' => 'nullable|string|max:100',
            'status' => 'nullable|string'
        ]);
        
        // Upload cover baru jika ada
        if ($request->hasFile('cover')) {
            // Hapus cover lama
            $oldCoverPath = storage_path('app/public/covers/' . $book->cover);
            if ($book->cover && File::exists($oldCoverPath)) {
                File::delete($oldCoverPath);
            }

            $file = $request->file('cover');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('covers', $filename, 'public');
            $validated['cover'] = $filename;
        }
        
        $book->update($validated);

        return redirect()->route('books.index')->with('success', 'Data buku berhasil diperbarui!');
    }

    /**
     * Hapus buku
     */
    public function destroy($id)
    {
        $book = Book::findOrFail($id);

        // Hapus cover dari storage
        $coverPath = storage_path('app/public/covers/' . $book->cover);
        if ($book->cover && File::exists($coverPath)) {
            File::delete($coverPath);
        }

        $book->delete();

        return redirect()->route('books.index')->with('success', 'Buku berhasil dihapus!');
    }

    /**
     * Hapus beberapa buku sekaligus (aksi massal)
     */
    public function massDestroy(Request $request)
    {
        $selectedIds = $request->input('selected_books'); 

        if (empty($selectedIds)) {
            return redirect()->route('books.index')->with('error', 'Tidak ada buku yang dipilih untuk dihapus.');
        }

        // Hapus cover terkait sebelum menghapus entri DB
        $booksToDelete = Book::whereIn('id', $selectedIds)->get();
        foreach ($booksToDelete as $book) {
            $coverPath = storage_path('app/public/covers/' . $book->cover);
            if ($book->cover && File::exists($coverPath)) {
                File::delete($coverPath);
            }
        }
        
        // Hapus entri dari database
        Book::whereIn('id', $selectedIds)->delete(); 
        
        return redirect()->route('books.index')->with('success', count($selectedIds) . ' buku berhasil dihapus secara massal!');
    }

    /**
     * Import dari file Excel
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls'
        ]);

        try {
            Excel::import(new BookImport, $request->file('file'));
            return redirect()->route('books.index')->with('success', 'Data buku berhasil diimpor!');
            
        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
             $failures = $e->failures();
             $errorMessages = [];
             foreach ($failures as $failure) {
                 $errorMessages[] = "Baris " . $failure->row() . ": " . implode(', ', $failure->errors());
             }
             return redirect()->route('books.create')->with('error', 'Gagal mengimpor data: ' . implode(' | ', $errorMessages));
             
        } catch (\Exception $e) {
            return redirect()->route('books.create')->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}