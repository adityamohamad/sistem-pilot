<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalPenerbangan extends Model
{
    use HasFactory;

    protected $table = 'jadwal_penerbangan';

    protected $fillable = [
        'pilot_id',
        'kode_penerbangan',
        'tujuan',
        'waktu_berangkat',
        'waktu_tiba',
        'status',
    ];

    public function pilot()
    {
        return $this->belongsTo(Pilot::class);
    }

    public function laporans()
    {
        return $this->hasMany(Laporan::class, 'jadwal_id');
    }
}
