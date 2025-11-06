<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PublisherSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. NONAKTIFKAN foreign key checks sementara (khusus MySQL)
        // Ini diperlukan untuk menjalankan TRUNCATE pada tabel yang memiliki foreign key
        if (DB::getDriverName() == 'mysql') {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        }
        
        // 2. HAPUS semua data lama dan atur ulang auto-increment ID
        DB::table('publishers')->truncate();

        // 3. AKTIFKAN foreign key checks kembali
        if (DB::getDriverName() == 'mysql') {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }

        // Daftar nama penerbit yang sudah Anda sediakan (sudah diurutkan)
        $publisherNames = [
            'Adfale Prima Cipta',
            'Akademia',
            'Aksarra Sinergi Media',
            'Albana',
            'Anak Saleh Pratama',
            'Aneka Ilmu',
            'Angkasa',
            'Angkasa Bandung',
            'Anwar Press',
            'Arman Delta Selaras', // Spasi ganda dinormalisasi
            'Artha Sedyatama',
            'Balai Pustaka',
            'Bangun Nusa',
            'Bee Media Indonesia',
            'Bengawan Ilmu',
            'Bina Muda',
            'Bina Muda Cipta Kreasi',
            'Bina Sumber Daya Mipa',
            'Bintang Surabaya',
            'Boenz Enterprise',
            'BSD MIPA',
            'Cahaya Pustakaraga',
            'Cempaka Putih',
            'Cikal Sakti',
            'Ciptamedia',
            'Citra Adi Bangsa',
            'Citra Aji Parama',
            'Citra Praya',
            'Dea Art Pustaka',
            'Delta Pamungkas',
            'Dian Prima Lestari',
            'Emir Cakrawala Islam',
            'Empat Pilar Pendidikan',
            'Era Adicitra Intermedia',
            'Era Pustaka Utama',
            'Erlangga',
            'Esensi',
            'Esensi Erlangga',
            'Gading Ini Pratama',
            'Gading Inti Prima',
            'Gama Media',
            'Gaza Publishing',
            'Ghyyas Putra',
            'Globalindo',
            'Grafindo',
            'Grahadi',
            'Gramedia',
            'Gramedia Widiasarana Indonesia',
            'Habsa Jaya',
            'IKIP Malang',
            'Imtima',
            'Indahjaya Adipratama',
            'Indeks',
            'Insan Cemerlang',
            'Insan Cendekia',
            'Insan Madani',
            'Intan Cemerlang',
            'Intan Pariwara',
            'Intan Sejati Klaten',
            'Inti Prima Aksara',
            'Intimedia',
            'Intimedia Cipta Nusantara',
            'JP Books',
            'Karsa Mandiri Persada',
            'Karunia',
            'Karya Kita',
            'Karya Mandiri Nusantara',
            'Karya Mandiri Pratama',
            'Komunika Jaya Teknik',
            'Ladang Pustaka & Intimedia',
            'Lasha Jaya',
            'Lautan Ilmu',
            'Lentera Abadi',
            'Lestari Kiranatama',
            'M Crop',
            'Macanan Jaya Cemerlang',
            'Maraga Borneo T',
            'Maraga Borneo Tarigas',
            'Mediantara',
            'Mediatama',
            'Mitra Aksara Panaitan',
            'Mitra Utama',
            'Mutiara Sumber Widya',
            'Nobel Edumedia',
            'Orion',
            'P dan G Kilat Jaya',
            'Pakar Raya',
            'Pakaraya',
            'Pamularsih',
            'Pedagogia',
            'Perca',
            'Permata Equator Media',
            'Pijar',
            'Puri Pustaka',
            'Pustaka',
            'Pustaka Bunda',
            'Pustaka Insan Madani',
            'Pustaka Utama',
            'Putra Nugraha',
            'Rakyan Adhi Putra',
            'Refika Aditama',
            'Remaja Rosda Karya',
            'Rizky Grafis',
            'Rizqitama Jaya',
            'Rosda',
            'Sahabat',
            'Saka Mitra Kompetensi',
            'Sandiarta Sukses',
            'Sanggabuana',
            'Sarana Panca Karya Nusa',
            'Scientific Press',
            'Setia Purna Inves',
            'SIC',
            'Sinar Cemerlang',
            'Sinar Cemerlang Abadi',
            'Sinar Grafika',
            'Sindir Press',
            'Sindua Press',
            'Skripta Media Creative',
            'Sunda Kelapa Pustaka',
            'Tiga Serangkai',
            'Tim AnakSaleh Pratama',
            'Tim Bina Sumber Daya MIPA',
            'Tim Doenia Aksara',
            'Titian Ilmu',
            'Universitas Negeri Malang',
            'Wahana Iptek',
            'Wangsa Jatra Lestari',
            'Widya Duta Grafika',
        ];

        // Mempersiapkan array untuk di-insert
        $dataToInsert = [];
        $now = now();

        foreach ($publisherNames as $publisherName) {
            $dataToInsert[] = [
                'name' => trim($publisherName),
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        // Memasukkan data baru ke tabel publishers
        DB::table('publishers')->insert($dataToInsert);
    }
}