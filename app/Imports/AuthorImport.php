<?php

namespace App\Imports;

use App\Models\Author;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow; // Untuk membaca header
use Maatwebsite\Excel\Concerns\WithValidation; // Untuk validasi
use Illuminate\Validation\Rule;

class AuthorImport implements ToModel, WithHeadingRow, WithValidation
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        // $row['nama_penulis'] akan mengambil data dari kolom Excel
        // yang memiliki header 'nama_penulis' (atau sesuaikan).
        
        // Asumsi: Kolom di Excel Anda bernama 'nama'
        // dan kolom di database Anda bernama 'name'.
        $authorName = $row['nama_penulis']; // <-- Sesuaikan 'nama' dengan header Excel Anda

        return new Author([
            // Kolom di DB => Nilai dari Excel
            'name' => ucwords(strtolower($authorName)),
        ]);
    }

    /**
     * Tentukan aturan validasi untuk data impor.
     */
    public function rules(): array
    {
        return [
            // 'nama' adalah nama header di Excel
            'nama_penulis' => [
                'required',
                'string',
                'max:255',
                // Pastikan data di Excel unik, dan juga unik di database
                Rule::unique('authors', 'name'),
            ],
        ];
    }
}