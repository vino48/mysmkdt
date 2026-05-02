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
        Schema::create('bk_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('counselor_id')->constrained('users')->cascadeOnDelete();
            $table->date('tanggal');
            $table->time('jam_mulai')->nullable();
            $table->time('jam_selesai')->nullable();
            $table->enum('jenis', ['individual', 'kelompok', 'klasikal', 'home_visit']);
            $table->enum('bidang', ['pribadi', 'sosial', 'belajar', 'karir']);
            $table->text('permasalahan');
            $table->text('penanganan')->nullable();
            $table->text('hasil')->nullable();
            $table->text('tindak_lanjut')->nullable();
            $table->enum('status', ['selesai', 'lanjut', 'rujuk'])->default('selesai');
            $table->boolean('is_confidential')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bk_sessions');
    }
};
