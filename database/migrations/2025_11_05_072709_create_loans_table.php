<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loans', function (Blueprint $table) {
            $table->id();
            
            // KOREKSI RELASI KE MEMBER:
            // Harus cocok dengan 'nis' (varchar(10)) di tabel 'students'
            $table->string('student_nis', 10); 
            $table->foreign('student_nis')->references('nis')->on('students')->onDelete('cascade');
            
            // KOREKSI RELASI KE BUKU:
            // Harus cocok dengan 'id' (bigint unsigned) di tabel 'books'
            $table->unsignedBigInteger('book_id'); 
            $table->foreign('book_id')->references('id')->on('books')->onDelete('cascade');

            // Data Transaksi
            $table->date('date_borrowed'); // Tanggal Peminjaman
            $table->date('due_date');      // Tanggal Jatuh Tempo (Otomatis dihitung)
            $table->date('date_returned')->nullable(); // Diisi saat buku kembali
            $table->integer('fine_incurred')->default(0); // Denda
            
            $table->enum('status', ['Dipinjam', 'Dikembalikan', 'Terlambat'])->default('Dipinjam');
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};