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
        Schema::create('partnerships', function (Blueprint $table) {
            $table->id();
            $table->string('nama_mitra');
            $table->enum('jenis', ['du_di', 'perguruan_tinggi', 'pemerintah', 'ngo', 'lainnya'])->default('du_di');
            $table->string('bidang_kerjasama');
            $table->string('nomor_mou')->nullable();
            $table->date('tanggal_mulai');
            $table->date('tanggal_berakhir')->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('pic_mitra')->nullable();
            $table->string('kontak_mitra')->nullable();
            $table->string('pic_sekolah')->nullable();
            $table->enum('status', ['aktif', 'expired', 'draft'])->default('aktif');
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('partnerships');
    }
};
