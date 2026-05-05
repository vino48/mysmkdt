<?php

namespace App\Modules\Kepegawaian\Controllers;

use App\Http\Controllers\Controller;
use App\Models\{
    KpiCriteria,
    TeacherKpiScore,
    KpiMonitoringLog,
    TeachingDeviceCompleteness,
    TeachingImplementationMonitoring,
    KpiTarget
};
use App\Services\KpiMonitoringService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class KpiMonitoringController extends Controller
{
    protected $kpiService;

    public function __construct(KpiMonitoringService $kpiService)
    {
        $this->kpiService = $kpiService;
    }

    /**
     * Get KPI dashboard for Waka Kurikulum
     */
    public function getDashboard(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'academic_year_id' => 'required|exists:academic_years,id',
            'semester' => 'required|in:ganjil,genap',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $dashboard = $this->kpiService->getKpiDashboard(
            $request->academic_year_id,
            $request->semester
        );

        return response()->json([
            'success' => true,
            'data' => $dashboard,
        ]);
    }

    /**
     * Get teacher KPI detail
     */
    public function getTeacherKpi(Request $request, int $teacherId)
    {
        $validator = Validator::make($request->all(), [
            'academic_year_id' => 'required|exists:academic_years,id',
            'semester' => 'required|in:ganjil,genap',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $kpiData = $this->kpiService->calculateKpiScore(
            $teacherId,
            $request->academic_year_id,
            $request->semester
        );

        $deviceCompleteness = TeachingDeviceCompleteness::where('teacher_id', $teacherId)
            ->where('academic_year_id', $request->academic_year_id)
            ->with(['subject'])
            ->get();

        $implementationMonitoring = TeachingImplementationMonitoring::where('teacher_id', $teacherId)
            ->where('academic_year_id', $request->academic_year_id)
            ->where('semester', $request->semester)
            ->with(['subject', 'classRoom'])
            ->get();

        $logs = KpiMonitoringLog::where('teacher_id', $teacherId)
            ->where('academic_year_id', $request->academic_year_id)
            ->where('semester', $request->semester)
            ->orderBy('logged_at', 'desc')
            ->limit(50)
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'kpi_summary' => $kpiData,
                'device_completeness' => $deviceCompleteness,
                'implementation_monitoring' => $implementationMonitoring,
                'recent_logs' => $logs,
            ],
        ]);
    }

    /**
     * Calculate device completeness for a teacher
     */
    public function calculateDeviceCompleteness(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'teacher_id' => 'required|exists:users,id',
            'subject_id' => 'required|exists:subjects,id',
            'academic_year_id' => 'required|exists:academic_years,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $result = $this->kpiService->calculateDeviceCompleteness(
            $request->teacher_id,
            $request->subject_id,
            $request->academic_year_id
        );

        return response()->json([
            'success' => true,
            'data' => $result,
        ]);
    }

    /**
     * Calculate implementation monitoring
     */
    public function calculateImplementationMonitoring(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'teacher_id' => 'required|exists:users,id',
            'subject_id' => 'required|exists:subjects,id',
            'class_id' => 'required|exists:class_rooms,id',
            'academic_year_id' => 'required|exists:academic_years,id',
            'semester' => 'required|in:ganjil,genap',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $result = $this->kpiService->calculateImplementationMonitoring(
            $request->teacher_id,
            $request->subject_id,
            $request->class_id,
            $request->academic_year_id,
            $request->semester
        );

        return response()->json([
            'success' => true,
            'data' => $result,
        ]);
    }

    /**
     * Recalculate all KPI scores
     */
    public function recalculateAll(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'academic_year_id' => 'required|exists:academic_years,id',
            'semester' => 'required|in:ganjil,genap',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $dashboard = $this->kpiService->getKpiDashboard(
            $request->academic_year_id,
            $request->semester
        );

        return response()->json([
            'success' => true,
            'message' => 'KPI scores recalculated successfully',
            'data' => $dashboard,
        ]);
    }

    /**
     * Get KPI criteria
     */
    public function getCriteria()
    {
        $criteria = KpiCriteria::active()->get();

        return response()->json([
            'success' => true,
            'data' => $criteria,
        ]);
    }

    /**
     * Store/Update KPI criteria
     */
    public function storeCriteria(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'code' => 'required|string|max:20|unique:kpi_criteria,code,' . $request->id,
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'required|in:perangkat_ajar,jadwal,penilaian,rapor,kehadiran',
            'weight' => 'required|integer|min:0|max:100',
            'max_score' => 'required|integer|min:0|max:100',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $criteria = KpiCriteria::updateOrCreate(
            ['id' => $request->id],
            $request->only(['code', 'name', 'description', 'category', 'weight', 'max_score', 'is_active'])
        );

        return response()->json([
            'success' => true,
            'message' => 'KPI criteria saved successfully',
            'data' => $criteria,
        ]);
    }

    /**
     * Get KPI targets
     */
    public function getTargets(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'academic_year_id' => 'required|exists:academic_years,id',
            'semester' => 'required|in:ganjil,genap',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $targets = KpiTarget::where('academic_year_id', $request->academic_year_id)
            ->where('semester', $request->semester)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $targets,
        ]);
    }

    /**
     * Store/Update KPI target
     */
    public function storeTarget(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'academic_year_id' => 'required|exists:academic_years,id',
            'semester' => 'required|in:ganjil,genap',
            'category' => 'required|in:perangkat_ajar,jadwal,penilaian,rapor,kehadiran',
            'target_score' => 'required|integer|min:0|max:100',
            'description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $target = KpiTarget::updateOrCreate(
            [
                'academic_year_id' => $request->academic_year_id,
                'semester' => $request->semester,
                'category' => $request->category,
            ],
            [
                'target_score' => $request->target_score,
                'description' => $request->description,
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'KPI target saved successfully',
            'data' => $target,
        ]);
    }

    /**
     * Get monitoring logs
     */
    public function getLogs(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'teacher_id' => 'nullable|exists:users,id',
            'academic_year_id' => 'required|exists:academic_years,id',
            'semester' => 'required|in:ganjil,genap',
            'category' => 'nullable|in:perangkat_ajar,jadwal,penilaian,rapor,kehadiran',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $query = KpiMonitoringLog::with(['teacher', 'academicYear'])
            ->where('academic_year_id', $request->academic_year_id)
            ->where('semester', $request->semester);

        if ($request->teacher_id) {
            $query->where('teacher_id', $request->teacher_id);
        }

        if ($request->category) {
            $query->where('category', $request->category);
        }

        $logs = $query->orderBy('logged_at', 'desc')
            ->paginate(50);

        return response()->json([
            'success' => true,
            'data' => $logs,
        ]);
    }

    /**
     * Get incomplete device completeness
     */
    public function getIncompleteDevices(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'academic_year_id' => 'required|exists:academic_years,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $incomplete = TeachingDeviceCompleteness::with(['teacher', 'subject'])
            ->where('academic_year_id', $request->academic_year_id)
            ->where('completeness_percentage', '<', 100)
            ->orderBy('completeness_percentage', 'asc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $incomplete,
        ]);
    }

    /**
     * Get teacher performance summary
     */
    public function getPerformanceSummary(Request $request, int $teacherId)
    {
        $validator = Validator::make($request->all(), [
            'academic_year_id' => 'required|exists:academic_years,id',
            'semester' => 'required|in:ganjil,genap',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $kpiScores = TeacherKpiScore::with('criteria')
            ->where('teacher_id', $teacherId)
            ->where('academic_year_id', $request->academic_year_id)
            ->where('semester', $request->semester)
            ->get();

        $totalWeightedScore = 0;
        $totalWeight = 0;

        foreach ($kpiScores as $score) {
            $weightedScore = ($score->score * $score->criteria->weight) / 100;
            $totalWeightedScore += $weightedScore;
            $totalWeight += $score->criteria->weight;
        }

        $finalScore = $totalWeight > 0 ? round($totalWeightedScore) : 0;

        return response()->json([
            'success' => true,
            'data' => [
                'teacher_id' => $teacherId,
                'final_score' => $finalScore,
                'criteria_scores' => $kpiScores,
                'status' => $this->getKpiStatus($finalScore),
            ],
        ]);
    }

    private function getKpiStatus(int $score): string
    {
        if ($score >= 90) return 'excellent';
        if ($score >= 80) return 'good';
        if ($score >= 70) return 'satisfactory';
        if ($score >= 60) return 'needs_improvement';
        return 'poor';
    }
}
