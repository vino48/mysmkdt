<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;
use App\Models\ClassRoom;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $namaLaki = ['Ahmad', 'Budi', 'Dimas', 'Fajar', 'Hendra', 'Irfan', 'Kurniawan', 'Lukman', 'Maulana', 'Naufal', 'Oki', 'Putra', 'Rizky', 'Satria', 'Taufik', 'Umar', 'Wahyu', 'Yoga', 'Zaki', 'Aldi', 'Bayu', 'Dani', 'Eko', 'Firdaus', 'Galih'];
        $namaPerempuan = ['Aisyah', 'Bella', 'Citra', 'Dewi', 'Eka', 'Fitri', 'Gita', 'Hani', 'Indah', 'Jihan', 'Kartika', 'Lestari', 'Mega', 'Nadia', 'Putri', 'Rani', 'Sari', 'Tika', 'Ulfa', 'Vina', 'Wulan', 'Yuni', 'Zahra', 'Ayu', 'Dina'];
        $namaAyah = ['Hasan', 'Slamet', 'Wahyu', 'Agus', 'Joko', 'Ridwan', 'Bambang', 'Dedi', 'Umar', 'Ali', 'Budi', 'Eko', 'Fauzi', 'Gunawan', 'Hadi'];
        $namaIbu = ['Fatimah', 'Siti', 'Nur', 'Rina', 'Dewi', 'Ani', 'Yuni', 'Lina', 'Khadijah', 'Zahra', 'Sri', 'Wati', 'Ida', 'Ningsih', 'Rahayu'];
        $kota = ['Pasuruan', 'Malang', 'Surabaya', 'Sidoarjo', 'Gresik', 'Bangil', 'Pandaan'];

        $kelasList = ['X TKJ 1', 'X TKJ 2', 'X DKV 1', 'X TKR 1', 'X TKR 2', 'X TBSM 1', 'X BD 1', 'XI TKJ 1', 'XI DKV 1', 'XI TKR 1'];

        $counter = 1;
        foreach ($kelasList as $namaKelas) {
            $kelas = ClassRoom::where('nama_kelas', $namaKelas)->first();
            if (!$kelas) continue;

            // 5 siswa per kelas
            for ($i = 0; $i < 5; $i++) {
                $jk = $i % 3 == 0 ? 'P' : 'L';
                $nama = $jk == 'L'
                    ? $namaLaki[array_rand($namaLaki)] . ' ' . $namaLaki[array_rand($namaLaki)]
                    : $namaPerempuan[array_rand($namaPerempuan)] . ' ' . $namaPerempuan[array_rand($namaPerempuan)];

                $nis = '2024' . str_pad($counter, 4, '0', STR_PAD_LEFT);

                Student::firstOrCreate(
                    ['nis' => $nis],
                    [
                        'external_id' => 'LOCAL-' . $nis,
                        'nisn' => '00812340' . str_pad($counter, 2, '0', STR_PAD_LEFT),
                        'nama_lengkap' => $nama,
                        'jenis_kelamin' => $jk,
                        'class_id' => $kelas->id,
                        'tahun_masuk' => str_contains($namaKelas, 'XI') ? '2023' : '2024',
                        'tempat_lahir' => $kota[array_rand($kota)],
                        'agama' => 'Islam',
                        'nama_ayah' => $namaAyah[array_rand($namaAyah)],
                        'nama_ibu' => $namaIbu[array_rand($namaIbu)],
                        'status' => 'aktif',
                        'sync_status' => 'local',
                    ]
                );
                $counter++;
            }
        }
    }
}
