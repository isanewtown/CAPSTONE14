<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransaksiBeli extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'kendaraan_id',
        'metode_bayar',
        'bukti_bayar',
        'nama_penerima',
        'no_telp_penerima',
        'alamat_kirim',
        'status_transaksi'
    ];
}