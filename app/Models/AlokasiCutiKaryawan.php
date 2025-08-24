<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AlokasiCutiKaryawan extends Model
{
    use HasFactory;

    protected $table = 'alokasi_cuti_karyawan';

    protected $fillable = [
        'karyawan_id',
        'jenis_cuti_id',
        'jumlah_hari',
        'hari_terpakai',
        'tahun_berlaku',
    ];

    /**
     * Get the karyawan that owns the AlokasiCutiKaryawan.
     */
    public function karyawan(): BelongsTo
    {
        return $this->belongsTo(Karyawan::class);
    }

    /**
     * Get the jenisCuti that owns the AlokasiCutiKaryawan.
     */
    public function jenisCuti(): BelongsTo
    {
        return $this->belongsTo(JenisCuti::class);
    }

    public function getSisaHariAttribute(): int
    {
        return $this->jumlah_hari - $this->hari_terpakai;
    }
}