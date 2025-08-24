<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Pastikan view tidak ada sebelum dibuat untuk menghindari error
        DB::statement("DROP VIEW IF EXISTS rekapitulasi_absensi");

        $sql = "
            CREATE VIEW rekapitulasi_absensi AS
            SELECT
                k.id AS karyawan_id,
                u.name AS karyawan_nama,
                k.nip AS karyawan_nip,
                YEAR(a.waktu_masuk) AS tahun,
                MONTH(a.waktu_masuk) AS bulan,
                COUNT(CASE WHEN a.status_absensi = 'Hadir' THEN 1 END) AS total_hadir,
                COUNT(CASE WHEN a.status_absensi = 'Terlambat' THEN 1 END) AS total_terlambat,
                COUNT(CASE WHEN a.status_absensi = 'Pulang Cepat' THEN 1 END) AS total_pulang_cepat, -- Ditambahkan
                COUNT(CASE WHEN a.status_absensi = 'Tidak Hadir' THEN 1 END) AS total_tidak_hadir, -- Diubah dari Alpha
                COUNT(CASE WHEN a.status_absensi = 'Cuti' THEN 1 END) AS total_cuti,
                COUNT(CASE WHEN a.status_absensi = 'Izin' THEN 1 END) AS total_izin,
                COUNT(CASE WHEN a.status_absensi = 'Sakit' THEN 1 END) AS total_sakit,
                COUNT(a.id) AS total_hari_kerja -- Menghitung semua record absensi yang tercatat
            FROM
                karyawan k
            JOIN
                users u ON k.user_id = u.id
            LEFT JOIN
                absensi a ON k.id = a.karyawan_id
            GROUP BY
                k.id, u.name, k.nip, YEAR(a.waktu_masuk), MONTH(a.waktu_masuk)
            ORDER BY
                u.name, YEAR(a.waktu_masuk), MONTH(a.waktu_masuk)
        ";

        DB::statement($sql);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("DROP VIEW IF EXISTS rekapitulasi_absensi");
    }
};