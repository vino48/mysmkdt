<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add signature & QR fields to users table (for teachers)
        if (!Schema::hasColumn('users', 'signature')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('signature')->nullable()->after('remember_token');
            });
        }
        
        if (!Schema::hasColumn('users', 'signature_qr')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('signature_qr')->nullable()->after('signature');
            });
        }

        // Create student_bills table for tagihan SPP
        if (!Schema::hasTable('student_bills')) {
            Schema::create('student_bills', function (Blueprint $table) {
                $table->id();
                $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
                $table->foreignId('academic_year_id')->constrained('academic_years')->cascadeOnDelete();
                $table->string('bulan', 20);
                $table->integer('tahun');
                $table->decimal('nominal', 12, 2);
                $table->enum('status', ['belum_bayar', 'lunas', 'terlambat'])->default('belum_bayar');
                $table->date('tanggal_jatuh_tempo');
                $table->date('tanggal_bayar')->nullable();
                $table->string('metode_pembayaran')->nullable();
                $table->string('bukti_pembayaran')->nullable();
                $table->text('keterangan')->nullable();
                $table->foreignId('verified_by')->nullable()->constrained('users');
                $table->timestamp('verified_at')->nullable();
                $table->timestamps();
            });
        }

        // Create parent_communications table
        if (!Schema::hasTable('parent_communications')) {
            Schema::create('parent_communications', function (Blueprint $table) {
                $table->id();
                $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
                $table->foreignId('teacher_id')->constrained('users')->cascadeOnDelete();
                $table->enum('jenis', ['pengumuman', 'undangan', 'laporan', 'konsultasi', 'lainnya']);
                $table->string('judul');
                $table->text('pesan');
                $table->string('lampiran')->nullable();
                $table->boolean('is_read')->default(false);
                $table->timestamp('read_at')->nullable();
                $table->text('balasan')->nullable();
                $table->timestamp('replied_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('parent_communications');
        Schema::dropIfExists('student_bills');
        
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['signature', 'signature_qr']);
        });
    }
};
