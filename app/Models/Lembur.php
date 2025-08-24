<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Lembur extends Model
{
    use HasFactory;

    protected $table = 'lembur';

    protected $fillable = [
        'karyawan_id',
        'tanggal_lembur',
        'waktu_mulai',
        'waktu_selesai',
        'total_jam',
        'deskripsi_pekerjaan',
        'status',
        'disetujui_oleh_user_id',
        'tanggal_persetujuan',
        'catatan_persetujuan',
        'jumlah_bayar',
    ];

    protected $casts = [
        'tanggal_lembur' => 'date',
        'waktu_mulai' => 'datetime', // atau 'string' jika hanya menyimpan format HH:MM:SS
        'waktu_selesai' => 'datetime', // atau 'string' jika hanya menyimpan format HH:MM:SS
        'total_jam' => 'decimal:2',
        'status' => \App\Enums\StatusLemburEnum::class, // Kita akan buat enum ini nanti
        'tanggal_persetujuan' => 'datetime',
        'jumlah_bayar' => 'decimal:2',
    ];

    /**
     * Relasi dengan Karyawan.
     * Satu Lembur dimiliki oleh satu Karyawan.
     */
    public function karyawan(): BelongsTo
    {
        return $this->belongsTo(Karyawan::class);
    }

    /**
     * Relasi dengan User yang menyetujui/menolak lembur.
     */
    public function disetujuiOleh(): BelongsTo
    {
        return $this->belongsTo(User::class, 'disetujui_oleh_user_id');
    }
}