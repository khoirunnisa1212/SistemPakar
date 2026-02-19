<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriKelayakan extends Model
{
    protected $table = 'kategori_kelayakan';
    protected $fillable = ['kode','nama','deskripsi','bantuan'];
}
