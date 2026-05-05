<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Template Jadwal untuk Auto Generate
        Schema::create('schedule_templates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('academic_year_id')->constrained('academic_years')->cascadeOnDelete();
            $table->string('template_name');
            $table->json('time_slots'); // [{jam_ke: 1, jam_mulai: '07:00', jam_selesai: '08:30'}, ...]
            $table->json('days'); // ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat']
            $table->json('break_times')->nullable(); // [{after_slot: 2, duration: 30}, ...]
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Conflict Log untuk tracking bentrok
        Schema::create('schedule_conflicts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('schedule_id')->nullable()->constrained('schedules')->cascadeOnDelete();
            $table->enum('conflict_type', ['teacher', 'class', 'room']); // Jenis bentrok
            $table->string('day');
            $table->integer('time_slot');
            $table->time('start_time');
            $table->time('end_time');
            $table->text('conflict_description');
            $table->json('conflicting_schedules'); // Array schedule IDs yang bentrok
            $table->enum('status', ['detected', 'resolved', 'ignored'])->default('detected');
            $table->foreignId('resolved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
        });

        // Teacher Workload untuk monitoring jam mengajar
        Schema::create('teacher_workloads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_id')->constrained('teachers')->cascadeOnDelete();
            $table->foreignId('academic_year_id')->constrained('academic_years')->cascadeOnDelete();
            $table->enum('semester', ['ganjil', 'genap']);
            $table->integer('target_hours_per_week'); // Target JP per minggu
            $table->integer('actual_hours_per_week')->default(0); // Realisasi JP
            $table->integer('total_classes')->default(0); // Jumlah kelas diampu
            $table->json('subject_distribution')->nullable(); // [{subject_id, hours, classes}, ...]
            $table->enum('status', ['under', 'meet', 'over'])->default('under'); // Status beban kerja
            $table->timestamps();
            
            $table->unique(['teacher_id', 'academic_year_id', 'semester'], 'unique_teacher_workload');
        });

        // Schedule Import History untuk tracking import
        Schema::create('schedule_import_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('academic_year_id')->constrained('academic_years')->cascadeOnDelete();
            $table->enum('semester', ['ganjil', 'genap']);
            $table->string('file_name');
            $table->string('file_path');
            $table->integer('total_rows')->default(0);
            $table->integer('success_count')->default(0);
            $table->integer('failed_count')->default(0);
            $table->json('errors')->nullable(); // Array error messages
            $table->enum('status', ['processing', 'completed', 'failed'])->default('processing');
            $table->foreignId('imported_by')->constrained('users')->cascadeOnDelete();
            $table->timestamp('imported_at');
            $table->timestamps();
        });

        // Room Availability untuk cek ketersediaan ruangan
        Schema::create('room_availabilities', function (Blueprint $table) {
            $table->id();
            $table->string('room_name');
            $table->string('room_code')->unique();
            $table->enum('room_type', ['classroom', 'lab', 'workshop', 'hall', 'other']);
            $table->integer('capacity')->nullable();
            $table->json('facilities')->nullable(); // ['projector', 'ac', 'computer', ...]
            $table->boolean('is_available')->default(true);
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('schedule_import_histories');
        Schema::dropIfExists('room_availabilities');
        Schema::dropIfExists('teacher_workloads');
        Schema::dropIfExists('schedule_conflicts');
        Schema::dropIfExists('schedule_templates');
    }
};
