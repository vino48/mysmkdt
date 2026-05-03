<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // ── Data GTK Dapodik ──
            $table->string('nuptk', 20)->nullable()->after('nik');
            $table->string('nrg', 30)->nullable()->after('nuptk');
            $table->string('no_karpeg', 30)->nullable()->after('nrg');

            // ── Pendidikan ──
            $table->string('pendidikan_terakhir', 10)->nullable()->after('agama'); // SD,SMP,SMA,D1,D2,D3,D4,S1,S2,S3
            $table->string('jurusan_pendidikan')->nullable()->after('pendidikan_terakhir');
            $table->string('universitas')->nullable()->after('jurusan_pendidikan');
            $table->year('tahun_lulus')->nullable()->after('universitas');

            // ── Kepegawaian Detail ──
            $table->string('jenis_ptk', 50)->nullable()->after('jabatan'); // Guru Kelas, Guru Mapel, Guru BK, Tendik, Kepala Sekolah
            $table->string('status_pegawai', 30)->nullable()->after('jenis_ptk'); // PNS, PPPK, GTY, GTT, Honor
            $table->string('pangkat_golongan', 20)->nullable()->after('status_pegawai'); // III/a, III/b, IV/a, dll
            $table->string('tmt_pangkat', 20)->nullable()->after('pangkat_golongan');
            $table->string('sumber_gaji', 50)->nullable()->after('tmt_pangkat'); // APBN, APBD, Yayasan, BOS
            $table->string('sk_pengangkatan')->nullable()->after('sumber_gaji');
            $table->date('tmt_pengangkatan')->nullable()->after('sk_pengangkatan');
            $table->string('lembaga_pengangkat', 50)->nullable()->after('tmt_pengangkatan'); // Kemenag, Kemendikbud, Yayasan

            // ── Sertifikasi ──
            $table->boolean('is_sertifikasi')->default(false)->after('lembaga_pengangkat');
            $table->string('no_sertifikasi', 50)->nullable()->after('is_sertifikasi');
            $table->year('tahun_sertifikasi')->nullable()->after('no_sertifikasi');
            $table->string('bidang_studi_sertifikasi')->nullable()->after('tahun_sertifikasi');

            // ── Data Tambahan ──
            $table->string('golongan_darah', 5)->nullable()->after('bidang_studi_sertifikasi');
            $table->string('status_perkawinan', 20)->nullable()->after('golongan_darah'); // Kawin, Belum Kawin, Cerai Hidup, Cerai Mati
            $table->string('nama_pasangan')->nullable()->after('status_perkawinan');
            $table->string('pekerjaan_pasangan')->nullable()->after('nama_pasangan');
            $table->integer('jumlah_tanggungan')->default(0)->after('pekerjaan_pasangan');
            $table->string('no_rekening', 30)->nullable()->after('jumlah_tanggungan');
            $table->string('nama_bank', 50)->nullable()->after('no_rekening');
            $table->string('npwp', 30)->nullable()->after('nama_bank');
            $table->string('no_bpjs_kesehatan', 30)->nullable()->after('npwp');
            $table->string('no_bpjs_ketenagakerjaan', 30)->nullable()->after('no_bpjs_kesehatan');

            // ── Foto ──
            $table->string('foto')->nullable()->after('no_bpjs_ketenagakerjaan');

            // ── Beban Mengajar ──
            $table->integer('beban_jam_mengajar')->default(0)->after('foto');
            $table->decimal('tarif_per_jam', 12, 2)->default(0)->after('beban_jam_mengajar');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'nuptk', 'nrg', 'no_karpeg',
                'pendidikan_terakhir', 'jurusan_pendidikan', 'universitas', 'tahun_lulus',
                'jenis_ptk', 'status_pegawai', 'pangkat_golongan', 'tmt_pangkat',
                'sumber_gaji', 'sk_pengangkatan', 'tmt_pengangkatan', 'lembaga_pengangkat',
                'is_sertifikasi', 'no_sertifikasi', 'tahun_sertifikasi', 'bidang_studi_sertifikasi',
                'golongan_darah', 'status_perkawinan', 'nama_pasangan', 'pekerjaan_pasangan',
                'jumlah_tanggungan', 'no_rekening', 'nama_bank', 'npwp',
                'no_bpjs_kesehatan', 'no_bpjs_ketenagakerjaan',
                'foto', 'beban_jam_mengajar', 'tarif_per_jam',
            ]);
        });
    }
};
