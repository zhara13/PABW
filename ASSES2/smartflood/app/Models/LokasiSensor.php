<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LokasiSensor extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_lokasi',
        'kecamatan',
        'deskripsi'
    ];

    public function laporans()
    {
        return $this->hasMany(Laporan::class, 'lokasi_sensor_id');
    }
}