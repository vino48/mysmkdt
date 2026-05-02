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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('payment_type_id')->constrained('payment_types')->cascadeOnDelete();
            $table->string('bulan', 20); // 2026-01, 2026-02, dll
            $table->decimal('nominal', 15, 2);
            $table->decimal('jumlah_bayar', 15, 2)->default(0);
            $table->string('status', 20)->default('belum_bayar'); // belum_bayar/lunas/sebagian
            $table->date('tanggal_bayar')->nullable();
            $table->string('metode_bayar', 50)->nullable(); // tunai/transfer
            $table->string('bukti_bayar')->nullable();
            $table->text('keterangan')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['student_id', 'payment_type_id', 'bulan']);
            $table->index(['status', 'bulan']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
