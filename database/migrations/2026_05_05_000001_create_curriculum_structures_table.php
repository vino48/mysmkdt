<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Struktur Kurikulum - Master Data Acuan
     * 
     * Menyimpan alokasi JP per tahun berdasarkan struktur kurikulum resmi.
     * Menjadi acuan untuk perumusan mata pelajaran dan alokasi jam mengajar.
     */
    public function up(): void
    {
        Schema::create('curriculum_structures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('academic_year_id')->constrained()->cascadeOnDelete();
            
            // Identitas
            $table->string('nama_struktur'); // Contoh: "Struktur Kurikulum 2025/2026"
            $table->tinyInteger('tingkat'); // 10, 11, 12
            $table->foreignId('competency_skill_id')->nullable()->constrained()->nullOnDelete();
            // NULL = berlaku untuk semua konsentrasi
            
            // Alokasi Waktu
            $table->tinyInteger('minggu_efektif_per_tahun')->default(36);
            $table->tinyInteger('minggu_efektif_per_semester')->default(18);
            $table->tinyInteger('jp_per_hari')->default(8);
            $table->tinyInteger('durasi_jp_menit')->default(40); // 40 menit per JP
            $table->tinyInteger('hari_belajar_per_minggu')->default(6);
            
            // Alokasi Intrakurikuler
            $table->integer('total_jp_intrakurikuler_per_tahun')->default(0);
            $table->integer('total_jp_intrakurikuler_per_minggu')->default(0);
            
            // Alokasi P5 (Projek Penguatan Profil Pelajar Pancasila)
            $table->integer('total_jp_p5_per_tahun')->default(0);
            $table->integer('total_jp_p5_per_minggu')->default(0);
            $table->enum('p5_schedule_type', ['separate', 'integrated', 'block'])->default('separate');
            
            // Total
            $table->integer('total_jp_per_tahun')->default(0); // Intrakurikuler + P5
            $table->integer('total_jp_per_minggu')->default(0);
            
            // PKL (khusus kelas XII)
            $table->boolean('has_pkl')->default(false);
            $table->tinyInteger('pkl_semester')->nullable(); // 1 atau 2
            $table->tinyInteger('pkl_minggu')->nullable(); // 18 minggu
            $table->integer('pkl_jp_per_minggu')->nullable(); // 46 JP
            
            // Status
            $table->boolean('is_active')->default(true);
            $table->text('catatan')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            
            $table->unique(['academic_year_id', 'tingkat', 'competency_skill_id'], 'unique_curriculum_structure');
        });

        // Detail mata pelajaran dalam struktur kurikulum
        Schema::create('curriculum_structure_subjects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('curriculum_structure_id')->constrained()->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained()->cascadeOnDelete();
            
            // Kelompok & Kategori
            $table->char('kelompok', 1); // 'A' = Umum, 'B' = Kejuruan
            $table->string('kategori', 50); // agama, pancasila, dasar_program, konsentrasi, dll
            
            // Alokasi JP
            $table->tinyInteger('jp_per_minggu'); // JP per minggu untuk mapel ini
            $table->integer('jp_per_tahun'); // JP per tahun (jp_per_minggu × minggu_efektif)
            $table->integer('jp_per_semester'); // JP per semester
            
            // Aturan penjadwalan
            $table->tinyInteger('min_consecutive_slots')->default(1); // Min JP berturut
            $table->tinyInteger('max_consecutive_slots')->default(2); // Max JP berturut (umum=2, kejuruan=4)
            
            // Semester
            $table->enum('semester_berlaku', ['1', '2', 'both'])->default('both');
            
            // Urutan tampilan
            $table->tinyInteger('urutan')->default(0);
            
            // Status
            $table->boolean('is_muatan_lokal')->default(false);
            $table->boolean('is_pilihan')->default(false);
            $table->boolean('is_active')->default(true);
            $table->text('catatan')->nullable();
            $table->timestamps();
            
            $table->unique(['curriculum_structure_id', 'subject_id'], 'unique_cs_subject');
            $table->index(['kelompok', 'kategori']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('curriculum_structure_subjects');
        Schema::dropIfExists('curriculum_structures');
    }
};
