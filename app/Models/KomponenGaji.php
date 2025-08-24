<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany; // Import HasMany

class KomponenGaji extends Model
{
    use HasFactory;

    protected $table = 'komponen_gaji';

    protected $fillable = [
        'nama',
        'tipe',
        'is_tetap',
        'is_kena_pajak',
        'deskripsi',
    ];

    // Casting untuk field enum atau boolean
    protected $casts = [
        'tipe' => \App\Enums\TipeKomponenGajiEnum::class, // Nanti kita buat enum ini
        'is_tetap' => 'boolean',
        'is_kena_pajak' => 'boolean',
    ];

    /**
     * Relasi dengan KomponenGajiKaryawan.
     * Satu Komponen Gaji bisa diterapkan ke banyak karyawan.
     */
    public function komponenGajiKaryawan(): HasMany
    {
        return $this->hasMany(KomponenGajiKaryawan::class, 'komponen_gaji_id');
    }

    /**
     * Relasi dengan DetailPenggajian (jika diperlukan, untuk historis).
     * Satu Komponen Gaji bisa muncul di banyak detail penggajian.
     */
    public function detailPenggajian(): HasMany
    {
        return $this->hasMany(DetailPenggajian::class, 'komponen_gaji_id');
    }
}