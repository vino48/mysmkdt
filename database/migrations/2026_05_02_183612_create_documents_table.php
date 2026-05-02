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
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('file_path');
            $table->string('file_name');
            $table->string('mime_type')->nullable();
            $table->unsignedBigInteger('file_size')->default(0);
            $table->foreignId('folder_id')->nullable()->constrained('document_folders')->nullOnDelete();
            $table->enum('kategori', ['dokumen_siswa', 'dokumen_bk', 'administrasi', 'kebijakan', 'lainnya'])->default('lainnya');
            $table->string('tags')->nullable();
            $table->text('deskripsi')->nullable();
            $table->enum('visibility', ['public', 'private', 'restricted'])->default('public');
            $table->foreignId('uploaded_by')->constrained('users')->cascadeOnDelete();
            $table->foreignId('student_id')->nullable()->constrained('students')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
