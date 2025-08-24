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
        Schema::create('penggajian', function (Blueprint $table) {
            $table->id();
            $table->date('periode_mulai'); // Tanggal mulai periode penggajian
            $table->date('periode_akhir'); // Tanggal akhir periode penggajian
            $table->date('tanggal_bayar')->nullable(); // Tanggal pembayaran gaji
            $table->enum('status', ['draft', 'diproses', 'dibayar', 'dibatalkan'])->default('draft'); // Status proses penggajian
            $table->decimal('total_kotor', 15, 2)->nullable(); // Total gaji kotor untuk semua karyawan dalam periode ini
            $table->decimal('total_potongan', 15, 2)->nullable(); // Total potongan untuk semua karyawan dalam periode ini
            $table->decimal('total_bersih', 15, 2)->nullable(); // Total gaji bersih untuk semua karyawan dalam periode ini
            $table->foreignId('diproses_oleh_user_id')->nullable()->constrained('users')->onDelete('set null'); // User (admin/HRD) yang memproses
            $table->timestamps();

            // Menambahkan unique constraint untuk memastikan satu periode gaji tidak duplikat
            $table->unique(['periode_mulai', 'periode_akhir'], 'penggajian_periode_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penggajian');
    }
};