<?php

namespace App\Imports;

use App\Models\Category;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Illuminate\Validation\Rule;

class CategoryImport implements ToModel, WithHeadingRow, WithValidation
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        // Asumsi header di Excel adalah 'nama_kategori'
        $categoryName = $row['nama_kategori']; 

        return new Category([
            // Kolom di DB (name) => Nilai dari Excel
            'name' => ucwords(strtolower($categoryName)),
        ]);
    }

    /**
     * Aturan validasi untuk data impor.
     */
    public function rules(): array
    {
        return [
            // 'nama_kategori' adalah nama header di Excel
            'nama_kategori' => [
                'required',
                'string',
                'max:255',
                // Pastikan unik di tabel 'categories'
                Rule::unique('categories', 'name'),
            ],
        ];
    }
}