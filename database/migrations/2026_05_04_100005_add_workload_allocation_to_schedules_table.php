<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('schedules', function (Blueprint $table) {
            // Tambah kolom untuk integrasi dengan workload allocation
            $table->foreignId('workload_allocation_id')
                ->nullable()
                ->after('teacher_id')
                ->constrained('teacher_workload_allocations')
                ->nullOnDelete();
            
            $table->foreignId('time_slot_id')
                ->nullable()
                ->after('jam_selesai')
                ->constrained('time_slots')
                ->nullOnDelete();
            
            $table->enum('schedule_type', ['regular', 'p5', 'pkl_supervision', 'block', 'extracurricular'])
                ->default('regular')
                ->after('time_slot_id');
            
            $table->enum('status', ['draft', 'published', 'archived'])
                ->default('draft')
                ->after('schedule_type');
            
            $table->date('effective_date')->nullable()->after('status');
            $table->date('end_date')->nullable()->after('effective_date');
            
            $table->foreignId('published_by')->nullable()->after('end_date')->constrained('users')->nullOnDelete();
            $table->timestamp('published_at')->nullable()->after('published_by');
            
            // Index
            $table->index(['workload_allocation_id', 'status']);
            $table->index(['time_slot_id', 'status']);
            $table->index(['academic_year_id', 'status', 'effective_date']);
        });
    }

    public function down(): void
    {
        Schema::table('schedules', function (Blueprint $table) {
            $table->dropForeign(['workload_allocation_id']);
            $table->dropForeign(['time_slot_id']);
            $table->dropForeign(['published_by']);
            
            $table->dropIndex(['workload_allocation_id', 'status']);
            $table->dropIndex(['time_slot_id', 'status']);
            $table->dropIndex(['academic_year_id', 'status', 'effective_date']);
            
            $table->dropColumn([
                'workload_allocation_id',
                'time_slot_id',
                'schedule_type',
                'status',
                'effective_date',
                'end_date',
                'published_by',
                'published_at',
            ]);
        });
    }
};
