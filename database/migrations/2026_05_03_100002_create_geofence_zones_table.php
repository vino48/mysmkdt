<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('geofence_zones', function (Blueprint $table) {
            $table->id();
            $table->string('nama_zona');
            $table->text('deskripsi')->nullable();
            // Polygon coordinates stored as JSON array of [lat, lng] pairs
            // e.g. [[-7.123, 112.456], [-7.124, 112.457], ...]
            $table->json('polygon_coordinates');
            $table->string('warna', 10)->default('#033E8C'); // for map display
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('geofence_zones');
    }
};
