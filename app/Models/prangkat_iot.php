<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class prangkat_iot extends Model
{
    use HasFactory;

    protected $table = 'prangkat_iots';

    protected $fillable = [
        'id',
        'nama',
        'lokasi', 
        'device_id', 
        'api_key', 
        'last_online', 
        'is_active'
    ];

    protected static function booted()
    {
        static::creating(function ($model) {
            if (empty($model->api_key)) {
                $model->api_key = bin2hex(random_bytes(16));
            }
        });
    }

    public function absensi()
    {
        return $this->hasMany(absensi::class, 'perangkat_id');
    }
}
