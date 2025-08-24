<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PermohonanCuti extends Model
{
    use HasFactory;

    protected $table = 'permohonan_cuti';

    protected $fillable = [
        'karyawan_id',
        'jenis_cuti_id',
        'tanggal_mulai',
        'tanggal_akhir',
        'jumlah_hari',
        'alasan',
        'status',
        'disetujui_oleh_user_id',
        'tanggal_persetujuan',
        'catatan_persetujuan',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_akhir' => 'date',
        'jumlah_hari' => 'integer',
        'status' => \App\Enums\StatusPermohonanCutiEnum::class, // Kita akan buat enum ini nanti
        'tanggal_persetujuan' => 'datetime',
    ];

    /**
     * Relasi dengan Karyawan.
     * Satu PermohonanCuti dimiliki oleh satu Karyawan.
     */
    public function karyawan(): BelongsTo
    {
        return $this->belongsTo(Karyawan::class);
    }

    /**
     * Relasi dengan JenisCuti.
     * Satu PermohonanCuti terhubung ke satu JenisCuti.
     */
    public function jenisCuti(): BelongsTo
    {
        return $this->belongsTo(JenisCuti::class);
    }

    /**
     * Relasi dengan User yang menyetujui/menolak permohonan.
     */
    public function disetujuiOleh(): BelongsTo
    {
        return $this->belongsTo(User::class, 'disetujui_oleh_user_id');
    }
}