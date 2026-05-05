<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // KPI Criteria
        Schema::create('kpi_criteria', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->enum('category', ['perangkat_ajar', 'jadwal', 'penilaian', 'rapor', 'kehadiran']);
            $table->integer('weight')->default(20);
            $table->integer('max_score')->default(100);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Teacher KPI Scores
        Schema::create('teacher_kpi_scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('kpi_criteria_id')->constrained('kpi_criteria')->onDelete('cascade');
            $table->foreignId('academic_year_id')->constrained('academic_years')->onDelete('cascade');
            $table->enum('semester', ['ganjil', 'genap']);
            $table->integer('score')->default(0);
            $table->text('notes')->nullable();
            $table->timestamp('calculated_at')->nullable();
            $table->timestamps();

            $table->unique(['teacher_id', 'kpi_criteria_id', 'academic_year_id', 'semester'], 'teacher_kpi_unique');
            $table->index(['teacher_id', 'academic_year_id', 'semester']);
        });

        // KPI Monitoring Logs
        Schema::create('kpi_monitoring_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('academic_year_id')->constrained('academic_years')->onDelete('cascade');
            $table->enum('semester', ['ganjil', 'genap']);
            $table->enum('category', ['perangkat_ajar', 'jadwal', 'penilaian', 'rapor', 'kehadiran']);
            $table->string('action');
            $table->text('details')->nullable();
            $table->integer('score_impact')->default(0);
            $table->timestamp('logged_at');
            $table->timestamps();

            $table->index(['teacher_id', 'academic_year_id', 'semester']);
            $table->index('logged_at');
        });

        // Teaching Device Completeness
        Schema::create('teaching_device_completeness', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('subject_id')->constrained('subjects')->onDelete('cascade');
            $table->foreignId('academic_year_id')->constrained('academic_years')->onDelete('cascade');
            $table->boolean('has_cp')->default(false);
            $table->boolean('has_tp')->default(false);
            $table->boolean('has_atp')->default(false);
            $table->boolean('has_modul_ajar')->default(false);
            $table->boolean('has_kktp')->default(false);
            $table->integer('completeness_percentage')->default(0);
            $table->timestamp('last_checked_at')->nullable();
            $table->timestamps();

            $table->unique(['teacher_id', 'subject_id', 'academic_year_id'], 'device_completeness_unique');
            $table->index(['teacher_id', 'academic_year_id']);
        });

        // Teaching Implementation Monitoring
        Schema::create('teaching_implementation_monitoring', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('subject_id')->constrained('subjects')->onDelete('cascade');
            $table->foreignId('class_id')->constrained('class_rooms')->onDelete('cascade');
            $table->foreignId('academic_year_id')->constrained('academic_years')->onDelete('cascade');
            $table->enum('semester', ['ganjil', 'genap']);
            $table->integer('total_meetings')->default(0);
            $table->integer('completed_meetings')->default(0);
            $table->integer('attendance_percentage')->default(0);
            $table->integer('scoring_completeness')->default(0);
            $table->integer('report_card_completeness')->default(0);
            $table->timestamp('last_updated_at')->nullable();
            $table->timestamps();

            $table->unique(['teacher_id', 'subject_id', 'class_id', 'academic_year_id', 'semester'], 'implementation_unique');
            $table->index(['teacher_id', 'academic_year_id', 'semester']);
        });

        // KPI Targets
        Schema::create('kpi_targets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('academic_year_id')->constrained('academic_years')->onDelete('cascade');
            $table->enum('semester', ['ganjil', 'genap']);
            $table->enum('category', ['perangkat_ajar', 'jadwal', 'penilaian', 'rapor', 'kehadiran']);
            $table->integer('target_score')->default(80);
            $table->text('description')->nullable();
            $table->timestamps();

            $table->unique(['academic_year_id', 'semester', 'category'], 'kpi_target_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kpi_targets');
        Schema::dropIfExists('teaching_implementation_monitoring');
        Schema::dropIfExists('teaching_device_completeness');
        Schema::dropIfExists('kpi_monitoring_logs');
        Schema::dropIfExists('teacher_kpi_scores');
        Schema::dropIfExists('kpi_criteria');
    }
};
