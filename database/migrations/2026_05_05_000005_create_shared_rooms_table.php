<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ruang yang dipakai bersama (sharing) antar konsentrasi.
     * Perlu dijadwalkan agar tidak bentrok.
     * 
     * Contoh: Ruang Praktik Umum, Aula/Hall, Perpustakaan
     */
    public function up(): void
    {
        Schema::create('shared_rooms', function (Blueprint $table) {
            $table->id();
            $table->string('nama_ruang');
            $table->string('kode_ruang', 20)->nullable()->unique();
            $table->string('tipe_ruang', 50)->nullable(); 
            // lab_komputer, bengkel, ruang_praktik, aula, perpustakaan, dll
            $table->integer('kapasitas')->nullable();
            $table->text('fasilitas')->nullable();
            $table->boolean('is_shared')->default(true); // Apakah dipakai bersama
            $table->boolean('is_active')->default(true);
            $table->text('catatan')->nullable();
            $table->timestamps();
        });

        // Tambah kolom shared_room_id di schedules
        Schema::table('schedules', function (Blueprint $table) {
            $table->foreignId('shared_room_id')->nullable()->after('ruang_kelas')
                  ->constrained('shared_rooms')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('schedules', function (Blueprint $table) {
            $table->dropForeign(['shared_room_id']);
            $table->dropColumn('shared_room_id');
        });
        Schema::dropIfExists('shared_rooms');
    }
};
