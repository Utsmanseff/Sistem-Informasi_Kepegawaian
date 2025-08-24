<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailPenggajian extends Model
{
    use HasFactory;

    protected $table = 'detail_penggajian';

    protected $fillable = [
        'penggajian_id',
        'karyawan_id',
        'gaji_pokok',
        'total_penambah',
        'total_pengurang',
        'jumlah_lembur',
        'gaji_bersih',
        'rincian_komponen_json',
        'slip_dibuat_pada',
    ];

    protected $casts = [
        'gaji_pokok' => 'decimal:2',
        'total_penambah' => 'decimal:2',
        'total_pengurang' => 'decimal:2',
        'jumlah_lembur' => 'decimal:2',
        'gaji_bersih' => 'decimal:2',
        'rincian_komponen_json' => 'array', // Otomatis meng-cast JSON ke array PHP
        'slip_dibuat_pada' => 'datetime',
    ];

    /**
     * Relasi dengan Penggajian.
     * Satu DetailPenggajian dimiliki oleh satu periode Penggajian.
     */
    public function penggajian(): BelongsTo
    {
        return $this->belongsTo(Penggajian::class);
    }

    /**
     * Relasi dengan Karyawan.
     * Satu DetailPenggajian dimiliki oleh satu Karyawan.
     */
    public function karyawan(): BelongsTo
    {
        return $this->belongsTo(Karyawan::class);
    }
}