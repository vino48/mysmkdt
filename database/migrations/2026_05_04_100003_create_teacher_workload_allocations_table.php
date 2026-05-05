<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('teacher_workload_allocations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('academic_year_id')->constrained()->cascadeOnDelete();
            $table->foreignId('teacher_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained()->cascadeOnDelete();
            $table->foreignId('class_room_id')->constrained('classes')->cascadeOnDelete();
            
            // Alokasi
            $table->tinyInteger('allocated_hours')->comment('Jumlah jam per minggu');
            $table->enum('allocation_type', ['regular', 'p5', 'pkl_supervision', 'extracurricular'])
                ->default('regular');
            
            // Workflow
            $table->enum('status', ['draft', 'submitted', 'approved', 'active', 'rejected'])
                ->default('draft');
            $table->text('notes')->nullable();
            $table->text('rejection_reason')->nullable();
            
            // Approval
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('approved_at')->nullable();
            
            $table->timestamps();
            $table->softDeletes();
            
            // Index
            $table->index(['academic_year_id', 'teacher_id', 'status']);
            $table->index(['academic_year_id', 'class_room_id']);
            $table->index(['academic_year_id', 'subject_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('teacher_workload_allocations');
    }
};
