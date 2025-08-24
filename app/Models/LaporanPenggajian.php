<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class LaporanPenggajian extends Model
{
    protected $table = 'laporan_penggajian_view';
    protected $primaryKey = 'composite_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = true; // Karena view memiliki created_at dan updated_at
    
    protected $casts = [
        'total_gaji_pokok' => 'decimal:2',
        'total_penambah' => 'decimal:2',
        'total_pengurang' => 'decimal:2',
        'total_lembur' => 'decimal:2',
        'total_gaji_bersih' => 'decimal:2',
        'jumlah_karyawan' => 'integer',
        'penggajian_id' => 'integer',
        'departemen_id' => 'integer',
        'jabatan_id' => 'integer',
    ];
    
    protected $fillable = [
        'composite_id',
        'penggajian_id',
        'departemen_id', 
        'jabatan_id',
        'penggajian_periode',
        'departemen_nama',
        'jabatan_nama',
        'total_gaji_pokok',
        'total_penambah',
        'total_pengurang',
        'total_lembur',
        'total_gaji_bersih',
        'jumlah_karyawan'
    ];
    
    // Relationships untuk filtering
    public function penggajian()
    {
        return $this->belongsTo(Penggajian::class, 'penggajian_id');
    }
    
    public function departemen()
    {
        return $this->belongsTo(Departemen::class, 'departemen_id');
    }
    
    public function jabatan()
    {
        return $this->belongsTo(Jabatan::class, 'jabatan_id');
    }
}