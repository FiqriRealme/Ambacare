<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Obat extends Model
{
    use HasFactory;

    protected $table = 'obats';

    // Pastikan 'kode_obat' terdaftar di sini
    protected $fillable = [
    'kode_obat', 
    'nama_obat', 
    'kategori', 
    'stok', 
    'tgl_kadaluarsa' 
];
}