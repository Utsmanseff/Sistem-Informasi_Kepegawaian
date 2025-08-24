<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo; // Import BelongsTo

class KomponenGajiKaryawan extends Model
{
    use HasFactory;

    protected $table = 'komponen_gaji_karyawan';

    protected $fillable = [
        'karyawan_id',
        'komponen_gaji_id',
        'jumlah',
        'tanggal_efektif',
    ];

    // Casting untuk memastikan tipe data yang benar
    protected $casts = [
        'jumlah' => 'decimal:2',
        'tanggal_efektif' => 'date',
    ];

    /**
     * Relasi dengan Karyawan.
     * Satu Komponen Gaji Karyawan dimiliki oleh satu Karyawan.
     */
    public function karyawan(): BelongsTo
    {
        return $this->belongsTo(Karyawan::class);
    }

    /**
     * Relasi dengan KomponenGaji.
     * Satu Komponen Gaji Karyawan terhubung ke satu Komponen Gaji.
     */
    public function komponenGaji(): BelongsTo
    {
        return $this->belongsTo(KomponenGaji::class);
    }
}