<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    use HasFactory;

    protected $table = 'laporans';

    protected $fillable = [
        'pilot_id',
        'jadwal_id',
        'isi_laporan',
        'tanggal',
    ];

    /**
     * Relasi ke tabel user (pilot)
     */
    public function pilot()
    {
        return $this->belongsTo(\App\Models\Pilot::class);
    }


    /**
     * Relasi ke tabel jadwal penerbangan
     */
    public function jadwal()
    {
        return $this->belongsTo(JadwalPenerbangan::class, 'jadwal_id');
    }
}
