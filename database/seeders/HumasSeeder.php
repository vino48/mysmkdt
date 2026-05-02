<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Alumni;
use App\Models\Partnership;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class HumasSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();

        // Events
        $events = [
            ['judul' => 'Upacara HUT RI ke-81', 'kategori' => 'kesiswaan', 'tanggal_mulai' => '2026-08-17', 'lokasi' => 'Lapangan Sekolah', 'penyelenggara' => 'OSIS', 'peserta_target' => 500, 'anggaran' => 5000000, 'status' => 'draft', 'deskripsi' => 'Upacara bendera dan lomba-lomba memperingati HUT RI ke-81'],
            ['judul' => 'Lomba Kompetensi Siswa (LKS)', 'kategori' => 'akademik', 'tanggal_mulai' => '2026-06-15', 'tanggal_selesai' => '2026-06-17', 'lokasi' => 'Lab TKJ & RPL', 'penyelenggara' => 'Waka Kurikulum', 'peserta_target' => 50, 'anggaran' => 15000000, 'status' => 'disetujui', 'deskripsi' => 'Seleksi internal LKS bidang IT Networking dan Web Development'],
            ['judul' => 'Isra Miraj 1447 H', 'kategori' => 'keagamaan', 'tanggal_mulai' => '2026-01-27', 'lokasi' => 'Aula Sekolah', 'penyelenggara' => 'Rohis', 'peserta_target' => 400, 'anggaran' => 3000000, 'status' => 'selesai', 'deskripsi' => 'Peringatan Isra Miraj dengan ceramah dan doa bersama'],
            ['judul' => 'Turnamen Futsal Antar Kelas', 'kategori' => 'olahraga', 'tanggal_mulai' => '2026-05-20', 'tanggal_selesai' => '2026-05-25', 'lokasi' => 'Lapangan Futsal', 'penyelenggara' => 'OSIS', 'peserta_target' => 200, 'anggaran' => 8000000, 'status' => 'berlangsung', 'deskripsi' => 'Turnamen futsal antar kelas dalam rangka class meeting'],
            ['judul' => 'Pentas Seni Akhir Tahun', 'kategori' => 'seni', 'tanggal_mulai' => '2026-06-28', 'lokasi' => 'Aula Sekolah', 'penyelenggara' => 'Waka Kesiswaan', 'peserta_target' => 500, 'anggaran' => 20000000, 'status' => 'draft', 'deskripsi' => 'Pentas seni dan perpisahan kelas XII'],
        ];

        foreach ($events as $e) {
            Event::firstOrCreate(['judul' => $e['judul']], array_merge($e, ['created_by' => $user->id]));
        }

        // Alumni
        $alumniData = [
            ['nama_lengkap' => 'Ahmad Fauzi', 'nis' => '2020001', 'tahun_lulus' => 2023, 'jurusan' => 'TKJ', 'status_setelah_lulus' => 'kuliah', 'institusi' => 'Universitas Brawijaya', 'no_hp' => '081234567890'],
            ['nama_lengkap' => 'Siti Aisyah', 'nis' => '2020002', 'tahun_lulus' => 2023, 'jurusan' => 'RPL', 'status_setelah_lulus' => 'bekerja', 'institusi' => 'PT Telkom Indonesia', 'jabatan' => 'Junior Developer'],
            ['nama_lengkap' => 'Budi Santoso', 'nis' => '2020003', 'tahun_lulus' => 2022, 'jurusan' => 'TKJ', 'status_setelah_lulus' => 'wirausaha', 'institusi' => 'CV Budi Network', 'jabatan' => 'Owner'],
            ['nama_lengkap' => 'Dewi Lestari', 'nis' => '2020004', 'tahun_lulus' => 2023, 'jurusan' => 'MM', 'status_setelah_lulus' => 'kuliah', 'institusi' => 'Politeknik Negeri Malang'],
            ['nama_lengkap' => 'Rizky Pratama', 'nis' => '2019001', 'tahun_lulus' => 2022, 'jurusan' => 'TKJ', 'status_setelah_lulus' => 'bekerja', 'institusi' => 'PT Indosat Ooredoo', 'jabatan' => 'Network Engineer'],
            ['nama_lengkap' => 'Nur Hidayah', 'nis' => '2019002', 'tahun_lulus' => 2022, 'jurusan' => 'RPL', 'status_setelah_lulus' => 'kuliah', 'institusi' => 'ITS Surabaya'],
            ['nama_lengkap' => 'Fajar Ramadhan', 'nis' => '2021001', 'tahun_lulus' => 2024, 'jurusan' => 'TKJ', 'status_setelah_lulus' => 'bekerja', 'institusi' => 'PT XL Axiata', 'jabatan' => 'Technician'],
            ['nama_lengkap' => 'Putri Amelia', 'nis' => '2021002', 'tahun_lulus' => 2024, 'jurusan' => 'MM', 'status_setelah_lulus' => 'wirausaha', 'institusi' => 'Amelia Creative Studio', 'jabatan' => 'Creative Director'],
        ];

        foreach ($alumniData as $a) {
            Alumni::firstOrCreate(['nis' => $a['nis']], $a);
        }

        // Partnerships
        $partnerships = [
            ['nama_mitra' => 'PT Telkom Indonesia', 'jenis' => 'du_di', 'bidang_kerjasama' => 'PKL, Magang, Rekrutmen', 'nomor_mou' => 'MOU/001/SMK-DT/2025', 'tanggal_mulai' => '2025-01-15', 'tanggal_berakhir' => '2027-01-15', 'pic_mitra' => 'Bapak Hendra', 'kontak_mitra' => '081234567890', 'pic_sekolah' => 'Waka Humas', 'status' => 'aktif'],
            ['nama_mitra' => 'Universitas Brawijaya', 'jenis' => 'perguruan_tinggi', 'bidang_kerjasama' => 'Beasiswa, Studi Lanjut', 'nomor_mou' => 'MOU/002/SMK-DT/2025', 'tanggal_mulai' => '2025-03-01', 'tanggal_berakhir' => '2026-03-01', 'pic_mitra' => 'Dr. Susanto', 'pic_sekolah' => 'Kepala Sekolah', 'status' => 'aktif'],
            ['nama_mitra' => 'Dinas Pendidikan Kab. Pasuruan', 'jenis' => 'pemerintah', 'bidang_kerjasama' => 'Bantuan Operasional, Pelatihan Guru', 'tanggal_mulai' => '2024-07-01', 'pic_sekolah' => 'Kepala Sekolah', 'status' => 'aktif'],
            ['nama_mitra' => 'CV Mitra Komputer', 'jenis' => 'du_di', 'bidang_kerjasama' => 'PKL, Sertifikasi Mikrotik', 'nomor_mou' => 'MOU/003/SMK-DT/2024', 'tanggal_mulai' => '2024-06-01', 'tanggal_berakhir' => '2025-06-01', 'pic_mitra' => 'Bapak Andi', 'status' => 'expired'],
            ['nama_mitra' => 'Politeknik Negeri Malang', 'jenis' => 'perguruan_tinggi', 'bidang_kerjasama' => 'Studi Lanjut, Workshop', 'tanggal_mulai' => '2025-08-01', 'tanggal_berakhir' => '2027-08-01', 'pic_sekolah' => 'Waka Kurikulum', 'status' => 'aktif'],
        ];

        foreach ($partnerships as $p) {
            Partnership::firstOrCreate(['nama_mitra' => $p['nama_mitra']], array_merge($p, ['created_by' => $user->id]));
        }

        $this->command->info('✅ Humas data seeded successfully!');
    }
}
