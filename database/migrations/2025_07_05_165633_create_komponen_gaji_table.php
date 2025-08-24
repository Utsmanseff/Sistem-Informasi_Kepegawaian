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
        Schema::create('komponen_gaji', function (Blueprint $table) {
            $table->id();
            $table->string('nama')->unique(); // Nama komponen (misal: "Gaji Pokok", "Tunjangan Transport", "Potongan BPJS")
            $table->enum('tipe', ['penambah', 'pengurang']); // Tipe: 'penambah' (earning) atau 'pengurang' (deduction)
            $table->boolean('is_tetap')->default(false); // Apakah nilainya tetap/fixed (true) atau berubah/variabel (false)
            $table->boolean('is_kena_pajak')->default(true); // Apakah komponen ini dikenakan perhitungan pajak
            $table->text('deskripsi')->nullable(); // Deskripsi tambahan untuk komponen
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('komponen_gaji');
    }
};