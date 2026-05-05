<?php

namespace App\Modules\BK\Controllers;

use App\Http\Controllers\Controller;

use App\Models\CounselingRecord;
use App\Models\Student;
use App\Models\ClassRoom;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CounselingReportController extends Controller
{
    public function recap(Request $request)
    {
        $bulan = $request->get('bulan', Carbon::now()->format('Y-m'));
        $startDate = Carbon::parse($bulan . '-01');
        $endDate = $startDate->copy()->endOfMonth();

        $records = CounselingRecord::with(['student.classRoom'])
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->get();

        $stats = [
            'total' => $records->count(),
            'open' => $records->where('status', 'open')->count(),
            'in_progress' => $records->where('status', 'in_progress')->count(),
            'closed' => $records->where('status', 'closed')->count(),
        ];

        $byJenis = $records->groupBy('jenis_bimbingan')->map->count();
        $byKelas = $records->groupBy(fn($r) => $r->student->classRoom->nama_kelas ?? 'Lainnya')->map->count()->sortDesc();

        // Siswa dengan kasus terbanyak
        $topStudents = $records->groupBy('student_id')
            ->map(fn($items) => ['student' => $items->first()->student, 'count' => $items->count()])
            ->sortByDesc('count')
            ->take(5);

        return view('counseling.recap', compact('bulan', 'stats', 'byJenis', 'byKelas', 'topStudents'));
    }

    public function followUp()
    {
        $openCases = CounselingRecord::with(['student.classRoom'])
            ->whereIn('status', ['open', 'in_progress'])
            ->orderBy('tanggal')
            ->get();

        return view('counseling.follow-up', compact('openCases'));
    }
}

