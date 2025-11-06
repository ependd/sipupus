<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $primaryKey = 'nis';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'nis',
        'nama',
        'kelas',
        'jenis_kelamin',
        'no_telp',
        'email',
        'status',
        'alamat'
    ];

    
    public function setNamaAttribute($value)
    {
        // Hilangkan angka dari input
        $namaTanpaAngka = preg_replace('/[0-9]/', '', $value);

        // Ubah ke format Proper Case (kapital di awal setiap kata)
        $this->attributes['nama'] = ucwords(strtolower(trim($namaTanpaAngka)));
    }

    /**
     * Accessor: Pastikan nama tampil dalam format Proper Case di view.
     */
    public function getNamaAttribute($value)
    {
        return ucwords(strtolower($value));
    }
}
