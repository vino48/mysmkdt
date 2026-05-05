<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Surat Kesanggupan Mengajar
     * 
     * Guru mengisi form online berisi:
     * - Hari yang bersedia mengajar (minimal 4 dari 6 hari)
     * - Jam/slot yang bersedia
     * 
     * Data ini menjadi constraint saat penyusunan jadwal.
     */
    public function up(): void
    {
        // Header surat kesanggupan (1 per guru per tahun ajaran)
        Schema::create('teacher_availabilities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('academic_year_id')->constrained()->cascadeOnDelete();
            
            // Status workflow
            $table->enum('status', ['draft', 'submitted', 'approved', 'rejected'])->default('draft');
            
            // Metadata
            $table->tinyInteger('total_days_available')->default(0); // Minimal 4
            $table->tinyInteger('total_slots_available')->default(0);
            $table->text('catatan_guru')->nullable(); // Catatan dari guru
            $table->text('catatan_admin')->nullable(); // Catatan dari Waka Kurikulum
            
            // Timestamps workflow
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            
            $table->timestamps();
            
            $table->unique(['teacher_id', 'academic_year_id']);
        });

        // Detail ketersediaan per hari per slot
        Schema::create('teacher_availability_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_availability_id')->constrained()->cascadeOnDelete();
            
            // Hari (1=Sabtu, 2=Minggu, 3=Senin, 4=Selasa, 5=Rabu, 6=Kamis)
            $table->tinyInteger('day_of_week');
            $table->boolean('is_available')->default(true); // Apakah hari ini bersedia
            
            // Slot yang bersedia (jika is_available = true)
            // NULL = semua slot bersedia
            $table->json('available_slots')->nullable(); 
            // Format: [1,2,3,4,5,6,7,8] atau [1,2,3,4] (hanya pagi)
            
            $table->text('alasan')->nullable(); // Alasan jika tidak bersedia
            $table->timestamps();
            
            $table->unique(['teacher_availability_id', 'day_of_week'], 'unique_availability_day');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('teacher_availability_details');
        Schema::dropIfExists('teacher_availabilities');
    }
};
