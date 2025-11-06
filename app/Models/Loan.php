<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_nis',
        'book_id',
        'date_borrowed',
        'due_date',
        'date_returned',
        'fine_incurred',
        'status',
    ];

    /**
     * Relasi ke member (peminjam)
     * Foreign Key: student_nis -> Primary Key: nis
     */
    public function student()
    {
        return $this->belongsTo(Student::class, 'student_nis', 'nis');
    }

    /**
     * Relasi ke buku yang dipinjam
     */
    public function book()
    {
        return $this->belongsTo(Book::class, 'book_id');
    }
}