<?php

namespace App\Http\Controllers;

use App\Exports\StudentsExport;
use App\Exports\ScoresExport;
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
}
