<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('guest_books', function (Blueprint $table) {
            $table->id();
            
            // REVISI: NIS dibuat nullable() karena bisa dikosongkan
            $table->string('nis', 15)->nullable(); 
            
            $table->string('nama', 100);
            
            // KOREKSI UTAMA: Ubah dari ENUM ke STRING
            // Batas 50 karakter cukup untuk Unit/Jabatan seperti "Guru Matematika" atau "Staf TU Keuangan"
            $table->string('kelas', 50)->default('Umum'); 
            
            // REVISI: Status diubah menjadi STRING agar lebih fleksibel menampung role baru
            // 'siswa', 'guru', 'staf_tu', 'Umum', 'Tamu'
            $table->string('status', 15)->default('Umum'); 
            
            $table->date('tanggal');
            $table->time('jam');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('guest_books');
    }
};