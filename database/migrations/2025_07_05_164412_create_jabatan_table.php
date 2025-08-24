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
        Schema::create('jabatan', function (Blueprint $table) {
            $table->id();
            $table->string('nama')->unique(); // Nama jabatan, harus unik
            $table->text('deskripsi')->nullable(); // Deskripsi pekerjaan
            $table->string('level_jenjang')->nullable(); // Contoh: "Junior", "Senior", "Manager"
            $table->decimal('gaji_min', 15, 2)->nullable(); // Rentang gaji minimum (opsional)
            $table->decimal('gaji_max', 15, 2)->nullable(); // Rentang gaji maksimum (opsional)
            $table->timestamps(); // created_at dan updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jabatan');
    }
};