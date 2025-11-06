<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('students', function (Blueprint $table) {
        // Kolom Wajib Diisi (NOT NULL)
        $table->string('nis', 10)->primary(); // Primary Key
        $table->string('nama', 30);
        $table->string('kelas', 7);
        $table->enum('status', ['Aktif', 'Lulus'])->default('Aktif');
        
        // --- Kolom yang Dibuat Nullable ---
        
        // REVISI: Dibuat nullable
        $table->enum('jenis_kelamin', ['L', 'P'])->nullable(); 
        
        // Sudah nullable (dibiarkan)
        $table->string('no_telp', 16)->nullable(); 
        
        // REVISI: Dibuat nullable. Unique tetap dipertahankan.
        $table->string('email', 50)->unique()->nullable(); 
        
        // REVISI: Dibuat nullable
        $table->text('alamat')->nullable(); 
        
        $table->timestamps();
    });
}
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
