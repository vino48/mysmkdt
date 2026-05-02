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
        Schema::create('asset_maintenances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_id')->constrained('assets')->cascadeOnDelete();
            $table->date('tanggal_lapor');
            $table->date('tanggal_selesai')->nullable();
            $table->enum('jenis', ['perbaikan', 'perawatan', 'penggantian']);
            $table->text('deskripsi_kerusakan');
            $table->text('tindakan')->nullable();
            $table->decimal('biaya', 15, 2)->default(0);
            $table->string('vendor')->nullable();
            $table->enum('status', ['pending', 'proses', 'selesai', 'batal'])->default('pending');
            $table->foreignId('reported_by')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asset_maintenances');
    }
};
