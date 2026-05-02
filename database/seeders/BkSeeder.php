<?php

namespace Database\Seeders;

use App\Models\BkSession;
use App\Models\BkServicePlan;
use App\Models\BkReferral;
use App\Models\BkAppointment;
use App\Models\DocumentFolder;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;

class BkSeeder extends Seeder
{
    public function run(): void
    {
        $counselor = User::role('guru_bk')->first() ?? User::role('super_admin')->first();
        $students = Student::where('status', 'aktif')->take(10)->get();

        if (!$counselor || $students->isEmpty()) {
            $this->command->warn('Skipping BK seeder: no counselor or students found.');
            return;
        }

        // ── Sesi Konseling ──
        $sessionData = [
            ['jenis' => 'individual', 'bidang' => 'pribadi', 'permasalahan' => 'Siswa mengalami kesulitan beradaptasi dengan lingkungan sekolah baru', 'penanganan' => 'Memberikan motivasi dan teknik relaksasi', 'hasil' => 'Siswa mulai bisa beradaptasi', 'status' => 'selesai'],
            ['jenis' => 'individual', 'bidang' => 'belajar', 'permasalahan' => 'Nilai akademik menurun drastis di semester ini', 'penanganan' => 'Identifikasi penyebab dan buat jadwal belajar', 'hasil' => 'Siswa berkomitmen mengikuti jadwal belajar', 'status' => 'lanjut'],
            ['jenis' => 'kelompok', 'bidang' => 'sosial', 'permasalahan' => 'Konflik antar teman sekelas yang berlarut-larut', 'penanganan' => 'Mediasi dan diskusi kelompok', 'hasil' => 'Kedua pihak sepakat berdamai', 'status' => 'selesai'],
            ['jenis' => 'klasikal', 'bidang' => 'karir', 'permasalahan' => 'Bimbingan pemilihan jurusan kuliah untuk kelas XII', 'penanganan' => 'Presentasi info kampus dan tes minat bakat', 'hasil' => 'Siswa mendapat gambaran pilihan karir', 'status' => 'selesai'],
            ['jenis' => 'individual', 'bidang' => 'pribadi', 'permasalahan' => 'Siswa menunjukkan tanda-tanda depresi ringan', 'penanganan' => 'Konseling supportif dan monitoring berkala', 'tindak_lanjut' => 'Perlu rujukan ke psikolog jika tidak membaik', 'status' => 'rujuk'],
            ['jenis' => 'home_visit', 'bidang' => 'sosial', 'permasalahan' => 'Siswa sering tidak masuk sekolah tanpa keterangan', 'penanganan' => 'Kunjungan rumah dan diskusi dengan orang tua', 'hasil' => 'Orang tua berkomitmen mengawasi kehadiran anak', 'status' => 'lanjut'],
        ];

        foreach ($sessionData as $i => $data) {
            BkSession::create(array_merge($data, [
                'student_id' => $students[$i % $students->count()]->id,
                'counselor_id' => $counselor->id,
                'tanggal' => now()->subDays(rand(1, 30)),
                'jam_mulai' => sprintf('%02d:00', rand(8, 14)),
                'jam_selesai' => sprintf('%02d:00', rand(9, 15)),
                'is_confidential' => $i == 4,
            ]));
        }

        // ── RPL (Rencana Pelayanan) ──
        $rplData = [
            ['judul' => 'Program Orientasi Siswa Baru TA 2025/2026', 'jenis_layanan' => 'orientasi', 'bidang' => 'sosial', 'tujuan' => 'Membantu siswa baru beradaptasi dengan lingkungan sekolah', 'sasaran' => 'Siswa Kelas X', 'status' => 'aktif'],
            ['judul' => 'Bimbingan Karir Kelas XII', 'jenis_layanan' => 'informasi', 'bidang' => 'karir', 'tujuan' => 'Memberikan informasi peluang karir dan pendidikan lanjutan', 'sasaran' => 'Siswa Kelas XII', 'status' => 'aktif'],
            ['judul' => 'Konseling Kelompok Anti-Bullying', 'jenis_layanan' => 'bimbingan_kelompok', 'bidang' => 'sosial', 'tujuan' => 'Mencegah dan menangani kasus bullying di sekolah', 'sasaran' => 'Semua Siswa', 'status' => 'draft'],
            ['judul' => 'Program Penguasaan Teknik Belajar Efektif', 'jenis_layanan' => 'penguasaan_konten', 'bidang' => 'belajar', 'tujuan' => 'Meningkatkan kemampuan belajar mandiri siswa', 'sasaran' => 'Siswa Kelas X dan XI', 'status' => 'selesai'],
        ];

        foreach ($rplData as $data) {
            BkServicePlan::create(array_merge($data, [
                'semester' => 'genap',
                'tahun_ajaran' => '2025/2026',
                'counselor_id' => $counselor->id,
                'materi' => 'Materi terkait ' . strtolower($data['judul']),
                'metode' => 'Ceramah, diskusi, role-play, dan penugasan',
                'rencana_evaluasi' => 'Evaluasi proses dan hasil melalui observasi dan kuesioner',
            ]));
        }

        // ── Rujukan ──
        $referralData = [
            ['tujuan_rujukan' => 'psikolog', 'nama_tujuan' => 'Dr. Siti Aminah, M.Psi', 'alasan_rujukan' => 'Siswa menunjukkan gejala kecemasan berlebihan yang memerlukan penanganan profesional', 'status' => 'dirujuk'],
            ['tujuan_rujukan' => 'dokter', 'nama_tujuan' => 'dr. Ahmad Fauzi, Sp.KJ', 'alasan_rujukan' => 'Siswa mengalami gangguan tidur dan penurunan nafsu makan yang signifikan', 'status' => 'diterima'],
            ['tujuan_rujukan' => 'lembaga_sosial', 'nama_tujuan' => 'Dinas Sosial Kab. Pasuruan', 'alasan_rujukan' => 'Siswa berasal dari keluarga kurang mampu dan membutuhkan bantuan sosial', 'status' => 'selesai', 'hasil_rujukan' => 'Siswa mendapat bantuan beasiswa dari Dinas Sosial'],
        ];

        foreach ($referralData as $i => $data) {
            BkReferral::create(array_merge($data, [
                'student_id' => $students[$i % $students->count()]->id,
                'counselor_id' => $counselor->id,
                'tanggal_rujuk' => now()->subDays(rand(5, 20)),
                'kontak_tujuan' => '08' . rand(1000000000, 9999999999),
                'catatan' => 'Catatan tambahan untuk rujukan',
                'tanggal_feedback' => $data['status'] == 'selesai' ? now()->subDays(rand(1, 5)) : null,
            ]));
        }

        // ── Janji Temu ──
        $appointmentData = [
            ['keperluan' => 'Konsultasi masalah akademik', 'status' => 'pending'],
            ['keperluan' => 'Bimbingan pemilihan jurusan kuliah', 'status' => 'approved'],
            ['keperluan' => 'Konseling masalah keluarga', 'status' => 'selesai'],
            ['keperluan' => 'Diskusi rencana karir setelah lulus', 'status' => 'pending'],
            ['keperluan' => 'Konsultasi masalah pergaulan', 'status' => 'declined', 'catatan_counselor' => 'Jadwal konselor penuh, silakan reschedule'],
        ];

        foreach ($appointmentData as $i => $data) {
            BkAppointment::create(array_merge($data, [
                'student_id' => $students[($i + 3) % $students->count()]->id,
                'counselor_id' => $counselor->id,
                'tanggal' => now()->addDays(rand(-5, 10)),
                'jam' => sprintf('%02d:%02d', rand(8, 14), [0, 30][rand(0, 1)]),
                'requested_by' => $counselor->id,
            ]));
        }

        // ── Document Folders ──
        $folders = [
            ['nama_folder' => 'Laporan Konseling', 'deskripsi' => 'Laporan sesi konseling per semester'],
            ['nama_folder' => 'Dokumen Siswa', 'deskripsi' => 'Dokumen pribadi dan akademik siswa'],
            ['nama_folder' => 'Administrasi BK', 'deskripsi' => 'Dokumen administrasi unit BK'],
            ['nama_folder' => 'Kebijakan & SOP', 'deskripsi' => 'Kebijakan dan prosedur operasional BK'],
            ['nama_folder' => 'Asesmen & Instrumen', 'deskripsi' => 'Instrumen asesmen dan tes psikologi'],
        ];

        foreach ($folders as $folder) {
            DocumentFolder::create(array_merge($folder, [
                'created_by' => $counselor->id,
                'visibility' => 'public',
            ]));
        }

        $this->command->info('BK seeder completed: 6 sessions, 4 RPL, 3 referrals, 5 appointments, 5 folders.');
    }
}
