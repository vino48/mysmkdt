<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('teacher_workload_summaries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('academic_year_id')->constrained()->cascadeOnDelete();
            $table->foreignId('teacher_id')->constrained('users')->cascadeOnDelete();
            
            // Total Jam
            $table->tinyInteger('total_regular_hours')->default(0);
            $table->tinyInteger('total_p5_hours')->default(0);
            $table->tinyInteger('total_pkl_hours')->default(0);
            $table->tinyInteger('total_extra_hours')->default(0);
            $table->tinyInteger('grand_total_hours')->default(0);
            
            // Status Beban
            $table->enum('status', ['under_load', 'normal', 'over_load'])->default('normal');
            
            // Metadata
            $table->timestamp('last_calculated_at')->nullable();
            $table->timestamps();
            
            // Index
            $table->unique(['academic_year_id', 'teacher_id']);
            $table->index(['academic_year_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('teacher_workload_summaries');
    }
};
