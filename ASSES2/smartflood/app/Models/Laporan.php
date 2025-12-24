<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'lokasi_sensor_id',
        'ketinggian_air',
        'status_risiko',
        'deskripsi',
        'foto_bukti'
    ];

    public function lokasiSensor()
    {
        return $this->belongsTo(LokasiSensor::class, 'lokasi_sensor_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}