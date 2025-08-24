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
        Schema::create('absensi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('karyawan_id')->constrained('karyawan')->onDelete('cascade'); // Karyawan yang melakukan absensi
            $table->foreignId('lokasi_absensi_id')->nullable()->constrained('lokasi_absensi')->onDelete('set null'); // Lokasi absensi saat itu
            $table->timestamp('waktu_masuk')->nullable(); // Waktu check-in
            $table->decimal('lat_masuk', 10, 8)->nullable(); // Latitude saat check-in
            $table->decimal('long_masuk', 11, 8)->nullable(); // Longitude saat check-in
            $table->timestamp('waktu_keluar')->nullable(); // Waktu check-out
            $table->decimal('lat_keluar', 10, 8)->nullable(); // Latitude saat check-out
            $table->decimal('long_keluar', 11, 8)->nullable(); // Longitude saat check-out
            $table->string('status_absensi', 50)->nullable(); // Misal: 'Hadir', 'Terlambat', 'Pulang Cepat', 'Tidak Hadir'
            $table->text('catatan')->nullable(); // Catatan tambahan
            $table->timestamps(); // created_at dan updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('absensi');
    }
};