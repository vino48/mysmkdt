<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambah kolom approval Kepala Sekolah untuk jadwal.
     * Workflow: draft → submitted (Waka) → approved (Kepsek) → published
     */
    public function up(): void
    {
        Schema::table('schedules', function (Blueprint $table) {
            // Approval Kepala Sekolah
            $table->foreignId('approved_by')->nullable()->after('published_by')
                  ->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable()->after('approved_by');
            $table->text('approval_notes')->nullable()->after('approved_at');
        });
    }

    public function down(): void
    {
        Schema::table('schedules', function (Blueprint $table) {
            $table->dropForeign(['approved_by']);
            $table->dropColumn(['approved_by', 'approved_at', 'approval_notes']);
        });
    }
};
