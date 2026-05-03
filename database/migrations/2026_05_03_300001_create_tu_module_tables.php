<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ── 1. Template Surat ──
        Schema::create('letter_templates', function (Blueprint $table) {
            $table->id();
            $table->string('kode_template', 30)->unique();
            $table->string('nama_template');
            $table->enum('kategori', [
                'keterangan_aktif', 'keterangan_pindah', 'keterangan_lulus',
                'keterangan_berkelakuan_baik', 'keterangan_tidak_mampu',
                'rekomendasi', 'tugas', 'peringatan', 'keputusan',
                'undangan', 'pemberitahuan', 'custom'
            ]);
            $table->enum('target', ['siswa', 'guru', 'umum'])->default('siswa');
            $table->text('body_template'); // HTML with placeholders {nama}, {nis}, {kelas}, etc
            $table->string('kop_surat')->nullable(); // path to header image
            $table->json('placeholders')->nullable(); // available placeholders list
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });

        // ── 2. Surat Keluar ──
        Schema::create('outgoing_letters', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_surat')->unique();
            $table->string('kode_klasifikasi', 20)->nullable(); // 421 = Kesiswaan, 800 = Kepegawaian, etc
            $table->foreignId('template_id')->nullable()->constrained('letter_templates')->nullOnDelete();
            $table->string('perihal');
            $table->text('isi_surat'); // rendered HTML
            $table->date('tanggal_surat');
            $table->string('tujuan'); // kepada siapa
            $table->string('lampiran')->nullable();
            $table->enum('sifat', ['biasa', 'segera', 'rahasia'])->default('biasa');
            $table->enum('status', ['draft', 'menunggu_ttd', 'ditandatangani', 'terkirim', 'diarsipkan'])->default('draft');
            // Penandatangan
            $table->foreignId('penandatangan_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('jabatan_penandatangan')->nullable();
            $table->string('file_ttd')->nullable(); // signature image
            $table->string('qr_code')->nullable(); // verification QR
            // Relasi opsional
            $table->foreignId('student_id')->nullable()->constrained('students')->nullOnDelete();
            $table->foreignId('user_id_terkait')->nullable()->constrained('users')->nullOnDelete();
            // Meta
            $table->string('file_pdf')->nullable(); // generated PDF path
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->timestamp('printed_at')->nullable();
            $table->integer('print_count')->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['tanggal_surat', 'status']);
            $table->index('kode_klasifikasi');
        });

        // ── 3. Surat Masuk ──
        Schema::create('incoming_letters', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_surat_masuk');
            $table->string('asal_surat');
            $table->date('tanggal_surat');
            $table->date('tanggal_diterima');
            $table->string('perihal');
            $table->enum('sifat', ['biasa', 'segera', 'rahasia'])->default('biasa');
            $table->string('lampiran')->nullable();
            $table->string('file_scan')->nullable(); // scanned PDF
            $table->string('nomor_agenda')->nullable(); // auto-generate
            $table->enum('status', ['diterima', 'didisposisi', 'diproses', 'selesai', 'diarsipkan'])->default('diterima');
            $table->foreignId('diterima_oleh')->constrained('users')->cascadeOnDelete();
            $table->text('catatan')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['tanggal_diterima', 'status']);
        });

        // ── 4. Disposisi Surat ──
        Schema::create('letter_dispositions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('incoming_letter_id')->constrained('incoming_letters')->cascadeOnDelete();
            $table->foreignId('dari_user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('kepada_user_id')->constrained('users')->cascadeOnDelete();
            $table->text('instruksi');
            $table->enum('prioritas', ['biasa', 'penting', 'segera'])->default('biasa');
            $table->enum('status', ['belum_dibaca', 'dibaca', 'diproses', 'selesai'])->default('belum_dibaca');
            $table->text('catatan_tindak_lanjut')->nullable();
            $table->timestamp('dibaca_at')->nullable();
            $table->timestamp('selesai_at')->nullable();
            $table->timestamps();

            $table->index(['kepada_user_id', 'status']);
        });

        // ── 5. Buku Agenda ──
        Schema::create('letter_agenda', function (Blueprint $table) {
            $table->id();
            $table->enum('jenis', ['masuk', 'keluar']);
            $table->string('nomor_agenda');
            $table->date('tanggal');
            $table->string('nomor_surat');
            $table->string('asal_tujuan'); // asal (masuk) atau tujuan (keluar)
            $table->string('perihal');
            $table->string('keterangan')->nullable();
            $table->foreignId('incoming_letter_id')->nullable()->constrained('incoming_letters')->nullOnDelete();
            $table->foreignId('outgoing_letter_id')->nullable()->constrained('outgoing_letters')->nullOnDelete();
            $table->foreignId('recorded_by')->constrained('users')->cascadeOnDelete();
            $table->timestamps();

            $table->index(['jenis', 'tanggal']);
        });

        // ── 6. Buku Tamu ──
        Schema::create('guest_books', function (Blueprint $table) {
            $table->id();
            $table->string('nama_tamu');
            $table->string('instansi')->nullable();
            $table->string('no_hp', 20)->nullable();
            $table->string('keperluan');
            $table->foreignId('menemui_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('menemui_nama')->nullable(); // jika bukan user
            $table->timestamp('jam_masuk');
            $table->timestamp('jam_keluar')->nullable();
            $table->string('foto_tamu')->nullable();
            $table->string('kartu_identitas')->nullable(); // scan KTP
            $table->text('catatan')->nullable();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index('jam_masuk');
        });

        // ── 7. Notulen Rapat ──
        Schema::create('meeting_notes', function (Blueprint $table) {
            $table->id();
            $table->string('judul_rapat');
            $table->date('tanggal');
            $table->time('jam_mulai')->nullable();
            $table->time('jam_selesai')->nullable();
            $table->string('tempat')->nullable();
            $table->string('pimpinan_rapat')->nullable();
            $table->text('agenda');
            $table->text('pembahasan')->nullable();
            $table->text('keputusan')->nullable();
            $table->json('peserta')->nullable(); // array of user_ids or names
            $table->string('file_notulen')->nullable(); // PDF upload
            $table->string('file_daftar_hadir')->nullable();
            $table->foreignId('notulis_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('meeting_notes');
        Schema::dropIfExists('guest_books');
        Schema::dropIfExists('letter_agenda');
        Schema::dropIfExists('letter_dispositions');
        Schema::dropIfExists('incoming_letters');
        Schema::dropIfExists('outgoing_letters');
        Schema::dropIfExists('letter_templates');
    }
};
