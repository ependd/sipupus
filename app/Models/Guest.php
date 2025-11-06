<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guest extends Model
{
    use HasFactory;
    
    // BARIS INI WAJIB: Memberitahu Laravel untuk menggunakan tabel 'guest_books'
    protected $table = 'guest_books'; 

    protected $fillable = [
        'nis',
        'nama',
        'kelas',
        'status',
        'tanggal',
        'jam',
    ];
    
    // ...
}