<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Schedule;
use App\Models\AcademicYear;
use App\Models\ClassRoom;
use App\Models\Subject;
use App\Models\User;

class ScheduleSeeder extends Seeder
{
    public function run(): void
    {
        $ay = AcademicYear::where('is_active', true)->first();
        $kelas = ClassRoom::where('nama_kelas', 'X TKJ 1')->first();

        if (!$ay || !$kelas) return;

        // Jam pelajaran standar
        $jamMap = [
            1 => ['07:00', '07:45'],
            2 => ['07:45', '08:30'],
            3 => ['08:30', '09:15'],
            4 => ['09:30', '10:15'], // setelah istirahat
            5 => ['10:15', '11:00'],
            6 => ['11:00', '11:45'],
            7 => ['12:30', '13:15'], // setelah sholat
            8 => ['13:15', '14:00'],
        ];

        // Jadwal X TKJ 1 (Sabtu-Kamis, 8 jam)
        $jadwal = [
            'Sabtu' => [
                [1, 'PAI', 1], [2, 'PAI', 1], [3, 'PAI', 2],
                [4, 'BIN', 4], [5, 'BIN', 4],
                [6, 'MTK', 6], [7, 'MTK', 6], [8, 'PJK', 12],
            ],
            'Ahad' => [
                [1, 'BIG', 10], [2, 'BIG', 10], [3, 'BIG', 11],
                [4, 'TKJ-KJ', 18], [5, 'TKJ-KJ', 18],
                [6, 'TKJ-KJ', 18], [7, 'TKJ-KJ', 18], [8, 'SIM', 16],
            ],
            'Senin' => [
                [1, 'PKN', 3], [2, 'PKN', 3],
                [3, 'FIS', 14], [4, 'FIS', 14],
                [5, 'TKJ-SO', 19], [6, 'TKJ-SO', 19],
                [7, 'TKJ-SO', 19], [8, 'SBD', 13],
            ],
            'Selasa' => [
                [1, 'MTK', 7], [2, 'MTK', 7],
                [3, 'KIM', 15], [4, 'KIM', 15],
                [5, 'TKJ-AJ', 20], [6, 'TKJ-AJ', 20],
                [7, 'TKJ-AJ', 20], [8, 'TKJ-AJ', 20],
            ],
            'Rabu' => [
                [1, 'BIN', 5], [2, 'BIN', 5],
                [3, 'SJR', 9], [4, 'SJR', 9],
                [5, 'TKJ-ASJ', 21], [6, 'TKJ-ASJ', 21],
                [7, 'TKJ-ASJ', 21], [8, 'KWU', 17],
            ],
            'Kamis' => [
                [1, 'SIM', 16], [2, 'SIM', 16],
                [3, 'TKJ-TLJ', 22], [4, 'TKJ-TLJ', 22],
                [5, 'TKJ-TLJ', 22], [6, 'KWU', 17],
                [7, 'BIG', 10], [8, 'PJK', 12],
            ],
        ];

        foreach ($jadwal as $hari => $slots) {
            foreach ($slots as [$jamKe, $kodeMapel, $kodeGuru]) {
                $mapel = Subject::where('kode_mapel', $kodeMapel)->first();
                $guru = User::where('kode_guru_legacy', $kodeGuru)->first();

                if (!$mapel || !$guru) continue;

                Schedule::firstOrCreate(
                    [
                        'academic_year_id' => $ay->id,
                        'class_id' => $kelas->id,
                        'hari' => $hari,
                        'jam_ke' => $jamKe,
                    ],
                    [
                        'subject_id' => $mapel->id,
                        'teacher_id' => $guru->id,
                        'jam_mulai' => $jamMap[$jamKe][0],
                        'jam_selesai' => $jamMap[$jamKe][1],
                        'is_active' => true,
                    ]
                );
            }
        }
    }
}
