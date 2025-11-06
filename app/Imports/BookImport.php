<?php

namespace App\Imports;

use App\Models\Book;
use App\Models\Author;
use App\Models\Publisher;
use App\Models\Category;
use Illuminate\Database\Eloquent\Model;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;

class BookImport implements ToModel, WithHeadingRow, WithChunkReading, SkipsOnFailure
{
    use SkipsFailures; // Memungkinkan proses berlanjut meskipun ada baris yang gagal

    /**
     * @param array $row
     *
     * @return Model|null
     */
    public function model(array $row)
    {
        // Pengecekan dasar: pastikan kolom utama tidak kosong
        if (empty($row['isbn']) || empty($row['title'])) {
            return null;
        }

        // 1. Membersihkan dan mengambil nama dari Excel
        // Semua header di Excel diubah menjadi huruf kecil dan underscore oleh WithHeadingRow
        $authorName = trim($row['author_name'] ?? '');
        $publisherName = trim($row['publisher_name'] ?? '');
        $categoryName = trim($row['category_name'] ?? '');
        
        // 2. MENCARI ID BERDASARKAN NAMA (Pola Foreign Key)
        
        // Menggunakan firstOrCreate: Jika nama ada di DB, ambil ID. Jika tidak ada, buat entri baru.
        // Jika Anda TIDAK ingin membuat entri baru, gunakan firstWhere dan tambahkan penanganan error jika null.

        // Jika nama kosong, gunakan nilai default atau lewati baris ini.
        if (empty($authorName) || empty($publisherName) || empty($categoryName)) {
             // Opsional: Lemparkan Exception jika ada foreign key yang kosong dan wajib diisi.
             // throw new \Exception("Pengarang/Penerbit/Kategori tidak boleh kosong untuk baris ISBN: " . $row['isbn']);
             return null; // Lewati baris ini jika ada foreign key yang kosong
        }
        
        $author = Author::firstOrCreate(['name' => $authorName]);
        $publisher = Publisher::firstOrCreate(['name' => $publisherName]);
        $category = Category::firstOrCreate(['name' => $categoryName]);

        // 3. Memastikan stok dan harga diisi dengan angka yang valid
        $stock = (int)($row['stock'] ?? 0);
        $price = (float)($row['price'] ?? 0);

        // 4. Mengembalikan objek Book baru
        return new Book([
            'isbn' => $row['isbn'],
            'title' => $row['title'],
            
            // Menggunakan ID yang ditemukan/dibuat
            'author_id' => $author->id,
            'publisher_id' => $publisher->id,
            'category_id' => $category->id,

            // Kolom lainnya
            'published_year' => $row['published_year'],
            'stock' => $stock,
            'available' => $stock, 
            'price' => $price,
            'shelf_location' => $row['shelf_location'] ?? null,
            'cover' => null, // Cover tidak diimpor via Excel
            'status' => 'Tersedia',
        ]);
    }

    /**
     * Untuk optimasi performa
     */
    public function chunkSize(): int
    {
        return 1000;
    }
    
    /**
     * Handle baris yang gagal diimpor
     */
    public function onFailure(\Maatwebsite\Excel\Validators\Failure ...$failures)
    {
        // Anda dapat menambahkan logika logging atau notifikasi di sini
        // Misalnya: Log::error('Gagal impor baris: ', $failures);
    }
}