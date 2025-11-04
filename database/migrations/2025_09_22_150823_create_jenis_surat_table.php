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
        Schema::create('jenis_surat', function (Blueprint $table) {
            $table->id();
            $table->string('nama_surat');
            $table->text('deskripsi'); // <-- Kolom yang dibutuhkan
            $table->text('persyaratan'); // <-- Kolom yang dibutuhkan
            $table->string('template_path');
            $table->json('data_tambahan')->nullable(); // <-- Kolom yang dibutuhkan
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jenis_surat');
    }
};
