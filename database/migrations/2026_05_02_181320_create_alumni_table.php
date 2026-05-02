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
        Schema::create('alumni', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lengkap');
            $table->string('nis', 20)->nullable();
            $table->string('nisn', 20)->nullable();
            $table->year('tahun_lulus');
            $table->string('jurusan')->nullable();
            $table->string('no_hp', 20)->nullable();
            $table->string('email')->nullable();
            $table->enum('status_setelah_lulus', ['kuliah', 'bekerja', 'wirausaha', 'belum_diketahui'])->default('belum_diketahui');
            $table->string('institusi')->nullable();
            $table->string('jabatan')->nullable();
            $table->text('alamat')->nullable();
            $table->text('testimoni')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alumni');
    }
};
