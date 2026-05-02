<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\AcademicYear;

class MyScheduleController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $academicYear = AcademicYear::where('is_active', true)->first();

        $schedules = Schedule::with(['subject', 'classRoom'])
            ->where('teacher_id', $user->id)
            ->where('academic_year_id', $academicYear?->id)
            ->where('is_active', true)
            ->orderByRaw("CASE hari WHEN 'Sabtu' THEN 1 WHEN 'Ahad' THEN 2 WHEN 'Senin' THEN 3 WHEN 'Selasa' THEN 4 WHEN 'Rabu' THEN 5 WHEN 'Kamis' THEN 6 END")
            ->orderBy('jam_ke')
            ->get();

        $totalJam = $schedules->count();
        $totalKelas = $schedules->pluck('class_id')->unique()->count();
        $totalMapel = $schedules->pluck('subject_id')->unique()->count();

        return view('my-schedule.index', compact('schedules', 'academicYear', 'totalJam', 'totalKelas', 'totalMapel'));
    }
}
