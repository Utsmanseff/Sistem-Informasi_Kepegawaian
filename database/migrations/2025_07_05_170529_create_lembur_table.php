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
        Schema::create('lembur', function (Blueprint $table) {
            $table->id();
            $table->foreignId('karyawan_id')->constrained('karyawan')->onDelete('cascade'); // Karyawan yang mengajukan lembur
            $table->date('tanggal_lembur'); // Tanggal terjadinya lembur
            $table->time('waktu_mulai'); // Waktu mulai lembur
            $table->time('waktu_selesai'); // Waktu selesai lembur
            $table->decimal('total_jam', 5, 2); // Total durasi jam lembur (misal: 2.5 jam)
            $table->text('deskripsi_pekerjaan')->nullable(); // Deskripsi pekerjaan yang dilakukan saat lembur
            $table->enum('status', ['diajukan', 'disetujui', 'ditolak'])->default('diajukan'); // Status pengajuan lembur
            $table->foreignId('disetujui_oleh_user_id')->nullable()->constrained('users')->onDelete('set null'); // User (atasan/HRD) yang menyetujui/menolak
            $table->timestamp('tanggal_persetujuan')->nullable(); // Tanggal persetujuan atau penolakan
            $table->text('catatan_persetujuan')->nullable(); // Catatan dari pemberi persetujuan
            $table->decimal('jumlah_bayar', 15, 2)->nullable(); // Jumlah uang lembur yang dihitung (opsional, bisa dihitung saat penggajian)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lembur');
    }
};