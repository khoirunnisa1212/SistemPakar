<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RiwayatPenilaian extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'email',
        'kategori_kode',
        'kategori_nama'
    ];
}
