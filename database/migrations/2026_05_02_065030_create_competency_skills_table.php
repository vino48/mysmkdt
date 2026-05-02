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
        Schema::create('competency_skills', function (Blueprint $table) {
            $table->id();
            $table->string('kode_kompetensi', 20)->unique();
            $table->string('nama_kompetensi');
            $table->string('bidang_keahlian')->nullable();
            $table->foreignId('kaprodi_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('deskripsi')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('competency_skills');
    }
};
