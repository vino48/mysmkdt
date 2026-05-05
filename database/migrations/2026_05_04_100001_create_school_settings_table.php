<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('school_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('academic_year_id')->constrained()->cascadeOnDelete();
            
            // Pengaturan Hari & Jam
            $table->tinyInteger('academic_days')->default(6)->comment('5 atau 6 hari');
            $table->tinyInteger('time_slots_per_day')->default(8)->comment('Jumlah jam pelajaran per hari');
            $table->tinyInteger('lesson_duration')->default(45)->comment('Durasi per jam (menit)');
            $table->json('break_times')->nullable()->comment('Waktu istirahat: [{after_slot: 2, duration: 15}]');
            $table->json('special_day_rules')->nullable()->comment('Aturan khusus: {friday: {slots: 6, duration: 40}}');
            
            // Pengaturan Beban Mengajar
            $table->tinyInteger('min_teacher_hours')->default(18)->comment('Minimal jam mengajar guru');
            $table->tinyInteger('max_teacher_hours')->default(30)->comment('Maksimal jam mengajar guru');
            
            // Pengaturan P5
            $table->boolean('p5_enabled')->default(true);
            $table->enum('p5_allocation_type', ['separate_schedule', 'integrated', 'block_schedule'])
                ->default('integrated')
                ->comment('separate: jadwal terpisah, integrated: masuk jadwal reguler, block: 1 minggu penuh');
            $table->tinyInteger('p5_projects_per_semester')->default(3);
            $table->tinyInteger('p5_hours_per_week')->default(4)->nullable();
            
            // Pengaturan PKL
            $table->tinyInteger('pkl_duration_months')->default(6);
            $table->enum('pkl_schedule_type', ['full_time', 'part_time'])
                ->default('full_time')
                ->comment('full_time: tidak ada jadwal reguler, part_time: ada jadwal reguler');
            
            // Metadata
            $table->boolean('is_active')->default(true);
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            
            // Index
            $table->unique(['academic_year_id', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('school_settings');
    }
};
