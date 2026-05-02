<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class TeacherSeeder extends Seeder
{
    public function run(): void
    {
        $guru = [
            ['kode' => 1,  'nama' => 'Ust. Abdul Rohman, S.Pd.I',   'mapel' => 'PAI'],
            ['kode' => 2,  'nama' => 'Ust. Syaiful Anwar, S.Ag',    'mapel' => 'PAI'],
            ['kode' => 3,  'nama' => 'Drs. Bambang Sutrisno',        'mapel' => 'PKN'],
            ['kode' => 4,  'nama' => 'Siti Aminah, S.Pd',            'mapel' => 'BIN'],
            ['kode' => 5,  'nama' => 'Hj. Nur Hayati, S.Pd',        'mapel' => 'BIN'],
            ['kode' => 6,  'nama' => 'Drs. Moch. Arifin',            'mapel' => 'MTK'],
            ['kode' => 7,  'nama' => 'Rina Wulandari, S.Pd',         'mapel' => 'MTK'],
            ['kode' => 8,  'nama' => 'Ahmad Zainuri, S.Pd',          'mapel' => 'MTK'],
            ['kode' => 9,  'nama' => 'Dra. Endang Sulistyowati',     'mapel' => 'SJR'],
            ['kode' => 10, 'nama' => 'Eko Prasetyo, S.Pd',           'mapel' => 'BIG'],
            ['kode' => 11, 'nama' => 'Dewi Kartika, S.Pd',           'mapel' => 'BIG'],
            ['kode' => 12, 'nama' => 'Agus Setiawan, S.Pd',          'mapel' => 'PJK'],
            ['kode' => 13, 'nama' => 'Yuni Rahayu, S.Pd',            'mapel' => 'SBD'],
            ['kode' => 14, 'nama' => 'Ir. Hadi Purnomo',             'mapel' => 'FIS'],
            ['kode' => 15, 'nama' => 'Dra. Sri Wahyuni',             'mapel' => 'KIM'],
            ['kode' => 16, 'nama' => 'Andi Firmansyah, S.Kom',       'mapel' => 'SIM'],
            ['kode' => 17, 'nama' => 'Ratna Sari, S.E',              'mapel' => 'KWU'],
            // Guru Produktif TKJ
            ['kode' => 18, 'nama' => 'Moch. Rizal, S.Kom',           'mapel' => 'TKJ-KJ'],
            ['kode' => 19, 'nama' => 'Farid Hidayat, S.Kom',         'mapel' => 'TKJ-SO'],
            ['kode' => 20, 'nama' => 'Deni Kurniawan, S.T',          'mapel' => 'TKJ-AJ'],
            ['kode' => 21, 'nama' => 'Wahyu Nugroho, S.Kom',         'mapel' => 'TKJ-ASJ'],
            ['kode' => 22, 'nama' => 'Arif Rahman, S.T',             'mapel' => 'TKJ-TLJ'],
            // Guru Produktif TKR
            ['kode' => 23, 'nama' => 'Sugeng Riyadi, S.T',           'mapel' => 'TKR-GD'],
            ['kode' => 24, 'nama' => 'Heru Santoso, S.T',            'mapel' => 'TKR-TDO'],
            ['kode' => 25, 'nama' => 'Budi Raharjo, S.T',            'mapel' => 'TKR-PMO'],
            ['kode' => 26, 'nama' => 'Joko Widodo, S.T',             'mapel' => 'TKR-PCH'],
            ['kode' => 27, 'nama' => 'Tri Wahyudi, S.T',             'mapel' => 'TKR-PKL'],
            // Guru Produktif DKV
            ['kode' => 28, 'nama' => 'Reza Pahlevi, S.Ds',           'mapel' => 'DKV-DD'],
            ['kode' => 29, 'nama' => 'Nadia Putri, S.Ds',            'mapel' => 'DKV-DG'],
            ['kode' => 30, 'nama' => 'Ilham Akbar, S.Kom',           'mapel' => 'DKV-DM'],
        ];

        foreach ($guru as $g) {
            $email = 'guru' . str_pad($g['kode'], 3, '0', STR_PAD_LEFT) . '@smkdaruttaqwa.sch.id';

            $user = User::firstOrCreate(
                ['email' => $email],
                [
                    'id_kepegawaian' => 'GTK-' . str_pad($g['kode'], 3, '0', STR_PAD_LEFT),
                    'kode_guru_legacy' => $g['kode'],
                    'nama_lengkap' => $g['nama'],
                    'password' => bcrypt('password'),
                    'jabatan' => 'Guru Mapel',
                    'status_kepegawaian' => 'Aktif',
                    'sync_status' => 'local',
                ]
            );

            if (!$user->hasAnyRole(['super_admin', 'kepala_sekolah', 'waka_kurikulum', 'guru_bk'])) {
                $user->assignRole('guru_mapel');
            }
        }
    }
}
