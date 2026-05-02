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
        Schema::create('bk_referrals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('counselor_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('session_id')->nullable()->constrained('bk_sessions')->nullOnDelete();
            $table->date('tanggal_rujuk');
            $table->enum('tujuan_rujukan', ['psikolog', 'psikiater', 'dokter', 'lembaga_sosial', 'pihak_berwajib', 'lainnya']);
            $table->string('nama_tujuan');
            $table->string('kontak_tujuan')->nullable();
            $table->text('alasan_rujukan');
            $table->text('catatan')->nullable();
            $table->enum('status', ['dirujuk', 'diterima', 'selesai', 'batal'])->default('dirujuk');
            $table->date('tanggal_feedback')->nullable();
            $table->text('hasil_rujukan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bk_referrals');
    }
};
