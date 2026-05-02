<?php

namespace App\Http\Controllers;

use App\Exports\StudentsExport;
use App\Exports\ScoresExport;
use App\Exports\TeachersExport;
use App\Exports\ViolationsExport;
use App\Exports\AchievementsExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;

class ExportController extends Controller
{
    public function students(Request $request)
    {
        $classId = $request->get('class_id');
        $filename = $classId ? 'siswa-kelas-' . $classId . '.xlsx' : 'data-siswa.xlsx';

        return Excel::download(new StudentsExport($classId), $filename);
    }

    public function scores(Request $request)
    {
        $request->validate([
            'class_id' => 'required',
            'subject_id' => 'required',
        ]);

        return Excel::download(
            new ScoresExport($request->class_id, $request->subject_id),
            'nilai-siswa.xlsx'
        );
    }

    public function teachers()
    {
        return Excel::download(new TeachersExport(), 'data-guru-' . now()->format('Y-m-d') . '.xlsx');
    }

    public function violations(Request $request)
    {
        $filters = $request->only(['kategori', 'status']);
        return Excel::download(new ViolationsExport($filters), 'data-pelanggaran-' . now()->format('Y-m-d') . '.xlsx');
    }

    public function achievements(Request $request)
    {
        $filters = $request->only(['jenis', 'tingkat']);
        return Excel::download(new AchievementsExport($filters), 'data-prestasi-' . now()->format('Y-m-d') . '.xlsx');
    }
}
