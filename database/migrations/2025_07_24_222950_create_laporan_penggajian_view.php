<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // Drop view jika sudah ada
        DB::statement('DROP VIEW IF EXISTS laporan_penggajian_view');
        
        // Buat view baru
        DB::statement('
            CREATE VIEW laporan_penggajian_view AS
            SELECT 
                CONCAT(dp.penggajian_id, "-", COALESCE(k.departemen_id, 0), "-", COALESCE(k.jabatan_id, 0)) as composite_id,
                dp.penggajian_id,
                k.departemen_id,
                k.jabatan_id,
                CONCAT(p.periode_mulai, " - ", p.periode_akhir) AS penggajian_periode,
                COALESCE(d.nama, "Tidak Ada Departemen") AS departemen_nama,
                COALESCE(j.nama, "Tidak Ada Jabatan") AS jabatan_nama,
                SUM(dp.gaji_pokok) as total_gaji_pokok,
                SUM(dp.total_penambah) as total_penambah,
                SUM(dp.total_pengurang) as total_pengurang,
                SUM(COALESCE(dp.jumlah_lembur, 0)) as total_lembur,
                SUM(dp.gaji_bersih) as total_gaji_bersih,
                COUNT(dp.id) as jumlah_karyawan,
                p.created_at,
                p.updated_at
            FROM detail_penggajian dp
            JOIN penggajian p ON dp.penggajian_id = p.id
            JOIN karyawan k ON dp.karyawan_id = k.id
            LEFT JOIN departemen d ON k.departemen_id = d.id
            LEFT JOIN jabatan j ON k.jabatan_id = j.id
            GROUP BY 
                dp.penggajian_id,
                k.departemen_id,
                k.jabatan_id,
                p.periode_mulai,
                p.periode_akhir,
                d.nama,
                j.nama,
                p.created_at,
                p.updated_at
            ORDER BY 
                dp.penggajian_id DESC,
                d.nama ASC,
                j.nama ASC
        ');
    }

    public function down()
    {
        DB::statement('DROP VIEW IF EXISTS laporan_penggajian_view');
    }
};