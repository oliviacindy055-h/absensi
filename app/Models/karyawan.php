<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class karyawan extends Model
{
    use HasFactory;

    protected $table = 'karyawans';

    protected $fillable = [
        'id',
        'nama', 
        'email', 
        'jabatan', 
        'status',
        'no_hp',
        'alamat'
    ];

    public function kartuRfids()
    {
        return $this->hasMany(kartu_rfid::class, 'karyawan_id');
    }

    public function absensi()
    {
        return $this->hasMany(absensi::class, 'karyawan_id');
    }
}
