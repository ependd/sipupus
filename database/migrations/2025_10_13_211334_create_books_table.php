<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();

            // Kolom utama
            $table->string('isbn')->unique(); // ISBN wajib dan unik
            $table->string('title'); // Judul buku

            // Relasi ke tabel lain
            $table->foreignId('author_id')->constrained()->onDelete('cascade');
            $table->foreignId('publisher_id')->constrained()->onDelete('cascade');
            $table->foreignId('category_id')->constrained()->onDelete('cascade');

            // Informasi tambahan
            $table->year('published_year'); // Tahun terbit wajib
            $table->integer('stock')->default(0); // Jumlah total buku
            $table->integer('available')->default(0); // Jumlah buku tersedia
            $table->decimal('price', 10, 2); // Harga wajib

            // Data tambahan
            $table->string('shelf_location')->nullable(); // Lokasi rak buku
            $table->string('cover')->nullable(); // Nama file cover buku

            // Status berbahasa Indonesia
            $table->enum('status', ['Tersedia', 'Dipinjam'])->default('Tersedia');

            // Timestamps
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
