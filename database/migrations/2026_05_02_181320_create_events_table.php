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
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->text('deskripsi')->nullable();
            $table->enum('kategori', ['akademik', 'kesiswaan', 'keagamaan', 'olahraga', 'seni', 'lainnya'])->default('lainnya');
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai')->nullable();
            $table->string('lokasi')->nullable();
            $table->string('penyelenggara')->nullable();
            $table->integer('peserta_target')->nullable();
            $table->decimal('anggaran', 15, 2)->default(0);
            $table->enum('status', ['draft', 'disetujui', 'berlangsung', 'selesai', 'batal'])->default('draft');
            $table->text('dokumentasi')->nullable();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
