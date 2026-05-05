<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\ClassRoom;
use App\Models\CompetencySkill;
use App\Models\CurriculumStructure;
use App\Models\CurriculumStructureSubject;
use App\Models\SharedRoom;
use App\Models\Subject;
use App\Models\TimeSlot;
use Illuminate\Database\Seeder;

class AkademikWorkflowSeeder extends Seeder
{
    /**
     * Seed data untuk workflow akademik:
     * 1. Time Slots (Sabtu-Kamis, 8 JP, 40 menit)
     * 2. Shared Rooms
     * 3. Subjects dengan kelompok A/B
     * 4. Curriculum Structure sample
     */
    public function run(): void
    {
        $this->command->info('Seeding Akademik Workflow data...');

        $academicYear = AcademicYear::where('is_active', true)->first();
        if (!$academicYear) {
            $academicYear = AcademicYear::create([
                'tahun_ajaran' => '2025/2026',
                'semester' => 1,
                'tanggal_mulai' => '2025-07-14',
                'tanggal_selesai' => '2025-12-20',
                'is_active' => true,
                'status' => 'aktif',
            ]);
        }

        $this->seedTimeSlots($academicYear);
        $this->seedSharedRooms();
        $this->seedSubjectsWithKelompok();
        $this->seedCurriculumStructure($academicYear);

        $this->command->info('✅ Akademik Workflow seeding complete!');
    }

    /**
     * Seed Time Slots: Sabtu-Kamis, 8 JP per hari, 40 menit per JP
     * Day mapping: 1=Sabtu, 2=Minggu, 3=Senin, 4=Selasa, 5=Rabu, 6=Kamis
     */
    private function seedTimeSlots(AcademicYear $academicYear): void
    {
        // Hapus time slots lama untuk tahun ajaran ini
        TimeSlot::where('academic_year_id', $academicYear->id)->delete();

        $days = [1, 2, 3, 4, 5, 6]; // Sabtu - Kamis
        $dayNames = [1 => 'Sabtu', 2 => 'Minggu', 3 => 'Senin', 4 => 'Selasa', 5 => 'Rabu', 6 => 'Kamis'];

        $slots = [
            ['slot' => 1, 'start' => '07:00', 'end' => '07:40'],
            ['slot' => 2, 'start' => '07:40', 'end' => '08:20'],
            ['slot' => 3, 'start' => '08:20', 'end' => '09:00'],
            ['slot' => 4, 'start' => '09:00', 'end' => '09:40'],
            // ISTIRAHAT 09:40 - 10:00
            ['slot' => 5, 'start' => '10:00', 'end' => '10:40'],
            ['slot' => 6, 'start' => '10:40', 'end' => '11:20'],
            // SHOLAT 11:20 - 11:50 (kecuali Selasa)
            ['slot' => 7, 'start' => '11:50', 'end' => '12:30'],
            ['slot' => 8, 'start' => '12:30', 'end' => '13:10'],
        ];

        foreach ($days as $day) {
            foreach ($slots as $slot) {
                // Determine label for special slots
                $label = null;
                if ($day == 1 && $slot['slot'] == 1) {
                    $label = 'RELIGI/DISIPLIN';
                } elseif ($day == 4 && in_array($slot['slot'], [7, 8])) {
                    $label = 'KEAGAMAAN';
                }

                TimeSlot::create([
                    'academic_year_id' => $academicYear->id,
                    'day_of_week' => $day,
                    'slot_number' => $slot['slot'],
                    'start_time' => $slot['start'],
                    'end_time' => $slot['end'],
                    'is_break' => false,
                    'break_duration' => 0,
                    'is_active' => true,
                    'label' => $label,
                    'notes' => $label ? "Slot khusus: {$label}" : null,
                ]);
            }

            // Add break slots
            // Istirahat (setelah JP 4) - use slot_number 9
            TimeSlot::create([
                'academic_year_id' => $academicYear->id,
                'day_of_week' => $day,
                'slot_number' => 9, // Break slot after JP 4
                'start_time' => '09:40',
                'end_time' => '10:00',
                'is_break' => true,
                'break_duration' => 20,
                'is_active' => true,
                'label' => 'ISTIRAHAT',
            ]);

            // Sholat (kecuali Selasa) - use slot_number 10
            if ($day != 4) {
                TimeSlot::create([
                    'academic_year_id' => $academicYear->id,
                    'day_of_week' => $day,
                    'slot_number' => 10, // Break slot after JP 6
                    'start_time' => '11:20',
                    'end_time' => '11:50',
                    'is_break' => true,
                    'break_duration' => 30,
                    'is_active' => true,
                    'label' => 'SHOLAT',
                ]);
            }
        }

        $this->command->info('  → Time Slots: 48 KBM + breaks seeded');
    }

