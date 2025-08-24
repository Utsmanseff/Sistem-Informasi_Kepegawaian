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
        Schema::create('jenis_cuti', function (Blueprint $table) {
            $table->id();
            $table->string('nama')->unique(); // Nama jenis cuti (misal: "Cuti Tahunan", "Cuti Sakit")
            $table->integer('maksimal_hari')->nullable()->unsigned(); // Maksimal hari cuti per periode (jika berlaku, misal: 12 hari untuk cuti tahunan)
            $table->boolean('is_berbayar')->default(true); // Apakah cuti ini dibayar (true) atau tidak (false)
            $table->text('deskripsi')->nullable(); // Deskripsi atau aturan terkait jenis cuti ini
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jenis_cuti');
    }
};