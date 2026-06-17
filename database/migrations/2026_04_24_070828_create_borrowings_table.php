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
        Schema::create('borrowings', function (Blueprint $table) {
            $table->id();
            $table->string('nim');
            $table->string('nama_mahasiswa');
            $table->string('nama_alat');
            $table->date('tgl_pinjam');
            $table->date('tgl_kembali');
            // Status default adalah 'menunggu' persetujuan admin lab
            $table->enum('status', ['menunggu', 'disetujui', 'ditolak'])->default('menunggu');
            // Catatan opsional jika admin lab ingin memberikan alasan penolakan/kondisi alat
            $table->text('catatan')->nullable(); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('borrowings');
    }
};