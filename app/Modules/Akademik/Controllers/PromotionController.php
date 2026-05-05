<?php

namespace App\Modules\Akademik\Controllers;

use App\Http\Controllers\Controller;

use App\Models\Student;
use App\Models\ClassRoom;
use Illuminate\Http\Request;

class PromotionController extends Controller
{
    public function index()
    {
        $classes = ClassRoom::withCount(['students' => function ($q) {
            $q->where('status', 'aktif');
        }])->where('is_active', true)->orderBy('tingkat')->orderBy('nama_kelas')->get();

        return view('promotion.index', compact('classes'));
    }

    public function show(Request $request)
    {
        $classId = $request->get('class_id');
        $class = ClassRoom::findOrFail($classId);
        $students = Student::where('class_id', $classId)
            ->where('status', 'aktif')
            ->orderBy('nama_lengkap')
            ->get();

        // Target classes (next tingkat)
        $nextTingkat = $class->tingkat + 1;
        $targetClasses = ClassRoom::where('tingkat', $nextTingkat)
            ->where('competency_skill_id', $class->competency_skill_id)
            ->where('is_active', true)
            ->orderBy('nama_kelas')
            ->get();

        return view('promotion.show', compact('class', 'students', 'targetClasses', 'nextTingkat'));
    }

    public function promote(Request $request)
    {
        $request->validate([
            'promotions' => 'required|array',
            'promotions.*.student_id' => 'required|exists:students,id',
            'promotions.*.action' => 'required|in:naik,tinggal,lulus,pindah',
            'promotions.*.target_class_id' => 'nullable|exists:classes,id',
        ]);

        $promoted = 0;
        $stayed = 0;
        $graduated = 0;

        foreach ($request->promotions as $data) {
            $student = Student::find($data['student_id']);
            if (!$student) continue;

            switch ($data['action']) {
                case 'naik':
                    if (!empty($data['target_class_id'])) {
                        $student->update(['class_id' => $data['target_class_id']]);
                        $promoted++;
                    }
                    break;
                case 'tinggal':
                    $stayed++;
                    break;
                case 'lulus':
                    $student->update(['status' => 'lulus', 'class_id' => null]);
                    $graduated++;
                    break;
                case 'pindah':
                    $student->update(['status' => 'pindah']);
                    break;
            }
        }

        return redirect()->route('promotion.index')
            ->with('success', "Proses selesai: {$promoted} naik kelas, {$stayed} tinggal, {$graduated} lulus.");
    }
}




