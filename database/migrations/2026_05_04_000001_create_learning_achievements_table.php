<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Capaian Pembelajaran (CP) - dibuat Waka Kurikulum
        Schema::create('learning_achievements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subject_id')->constrained('subjects')->cascadeOnDelete();
            $table->foreignId('teacher_id')->constrained('users')->cascadeOnDelete(); // Guru yang membuat
            $table->foreignId('academic_year_id')->constrained('academic_years')->cascadeOnDelete();
            $table->enum('phase', ['E', 'F']); // E: Kelas X, F: Kelas XI-XII
            $table->string('element'); // Elemen CP
            $table->text('description'); // Deskripsi CP
            $table->enum('status', ['draft', 'submitted', 'approved', 'rejected'])->default('draft');
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->text('rejection_note')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        // Tujuan Pembelajaran (TP) - input Guru
        Schema::create('learning_objectives', function (Blueprint $table) {
            $table->id();
            $table->foreignId('learning_achievement_id')->constrained('learning_achievements')->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained('subjects')->cascadeOnDelete();
            $table->foreignId('teacher_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('academic_year_id')->constrained('academic_years')->cascadeOnDelete();
            $table->string('code'); // Kode TP (TP.1.1, TP.1.2, dst)
            $table->text('description'); // Deskripsi TP
            $table->enum('status', ['draft', 'submitted', 'approved', 'rejected'])->default('draft');
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->text('rejection_note')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        // Alur Tujuan Pembelajaran (ATP) - input Guru
        Schema::create('learning_objective_flows', function (Blueprint $table) {
            $table->id();
            $table->foreignId('learning_achievement_id')->constrained('learning_achievements')->cascadeOnDelete();
            $table->foreignId('teacher_id')->constrained('teachers')->cascadeOnDelete();
            $table->enum('semester', ['ganjil', 'genap']);
            $table->foreignId('academic_year_id')->constrained('academic_years')->cascadeOnDelete();
            $table->json('objective_sequence'); // Array urutan TP ID
            $table->text('flow_description')->nullable();
            $table->enum('status', ['draft', 'submitted', 'approved', 'rejected'])->default('draft');
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        // Modul Ajar (RPP Kurikulum Merdeka) - upload Guru
        Schema::create('teaching_modules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('learning_achievement_id')->constrained('learning_achievements')->cascadeOnDelete();
            $table->foreignId('teacher_id')->constrained('teachers')->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained('subjects')->cascadeOnDelete();
            $table->string('module_title');
            $table->enum('semester', ['ganjil', 'genap']);
            $table->foreignId('academic_year_id')->constrained('academic_years')->cascadeOnDelete();
            
            // A. Identitas Modul
            $table->string('institution')->default('SMK Darut Taqwa Purwosari');
            $table->string('phase_grade'); // Fase E/F - Kelas X/XI/XII
            $table->integer('time_allocation'); // JP x Pertemuan
            $table->string('cp_element')->nullable();
            
            // B-E. Komponen Awal
            $table->text('initial_competency')->nullable();
            $table->text('facilities_infrastructure')->nullable();
            $table->text('learning_resources')->nullable();
            $table->integer('student_count')->nullable();
            $table->string('student_characteristics')->nullable();
            $table->string('learning_model')->nullable(); // PBL, Discovery, dll
            
            // F. Komponen Inti
            $table->json('learning_objectives_list')->nullable(); // Array TP
            $table->text('meaningful_understanding')->nullable();
            $table->text('trigger_questions')->nullable();
            $table->json('learning_activities')->nullable(); // Pendahuluan, Inti, Penutup
            $table->json('assessment')->nullable(); // Diagnostik, Formatif, Sumatif
            $table->text('enrichment_remedial')->nullable();
            
            // G-H. Penutup
            $table->text('teacher_reflection')->nullable();
            $table->json('attachments')->nullable(); // LKPD, Bahan Bacaan, dll
            
            // File Upload
            $table->string('file_path')->nullable();
            $table->string('file_name')->nullable();
            $table->integer('file_size')->nullable();
            
            // Approval Workflow
            $table->enum('status', ['draft', 'submitted', 'approved', 'rejected'])->default('draft');
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->text('rejection_reason')->nullable();
            
            $table->timestamps();
            $table->softDeletes();
        });

        // KKTP (Kriteria Ketercapaian Tujuan Pembelajaran)
        Schema::create('kktp_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subject_id')->constrained('subjects')->cascadeOnDelete();
            $table->string('grade_level'); // X, XI, XII
            $table->enum('semester', ['ganjil', 'genap']);
            $table->foreignId('academic_year_id')->constrained('academic_years')->cascadeOnDelete();
            
            // Interval Nilai & Predikat
            $table->integer('grade_a_min')->default(86);
            $table->integer('grade_a_max')->default(100);
            $table->integer('grade_b_min')->default(76);
            $table->integer('grade_b_max')->default(85);
            $table->integer('grade_c_min')->default(60);
            $table->integer('grade_c_max')->default(75);
            $table->integer('grade_d_max')->default(59);
            
            // Bobot Penilaian
            $table->decimal('daily_score_weight', 5, 2)->default(25.00); // NH
            $table->decimal('quiz_score_weight', 5, 2)->default(25.00); // NUH
            $table->decimal('midterm_weight', 5, 2)->default(20.00); // UTS
            $table->decimal('final_weight', 5, 2)->default(30.00); // UAS
            
            // Ketentuan
            $table->integer('min_daily_scores')->default(8);
            $table->integer('min_quiz_scores')->default(4);
            $table->integer('remedial_threshold')->default(75);
            $table->integer('enrichment_threshold')->default(86);
            
            // Rapat & Penetapan
            $table->date('meeting_date')->nullable();
            $table->text('meeting_notes')->nullable();
            $table->foreignId('established_by')->constrained('users')->cascadeOnDelete(); // Waka
            $table->date('established_date');
            
            $table->timestamps();
            $table->softDeletes();
            
            $table->unique(['subject_id', 'grade_level', 'semester', 'academic_year_id'], 'kktp_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kktp_settings');
        Schema::dropIfExists('teaching_modules');
        Schema::dropIfExists('learning_objective_flows');
        Schema::dropIfExists('learning_objectives');
        Schema::dropIfExists('learning_achievements');
    }
};
