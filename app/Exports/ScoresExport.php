<?php

namespace App\Exports;

use App\Models\Student;
use App\Models\StudentScore;
use App\Models\AcademicYear;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class ScoresExport implements FromCollection, WithHeadings, WithTitle
{
    protected $classId;
    protected $subjectId;

    public function __construct($classId, $subjectId)
    {
        $this->classId = $classId;
        $this->subjectId = $subjectId;
    }

    public function collection()
    {
        $academicYear = AcademicYear::where('is_active', true)->first();
        $students = Student::where('class_id', $this->classId)
            ->where('status', 'aktif')
            ->orderBy('nama_lengkap')
            ->get();

        return $students->map(function ($student) use ($academicYear) {
            $scores = StudentScore::where('student_id', $student->id)
                ->where('subject_id', $this->subjectId)
                ->where('academic_year_id', $academicYear?->id)
                ->get();

            $tugas = $scores->where('jenis_penilaian', 'tugas')->first();
            $uts = $scores->where('jenis_penilaian', 'uts')->first();
            $uas = $scores->where('jenis_penilaian', 'uas')->first();
            $praktik = $scores->where('jenis_penilaian', 'praktik')->first();
            $nilaiArr = array_filter([$tugas?->nilai, $uts?->nilai, $uas?->nilai, $praktik?->nilai]);
            $rata = count($nilaiArr) ? round(array_sum($nilaiArr) / count($nilaiArr), 1) : null;

            return [
                $student->nis,
                $student->nama_lengkap,
                $tugas?->nilai ?? '',
                $uts?->nilai ?? '',
                $uas?->nilai ?? '',
                $praktik?->nilai ?? '',
                $rata ?? '',
            ];
        });
    }

    public function headings(): array
    {
        return ['NIS', 'Nama Siswa', 'Tugas', 'UTS', 'UAS', 'Praktik', 'Rata-rata'];
    }

    public function title(): string
    {
        return 'Nilai Siswa';
    }
}
