<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('alokasi_cuti_karyawan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('karyawan_id')->constrained('karyawan')->onDelete('cascade');
            $table->foreignId('jenis_cuti_id')->constrained('jenis_cuti')->onDelete('cascade');
            $table->integer('jumlah_hari'); // Jumlah hari cuti yang dialokasikan
            $table->integer('hari_terpakai')->default(0); // Jumlah hari cuti yang sudah terpakai
            $table->year('tahun_berlaku'); // Tahun alokasi cuti ini berlaku (penting untuk cuti tahunan)
            $table->unique(['karyawan_id', 'jenis_cuti_id', 'tahun_berlaku'], 'karyawan_jenis_cuti_tahun_unique'); // Pastikan alokasi unik per karyawan, jenis cuti, dan tahun
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alokasi_cuti_karyawan');
    }
};