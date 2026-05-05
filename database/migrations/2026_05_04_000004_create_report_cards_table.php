<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Rapor Kompetensi (Baru di 2025)
        Schema::create('competency_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('competency_skill_id')->constrained('competency_skills')->cascadeOnDelete();
            $table->foreignId('academic_year_id')->constrained('academic_years')->cascadeOnDelete();
            $table->enum('semester', ['ganjil', 'genap']);
            $table->string('element_name'); // Nama elemen kompetensi
            $table->enum('achievement_status', ['belum', 'selesai'])->default('belum');
            $table->date('completion_date')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->index(['student_id', 'semester']);
        });

        // Profil Pelajar Pancasila (P5)
        Schema::create('p5_assessments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('class_id')->constrained('classes')->cascadeOnDelete();
            $table->foreignId('academic_year_id')->constrained('academic_years')->cascadeOnDelete();
            $table->enum('semester', ['ganjil', 'genap']);
            $table->enum('dimension', [
                'beriman_bertaqwa',
                'berkebinekaan_global',
                'gotong_royong',
                'mandiri',
                'bernalar_kritis',
                'kreatif'
            ]);
            $table->enum('achievement', ['MB', 'BSH', 'SB']); // Mulai Berkembang, Berkembang Sesuai Harapan, Sangat Berkembang
            $table->text('description'); // Deskripsi narasi
            $table->foreignId('assessed_by')->constrained('users')->cascadeOnDelete(); // Wali Kelas
            $table->timestamps();
            
            $table->unique(['student_id', 'semester', 'dimension', 'academic_year_id'], 'unique_p5_assessment');
        });

        // Ekstrakurikuler
        Schema::create('extracurricular_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('academic_year_id')->constrained('academic_years')->cascadeOnDelete();
            $table->enum('semester', ['ganjil', 'genap']);
            $table->string('activity_name'); // Nama kegiatan ekstrakurikuler
            $table->enum('grade', ['A', 'B', 'C', 'D'])->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // Prestasi Siswa
        Schema::create('student_achievements_report', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('academic_year_id')->constrained('academic_years')->cascadscadeOnDelete();
            $table->enum('semester', ['ganjil', 'genap']);
            $table->string('achievement_name'); // Nama prestasi
            $table->enum('level', ['sekolah', 'kecamatan', 'kabupaten', 'provinsi', 'nasional', 'internasional']);
            $table->string('rank')->nullable(); // Juara 1, 2, 3, dll
            $table->date('achievement_date');
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // Catatan Wali Kelas
        Schema::create('homeroom_comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('class_id')->constrained('classes')->cascadeOnDelete();
            $table->foreignId('academic_year_id')->constrained('academic_years')->cascadeOnDelete();
            $table->enum('semester', ['ganjil', 'genap']);
            $table->text('academic_comment'); // Catatan perkembangan akademik
            $table->text('character_comment'); // Catatan perkembangan karakter
            $table->text('suggestion')->nullable(); // Saran untuk siswa
            $table->foreignId('homeroom_teacher_id')->constrained('teachers')->cascadeOnDelete();
            $table->timestamps();
            
            $table->unique(['student_id', 'semester', 'academic_year_id'], 'unique_homeroom_comment');
        });

        // E-Rapor Generation History
        Schema::create('report_card_generations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('class_id')->constrained('classes')->cascadeOnDelete();
            $table->foreignId('academic_year_id')->constrained('academic_years')->cascadeOnDelete();
            $table->enum('semester', ['ganjil', 'genap']);
            $table->string('file_path'); // Path PDF rapor
            $table->string('file_name');
            $table->integer('file_size')->nullable();
            $table->enum('status', ['draft', 'final', 'published'])->default('draft');
            $table->timestamp('generated_at');
            $table->foreignId('generated_by')->constrained('users')->cascadeOnDelete();
            $table->timestamp('published_at')->nullable();
            $table->foreignId('published_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            
            $table->index(['student_id', 'semester']);
        });

        // PKL (Praktik Kerja Lapangan) Report
        Schema::create('pkl_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('academic_year_id')->constrained('academic_years')->cascadeOnDelete();
            $table->string('company_name'); // Nama perusahaan/tempat PKL
            $table->text('company_address')->nullable();
            $table->date('start_date');
            $table->date('end_date');
            $table->integer('duration_days'); // Durasi dalam hari
            $table->decimal('score', 5, 2)->nullable(); // Nilai PKL
            $table->enum('grade', ['A', 'B', 'C', 'D'])->nullable();
            $table->text('description')->nullable();
            $table->text('supervisor_notes')->nullable(); // Catatan pembimbing
            $table->timestamps();
        });

        // Teaching Factory Report
        Schema::create('teaching_factory_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('academic_year_id')->constrained('academic_years')->cascadeOnDelete();
            $table->enum('semester', ['ganjil', 'genap']);
            $table->string('product_name'); // Nama produk yang dibuat
            $table->text('product_description')->nullable();
            $table->decimal('score', 5, 2)->nullable();
            $table->enum('grade', ['A', 'B', 'C', 'D'])->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('teaching_factory_reports');
        Schema::dropIfExists('pkl_reports');
        Schema::dropIfExists('report_card_generations');
        Schema::dropIfExists('homeroom_comments');
        Schema::dropIfExists('student_achievements_report');
        Schema::dropIfExists('extracurricular_reports');
        Schema::dropIfExists('p5_assessments');
        Schema::dropIfExists('competency_reports');
    }
};
