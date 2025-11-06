<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('students')->insert([
            // --- DATA SISWA LAMA (DIPERTAHANKAN) ---
            [
                'nis' => '202301',
                'nama' => 'Ahmad Yusup Ependi',
                'kelas' => '8A',
                'jenis_kelamin' => 'L',
                'alamat' => 'Jl. Merdeka No. 10, Bandung',
                'no_telp' => '081234567890',
                'email' => 'ahmad.yusup@example.com',
                'status' => 'Aktif', 
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nis' => '202302',
                'nama' => 'Dini Lestari',
                'kelas' => '8B',
                'jenis_kelamin' => 'P',
                'alamat' => 'Jl. Anggrek No. 5, Cimahi',
                'no_telp' => '081298765432',
                'email' => 'dini.lestari@example.com',
                'status' => 'Aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nis' => '202303',
                'nama' => 'Rahmat Hidayat',
                'kelas' => '9A',
                'jenis_kelamin' => 'L',
                'alamat' => 'Jl. Sukajadi No. 22, Bandung',
                'no_telp' => '081377889900',
                'email' => 'rahmat.hidayat@example.com',
                'status' => 'Lulus',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nis' => '202304',
                'nama' => 'Siti Nurhaliza',
                'kelas' => '7B',
                'jenis_kelamin' => 'P',
                'alamat' => 'Jl. Cibaduyut No. 3, Bandung',
                'no_telp' => '081356789012',
                'email' => 'siti.nurhaliza@example.com',
                'status' => 'Aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nis' => '202305',
                'nama' => 'Budi Santoso',
                'kelas' => '9B',
                'jenis_kelamin' => 'L',
                'alamat' => 'Jl. Cihampelas No. 15, Bandung',
                'no_telp' => '081222334455',
                'email' => 'budi.santoso@example.com',
                'status' => 'Lulus',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            
            // --- DATA BARU: GURU ---
            [
                // Gunakan NIP/ID unik yang berbeda
                'nis' => '19850101', 
                'nama' => 'Dewi Sartika',
                // Kolom 'kelas' diisi sebagai Jabatan/Unit
                'kelas' => 'Guru', 
                'jenis_kelamin' => 'P',
                'alamat' => 'Jl. Pahlawan No. 1, Bandung',
                'no_telp' => '081100110011',
                'email' => 'dewi.sartika@sekolah.edu',
                'status' => 'Aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            
            // --- DATA BARU: STAF TU ---
            [
                // Gunakan NIP/ID unik yang berbeda
                'nis' => '19900202',
                'nama' => 'Rian Hidayat',
                // Kolom 'kelas' diisi sebagai Jabatan/Unit
                'kelas' => 'Staf TU', 
                'jenis_kelamin' => 'L',
                'alamat' => 'Jl. Asia Afrika No. 45, Bandung',
                'no_telp' => '081122334455',
                'email' => 'rian.tu@sekolah.edu',
                'status' => 'Aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}