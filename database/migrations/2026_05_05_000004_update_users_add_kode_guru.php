<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Update tabel users untuk:
     * - Kode guru baru (format: 101, 102, 103, ...)
     * - Menggantikan kode_guru_legacy
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Kode guru baru (mulai dari 101)
            $table->string('kode_guru', 10)->nullable()->unique()->after('kode_guru_legacy');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('kode_guru');
        });
    }
};
