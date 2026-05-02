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
        Schema::create('bk_service_plans', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->enum('semester', ['ganjil', 'genap']);
            $table->string('tahun_ajaran');
            $table->enum('jenis_layanan', ['orientasi', 'informasi', 'penempatan', 'penguasaan_konten', 'konseling_individu', 'bimbingan_kelompok', 'konseling_kelompok', 'konsultasi', 'mediasi']);
            $table->enum('bidang', ['pribadi', 'sosial', 'belajar', 'karir']);
            $table->text('tujuan');
            $table->text('materi')->nullable();
            $table->text('metode')->nullable();
            $table->string('sasaran')->nullable();
            $table->text('rencana_evaluasi')->nullable();
            $table->enum('status', ['draft', 'aktif', 'selesai'])->default('draft');
            $table->foreignId('counselor_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bk_service_plans');
    }
};
