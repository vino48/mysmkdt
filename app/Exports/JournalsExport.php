<?php

namespace App\Exports;

use App\Models\TeachingJournal;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class JournalsExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected $filters;

    public function __construct($filters = [])
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $query = TeachingJournal::with(['teacher', 'schedule.subject', 'schedule.classRoom']);

        if (!empty($this->filters['teacher_id'])) {
            $query->where('teacher_id', $this->filters['teacher_id']);
        }

        return $query->orderByDesc('tanggal')->get();
    }

    public function headings(): array
    {
        return ['Tanggal', 'Guru', 'Mata Pelajaran', 'Kelas', 'Materi Ajar', 'Kegiatan Pembelajaran', 'Catatan', 'Siswa Tidak Hadir'];
    }

    public function map($journal): array
    {
        return [
            $journal->tanggal->format('d/m/Y'),
            $journal->teacher->nama_lengkap ?? '-',
            $journal->schedule->subject->nama_mapel ?? '-',
            $journal->schedule->classRoom->nama_kelas ?? '-',
            $journal->materi_ajar,
            $journal->kegiatan_pembelajaran,
            $journal->catatan,
            $journal->siswa_tidak_hadir,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [1 => ['font' => ['bold' => true, 'size' => 11]]];
    }
}
