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
        Schema::create('classes', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kelas', 50)->unique();
            $table->integer('tingkat');
            $table->integer('nomor_kelas');
            $table->foreignId('competency_skill_id')->constrained('competency_skills')->cascadeOnDelete();
            $table->foreignId('wali_kelas_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('ruang_kelas', 50)->nullable();
            $table->integer('kapasitas')->default(36);
            $table->string('tahun_ajaran', 20);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->index(['tingkat', 'competency_skill_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('classes');
    }
};
