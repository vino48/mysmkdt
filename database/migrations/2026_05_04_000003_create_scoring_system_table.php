<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Nilai Harian (NH) - Input Guru
        Schema::create('daily_scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained('subjects')->cascadeOnDelete();
            $table->foreignId('teacher_id')->constrained('teachers')->cascadeOnDelete();
            $table->foreignId('class_id')->constrained('classes')->cascadeOnDelete();
            $table->foreignId('academic_year_id')->constrained('academic_years')->cascadeOnDelete();
            $table->enum('semester', ['ganjil', 'genap']);
            $table->integer('score_number'); // NH ke-1, ke-2, dst
            $table->decimal('score', 5, 2); // 0-100
            $table->date('score_date');
            $table->string('description')->nullable(); // Keterangan penilaian
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->index(['student_id', 'subject_id', 'semester']);
        });

        // Nilai Ulangan Harian (NUH) - Input Guru
        Schema::create('quiz_scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained('subjects')->cascadeOnDelete();
            $table->foreignId('teacher_id')->constrained('teachers')->cascadeOnDelete();
            $table->foreignId('class_id')->constrained('classes')->cascadeOnDelete();
            $table->foreignId('academic_year_id')->constrained('academic_years')->cascadeOnDelete();
            $table->enum('semester', ['ganjil', 'genap']);
            $table->integer('quiz_number'); // Ulangan ke-1, ke-2, dst
            $table->decimal('score', 5, 2); // 0-100
            $table->date('quiz_date');
            $table->string('topic')->nullable(); // Topik ulangan
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->index(['student_id', 'subject_id', 'semester']);
        });

        // Nilai UTS/UAS dari API CBT (Readonly)
        Schema::create('exam_scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained('subjects')->cascadeOnDelete();
            $table->foreignId('class_id')->constrained('classes')->cascadeOnDelete();
            $table->foreignId('academic_year_id')->constrained('academic_years')->cascadeOnDelete();
            $table->enum('semester', ['ganjil', 'genap']);
            $table->enum('exam_type', ['uts', 'uas']); // UTS atau UAS
            $table->decimal('score', 5, 2); // 0-100
            $table->string('cbt_exam_id')->nullable(); // ID dari sistem CBT
            $table->timestamp('exam_date')->nullable();
            $table->json('cbt_metadata')->nullable(); // Data tambahan dari CBT
            $table->timestamp('synced_at')->nullable(); // Waktu sinkronisasi dari CBT
            $table->foreignId('synced_by')->nullable()->constrained('users')->nullOnDelete();
            $table->boolean('is_locked')->default(true); // Readonly, tidak bisa diedit
            $table->timestamps();
            
            $table->unique(['student_id', 'subject_id', 'semester', 'exam_type'], 'unique_exam_score');
            $table->index(['student_id', 'subject_id', 'semester']);
        });

        // Nilai Akhir (NA) - Auto Calculate
        Schema::create('final_scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained('subjects')->cascadeOnDelete();
            $table->foreignId('class_id')->constrained('classes')->cascadeOnDelete();
            $table->foreignId('academic_year_id')->constrained('academic_years')->cascadeOnDelete();
            $table->enum('semester', ['ganjil', 'genap']);
            $table->foreignId('kktp_setting_id')->nullable()->constrained('kktp_settings')->nullOnDelete();
            
            // Komponen Nilai
            $table->decimal('avg_daily_score', 5, 2)->nullable(); // Rata-rata NH
            $table->decimal('avg_quiz_score', 5, 2)->nullable(); // Rata-rata NUH
            $table->decimal('midterm_score', 5, 2)->nullable(); // UTS
            $table->decimal('final_exam_score', 5, 2)->nullable(); // UAS
            
            // Nilai Akhir
            $table->decimal('final_score', 5, 2)->nullable(); // NA (hasil kalkulasi)
            $table->string('predicate', 1)->nullable(); // A, B, C, D
            $table->string('description')->nullable(); // Sangat Baik, Baik, Cukup, Kurang
            
            // Status
            $table->boolean('needs_remedial')->default(false);
            $table->boolean('needs_enrichment')->default(false);
            $table->boolean('is_locked')->default(false); // Lock setelah rapor
            $table->timestamp('locked_at')->nullable();
            $table->foreignId('locked_by')->nullable()->constrained('users')->nullOnDelete();
            
            $table->timestamps();
            
            $table->unique(['student_id', 'subject_id', 'semester', 'academic_year_id'], 'unique_final_score');
            $table->index(['student_id', 'semester']);
        });

        // Remedial & Pengayaan
        Schema::create('remedial_enrichments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained('subjects')->cascadeOnDelete();
            $table->foreignId('teacher_id')->constrained('teachers')->cascadeOnDelete();
            $table->foreignId('academic_year_id')->constrained('academic_years')->cascadeOnDelete();
            $table->enum('semester', ['ganjil', 'genap']);
            $table->enum('type', ['remedial', 'enrichment']);
            $table->decimal('original_score', 5, 2); // Nilai awal
            $table->decimal('new_score', 5, 2)->nullable(); // Nilai setelah remedial/pengayaan
            $table->date('activity_date');
            $table->text('description')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('remedial_enrichments');
        Schema::dropIfExists('final_scores');
        Schema::dropIfExists('exam_scores');
        Schema::dropIfExists('quiz_scores');
        Schema::dropIfExists('daily_scores');
    }
};
