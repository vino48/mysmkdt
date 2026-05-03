<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('attendance_structural', function (Blueprint $table) {
            $table->foreignId('geofence_zone_id_masuk')->nullable()->after('foto_keluar')
                  ->constrained('geofence_zones')->nullOnDelete();
            $table->foreignId('geofence_zone_id_keluar')->nullable()->after('geofence_zone_id_masuk')
                  ->constrained('geofence_zones')->nullOnDelete();
            $table->boolean('is_inside_zone_masuk')->default(false)->after('geofence_zone_id_keluar');
            $table->boolean('is_inside_zone_keluar')->default(false)->after('is_inside_zone_masuk');
            $table->string('device_info')->nullable()->after('is_inside_zone_keluar');
        });
    }

    public function down(): void
    {
        Schema::table('attendance_structural', function (Blueprint $table) {
            $table->dropForeign(['geofence_zone_id_masuk']);
            $table->dropForeign(['geofence_zone_id_keluar']);
            $table->dropColumn([
                'geofence_zone_id_masuk', 'geofence_zone_id_keluar',
                'is_inside_zone_masuk', 'is_inside_zone_keluar', 'device_info',
            ]);
        });
    }
};
