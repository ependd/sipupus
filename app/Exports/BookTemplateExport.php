<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class BookTemplateExport implements FromArray, WithHeadings
{
    public function array(): array
    {
        // Menyediakan satu baris contoh agar file tidak kosong
        return [
            [
                'CONTOH JUDUL BUKU', 
                '978-602-031234-5',
                'Nama Pengarang Lengkap',
                'Nama Penerbit Lengkap',
                'Nama Kategori',
                '2024',
                '10',
                '150000',
                'A1-02'
            ]
        ];
    }

    public function headings(): array
    {
        return [
            'TITLE',
            'ISBN',
            'AUTHOR_NAME',
            'PUBLISHER_NAME',
            'CATEGORY_NAME',
            'PUBLISHED_YEAR',
            'STOCK',
            'PRICE',
            'SHELF_LOCATION'
        ];
    }
}