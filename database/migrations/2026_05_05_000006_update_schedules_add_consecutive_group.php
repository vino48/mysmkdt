<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambah kolom untuk tracking JP berturut (consecutive slots).
     * Mapel kejuruan bisa 3-4 JP berturut, mapel umum maks 2 JP.
     */
    public function up(): void
    {
        Schema::table('schedules', function (Blueprint $table) {
            // Group ID untuk JP berturut (UUID atau string)
            $table->string('consecutive_group_id', 50)->nullable()->after('shared_room_id');
            // Semua schedule dengan group_id sama = 1 sesi berturut
            
            // Urutan dalam group (1, 2, 3, 4)
            $table->tinyInteger('consecutive_order')->nullable()->after('consecutive_group_id');
            
            $table->index('consecutive_group_id');
        });
    }

    public function down(): void
    {
        Schema::table('schedules', function (Blueprint $table) {
            $table->dropIndex(['consecutive_group_id']);
            $table->dropColumn(['consecutive_group_id', 'consecutive_order']);
        });
    }
};
