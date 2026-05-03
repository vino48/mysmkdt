<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payroll_records', function (Blueprint $table) {
            $table->integer('beban_jam_mengajar')->default(0)->after('gaji_pokok');
            $table->decimal('tarif_per_jam', 12, 2)->default(0)->after('beban_jam_mengajar');
            $table->decimal('total_honor_mengajar', 15, 2)->default(0)->after('tarif_per_jam');
            $table->integer('hari_hadir')->default(0)->after('total_honor_mengajar');
            $table->integer('hari_kerja')->default(0)->after('hari_hadir');
        });
    }

    public function down(): void
    {
        Schema::table('payroll_records', function (Blueprint $table) {
            $table->dropColumn([
                'beban_jam_mengajar', 'tarif_per_jam', 'total_honor_mengajar',
                'hari_hadir', 'hari_kerja',
            ]);
        });
    }
};
