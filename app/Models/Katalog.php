<?php

namespace App\Models;

// Perbaikan: Ubah HashFactory menjadi HasFactory
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Katalog extends Model
{
    // Perbaikan: Ubah hashFactory menjadi HasFactory
    use HasFactory;

    // Menentukan nama tabel secara eksplisit karena nama model (Katalog) berbeda dengan tabel (barang)
    protected $table = 'barang';

    // Konfigurasi Primary Key karena menggunakan 'kode' dengan tipe VARCHAR (bukan ID auto-increment default)
    protected $primaryKey = 'kode';
    public $incrementing = false;
    protected $keyType = 'string';
    

    // Kolom yang dapat diisi (Mass Assignment) sesuai kolom tabel
    protected $fillable = [
        'kode',
        'nama',
        'kategori',
        'satuan',
        'stok',
    ];
}