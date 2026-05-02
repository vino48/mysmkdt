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
        Schema::create('teaching_journals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('attendance_teaching_id')->nullable()->constrained('attendance_teaching')->nullOnDelete();
            $table->foreignId('schedule_id')->constrained('schedules')->cascadeOnDelete();
            $table->foreignId('teacher_id')->constrained('users')->cascadeOnDelete();
            $table->date('tanggal');
            $table->text('materi_ajar');
            $table->text('kegiatan_pembelajaran')->nullable();
            $table->text('catatan')->nullable();
            $table->json('siswa_tidak_hadir')->nullable();
            $table->timestamps();
            
            $table->index(['teacher_id', 'tanggal']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('teaching_journals');
    }
};