    /**
     * Seed Shared Rooms
     */
    private function seedSharedRooms(): void
    {
        $rooms = [
            ['nama_ruang' => 'Ruang Praktik Umum', 'kode_ruang' => 'RPU-01', 'tipe_ruang' => 'ruang_praktik', 'kapasitas' => 40],
            ['nama_ruang' => 'Aula/Hall', 'kode_ruang' => 'AULA', 'tipe_ruang' => 'aula', 'kapasitas' => 200],
            ['nama_ruang' => 'Perpustakaan', 'kode_ruang' => 'PERPUS', 'tipe_ruang' => 'perpustakaan', 'kapasitas' => 50],
        ];

        foreach ($rooms as $room) {
            SharedRoom::firstOrCreate(
                ['kode_ruang' => $room['kode_ruang']],
                array_merge($room, ['is_shared' => true, 'is_active' => true])
            );
        }

        $this->command->info('  → Shared Rooms: 3 rooms seeded');
    }

    /**
     * Seed/Update Subjects dengan kelompok A/B
     */
    private function seedSubjectsWithKelompok(): void
    {
        // Kelompok A (Umum)
        $mapelUmum = [
            ['kode' => 'PAI', 'nama' => 'Pendidikan Agama Islam', 'sub_kategori' => 'agama', 'jp' => 2, 'max_consecutive' => 2],
            ['kode' => 'PKN', 'nama' => 'Pendidikan Pancasila', 'sub_kategori' => 'pancasila', 'jp' => 2, 'max_consecutive' => 2],
            ['kode' => 'BIN', 'nama' => 'Bahasa Indonesia', 'sub_kategori' => 'bahasa_indonesia', 'jp' => 4, 'max_consecutive' => 2],
            ['kode' => 'MTK', 'nama' => 'Matematika', 'sub_kategori' => 'matematika', 'jp' => 4, 'max_consecutive' => 2],
            ['kode' => 'BIG', 'nama' => 'Bahasa Inggris', 'sub_kategori' => 'bahasa_inggris', 'jp' => 3, 'max_consecutive' => 2],
            ['kode' => 'INF', 'nama' => 'Informatika', 'sub_kategori' => 'informatika', 'jp' => 2, 'max_consecutive' => 2],
            ['kode' => 'SBD', 'nama' => 'Seni Budaya', 'sub_kategori' => 'seni', 'jp' => 2, 'max_consecutive' => 2],
            ['kode' => 'PJOK', 'nama' => 'Pendidikan Jasmani', 'sub_kategori' => 'pjok', 'jp' => 2, 'max_consecutive' => 2],
            ['kode' => 'IPAS', 'nama' => 'Projek IPAS', 'sub_kategori' => 'ipas', 'jp' => 2, 'max_consecutive' => 2],
        ];

        foreach ($mapelUmum as $mapel) {
            Subject::updateOrCreate(
                ['kode_mapel' => $mapel['kode']],
                [
                    'nama_mapel' => $mapel['nama'],
                    'kategori' => 'umum',
                    'kelompok' => 'A',
                    'sub_kategori' => $mapel['sub_kategori'],
                    'jam_per_minggu' => $mapel['jp'],
                    'min_consecutive_slots' => 1,
                    'max_consecutive_slots' => $mapel['max_consecutive'],
                    'tingkat_berlaku' => [10, 11, 12],
                    'is_active' => true,
                ]
            );
        }

        // Kelompok B (Kejuruan) - Sample untuk TKJ
        $mapelKejuruan = [
            ['kode' => 'DDTKJ', 'nama' => 'Dasar-Dasar Teknik Komputer & Jaringan', 'sub_kategori' => 'dasar_program', 'jp' => 8, 'max_consecutive' => 4, 'tingkat' => [10]],
            ['kode' => 'KJ-TKJ', 'nama' => 'Teknik Komputer dan Jaringan', 'sub_kategori' => 'konsentrasi', 'jp' => 16, 'max_consecutive' => 4, 'tingkat' => [11, 12]],
            ['kode' => 'ASJ', 'nama' => 'Administrasi Sistem Jaringan', 'sub_kategori' => 'konsentrasi', 'jp' => 8, 'max_consecutive' => 4, 'tingkat' => [11, 12]],
            ['kode' => 'TLJ', 'nama' => 'Teknologi Layanan Jaringan', 'sub_kategori' => 'konsentrasi', 'jp' => 6, 'max_consecutive' => 3, 'tingkat' => [11, 12]],
            ['kode' => 'PKK', 'nama' => 'Projek Kreatif dan Kewirausahaan', 'sub_kategori' => 'projek_kreatif', 'jp' => 2, 'max_consecutive' => 2, 'tingkat' => [10, 11, 12]],
        ];

        $tkjSkill = CompetencySkill::firstOrCreate(
            ['kode_kompetensi' => 'TKJ'],
            ['nama_kompetensi' => 'Teknik Komputer dan Jaringan', 'bidang_keahlian' => 'Teknologi Informasi', 'is_active' => true]
        );

        foreach ($mapelKejuruan as $mapel) {
            Subject::updateOrCreate(
                ['kode_mapel' => $mapel['kode']],
                [
                    'nama_mapel' => $mapel['nama'],
                    'kategori' => 'kejuruan',
                    'kelompok' => 'B',
                    'sub_kategori' => $mapel['sub_kategori'],
                    'competency_skill_id' => $tkjSkill->id,
                    'jam_per_minggu' => $mapel['jp'],
                    'min_consecutive_slots' => 2,
                    'max_consecutive_slots' => $mapel['max_consecutive'],
                    'tingkat_berlaku' => $mapel['tingkat'],
                    'is_active' => true,
                ]
            );
        }

        // Muatan Lokal
        $mulok = [
            ['kode' => 'BJW', 'nama' => 'Bahasa Jawa', 'jp' => 2],
            ['kode' => 'KNU', 'nama' => 'Ke-NU-an', 'jp' => 1],
        ];

        foreach ($mulok as $m) {
            Subject::updateOrCreate(
                ['kode_mapel' => $m['kode']],
                [
                    'nama_mapel' => $m['nama'],
                    'kategori' => 'muatan_lokal',
                    'kelompok' => 'C',
                    'sub_kategori' => 'muatan_lokal',
                    'jam_per_minggu' => $m['jp'],
                    'min_consecutive_slots' => 1,
                    'max_consecutive_slots' => 2,
                    'tingkat_berlaku' => [10, 11, 12],
                    'is_muatan_lokal' => true,
                    'is_active' => true,
                ]
            );
        }

        $this->command->info('  → Subjects: ' . Subject::count() . ' subjects seeded/updated');
    }

