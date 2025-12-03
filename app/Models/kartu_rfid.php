<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class kartu_rfid extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    // Tambahkan relasi ke Karyawan
    public function karyawan(): BelongsTo
    {
        return $this->belongsTo(karyawan::class);
    }
}
