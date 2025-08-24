<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany; // Import HasMany

class Jabatan extends Model
{
    use HasFactory;

    protected $table = 'jabatan';

    protected $fillable = [
        'nama',
        'deskripsi',
        'level_jenjang',
        'gaji_min',
        'gaji_max',
    ];

    /**
     * Relasi dengan Karyawan.
     * Satu Jabatan memiliki banyak Karyawan.
     */
    public function karyawan(): HasMany
    {
        return $this->hasMany(Karyawan::class, 'jabatan_id');
    }
}