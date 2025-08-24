<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo; // Import BelongsTo

class Absensi extends Model
{
    use HasFactory;

    protected $table = 'absensi';

    protected $fillable = [
        'karyawan_id',
        'lokasi_absensi_id',
        'waktu_masuk',
        'lat_masuk',
        'long_masuk',
        'waktu_keluar',
        'lat_keluar',
        'long_keluar',
        'status_absensi',
        'catatan',
    ];

    // Casting untuk memastikan tipe data yang benar
    protected $casts = [
        'waktu_masuk' => 'datetime',
        'waktu_keluar' => 'datetime',
        'lat_masuk' => 'decimal:8',
        'long_masuk' => 'decimal:8',
        'lat_keluar' => 'decimal:8',
        'long_keluar' => 'decimal:8',
    ];

    /**
     * Relasi dengan Karyawan.
     * Satu Absensi dimiliki oleh satu Karyawan.
     */
    public function karyawan(): BelongsTo
    {
        return $this->belongsTo(Karyawan::class);
    }

    /**
     * Relasi dengan LokasiAbsensi.
     * Satu Absensi terhubung ke satu LokasiAbsensi.
     */
    public function lokasiAbsensi(): BelongsTo
    {
        return $this->belongsTo(LokasiAbsensi::class);
    }
}