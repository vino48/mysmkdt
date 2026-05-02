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
        Schema::create('attendance_teaching', function (Blueprint $table) {
            $table->id();
            $table->foreignId('schedule_id')->constrained('schedules')->cascadeOnDelete();
            $table->foreignId('teacher_id')->constrained('users')->cascadeOnDelete();
            $table->date('tanggal');
            $table->time('jam_mulai_actual')->nullable();
            $table->time('jam_selesai_actual')->nullable();
            $table->string('status', 20);
            $table->string('keterangan')->nullable();
            $table->integer('jumlah_siswa_hadir')->default(0);
            $table->timestamps();
            
            $table->unique(['schedule_id', 'tanggal']);
            $table->index(['teacher_id', 'tanggal']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendance_teaching');
    }
};