    /**
     * Seed Curriculum Structure sample (Kelas X - TKJ)
     */
    private function seedCurriculumStructure(AcademicYear $academicYear): void
    {
        $tkjSkill = CompetencySkill::where('kode_kompetensi', 'TKJ')->first();

        $structure = CurriculumStructure::firstOrCreate(
            [
                'academic_year_id' => $academicYear->id,
                'tingkat' => 10,
                'competency_skill_id' => $tkjSkill?->id,
            ],
            [
                'nama_struktur' => 'Struktur Kurikulum Kelas X TKJ 2025/2026',
                'minggu_efektif_per_tahun' => 36,
                'minggu_efektif_per_semester' => 18,
                'jp_per_hari' => 8,
                'durasi_jp_menit' => 40,
                'hari_belajar_per_minggu' => 6,
                'total_jp_p5_per_tahun' => 0,
                'total_jp_p5_per_minggu' => 0,
                'p5_schedule_type' => 'integrated',
                'has_pkl' => false,
                'is_active' => true,
            ]
        );

        // Add subjects to structure
        $subjectsData = [
            ['kode' => 'PAI', 'kelompok' => 'A', 'kategori' => 'agama', 'jp' => 2, 'max' => 2, 'urutan' => 1],
            ['kode' => 'PKN', 'kelompok' => 'A', 'kategori' => 'pancasila', 'jp' => 2, 'max' => 2, 'urutan' => 2],
            ['kode' => 'BIN', 'kelompok' => 'A', 'kategori' => 'bahasa_indonesia', 'jp' => 4, 'max' => 2, 'urutan' => 3],
            ['kode' => 'MTK', 'kelompok' => 'A', 'kategori' => 'matematika', 'jp' => 4, 'max' => 2, 'urutan' => 4],
            ['kode' => 'BIG', 'kelompok' => 'A', 'kategori' => 'bahasa_inggris', 'jp' => 3, 'max' => 2, 'urutan' => 5],
            ['kode' => 'INF', 'kelompok' => 'A', 'kategori' => 'informatika', 'jp' => 2, 'max' => 2, 'urutan' => 6],
            ['kode' => 'SBD', 'kelompok' => 'A', 'kategori' => 'seni', 'jp' => 2, 'max' => 2, 'urutan' => 7],
            ['kode' => 'PJOK', 'kelompok' => 'A', 'kategori' => 'pjok', 'jp' => 2, 'max' => 2, 'urutan' => 8],
            ['kode' => 'IPAS', 'kelompok' => 'A', 'kategori' => 'ipas', 'jp' => 2, 'max' => 2, 'urutan' => 9],
            ['kode' => 'DDTKJ', 'kelompok' => 'B', 'kategori' => 'dasar_program', 'jp' => 8, 'max' => 4, 'urutan' => 10],
            ['kode' => 'PKK', 'kelompok' => 'B', 'kategori' => 'projek_kreatif', 'jp' => 2, 'max' => 2, 'urutan' => 11],
            ['kode' => 'BJW', 'kelompok' => 'C', 'kategori' => 'muatan_lokal', 'jp' => 2, 'max' => 2, 'urutan' => 12],
            ['kode' => 'KNU', 'kelompok' => 'C', 'kategori' => 'muatan_lokal', 'jp' => 1, 'max' => 1, 'urutan' => 13],
        ];

        foreach ($subjectsData as $sd) {
            $subject = Subject::where('kode_mapel', $sd['kode'])->first();
            if (!$subject) continue;

            CurriculumStructureSubject::firstOrCreate(
                [
                    'curriculum_structure_id' => $structure->id,
                    'subject_id' => $subject->id,
                ],
                [
                    'kelompok' => $sd['kelompok'],
                    'kategori' => $sd['kategori'],
                    'jp_per_minggu' => $sd['jp'],
                    'jp_per_tahun' => $sd['jp'] * 36,
                    'jp_per_semester' => $sd['jp'] * 18,
                    'min_consecutive_slots' => 1,
                    'max_consecutive_slots' => $sd['max'],
                    'semester_berlaku' => 'both',
                    'urutan' => $sd['urutan'],
                    'is_muatan_lokal' => $sd['kelompok'] == 'C',
                    'is_active' => true,
                ]
            );
        }

        $structure->recalculateTotals();

        $this->command->info('  → Curriculum Structure: Kelas X TKJ seeded (Total: ' . $structure->total_jp_per_minggu . ' JP/minggu)');
    }
}
