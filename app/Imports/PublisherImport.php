<?php

namespace App\Imports;

use App\Models\Publisher;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Illuminate\Validation\Rule;

class PublisherImport implements ToModel, WithHeadingRow, WithValidation
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        // Asumsi header di Excel adalah 'nama_penerbit'
        $publisherName = $row['nama_penerbit']; 

        return new Publisher([
            // Kolom di DB (name) => Nilai dari Excel
            'name' => ucwords(strtolower($publisherName)),
        ]);
    }

    /**
     * Aturan validasi untuk data impor.
     */
    public function rules(): array
    {
        return [
            // 'nama_penerbit' adalah nama header di Excel
            'nama_penerbit' => [
                'required',
                'string',
                'max:255',
                // Pastikan unik di tabel 'publishers'
                Rule::unique('publishers', 'name'),
            ],
        ];
    }
}