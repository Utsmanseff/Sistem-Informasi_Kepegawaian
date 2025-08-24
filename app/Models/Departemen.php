<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany; // Import HasMany

class Departemen extends Model
{
    use HasFactory;

    protected $table = 'departemen';

    protected $fillable = [
        'nama',
        'deskripsi',
    ];

    /**
     * Relasi dengan Karyawan.
     * Satu Departemen memiliki banyak Karyawan.
     */
    public function karyawan(): HasMany
    {
        return $this->hasMany(Karyawan::class, 'departemen_id');
    }
}