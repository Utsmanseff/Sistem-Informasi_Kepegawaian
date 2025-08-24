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
        Schema::create('detail_penggajian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penggajian_id')->constrained('penggajian')->onDelete('cascade'); // Terhubung ke periode penggajian
            $table->foreignId('karyawan_id')->constrained('karyawan')->onDelete('cascade'); // Karyawan terkait
            $table->decimal('gaji_pokok', 15, 2); // Gaji pokok karyawan untuk periode ini
            $table->decimal('total_penambah', 15, 2); // Total semua tunjangan/penambah
            $table->decimal('total_pengurang', 15, 2); // Total semua potongan
            $table->decimal('jumlah_lembur', 15, 2)->nullable(); // Jumlah uang lembur (jika ada)
            $table->decimal('gaji_bersih', 15, 2); // Gaji bersih yang diterima karyawan
            $table->json('rincian_komponen_json')->nullable(); // Detail setiap komponen gaji dalam JSON (misal: {"Gaji Pokok": X, "Tunjangan A": Y, "Potongan B": Z})
            $table->timestamp('slip_dibuat_pada')->nullable(); // Waktu slip gaji ini dibuat
            $table->timestamps();

            // Memastikan satu karyawan hanya memiliki satu detail penggajian per periode
            $table->unique(['penggajian_id', 'karyawan_id'], 'detail_penggajian_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_penggajian');
    }
};