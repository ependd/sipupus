<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'isbn',
        'title',
        'author_id',
        'publisher_id',
        'category_id',
        'published_year',
        'stock',
        'available',
        'price',
        'shelf_location',
        'cover',
        'status'
    ];

    /*
    |--------------------------------------------------------------------------
    | RELASI ANTAR MODEL
    |--------------------------------------------------------------------------
    */
    public function author()
    {
        return $this->belongsTo(Author::class);
    }

    public function publisher()
    {
        return $this->belongsTo(Publisher::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
