<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Penggajian extends Model
{
    use HasFactory;

    protected $table = 'penggajian';

    protected $fillable = [
        'periode_mulai',
        'periode_akhir',
        'tanggal_bayar',
        'status',
        'total_kotor',
        'total_potongan',
        'total_bersih',
        'diproses_oleh_user_id',
    ];

    protected $casts = [
        'periode_mulai' => 'date',
        'periode_akhir' => 'date',
        'tanggal_bayar' => 'date',
        'status' => \App\Enums\StatusPenggajianEnum::class, // Kita akan buat enum ini nanti
        'total_kotor' => 'decimal:2',
        'total_potongan' => 'decimal:2',
        'total_bersih' => 'decimal:2',
    ];

    /**
     * Relasi dengan User yang memproses penggajian ini.
     */
    public function diprosesOleh(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diproses_oleh_user_id');
    }

    /**
     * Relasi dengan DetailPenggajian.
     * Satu Penggajian memiliki banyak Detail Penggajian (untuk setiap karyawan).
     */
    public function detailPenggajian(): HasMany
    {
        return $this->hasMany(DetailPenggajian::class, 'penggajian_id');
    }

    public function getPeriodeAttribute(): string
    {
        return $this->periode_mulai->format('d M Y') . ' - ' . $this->periode_akhir->format('d M Y');
    }
}