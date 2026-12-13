<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RiwayatPenawaran extends Model
{
    use HasFactory;
    protected $fillable = [
    'pengajuan_id', 'nominal_penawaran', 'tanggal', 'status_penawaran'
];
}
