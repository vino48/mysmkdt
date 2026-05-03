<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ── RKAS (Rencana Kegiatan dan Anggaran Sekolah) ──
        Schema::create('rkas', function (Blueprint $table) {
            $table->id();
            $table->string('kode_rkas', 30)->unique();
            $table->string('nama_kegiatan');
            $table->string('program')->nullable(); // Program 8 SNP
            $table->string('komponen')->nullable(); // Komponen kegiatan
            $table->string('sub_komponen')->nullable();
            $table->string('sumber_dana'); // BOS, BOP, Komite, Yayasan, dll
            $table->string('tahun_anggaran', 9); // 2025/2026
            $table->enum('semester', ['1', '2', 'tahunan'])->default('tahunan');
            $table->decimal('anggaran', 15, 2)->default(0);
            $table->decimal('realisasi', 15, 2)->default(0);
            $table->decimal('sisa', 15, 2)->default(0);
            $table->enum('status', ['draft', 'disetujui', 'berjalan', 'selesai'])->default('draft');
            $table->text('keterangan')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
        });

        // ── Kas Umum (Buku Kas Umum / BKU) ──
        Schema::create('kas_umum', function (Blueprint $table) {
            $table->id();
            $table->string('kode_transaksi', 30)->unique();
            $table->date('tanggal');
            $table->enum('jenis', ['masuk', 'keluar']);
            $table->string('uraian');
            $table->string('kategori')->nullable(); // belanja_modal, belanja_barang, honor, dll
            $table->string('sumber_dana')->nullable(); // BOS, BOP, Komite
            $table->foreignId('rkas_id')->nullable()->constrained('rkas')->nullOnDelete();
            $table->decimal('jumlah', 15, 2);
            $table->decimal('saldo', 15, 2)->default(0);
            $table->string('bukti_transaksi')->nullable(); // file path
            $table->string('no_bukti')->nullable(); // nomor kwitansi/nota
            $table->text('keterangan')->nullable();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('status', ['draft', 'verified', 'posted'])->default('draft');
            $table->timestamps();
        });

        // ── Saldo Rekening ──
        Schema::create('saldo_rekening', function (Blueprint $table) {
            $table->id();
            $table->string('nama_rekening');
            $table->string('sumber_dana'); // BOS, BOP, Komite, Yayasan
            $table->string('no_rekening')->nullable();
            $table->string('bank')->nullable();
            $table->decimal('saldo_awal', 15, 2)->default(0);
            $table->decimal('saldo_akhir', 15, 2)->default(0);
            $table->string('tahun_anggaran', 9);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kas_umum');
        Schema::dropIfExists('saldo_rekening');
        Schema::dropIfExists('rkas');
    }
};
