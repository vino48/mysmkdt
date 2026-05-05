<?php

namespace App\Modules\Akademik\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use App\Models\AcademicYear;
use App\Models\ClassRoom;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        $academicYear = AcademicYear::where('is_active', true)->first();
        $classes = ClassRoom::where('is_active', true)->orderBy('nama_kelas')->get();
        $selectedClassId = $request->get('class_id', $classes->first()?->id);

        $schedules = collect();
        $selectedClass = null;

        if ($selectedClassId && $academicYear) {
            $selectedClass = ClassRoom::find($selectedClassId);
            $schedules = Schedule::with(['subject', 'teacher'])
                ->where('academic_year_id', $academicYear->id)
                ->where('class_id', $selectedClassId)
                ->orderByRaw("CASE hari WHEN 'Sabtu' THEN 1 WHEN 'Ahad' THEN 2 WHEN 'Senin' THEN 3 WHEN 'Selasa' THEN 4 WHEN 'Rabu' THEN 5 WHEN 'Kamis' THEN 6 END")
                ->orderBy('jam_ke')
                ->get();
        }

        $days = ['Sabtu', 'Ahad', 'Senin', 'Selasa', 'Rabu', 'Kamis'];

        return view('schedules.index', compact('classes', 'schedules', 'selectedClassId', 'selectedClass', 'academicYear', 'days'));
    }

    public function create(Request $request)
    {
        $academicYear = AcademicYear::where('is_active', true)->first();
        $classes = ClassRoom::where('is_active', true)->orderBy('nama_kelas')->get();
        $subjects = Subject::where('is_active', true)->orderBy('nama_mapel')->get();
        $teachers = User::orderBy('nama_lengkap')->get();

        return view('schedules.form', compact('academicYear', 'classes', 'subjects', 'teachers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'academic_year_id' => 'required|exists:academic_years,id',
            'class_id' => 'required|exists:classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'required|exists:users,id',
            'hari' => 'required|in:Sabtu,Ahad,Senin,Selasa,Rabu,Kamis',
            'jam_ke' => 'required|integer|min:1|max:8',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
        ]);

        Schedule::create($validated);
        return redirect()->route('schedules.index', ['class_id' => $validated['class_id']])->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function edit(Schedule $schedule)
    {
        $academicYear = AcademicYear::where('is_active', true)->first();
        $classes = ClassRoom::where('is_active', true)->orderBy('nama_kelas')->get();
        $subjects = Subject::where('is_active', true)->orderBy('nama_mapel')->get();
        $teachers = User::orderBy('nama_lengkap')->get();

        return view('schedules.form', compact('schedule', 'academicYear', 'classes', 'subjects', 'teachers'));
    }

    public function update(Request $request, Schedule $schedule)
    {
        $validated = $request->validate([
            'academic_year_id' => 'required|exists:academic_years,id',
            'class_id' => 'required|exists:classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'required|exists:users,id',
            'hari' => 'required|in:Sabtu,Ahad,Senin,Selasa,Rabu,Kamis',
            'jam_ke' => 'required|integer|min:1|max:8',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
        ]);

        $schedule->update($validated);
        return redirect()->route('schedules.index', ['class_id' => $validated['class_id']])->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function destroy(Schedule $schedule)
    {
        $classId = $schedule->class_id;
        $schedule->delete();
        return redirect()->route('schedules.index', ['class_id' => $classId])->with('success', 'Jadwal berhasil dihapus.');
    }
}



