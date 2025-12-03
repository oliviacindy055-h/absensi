<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class absensi extends Model
{
    use HasFactory;

    protected $guarded = [];
    
    protected $fillable = [
        'id',
        'karyawan_id',
        'uid_kartu',
        'jam_masuk',
        'jam_istirahat', 
        'jam_istirahat_masuk',
        'jam_keluar',
        'perangkat_id',
        'jenis',
    ];

    public function karyawan(): BelongsTo
    {
        return $this->belongsTo(karyawan::class);
    }
    
    public function perangkat(): BelongsTo
    {
        return $this->belongsTo(prangkat_iot::class, 'perangkat_id');
    }
}
