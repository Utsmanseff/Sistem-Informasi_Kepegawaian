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
        Schema::create('komponen_gaji_karyawan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('karyawan_id')->constrained('karyawan')->onDelete('cascade'); // Karyawan yang memiliki komponen gaji ini
            $table->foreignId('komponen_gaji_id')->constrained('komponen_gaji')->onDelete('cascade'); // Komponen gaji yang terkait
            $table->decimal('jumlah', 15, 2); // Nilai nominal untuk komponen gaji ini (misal: 5000000)
            $table->date('tanggal_efektif'); // Tanggal mulai berlakunya nilai ini (untuk riwayat)
            $table->timestamps();

            // Menambahkan unique constraint agar satu karyawan tidak memiliki komponen gaji yang sama dua kali pada tanggal efektif yang sama
            $table->unique(['karyawan_id', 'komponen_gaji_id', 'tanggal_efektif'], 'komponen_gaji_karyawan_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('komponen_gaji_karyawan');
    }
};