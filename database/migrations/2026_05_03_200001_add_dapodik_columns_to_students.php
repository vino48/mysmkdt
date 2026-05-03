<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            // ── A. Data Pribadi (Dapodik) ──
            $table->string('nik', 16)->nullable()->after('nisn');
            $table->string('no_kk', 16)->nullable()->after('nik');
            $table->string('no_akta_lahir', 40)->nullable()->after('no_kk');
            // alamat detail
            $table->string('rt', 5)->nullable()->after('alamat');
            $table->string('rw', 5)->nullable()->after('rt');
            $table->string('dusun')->nullable()->after('rw');
            $table->string('kelurahan')->nullable()->after('dusun');
            $table->string('kecamatan')->nullable()->after('kelurahan');
            $table->string('kabupaten')->nullable()->after('kecamatan');
            $table->string('provinsi')->nullable()->after('kabupaten');
            $table->string('kode_pos', 10)->nullable()->after('provinsi');
            // fisik
            $table->string('golongan_darah', 5)->nullable()->after('agama');
            $table->integer('tinggi_badan')->nullable()->after('golongan_darah');
            $table->integer('berat_badan')->nullable()->after('tinggi_badan');
            $table->integer('anak_ke')->nullable()->after('berat_badan');
            $table->integer('jumlah_saudara')->nullable()->after('anak_ke');
            // transportasi & kebutuhan khusus
            $table->string('moda_transportasi', 50)->nullable()->after('jumlah_saudara');
            $table->boolean('berkebutuhan_khusus')->default(false)->after('moda_transportasi');
            $table->string('jenis_kebutuhan_khusus')->nullable()->after('berkebutuhan_khusus');

            // ── B. Data Pendidikan & Registrasi ──
            $table->string('jenis_pendaftaran', 30)->nullable()->after('tahun_masuk'); // Siswa Baru, Pindahan, Kembali Bersekolah
            $table->date('tanggal_masuk_sekolah')->nullable()->after('jenis_pendaftaran');
            $table->string('sekolah_asal')->nullable()->after('tanggal_masuk_sekolah');
            $table->string('no_skhun', 30)->nullable()->after('sekolah_asal');
            $table->string('no_ijazah', 30)->nullable()->after('no_skhun');
            $table->string('no_peserta_ujian', 30)->nullable()->after('no_ijazah');
            $table->boolean('penerima_kip')->default(false)->after('no_peserta_ujian');
            $table->string('no_kip', 30)->nullable()->after('penerima_kip');
            $table->boolean('penerima_kps')->default(false)->after('no_kip');
            $table->string('no_kps', 30)->nullable()->after('penerima_kps');

            // ── C. Data Orang Tua / Wali (Dapodik) ──
            $table->string('nik_ayah', 16)->nullable()->after('nama_ayah');
            $table->string('tempat_lahir_ayah')->nullable()->after('nik_ayah');
            $table->date('tanggal_lahir_ayah')->nullable()->after('tempat_lahir_ayah');
            $table->string('pendidikan_ayah', 20)->nullable()->after('tanggal_lahir_ayah');
            $table->string('pekerjaan_ayah', 50)->nullable()->after('pendidikan_ayah');
            $table->string('penghasilan_ayah', 30)->nullable()->after('pekerjaan_ayah');
            $table->string('no_hp_ayah', 20)->nullable()->after('penghasilan_ayah');

            $table->string('nik_ibu', 16)->nullable()->after('nama_ibu');
            $table->string('tempat_lahir_ibu')->nullable()->after('nik_ibu');
            $table->date('tanggal_lahir_ibu')->nullable()->after('tempat_lahir_ibu');
            $table->string('pendidikan_ibu', 20)->nullable()->after('tanggal_lahir_ibu');
            $table->string('pekerjaan_ibu', 50)->nullable()->after('pendidikan_ibu');
            $table->string('penghasilan_ibu', 30)->nullable()->after('pekerjaan_ibu');
            $table->string('no_hp_ibu', 20)->nullable()->after('penghasilan_ibu');

            $table->string('nama_wali')->nullable()->after('no_hp_ibu');
            $table->string('nik_wali', 16)->nullable()->after('nama_wali');
            $table->string('pekerjaan_wali', 50)->nullable()->after('nik_wali');
            $table->string('penghasilan_wali', 30)->nullable()->after('pekerjaan_wali');
            $table->string('no_hp_wali', 20)->nullable()->after('penghasilan_wali');
            $table->text('alamat_ortu')->nullable()->after('no_hp_wali');

            // ── D. Identitas Pesantren (Santri) ──
            $table->boolean('is_santri')->default(false)->after('alamat_ortu');
            $table->string('nama_asrama')->nullable()->after('is_santri');
            $table->string('nomor_kamar', 20)->nullable()->after('nama_asrama');

            // ── E. Foto ──
            $table->string('foto')->nullable()->after('nomor_kamar');
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn([
                'nik', 'no_kk', 'no_akta_lahir',
                'rt', 'rw', 'dusun', 'kelurahan', 'kecamatan', 'kabupaten', 'provinsi', 'kode_pos',
                'golongan_darah', 'tinggi_badan', 'berat_badan', 'anak_ke', 'jumlah_saudara',
                'moda_transportasi', 'berkebutuhan_khusus', 'jenis_kebutuhan_khusus',
                'jenis_pendaftaran', 'tanggal_masuk_sekolah', 'sekolah_asal',
                'no_skhun', 'no_ijazah', 'no_peserta_ujian',
                'penerima_kip', 'no_kip', 'penerima_kps', 'no_kps',
                'nik_ayah', 'tempat_lahir_ayah', 'tanggal_lahir_ayah', 'pendidikan_ayah', 'pekerjaan_ayah', 'penghasilan_ayah', 'no_hp_ayah',
                'nik_ibu', 'tempat_lahir_ibu', 'tanggal_lahir_ibu', 'pendidikan_ibu', 'pekerjaan_ibu', 'penghasilan_ibu', 'no_hp_ibu',
                'nama_wali', 'nik_wali', 'pekerjaan_wali', 'penghasilan_wali', 'no_hp_wali', 'alamat_ortu',
                'is_santri', 'nama_asrama', 'nomor_kamar', 'foto',
            ]);
        });
    }
};
