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
        Schema::create('permohonan_cuti', function (Blueprint $table) {
            $table->id();
            $table->foreignId('karyawan_id')->constrained('karyawan')->onDelete('cascade'); // Karyawan yang mengajukan cuti
            $table->foreignId('jenis_cuti_id')->constrained('jenis_cuti')->onDelete('restrict'); // Jenis cuti yang diajukan
            $table->date('tanggal_mulai'); // Tanggal mulai cuti
            $table->date('tanggal_akhir'); // Tanggal akhir cuti
            $table->integer('jumlah_hari'); // Jumlah hari cuti yang diajukan
            $table->text('alasan')->nullable(); // Alasan pengajuan cuti
            $table->enum('status', ['diajukan', 'disetujui', 'ditolak', 'dibatalkan'])->default('diajukan'); // Status permohonan
            $table->foreignId('disetujui_oleh_user_id')->nullable()->constrained('users')->onDelete('set null'); // User (atasan/HRD) yang menyetujui/menolak
            $table->timestamp('tanggal_persetujuan')->nullable(); // Tanggal persetujuan atau penolakan
            $table->text('catatan_persetujuan')->nullable(); // Catatan dari pemberi persetujuan
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('permohonan_cuti');
    }
};