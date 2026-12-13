<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kendaraan extends Model
{
    use HasFactory;

    // Tambahkan baris ini untuk mengizinkan mass assignment
    protected $fillable = [
        'jenis_kendaraan',
        'merk',
        'model',
        'tahun',
        'harga',
        'deskripsi',
        'foto',
        'status_stok'
    ];
}
