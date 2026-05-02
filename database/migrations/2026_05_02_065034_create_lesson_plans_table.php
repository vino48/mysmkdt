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
            $table->string('judul_rpp');
            $table->text('kompetensi_dasar');
            $table->text('indikator_pencapaian')->nullable();
            $table->text('tujuan_pembelajaran');
            $table->text('materi_pembelajaran')->nullable();
            $table->text('metode_pembelajaran')->nullable();
            $table->text('media_pembelajaran')->nullable();
            $table->text('langkah_pembelajaran')->nullable();
            $table->text('penilaian')->nullable();
            $table->integer('alokasi_waktu');
            $table->string('file_rpp')->nullable();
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
