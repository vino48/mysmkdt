<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Update tabel subjects untuk mendukung:
     * - Kelompok mata pelajaran (A=Umum, B=Kejuruan)
     * - Aturan JP berturut (consecutive slots)
     * - Flag muatan lokal dan pilihan
     * - Tingkat kelas yang berlaku
     */
    public function up(): void
    {
        Schema::table('subjects', function (Blueprint $table) {
            // Kelompok Mata Pelajaran
            $table->char('kelompok', 1)->nullable()->after('kategori'); 
            // 'A' = Umum, 'B' = Kejuruan, 'C' = Muatan Lokal
            
            // Sub-kategori detail
            $table->string('sub_kategori', 50)->nullable()->after('kelompok');
            // Kelompok A: agama, pancasila, bahasa_indonesia, matematika, bahasa_inggris, informatika, seni, pjok, ipas
            // Kelompok B: dasar_program, konsentrasi, projek_kreatif, pkl, pilihan
            // Kelompok C: muatan_lokal
            
            // Aturan penjadwalan
            $table->tinyInteger('min_consecutive_slots')->default(1)->after('jam_per_minggu');
            $table->tinyInteger('max_consecutive_slots')->default(2)->after('min_consecutive_slots');
            // Umum: max 2, Kejuruan: max 4
            
            // Tingkat kelas
            $table->json('tingkat_berlaku')->nullable()->after('max_consecutive_slots');
            // Format: [10, 11, 12] atau [10] atau [11, 12]
            
            // Flag khusus
            $table->boolean('is_muatan_lokal')->default(false)->after('is_active');
            $table->boolean('is_pilihan')->default(false)->after('is_muatan_lokal');
            
            // Index
            $table->index('kelompok');
            $table->index(['kelompok', 'sub_kategori']);
        });
    }

    public function down(): void
    {
        Schema::table('subjects', function (Blueprint $table) {
            $table->dropIndex(['kelompok']);
            $table->dropIndex(['kelompok', 'sub_kategori']);
            $table->dropColumn([
                'kelompok', 'sub_kategori', 
                'min_consecutive_slots', 'max_consecutive_slots',
                'tingkat_berlaku', 'is_muatan_lokal', 'is_pilihan'
            ]);
        });
    }
};
