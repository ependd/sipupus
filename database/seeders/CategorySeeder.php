<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. NONAKTIFKAN foreign key checks sementara (khusus jika menggunakan MySQL)
        if (DB::getDriverName() == 'mysql') {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        }

        // 2. HAPUS semua data lama dan atur ulang auto-increment ID
        DB::table('categories')->truncate();

        // 3. AKTIFKAN foreign key checks kembali
        if (DB::getDriverName() == 'mysql') {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }

        // Daftar nama kategori yang sudah Anda sediakan
        $categoryNames = [
            'Agama',
            'Bahasa',
            'Bisnis & Ekonomi',
            'Computers',
            'Filsafat & Psikologi',
            'Geografi',
            'Hukum',
            'Ilmu - Ilmu Murni',
            'Ilmu - Ilmu Sosial',
            'Kesastraan',
            'Kesehatan',
            'Komputer & Teknologi',
            'Pendidikan',
            'Pertanian',
            'Sejarah',
            'Seni & Desain',
            'Teknik',
        ];

        // Mempersiapkan array untuk di-insert
        $dataToInsert = [];
        $now = now();

        foreach ($categoryNames as $name) {
            $dataToInsert[] = [
                'name' => trim($name),
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        // Memasukkan data baru ke tabel categories
        DB::table('categories')->insert($dataToInsert);
    }
}