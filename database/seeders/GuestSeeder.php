<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Student; // Pastikan Model Student sudah dibuat
use App\Models\Guest; // <--- DIREVISI: Menggunakan Model bernama Guest
use Carbon\Carbon;

class GuestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Tambahkan Data Siswa (Member)
        Student::truncate();

        $students = [
            // Member Aktif untuk Auto-Fill
            ['nis' => '71001', 'nama' => 'Budi Santoso', 'kelas' => '7A', 'jenis_kelamin' => 'L', 'status' => 'Aktif'],
            ['nis' => '82005', 'nama' => 'Citra Dewi', 'kelas' => '8B', 'jenis_kelamin' => 'P', 'status' => 'Aktif'],
            ['nis' => '93010', 'nama' => 'Adi Nugraha', 'kelas' => '9C', 'jenis_kelamin' => 'L', 'status' => 'Aktif'],
            
            // Member Tidak Aktif (Contoh)
            ['nis' => '94020', 'nama' => 'Dewi Susanti', 'kelas' => '9D', 'jenis_kelamin' => 'P', 'status' => 'Tak Aktif'],
        ];

        foreach ($students as $student) {
            Student::create($student);
        }

        // 2. Tambahkan Data Kunjungan Buku Tamu
        Guest::truncate(); // <--- DIREVISI: Menggunakan Model Guest
        
        $now = Carbon::now();

        $guest_logs = [
            // Kunjungan 1: Member Aktif (Auto-fill)
            [
                'nis' => '71001', 
                'nama' => 'Budi Santoso', 
                'kelas' => '7A', 
                'status' => 'Member', 
                'tanggal' => $now->toDateString(), 
                'jam' => $now->subMinutes(30)->format('H:i:s')
            ],
            // Kunjungan 2: Tamu (Bisa Tamu umum atau tamu yang diisi secara manual)
            [
                'nis' => null, 
                'nama' => 'Ayah Adi Nugraha', 
                'kelas' => 'Umum', 
                'status' => 'Tamu', // Status Tamu
                'tanggal' => $now->subDays(1)->toDateString(), 
                'jam' => '10:00:00'
            ],
            // Kunjungan 3: Alumni/Non-Siswa (Status: Umum)
            [
                'nis' => null, 
                'nama' => 'Alumni Budi', 
                'kelas' => 'Umum', 
                'status' => 'Umum', // Status Umum
                'tanggal' => $now->subDays(5)->toDateString(), 
                'jam' => '14:30:00'
            ],
        ];

        foreach ($guest_logs as $log) {
            Guest::create($log); // <--- DIREVISI: Menggunakan Model Guest
        }
    }
}