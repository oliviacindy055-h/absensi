<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class perizinan extends Model
{
    protected $fillable = [
        'id',
        'nama',
        'divisi',
        'keterangan',
        'tanggal_mulai',
        'tanggal_selesai',
        'jenis',
        'status',
    ];
}
