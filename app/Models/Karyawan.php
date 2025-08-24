<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo; // Import BelongsTo
use Illuminate\Database\Eloquent\Relations\HasMany;   // Import HasMany

class Karyawan extends Model
{
    use HasFactory;

    protected $table = 'karyawan';

    protected $fillable = [
        'user_id',
        'nip',
        'nomor_telepon',
        'alamat',
        'tanggal_lahir',
        'jenis_kelamin',
        'tanggal_bergabung',
        'jabatan_id',
        'departemen_id',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'tanggal_bergabung' => 'date',
        'jenis_kelamin' => \App\Enums\JenisKelaminEnum::class, 
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function jabatan(): BelongsTo
    {
        return $this->belongsTo(Jabatan::class);
    }

    public function departemen(): BelongsTo
    {
        return $this->belongsTo(Departemen::class);
    }

    public function absensi(): HasMany
    {
        return $this->hasMany(Absensi::class, 'karyawan_id');
    }

    public function komponenGajiKaryawan(): HasMany
    {
        return $this->hasMany(KomponenGajiKaryawan::class, 'karyawan_id');
    }

    public function permohonanCuti(): HasMany
    {
        return $this->hasMany(PermohonanCuti::class, 'karyawan_id');
    }

    public function lembur(): HasMany
    {
        return $this->hasMany(Lembur::class, 'karyawan_id');
    }

    public function detailPenggajian(): HasMany
    {
        return $this->hasMany(DetailPenggajian::class, 'karyawan_id');
    }

    public function alokasiCutiKaryawan(): HasMany
    {
        return $this->hasMany(AlokasiCutiKaryawan::class);
    }
}