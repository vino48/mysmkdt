<?php

namespace App\Modules\Akademik\Controllers\Workload;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\TeacherWorkloadSummary;
use App\Models\User;
use App\Modules\Akademik\Services\WorkloadAllocationService;
use Illuminate\Http\Request;

class WorkloadDashboardController extends Controller
{
    protected WorkloadAllocationService $service;

    public function __construct(WorkloadAllocationService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $academicYearId = $request->get('academic_year_id', AcademicYear::where('is_active', true)->first()?->id);

        // Get statistics
        $statistics = $this->service->getWorkloadStatistics($academicYearId);

        // Get teacher summaries
        $summaries = TeacherWorkloadSummary::with('teacher')
            ->where('academic_year_id', $academicYearId)
            ->orderBy('grand_total_hours', 'desc')
            ->get();

        // Group by status
        $underLoad = $summaries->where('status', 'under_load');
        $normal = $summaries->where('status', 'normal');
        $overLoad = $summaries->where('status', 'over_load');

        $selectedAcademicYear = AcademicYear::find($academicYearId) ?? AcademicYear::where('is_active', true)->first();
        $academicYears = AcademicYear::orderBy('tanggal_mulai', 'desc')->get();

        // Prepare stats for view
        $stats = [
            'total_teachers' => $summaries->count(),
            'total_hours' => $summaries->sum('grand_total_hours'),
            'avg_hours' => $summaries->avg('grand_total_hours') ?? 0,
            'active_allocations' => $statistics['active_allocations'] ?? 0,
            'underload_count' => $underLoad->count(),
            'normal_count' => $normal->count(),
            'overload_count' => $overLoad->count(),
            'draft_count' => $statistics['draft'] ?? 0,
            'submitted_count' => $statistics['submitted'] ?? 0,
            'approved_count' => $statistics['approved'] ?? 0,
            'active_count' => $statistics['active'] ?? 0,
        ];

        // Top 10 teachers - keep as collection with teacher relationship
        $topTeachers = $summaries->take(10);

        return view('akademik.workload.dashboard', compact(
            'stats',
            'selectedAcademicYear',
            'academicYears',
            'topTeachers'
        ));
    }

    public function teacherDetail(Request $request, User $teacher)
    {
        $academicYearId = $request->get('academic_year_id', AcademicYear::where('is_active', true)->first()?->id);

        $details = $this->service->getTeacherWorkloadDetails($teacher->id, $academicYearId);

        $academicYears = AcademicYear::orderBy('tahun_mulai', 'desc')->get();

        return view('akademik.workload.teacher-detail', compact(
            'teacher',
            'details',
            'academicYears',
            'academicYearId'
        ));
    }

    public function recalculate(Request $request)
    {
        $academicYearId = $request->get('academic_year_id', AcademicYear::where('is_active', true)->first()?->id);

        try {
            $count = $this->service->recalculateAllWorkloads($academicYearId);

            return back()->with('success', "Berhasil menghitung ulang beban mengajar {$count} guru");
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghitung ulang: ' . $e->getMessage());
        }
    }

    public function export(Request $request)
    {
        $academicYearId = $request->get('academic_year_id', AcademicYear::where('is_active', true)->first()?->id);

        $summaries = TeacherWorkloadSummary::with(['teacher', 'academicYear'])
            ->where('academic_year_id', $academicYearId)
            ->orderBy('grand_total_hours', 'desc')
            ->get();

        // Export to Excel (you can use Laravel Excel package)
        // For now, return JSON
        return response()->json($summaries);
    }
}
