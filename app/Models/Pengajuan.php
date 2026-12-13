<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengajuan extends Model
{
    use HasFactory; 
    protected $fillable = [
    'user_id', 'target_kendaraan_id', 'tipe_pengajuan', 'jenis_kendaraan_lama', 
    'merek_lama', 'model_lama', 'tahun_lama', 'foto_lama', 'deskripsi_lama', 
    'alamat_inspeksi', 'taksiran_harga', 'status_pengajuan'
];
}
