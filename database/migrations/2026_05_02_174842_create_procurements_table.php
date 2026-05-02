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
        Schema::create('procurements', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_pengajuan', 30)->unique();
            $table->string('nama_barang');
            $table->integer('jumlah')->default(1);
            $table->string('satuan', 20)->default('unit');
            $table->decimal('estimasi_harga', 15, 2)->default(0);
            $table->decimal('harga_aktual', 15, 2)->nullable();
            $table->string('sumber_dana')->nullable();
            $table->enum('prioritas', ['rendah', 'sedang', 'tinggi', 'urgent'])->default('sedang');
            $table->enum('status', ['diajukan', 'disetujui', 'ditolak', 'proses_beli', 'selesai'])->default('diajukan');
            $table->text('alasan');
            $table->text('catatan_approval')->nullable();
            $table->foreignId('requested_by')->constrained('users')->cascadeOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->date('tanggal_pengajuan');
            $table->date('tanggal_approval')->nullable();
            $table->date('tanggal_selesai')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('procurements');
    }
};
