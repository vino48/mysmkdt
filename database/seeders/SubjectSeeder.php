<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Subject;
use App\Models\CompetencySkill;

class SubjectSeeder extends Seeder
{
    public function run(): void
    {
        // ── Normatif (Umum - semua jurusan) ──
        $normatif = [
            ['kode_mapel' => 'PAI',  'nama_mapel' => 'Pendidikan Agama Islam',           'jam_per_minggu' => 3, 'kkm' => 75],
            ['kode_mapel' => 'PKN',  'nama_mapel' => 'Pendidikan Kewarganegaraan',       'jam_per_minggu' => 2, 'kkm' => 75],
            ['kode_mapel' => 'BIN',  'nama_mapel' => 'Bahasa Indonesia',                 'jam_per_minggu' => 4, 'kkm' => 75],
            ['kode_mapel' => 'MTK',  'nama_mapel' => 'Matematika',                       'jam_per_minggu' => 4, 'kkm' => 70],
            ['kode_mapel' => 'SJR',  'nama_mapel' => 'Sejarah Indonesia',                'jam_per_minggu' => 2, 'kkm' => 75],
            ['kode_mapel' => 'BIG',  'nama_mapel' => 'Bahasa Inggris',                   'jam_per_minggu' => 3, 'kkm' => 70],
            ['kode_mapel' => 'PJK',  'nama_mapel' => 'Pendidikan Jasmani & Kesehatan',   'jam_per_minggu' => 2, 'kkm' => 75],
            ['kode_mapel' => 'SBD',  'nama_mapel' => 'Seni Budaya',                      'jam_per_minggu' => 2, 'kkm' => 75],
        ];

        foreach ($normatif as $m) {
            Subject::firstOrCreate(['kode_mapel' => $m['kode_mapel']], array_merge($m, [
                'kategori' => 'normatif',
                'competency_skill_id' => null,
            ]));
        }

        // ── Adaptif (Umum - semua jurusan) ──
        $adaptif = [
            ['kode_mapel' => 'FIS',  'nama_mapel' => 'Fisika',                    'jam_per_minggu' => 2, 'kkm' => 70],
            ['kode_mapel' => 'KIM',  'nama_mapel' => 'Kimia',                     'jam_per_minggu' => 2, 'kkm' => 70],
            ['kode_mapel' => 'SIM',  'nama_mapel' => 'Simulasi & Komunikasi Digital', 'jam_per_minggu' => 3, 'kkm' => 75],
            ['kode_mapel' => 'KWU',  'nama_mapel' => 'Produk Kreatif & Kewirausahaan', 'jam_per_minggu' => 2, 'kkm' => 75],
        ];

        foreach ($adaptif as $m) {
            Subject::firstOrCreate(['kode_mapel' => $m['kode_mapel']], array_merge($m, [
                'kategori' => 'adaptif',
                'competency_skill_id' => null,
            ]));
        }

        // ── Produktif (per Jurusan) ──
        $produktif = [
            'TKJ' => [
                ['kode_mapel' => 'TKJ-KJ',  'nama_mapel' => 'Komputer & Jaringan Dasar',     'jam_per_minggu' => 4, 'kkm' => 75],
                ['kode_mapel' => 'TKJ-SO',  'nama_mapel' => 'Sistem Operasi Jaringan',        'jam_per_minggu' => 3, 'kkm' => 75],
                ['kode_mapel' => 'TKJ-AJ',  'nama_mapel' => 'Administrasi Infrastruktur Jaringan', 'jam_per_minggu' => 4, 'kkm' => 75],
                ['kode_mapel' => 'TKJ-ASJ', 'nama_mapel' => 'Administrasi Sistem Jaringan',   'jam_per_minggu' => 3, 'kkm' => 75],
                ['kode_mapel' => 'TKJ-TLJ', 'nama_mapel' => 'Teknologi Layanan Jaringan',     'jam_per_minggu' => 3, 'kkm' => 75],
            ],
            'TKR' => [
                ['kode_mapel' => 'TKR-GD',  'nama_mapel' => 'Gambar Teknik Otomotif',         'jam_per_minggu' => 2, 'kkm' => 75],
                ['kode_mapel' => 'TKR-TDO', 'nama_mapel' => 'Teknologi Dasar Otomotif',       'jam_per_minggu' => 4, 'kkm' => 75],
                ['kode_mapel' => 'TKR-PMO', 'nama_mapel' => 'Pemeliharaan Mesin Kendaraan',   'jam_per_minggu' => 4, 'kkm' => 75],
                ['kode_mapel' => 'TKR-PCH', 'nama_mapel' => 'Pemeliharaan Chasis & Pemindah Tenaga', 'jam_per_minggu' => 4, 'kkm' => 75],
                ['kode_mapel' => 'TKR-PKL', 'nama_mapel' => 'Pemeliharaan Kelistrikan Kendaraan', 'jam_per_minggu' => 4, 'kkm' => 75],
            ],
            'DKV' => [
                ['kode_mapel' => 'DKV-DD',  'nama_mapel' => 'Dasar-Dasar Desain Grafis',      'jam_per_minggu' => 3, 'kkm' => 75],
                ['kode_mapel' => 'DKV-DG',  'nama_mapel' => 'Desain Grafis Percetakan',        'jam_per_minggu' => 4, 'kkm' => 75],
                ['kode_mapel' => 'DKV-DM',  'nama_mapel' => 'Desain Media Interaktif',         'jam_per_minggu' => 4, 'kkm' => 75],
                ['kode_mapel' => 'DKV-AN',  'nama_mapel' => 'Animasi 2D & 3D',                 'jam_per_minggu' => 4, 'kkm' => 75],
                ['kode_mapel' => 'DKV-FV',  'nama_mapel' => 'Fotografi & Videografi',          'jam_per_minggu' => 3, 'kkm' => 75],
            ],
            'TBSM' => [
                ['kode_mapel' => 'TBSM-GD', 'nama_mapel' => 'Gambar Teknik Sepeda Motor',     'jam_per_minggu' => 2, 'kkm' => 75],
                ['kode_mapel' => 'TBSM-TD', 'nama_mapel' => 'Teknologi Dasar Sepeda Motor',   'jam_per_minggu' => 4, 'kkm' => 75],
                ['kode_mapel' => 'TBSM-PM', 'nama_mapel' => 'Pemeliharaan Mesin Sepeda Motor', 'jam_per_minggu' => 4, 'kkm' => 75],
                ['kode_mapel' => 'TBSM-PK', 'nama_mapel' => 'Pemeliharaan Kelistrikan SM',    'jam_per_minggu' => 4, 'kkm' => 75],
            ],
            'DPIB' => [
                ['kode_mapel' => 'DPIB-GT', 'nama_mapel' => 'Gambar Teknik',                   'jam_per_minggu' => 3, 'kkm' => 75],
                ['kode_mapel' => 'DPIB-MK', 'nama_mapel' => 'Mekanika Teknik',                 'jam_per_minggu' => 3, 'kkm' => 75],
                ['kode_mapel' => 'DPIB-KB', 'nama_mapel' => 'Konstruksi Bangunan',             'jam_per_minggu' => 4, 'kkm' => 75],
                ['kode_mapel' => 'DPIB-BIM','nama_mapel' => 'Aplikasi Perangkat Lunak & BIM',  'jam_per_minggu' => 4, 'kkm' => 75],
            ],
            'BD' => [
                ['kode_mapel' => 'BD-MP',   'nama_mapel' => 'Marketing & Pemasaran Online',    'jam_per_minggu' => 4, 'kkm' => 75],
                ['kode_mapel' => 'BD-BD',    'nama_mapel' => 'Bisnis Digital',                  'jam_per_minggu' => 4, 'kkm' => 75],
                ['kode_mapel' => 'BD-AK',   'nama_mapel' => 'Akuntansi Dasar',                 'jam_per_minggu' => 3, 'kkm' => 75],
            ],
            'MM' => [
                ['kode_mapel' => 'MM-DG',   'nama_mapel' => 'Desain Grafis',                   'jam_per_minggu' => 4, 'kkm' => 75],
                ['kode_mapel' => 'MM-AV',   'nama_mapel' => 'Teknik Audio Video',              'jam_per_minggu' => 4, 'kkm' => 75],
                ['kode_mapel' => 'MM-AN',   'nama_mapel' => 'Animasi',                         'jam_per_minggu' => 4, 'kkm' => 75],
            ],
            'BDP' => [
                ['kode_mapel' => 'BDP-PM',  'nama_mapel' => 'Penataan Barang Dagangan',        'jam_per_minggu' => 3, 'kkm' => 75],
                ['kode_mapel' => 'BDP-KP',  'nama_mapel' => 'Komunikasi Bisnis & Pemasaran',   'jam_per_minggu' => 4, 'kkm' => 75],
                ['kode_mapel' => 'BDP-MO',  'nama_mapel' => 'Marketing Online',                'jam_per_minggu' => 4, 'kkm' => 75],
            ],
        ];

        foreach ($produktif as $kode => $mapelList) {
            $skill = CompetencySkill::where('kode_kompetensi', $kode)->first();
            foreach ($mapelList as $m) {
                Subject::firstOrCreate(['kode_mapel' => $m['kode_mapel']], array_merge($m, [
                    'kategori' => 'produktif',
                    'competency_skill_id' => $skill?->id,
                ]));
            }
        }
    }
}
