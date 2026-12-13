<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RiwayatStatus extends Model
{
    use HasFactory;
    protected $fillable = [
    'transaksi_beli_id', 'booking_id', 'status_sebelumnya', 'status_terbaru', 'tanggal_perubahan'
];
}
