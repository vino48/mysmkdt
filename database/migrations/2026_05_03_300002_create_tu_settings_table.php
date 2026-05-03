<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ── Setting TU (KOP Surat, Penomoran, dll) ──
        Schema::create('tu_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key', 50)->unique();
            $table->text('value')->nullable();
            $table->string('group', 30)->default('general'); // kop, penomoran, general
            $table->string('label')->nullable();
            $table->timestamps();
        });

        // ── Format Penomoran per Kategori ──
        Schema::create('letter_numbering_formats', function (Blueprint $table) {
            $table->id();
            $table->string('kategori_surat', 50)->unique();
            $table->string('kode_klasifikasi', 20); // 421, 800, 005, etc
            $table->string('kode_surat', 10); // SK, KP, UND, KEP, etc
            $table->string('format_nomor'); // {no}/SMK-DT/{kode}/{kode_surat}/{bulan}/{tahun}
            $table->string('contoh_nomor')->nullable();
            $table->integer('counter_terakhir')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('letter_numbering_formats');
        Schema::dropIfExists('tu_settings');
    }
};
