<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RekapitulasiAbsensi extends Model
{
    use HasFactory;

    protected $table = 'rekapitulasi_absensi';

    // Buat primary key virtual menggunakan kombinasi karyawan_id, tahun, bulan
    protected $primaryKey = 'virtual_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $guarded = []; 

    protected $casts = [
        'tahun' => 'integer',
        'bulan' => 'integer',
        'total_hadir' => 'integer',
        'total_terlambat' => 'integer',
        'total_pulang_cepat' => 'integer',
        'total_tidak_hadir' => 'integer',
        'total_cuti' => 'integer',
        'total_izin' => 'integer',
        'total_sakit' => 'integer',
        'total_hari_kerja' => 'integer',
    ];

    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class, 'karyawan_id', 'id');
    }

    // Override method getKey() untuk membuat primary key virtual
    public function getKey()
    {
        return $this->karyawan_id . '-' . $this->tahun . '-' . $this->bulan;
    }

    // Override method getKeyName() untuk mengembalikan nama primary key
    public function getKeyName()
    {
        return 'virtual_id';
    }

    // Override method getAttribute untuk handle virtual primary key
    public function getAttribute($key)
    {
        if ($key === 'virtual_id') {
            return $this->getKey();
        }
        
        return parent::getAttribute($key);
    }

    // Override method setKeysForSaveQuery untuk mencegah error saat save
    protected function setKeysForSaveQuery($query)
    {
        // Untuk view/read-only model, kita tidak perlu implement save functionality
        return $query;
    }

    // Override method usesTimestamps karena view tidak memiliki timestamps
    public function usesTimestamps()
    {
        return false;
    }

    // Override method newCollection untuk memastikan collection bekerja dengan baik
    public function newCollection(array $models = [])
    {
        return new \Illuminate\Database\Eloquent\Collection($models);
    }
}