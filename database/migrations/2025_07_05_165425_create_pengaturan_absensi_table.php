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
        Schema::create('pengaturan_absensi', function (Blueprint $table) {
            $table->id();
            $table->string('kunci')->unique(); // Kunci pengaturan (misal: 'jam_masuk_standar', 'jam_pulang_standar')
            $table->text('nilai'); // Nilai pengaturan (misal: '08:00:00', '17:00:00')
            $table->text('deskripsi')->nullable(); // Deskripsi pengaturan untuk admin
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengaturan_absensi');
    }
};