<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PaymentType;
use App\Models\Announcement;

class PaymentTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            ['kode' => 'SPP', 'nama' => 'SPP Bulanan', 'nominal' => 350000, 'periode' => 'bulanan'],
            ['kode' => 'DU', 'nama' => 'Daftar Ulang', 'nominal' => 2500000, 'periode' => 'tahunan'],
            ['kode' => 'OSIS', 'nama' => 'Iuran OSIS', 'nominal' => 50000, 'periode' => 'tahunan'],
            ['kode' => 'UJN', 'nama' => 'Ujian Nasional', 'nominal' => 500000, 'periode' => 'sekali'],
            ['kode' => 'PKL', 'nama' => 'Praktek Kerja Lapangan', 'nominal' => 750000, 'periode' => 'sekali'],
        ];

        foreach ($types as $t) {
            PaymentType::firstOrCreate(['kode' => $t['kode']], $t);
        }

        // Sample announcements
        Announcement::firstOrCreate(
            ['judul' => 'Jadwal UTS Semester Genap 2025/2026'],
            [
                'konten' => 'Ujian Tengah Semester Genap akan dilaksanakan pada tanggal 10-15 Maret 2026. Siswa diharapkan mempersiapkan diri dengan baik. Jadwal detail per kelas akan diumumkan melalui wali kelas masing-masing.',
                'kategori' => 'akademik',
                'prioritas' => 'penting',
                'author_id' => 1,
                'tanggal_publish' => '2026-05-01',
                'is_active' => true,
            ]
        );

        Announcement::firstOrCreate(
            ['judul' => 'Pembayaran SPP Bulan Mei 2026'],
            [
                'konten' => 'Batas akhir pembayaran SPP bulan Mei 2026 adalah tanggal 10 Mei 2026. Pembayaran dapat dilakukan melalui transfer bank atau langsung ke bagian keuangan sekolah.',
                'kategori' => 'keuangan',
                'prioritas' => 'normal',
                'author_id' => 1,
                'tanggal_publish' => '2026-05-01',
                'is_active' => true,
            ]
        );

        Announcement::firstOrCreate(
            ['judul' => 'Kegiatan Isra Miraj 1447 H'],
            [
                'konten' => 'Peringatan Isra Miraj Nabi Muhammad SAW akan dilaksanakan pada hari Kamis, 8 Mei 2026 di Aula SMK Darut Taqwa. Seluruh siswa dan guru wajib hadir.',
                'kategori' => 'kegiatan',
                'prioritas' => 'normal',
                'author_id' => 1,
                'tanggal_publish' => '2026-05-02',
                'is_active' => true,
            ]
        );
    }
}
