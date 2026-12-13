<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    use HasFactory;
    protected $fillable = [
    'transaksi_beli_id', 'nominal', 'waktu_bayar', 'bukti_bayar', 'status_pembayaran'
];
}
