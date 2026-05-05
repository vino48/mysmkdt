<?php

namespace App\Modules\Akademik\Controllers;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\CbtResult;
use App\Models\Student;
use App\Services\CbtApiService;
use Illuminate\Http\Request;

class CbtResultController extends Controller
{
    public function sync(Request $request, CbtApiService $service)
    {
        $validated = $request->validate([
            'class_id' => 'required|exists:classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'academic_year_id' => 'required|exists:academic_years,id',
        ]);

        $academicYear = AcademicYear::findOrFail($validated['academic_year_id']);
        $semester = $academicYear->semester;

        $results = $service->syncResults(
            $validated['academic_year_id'],
            $semester,
            $validated['subject_id'],
            $validated['class_id'],
            auth()->id()
        );

        $saved = 0;
        foreach ($results as $item) {
            CbtResult::updateOrCreate(
                [
                    'student_id' => $item['student_id'],
                    'subject_id' => $item['subject_id'],
                    'academic_year_id' => $item['academic_year_id'],
                    'semester' => $item['semester'],
                    'jenis_penilaian' => $item['jenis_penilaian'],
                ],
                [
                    'nilai' => $item['nilai'],
                    'source' => $item['source'],
                    'payload' => $item['payload'],
                    'imported_at' => $item['imported_at'],
                ]
            );
            $saved++;
        }

        return back()->with('success', "Sinkronisasi CBT selesai. {$saved} nilai UTS/UAS berhasil disimpan.");
    }
}
