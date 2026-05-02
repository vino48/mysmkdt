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
        Schema::create('assets', function (Blueprint $table) {
            $table->id();
            $table->string('kode_aset', 30)->unique();
            $table->string('nama_aset');
            $table->foreignId('category_id')->constrained('asset_categories')->cascadeOnDelete();
            $table->string('merk')->nullable();
            $table->string('tipe')->nullable();
            $table->year('tahun_perolehan')->nullable();
            $table->string('sumber_dana')->nullable(); // APBN, BOS, Komite, Hibah
            $table->decimal('harga_perolehan', 15, 2)->default(0);
            $table->integer('jumlah')->default(1);
            $table->string('satuan', 20)->default('unit');
            $table->string('lokasi')->nullable(); // Lab TKJ, Ruang Guru, dll
            $table->enum('kondisi', ['baik', 'rusak_ringan', 'rusak_berat', 'hilang'])->default('baik');
            $table->enum('status', ['tersedia', 'dipinjam', 'maintenance', 'dihapuskan'])->default('tersedia');
            $table->text('keterangan')->nullable();
            $table->string('foto')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assets');
    }
};
