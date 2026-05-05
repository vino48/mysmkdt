<?php

namespace App\Modules\Akademik\Controllers\Schedule;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ScheduleApprovalController extends Controller
{
    /**
     * Dashboard approval jadwal (untuk Kepala Sekolah)
     */
    public function index(Request $request)
    {
        $academicYearId = $request->get('academic_year_id', AcademicYear::where('is_active', true)->first()?->id);

        // Count schedules by status
        $stats = Schedule::where('academic_year_id', $academicYearId)
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        $academicYears = AcademicYear::orderBy('tanggal_mulai', 'desc')->get();

        // Get published_by info (siapa yang submit)
        $submittedSchedules = Schedule::where('academic_year_id', $academicYearId)
            ->where('status', 'published')
            ->whereNull('approved_by')
            ->with('publisher')
            ->first();

        return view('akademik.schedule-approval.index', compact(
            'stats', 'academicYears', 'academicYearId', 'submittedSchedules'
        ));
    }

    /**
     * Approve jadwal (Kepala Sekolah)
     */
    public function approve(Request $request)
    {
        $request->validate([
            'academic_year_id' => 'required|exists:academic_years,id',
            'notes' => 'nullable|string|max:1000',
        ]);

        $count = Schedule::where('academic_year_id', $request->academic_year_id)
            ->where('status', 'published')
            ->whereNull('approved_by')
            ->update([
                'approved_by' => auth()->id(),
                'approved_at' => now(),
                'approval_notes' => $request->notes,
            ]);

        return back()->with('success', "{$count} jadwal berhasil disetujui oleh Kepala Sekolah.");
    }

    /**
     * Reject jadwal (Kepala Sekolah) - kembalikan ke draft
     */
    public function reject(Request $request)
    {
        $request->validate([
            'academic_year_id' => 'required|exists:academic_years,id',
            'notes' => 'required|string|max:1000',
        ]);

        $count = Schedule::where('academic_year_id', $request->academic_year_id)
            ->where('status', 'published')
            ->whereNull('approved_by')
            ->update([
                'status' => 'draft',
                'published_by' => null,
                'published_at' => null,
                'approval_notes' => $request->notes,
            ]);

        return back()->with('success', "{$count} jadwal ditolak dan dikembalikan ke draft. Catatan: {$request->notes}");
    }
}
