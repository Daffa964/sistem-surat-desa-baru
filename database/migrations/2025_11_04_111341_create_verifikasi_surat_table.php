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
        Schema::create('verifikasi_surat', function (Blueprint $table) {
            $table->id();
            
            // Relasi ke tabel pengajuan_surat (1-to-1)
            $table->foreignId('pengajuan_surat_id')->constrained('pengajuan_surat')->onDelete('cascade');
            
            // Relasi ke tabel users (siapa yang memverifikasi)
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            
            $table->enum('status_verifikasi', ['Disetujui', 'Ditolak']);
            $table->text('catatan')->nullable(); // Alasan jika ditolak
            $table->timestamps(); // Kapan verifikasi dibuat
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('verifikasi_surat');
    }
};