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
        Schema::create('karyawan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->onDelete('cascade'); // Menghubungkan ke tabel 'users'
            $table->string('nip', 50)->unique(); // Nomor Induk Pegawai, unik
            $table->string('nomor_telepon', 20)->nullable();
            $table->text('alamat')->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->enum('jenis_kelamin', ['L', 'P']); // Laki-laki atau Perempuan
            $table->date('tanggal_bergabung'); // Tanggal mulai bekerja
            $table->foreignId('jabatan_id')->constrained('jabatan')->onDelete('restrict'); // Menghubungkan ke tabel 'jabatan'
            $table->foreignId('departemen_id')->nullable()->constrained('departemen')->onDelete('set null'); // Menghubungkan ke tabel 'departemen', bisa null jika departemen dihapus
            $table->timestamps(); // created_at dan updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('karyawan');
    }
};