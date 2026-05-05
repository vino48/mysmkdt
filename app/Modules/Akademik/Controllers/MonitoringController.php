<?php

namespace App\Modules\Akademik\Controllers;

use App\Http\Controllers\Controller;

use App\Models\TeachingJournal;
use App\Models\LessonPlan;
use App\Models\User;
use App\Models\Schedule;
use App\Models\AcademicYear;
use Carbon\Carbon;
use Illuminate\Http\Request;

class MonitoringController extends Controller
{
    public function index(Request $request)
    {
        $bulan = $request->get('bulan', Carbon::now()->format('Y-m'));
        $startDate = Carbon::parse($bulan . '-01');
        $endDate = $startDate->copy()->endOfMonth();
        $academicYear = AcademicYear::where('is_active', true)->first();

        // Semua guru yang punya jadwal
        $teachers = User::whereHas('schedules', function ($q) use ($academicYear) {
            $q->where('academic_year_id', $academicYear?->id)->where('is_active', true);
        })->orderBy('nama_lengkap')->get();

        // Hitung jurnal per guru
        $journalCounts = TeachingJournal::whereBetween('tanggal', [$startDate, $endDate])
            ->selectRaw('teacher_id, count(*) as total')
            ->groupBy('teacher_id')
            ->pluck('total', 'teacher_id');

        // Hitung RPP per guru
        $rppCounts = LessonPlan::where('academic_year_id', $academicYear?->id)
            ->selectRaw('teacher_id, count(*) as total')
            ->groupBy('teacher_id')
            ->pluck('total', 'teacher_id');

        // Hitung jadwal per guru (expected journals per month)
        $scheduleCounts = Schedule::where('academic_year_id', $academicYear?->id)
            ->where('is_active', true)
            ->selectRaw('teacher_id, count(*) as total')
            ->groupBy('teacher_id')
            ->pluck('total', 'teacher_id');

        return view('monitoring.index', compact('teachers', 'journalCounts', 'rppCounts', 'scheduleCounts', 'bulan'));
    }

    public function show(Request $request, $teacherId)
    {
        $teacher = User::findOrFail($teacherId);
        $bulan = $request->get('bulan', \Carbon\Carbon::now()->format('Y-m'));
        $startDate = \Carbon\Carbon::parse($bulan . '-01');
        $endDate = $startDate->copy()->endOfMonth();

        $journals = TeachingJournal::with(['schedule.subject', 'schedule.classRoom'])
            ->where('teacher_id', $teacherId)
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->orderByDesc('tanggal')
            ->get();

        $lessonPlans = LessonPlan::with(['subject', 'classRoom'])
            ->where('teacher_id', $teacherId)
            ->orderByDesc('created_at')
            ->get();

        return view('monitoring.show', compact('teacher', 'journals', 'lessonPlans', 'bulan'));
    }
}




