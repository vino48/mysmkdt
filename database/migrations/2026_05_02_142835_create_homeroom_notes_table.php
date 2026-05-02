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
        Schema::create('homeroom_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('academic_year_id')->constrained('academic_years')->cascadeOnDelete();
            $table->foreignId('teacher_id')->constrained('users')->cascadeOnDelete();
            $table->string('tipe', 20)->default('wali_kelas'); // wali_kelas / guru_pengampu
            $table->text('catatan_akademik')->nullable();
            $table->text('catatan_sikap')->nullable();
            $table->text('catatan_kehadiran')->nullable();
            $table->text('rekomendasi')->nullable();
            $table->timestamps();

            $table->unique(['student_id', 'academic_year_id', 'teacher_id']);
            $table->index(['student_id', 'academic_year_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('homeroom_notes');
    }
};
