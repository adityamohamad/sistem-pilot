<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pilot extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'email',
        'password',
        'license_number',
        'jenis_lisensi',
        'status',
        'tipe_pilot',
    ];

    public function laporan()
    {
        return $this->hasMany(\App\Models\Laporan::class);
    }
}
