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
        Schema::create('lesson_plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained('subjects')->cascadeOnDelete();
            $table->foreignId('class_id')->constrained('classes')->cascadeOnDelete();
            $table->foreignId('academic_year_id')->constrained('academic_years')->cascadeOnDelete();
            // Kurikulum Merdeka - Modul Ajar
            $table->string('judul_modul');
            $table->text('capaian_pembelajaran');          // CP (mengganti KD)
            $table->text('tujuan_pembelajaran');            // TP
            $table->text('alur_tujuan_pembelajaran')->nullable(); // ATP
            $table->text('materi_pembelajaran')->nullable();
            $table->text('metode_pembelajaran')->nullable(); // model/pendekatan
            $table->text('media_sumber_belajar')->nullable();
            $table->text('langkah_pembelajaran')->nullable(); // kegiatan: pembuka, inti, penutup
            $table->text('asesmen_formatif')->nullable();     // asesmen proses
            $table->text('asesmen_sumatif')->nullable();      // asesmen hasil
            $table->text('profil_pelajar_pancasila')->nullable(); // dimensi P3
            $table->text('diferensiasi')->nullable();         // pembelajaran berdiferensiasi
            $table->integer('alokasi_waktu');                 // dalam JP
            $table->string('fase', 10)->nullable();           // E (kelas 10), F (kelas 11-12)
            $table->string('status', 20)->default('draft');
            $table->timestamps();
            
            $table->index(['teacher_id', 'subject_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lesson_plans');
    }
};
