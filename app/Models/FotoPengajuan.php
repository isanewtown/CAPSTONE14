<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FotoPengajuan extends Model
{
    use HasFactory;
    protected $fillable = [
    'pengajuan_id', 'file_foto'
];
}
