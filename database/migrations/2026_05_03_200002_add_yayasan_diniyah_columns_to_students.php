<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            // ── Identitas Yayasan (dari API) ──
            $table->string('id_kelas_formal', 50)->nullable()->after('nomor_kamar');
            $table->string('id_kelas_pondok', 50)->nullable()->after('id_kelas_formal');

            // ── Diniyah (Pendidikan Agama Pesantren) ──
            $table->string('tingkat_diniyah', 20)->nullable()->after('id_kelas_pondok'); // ULA, WUSTHO, ULYA
            $table->string('id_kelas_diniyah', 50)->nullable()->after('tingkat_diniyah');
            $table->string('kelas_diniyah', 30)->nullable()->after('id_kelas_diniyah'); // "4 I", "2 A", etc
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn(['id_kelas_formal', 'id_kelas_pondok', 'tingkat_diniyah', 'id_kelas_diniyah', 'kelas_diniyah']);
        });
    }
};
