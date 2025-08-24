<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany; // Import HasMany

class JenisCuti extends Model
{
    use HasFactory;

    protected $table = 'jenis_cuti';

    protected $fillable = [
        'nama',
        'maksimal_hari',
        'is_berbayar',
        'deskripsi',
    ];

    // Casting untuk memastikan tipe data yang benar
    protected $casts = [
        'maksimal_hari' => 'integer',
        'is_berbayar' => 'boolean',
    ];

    /**
     * Relasi dengan PermohonanCuti.
     * Satu JenisCuti memiliki banyak PermohonanCuti.
     */
    public function permohonanCuti(): HasMany
    {
        return $this->hasMany(PermohonanCuti::class, 'jenis_cuti_id');
    }

    public function alokasiCutiKaryawan(): HasMany
    {
        return $this->hasMany(AlokasiCutiKaryawan::class);
    }
}