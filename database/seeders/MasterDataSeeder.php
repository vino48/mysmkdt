<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AcademicYear;
use App\Models\CompetencySkill;
use App\Models\ClassRoom;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        // ── Tahun Ajaran ──
        AcademicYear::firstOrCreate(
            ['tahun_ajaran' => '2025/2026', 'semester' => 2],
            [
                'tanggal_mulai' => '2026-01-05',
                'tanggal_selesai' => '2026-06-20',
                'is_active' => true,
                'status' => 'aktif',
            ]
        );

        AcademicYear::firstOrCreate(
            ['tahun_ajaran' => '2025/2026', 'semester' => 1],
            [
                'tanggal_mulai' => '2025-07-14',
                'tanggal_selesai' => '2025-12-20',
                'is_active' => false,
                'status' => 'selesai',
            ]
        );

        // ── 8 Kompetensi Keahlian ──
        $kompetensi = [
            ['kode_kompetensi' => 'DPIB', 'nama_kompetensi' => 'Desain Pemodelan & Informasi Bangunan', 'bidang_keahlian' => 'Teknologi & Rekayasa'],
            ['kode_kompetensi' => 'TKR',  'nama_kompetensi' => 'Teknik Kendaraan Ringan',              'bidang_keahlian' => 'Teknologi & Rekayasa'],
            ['kode_kompetensi' => 'TBSM', 'nama_kompetensi' => 'Teknik Bisnis Sepeda Motor',           'bidang_keahlian' => 'Teknologi & Rekayasa'],
            ['kode_kompetensi' => 'TKJ',  'nama_kompetensi' => 'Teknik Komputer & Jaringan',           'bidang_keahlian' => 'Teknologi Informasi'],
            ['kode_kompetensi' => 'DKV',  'nama_kompetensi' => 'Desain Komunikasi Visual',             'bidang_keahlian' => 'Seni & Industri Kreatif'],
            ['kode_kompetensi' => 'BD',   'nama_kompetensi' => 'Bisnis Digital',                       'bidang_keahlian' => 'Bisnis & Manajemen'],
            ['kode_kompetensi' => 'MM',   'nama_kompetensi' => 'Multimedia',                           'bidang_keahlian' => 'Teknologi Informasi'],
            ['kode_kompetensi' => 'BDP',  'nama_kompetensi' => 'Bisnis Daring & Pemasaran',            'bidang_keahlian' => 'Bisnis & Manajemen'],
        ];

        foreach ($kompetensi as $k) {
            CompetencySkill::firstOrCreate(
                ['kode_kompetensi' => $k['kode_kompetensi']],
                $k
            );
        }

        // ── 38 Kelas ──
        $kelasConfig = [
            'DPIB' => [1],
            'TKR'  => [1, 2, 3],
            'TBSM' => [1, 2],
            'TKJ'  => [1, 2, 3],
            'DKV'  => [1, 2],
            'BD'   => [1, 2],
            'MM'   => [1, 2],
            'BDP'  => [1, 2],
        ];

        $tingkatLabel = [10 => 'X', 11 => 'XI', 12 => 'XII'];

        foreach ([10, 11, 12] as $tingkat) {
            foreach ($kelasConfig as $kode => $nomorList) {
                $skill = CompetencySkill::where('kode_kompetensi', $kode)->first();
                if (!$skill) continue;

                foreach ($nomorList as $nomor) {
                    $namaKelas = $tingkatLabel[$tingkat] . ' ' . $kode . ' ' . $nomor;

                    ClassRoom::firstOrCreate(
                        ['nama_kelas' => $namaKelas],
                        [
                            'tingkat' => $tingkat,
                            'nomor_kelas' => $nomor,
                            'competency_skill_id' => $skill->id,
                            'kapasitas' => 36,
                            'tahun_ajaran' => '2025/2026',
                            'is_active' => true,
                        ]
                    );
                }
            }
        }
    }
}
