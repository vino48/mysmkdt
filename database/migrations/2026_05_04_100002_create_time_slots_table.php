<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('time_slots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('academic_year_id')->constrained()->cascadeOnDelete();
            
            // Waktu
            $table->tinyInteger('day_of_week')->comment('1=Senin, 2=Selasa, ..., 6=Sabtu');
            $table->tinyInteger('slot_number')->comment('Jam ke-1, ke-2, dst');
            $table->time('start_time');
            $table->time('end_time');
            
            // Tipe
            $table->boolean('is_break')->default(false);
            $table->tinyInteger('break_duration')->default(0)->comment('Durasi istirahat (menit)');
            
            // Status
            $table->boolean('is_active')->default(true);
            $table->string('label')->nullable()->comment('Label khusus: Istirahat, Sholat Jumat, dll');
            $table->text('notes')->nullable();
            
            $table->timestamps();
            
            // Index
            $table->index(['academic_year_id', 'day_of_week', 'slot_number']);
            $table->unique(['academic_year_id', 'day_of_week', 'slot_number', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('time_slots');
    }
};
