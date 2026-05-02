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
        Schema::create('counseling_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('counselor_id')->constrained('users')->cascadeOnDelete();
            $table->date('tanggal');
            $table->string('jenis_bimbingan', 50);
            $table->text('permasalahan');
            $table->text('solusi')->nullable();
            $table->text('tindak_lanjut')->nullable();
            $table->string('status', 20)->default('open');
            $table->boolean('is_confidential')->default(false);
            $table->timestamps();
            
            $table->index(['student_id', 'tanggal']);
            $table->index(['counselor_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('counseling_records');
    }
};
