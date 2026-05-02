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
        Schema::create('student_violations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('reported_by')->constrained('users')->cascadeOnDelete();
            $table->date('tanggal');
            $table->string('kategori', 30); // ringan/sedang/berat
            $table->text('pelanggaran');
            $table->integer('poin')->default(0);
            $table->text('sanksi')->nullable();
            $table->text('tindak_lanjut')->nullable();
            $table->string('status', 20)->default('open'); // open/resolved
            $table->timestamps();

            $table->index(['student_id', 'tanggal']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_violations');
    }
};
