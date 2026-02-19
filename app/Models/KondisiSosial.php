<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KondisiSosial extends Model
{
    protected $table = 'kondisi_sosial';
    protected $fillable = ['kode','nama'];
}
