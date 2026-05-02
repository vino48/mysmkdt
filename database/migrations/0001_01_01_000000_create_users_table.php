<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            
            // Identitas dari API Kepegawaian
            $table->string('id_kepegawaian', 50)->unique();
            $table->integer('kode_guru_legacy')->nullable()->index();
            
            // Data Personal
            $table->string('nama_lengkap');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('nip', 30)->nullable()->unique();
            $table->string('nik', 20)->nullable();
            $table->string('jenis_kelamin', 1)->nullable();
            $table->string('tempat_lahir')->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->string('agama', 20)->nullable();
            $table->text('alamat')->nullable();
            $table->string('no_hp', 20)->nullable();
            
            // Kepegawaian
            $table->string('status_kepegawaian', 50)->nullable();
            $table->string('jabatan', 100)->nullable();
            $table->json('role_labels')->nullable();
            $table->date('tanggal_masuk')->nullable();
            
            // Sync dari API
            $table->timestamp('last_synced_at')->nullable();
            $table->string('sync_status', 20)->default('synced');
            
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();
            
            $table->index(['status_kepegawaian', 'jabatan']);
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');
    }
};
