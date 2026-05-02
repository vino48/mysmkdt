<?php

namespace App\Imports;

use App\Models\Schedule;
use App\Models\AcademicYear;
use App\Models\ClassRoom;
use App\Models\Subject;
use App\Models\User;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Collection;

class ScheduleImport implements ToCollection, WithHeadingRow
{
    /**
     * Expected Excel columns:
     * hari | jam_ke | jam_mulai | jam_selesai | kelas | kode_mapel | kode_guru
     *
     * kode_guru = kode_guru_legacy (1-111) dari jadwal Excel lama
     */
    public function collection(Collection $rows)
    {
        $academicYear = AcademicYear::where('is_active', true)->firstOrFail();

        foreach ($rows as $row) {
            if (empty($row['hari']) || empty($row['kelas'])) {
                continue;
            }

            $class = ClassRoom::where('nama_kelas', trim($row['kelas']))->first();
            $subject = Subject::where('kode_mapel', trim($row['kode_mapel']))->first();

            // Cari guru by kode_guru_legacy atau by nama
            $teacher = null;
            if (!empty($row['kode_guru'])) {
                $teacher = User::where('kode_guru_legacy', (int) $row['kode_guru'])->first();
            }
            if (!$teacher && !empty($row['nama_guru'])) {
                $teacher = User::where('nama_lengkap', 'like', '%' . trim($row['nama_guru']) . '%')->first();
            }

            if (!$class || !$subject || !$teacher) {
                continue; // Skip row jika data tidak ditemukan
            }

            Schedule::updateOrCreate(
                [
                    'academic_year_id' => $academicYear->id,
                    'class_id' => $class->id,
                    'hari' => trim($row['hari']),
                    'jam_ke' => (int) $row['jam_ke'],
                ],
                [
                    'subject_id' => $subject->id,
                    'teacher_id' => $teacher->id,
                    'jam_mulai' => $row['jam_mulai'] ?? '07:00',
                    'jam_selesai' => $row['jam_selesai'] ?? '07:45',
                    'is_active' => true,
                ]
            );
        }
    }
}
