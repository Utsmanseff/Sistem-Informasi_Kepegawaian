<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LokasiAbsensi extends Model
{
    use HasFactory;

    protected $table = 'lokasi_absensi';

    protected $fillable = [
        'nama',
        'latitude',
        'longitude',
        'radius_meter',
        'aktif',
    ];

    // Casting untuk memastikan tipe data yang benar
    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'radius_meter' => 'integer',
        'aktif' => 'boolean',
    ];
}