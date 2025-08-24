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
        Schema::create('lokasi_absensi', function (Blueprint $table) {
            $table->id();
            $table->string('nama')->unique(); // Nama lokasi absensi (misal: "Kantor Pusat BPN")
            $table->decimal('latitude', 10, 8); // Latitude center point
            $table->decimal('longitude', 11, 8); // Longitude center point
            $table->integer('radius_meter')->unsigned(); // Radius toleransi dalam meter
            $table->boolean('aktif')->default(true); // Status apakah lokasi absensi ini aktif
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lokasi_absensi');
    }
};