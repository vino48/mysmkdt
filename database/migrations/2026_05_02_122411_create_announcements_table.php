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
        Schema::create('announcements', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->text('konten');
            $table->string('kategori', 30)->default('umum'); // umum/akademik/keuangan/kegiatan
            $table->string('prioritas', 20)->default('normal'); // normal/penting/urgent
            $table->foreignId('author_id')->constrained('users')->cascadeOnDelete();
            $table->date('tanggal_publish');
            $table->date('tanggal_expired')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'tanggal_publish']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('announcements');
    }
};
