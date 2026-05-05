<?php

namespace App\Modules\Akademik\Controllers\Workload;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\ClassRoom;
use App\Models\Subject;
use App\Models\TeacherWorkloadAllocation;
use App\Models\User;
use App\Modules\Akademik\Services\WorkloadAllocationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WorkloadAllocationController extends Controller
{
    protected WorkloadAllocationService $service;

    public function __construct(WorkloadAllocationService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $academicYearId = $request->get('academic_year_id', AcademicYear::where('is_active', true)->first()?->id);
        $teacherId = $request->get('teacher_id');
        $status = $request->get('status');

        $query = TeacherWorkloadAllocation::with(['teacher', 'subject', 'classRoom'])
            ->where('academic_year_id', $academicYearId);

        if ($teacherId) {
            $query->where('teacher_id', $teacherId);
        }

        if ($status) {
            $query->where('status', $status);
        }

        $allocations = $query->latest()->paginate(20);

        // Summary
        $summary = [
            'total' => TeacherWorkloadAllocation::where('academic_year_id', $academicYearId)->count(),
            'draft' => TeacherWorkloadAllocation::where('academic_year_id', $academicYearId)->where('status', 'draft')->count(),
            'submitted' => TeacherWorkloadAllocation::where('academic_year_id', $academicYearId)->where('status', 'submitted')->count(),
            'active' => TeacherWorkloadAllocation::where('academic_year_id', $academicYearId)->where('status', 'active')->count(),
        ];

        $academicYears = AcademicYear::orderBy('tanggal_mulai', 'desc')->get();
        $teachers = User::role('guru_mapel')->orderBy('name')->get();

        return view('akademik.workload.index', compact(
            'allocations',
            'academicYears',
            'teachers',
            'summary'
        ));
    }

    public function create()
    {
        $academicYears = AcademicYear::orderBy('tanggal_mulai', 'desc')->get();
        $teachers = User::role('guru_mapel')->orderBy('name')->get();
        $subjects = Subject::where('is_active', true)->orderBy('name')->get();
        $classRooms = ClassRoom::orderBy('name')->get();

        return view('akademik.workload.form', compact(
            'academicYears',
            'teachers',
            'subjects',
            'classRooms'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'academic_year_id' => 'required|exists:academic_years,id',
            'teacher_id' => 'required|exists:users,id',
            'subject_id' => 'required|exists:subjects,id',
            'class_room_id' => 'required|exists:class_rooms,id',
            'allocated_hours' => 'required|integer|min:1|max:48',
            'allocation_type' => 'required|in:regular,p5,pkl',
            'notes' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            $validated['created_by'] = auth()->id();
            $validated['status'] = 'draft';

            $allocation = TeacherWorkloadAllocation::create($validated);

            // Recalculate workload
            $this->service->calculateTeacherWorkload(
                $validated['teacher_id'],
                $validated['academic_year_id']
            );

            DB::commit();

            return redirect()
                ->route('akademik.workload.index')
                ->with('success', 'Alokasi jam mengajar berhasil ditambahkan');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->withInput()
                ->with('error', 'Gagal menambahkan alokasi: ' . $e->getMessage());
        }
    }

    public function edit(TeacherWorkloadAllocation $allocation)
    {
        if (!$allocation->canBeEdited()) {
            return redirect()
                ->route('akademik.workload.index')
                ->with('error', 'Alokasi tidak dapat diedit karena sudah disetujui');
        }

        $academicYears = AcademicYear::orderBy('tanggal_mulai', 'desc')->get();
        $teachers = User::role('guru_mapel')->orderBy('name')->get();
        $subjects = Subject::where('is_active', true)->orderBy('name')->get();
        $classRooms = ClassRoom::orderBy('name')->get();

        return view('akademik.workload.form', compact(
            'allocation',
            'academicYears',
            'teachers',
            'subjects',
            'classRooms'
        ));
    }

    public function update(Request $request, TeacherWorkloadAllocation $allocation)
    {
        if (!$allocation->canBeEdited()) {
            return redirect()
                ->route('akademik.workload.index')
                ->with('error', 'Alokasi tidak dapat diedit karena sudah disetujui');
        }

        $validated = $request->validate([
            'academic_year_id' => 'required|exists:academic_years,id',
            'teacher_id' => 'required|exists:users,id',
            'subject_id' => 'required|exists:subjects,id',
            'class_room_id' => 'required|exists:classes,id',
            'allocated_hours' => 'required|integer|min:1|max:40',
            'allocation_type' => 'required|in:regular,p5,pkl_supervision,extracurricular',
            'notes' => 'nullable|string',
        ]);

        // Check conflicts
        $validated['id'] = $allocation->id;
        $conflicts = $this->service->checkAllocationConflict($validated);
        $hasError = collect($conflicts)->where('severity', 'error')->isNotEmpty();

        if ($hasError) {
            return back()
                ->withInput()
                ->with('error', 'Terjadi konflik: ' . $conflicts[0]['message']);
        }

        DB::beginTransaction();
        try {
            $allocation->update($validated);

            // Recalculate workload
            $this->service->calculateTeacherWorkload(
                $validated['teacher_id'],
                $validated['academic_year_id']
            );

            DB::commit();

            return redirect()
                ->route('akademik.workload.index')
                ->with('success', 'Alokasi jam mengajar berhasil diperbarui');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->withInput()
                ->with('error', 'Gagal memperbarui alokasi: ' . $e->getMessage());
        }
    }

    public function destroy(TeacherWorkloadAllocation $allocation)
    {
        if (!$allocation->canBeEdited()) {
            return back()->with('error', 'Alokasi tidak dapat dihapus karena sudah disetujui');
        }

        DB::beginTransaction();
        try {
            $teacherId = $allocation->teacher_id;
            $academicYearId = $allocation->academic_year_id;

            $allocation->delete();

            // Recalculate workload
            $this->service->calculateTeacherWorkload($teacherId, $academicYearId);

            DB::commit();

            return back()->with('success', 'Alokasi jam mengajar berhasil dihapus');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menghapus alokasi: ' . $e->getMessage());
        }
    }

    public function submit(TeacherWorkloadAllocation $allocation)
    {
        if (!$allocation->canBeSubmitted()) {
            return back()->with('error', 'Alokasi tidak dapat disubmit');
        }

        if ($allocation->submit()) {
            return back()->with('success', 'Alokasi berhasil disubmit untuk approval');
        }

        return back()->with('error', 'Gagal submit alokasi');
    }

    public function approve(TeacherWorkloadAllocation $allocation)
    {
        if (!$allocation->canBeApproved()) {
            return back()->with('error', 'Alokasi tidak dapat disetujui');
        }

        if ($allocation->approve(auth()->id())) {
            // Recalculate workload
            $this->service->calculateTeacherWorkload(
                $allocation->teacher_id,
                $allocation->academic_year_id
            );

            return back()->with('success', 'Alokasi berhasil disetujui');
        }

        return back()->with('error', 'Gagal menyetujui alokasi');
    }

    public function reject(Request $request, TeacherWorkloadAllocation $allocation)
    {
        $request->validate([
            'rejection_reason' => 'required|string|min:10',
        ]);

        if (!$allocation->canBeApproved()) {
            return back()->with('error', 'Alokasi tidak dapat ditolak');
        }

        if ($allocation->reject(auth()->id(), $request->rejection_reason)) {
            return back()->with('success', 'Alokasi berhasil ditolak');
        }

        return back()->with('error', 'Gagal menolak alokasi');
    }

    public function activate(TeacherWorkloadAllocation $allocation)
    {
        if (!$allocation->canBeActivated()) {
            return back()->with('error', 'Alokasi tidak dapat diaktifkan');
        }

        if ($allocation->activate()) {
            return back()->with('success', 'Alokasi berhasil diaktifkan');
        }

        return back()->with('error', 'Gagal mengaktifkan alokasi');
    }

    public function bulkSubmit(Request $request)
    {
        $request->validate([
            'allocation_ids' => 'required|array',
            'allocation_ids.*' => 'exists:teacher_workload_allocations,id',
        ]);

        $count = 0;
        foreach ($request->allocation_ids as $id) {
            $allocation = TeacherWorkloadAllocation::find($id);
            if ($allocation && $allocation->canBeSubmitted()) {
                $allocation->submit();
                $count++;
            }
        }

        return back()->with('success', "{$count} alokasi berhasil disubmit");
    }

    public function bulkApprove(Request $request)
    {
        $request->validate([
            'allocation_ids' => 'required|array',
            'allocation_ids.*' => 'exists:teacher_workload_allocations,id',
        ]);

        $count = 0;
        DB::beginTransaction();
        try {
            foreach ($request->allocation_ids as $id) {
                $allocation = TeacherWorkloadAllocation::find($id);
                if ($allocation && $allocation->canBeApproved()) {
                    $allocation->approve(auth()->id());
                    
                    // Recalculate workload
                    $this->service->calculateTeacherWorkload(
                        $allocation->teacher_id,
                        $allocation->academic_year_id
                    );
                    
                    $count++;
                }
            }

            DB::commit();
            return back()->with('success', "{$count} alokasi berhasil disetujui");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menyetujui alokasi: ' . $e->getMessage());
        }
    }

    public function checkConflict(Request $request)
    {
        $validated = $request->validate([
            'academic_year_id' => 'required|exists:academic_years,id',
            'teacher_id' => 'required|exists:users,id',
            'subject_id' => 'required|exists:subjects,id',
            'class_room_id' => 'required|exists:classes,id',
            'allocated_hours' => 'required|integer|min:1|max:40',
            'id' => 'nullable|exists:teacher_workload_allocations,id',
        ]);

        $conflicts = $this->service->checkAllocationConflict($validated);

        return response()->json([
            'has_conflict' => !empty($conflicts),
            'conflicts' => $conflicts,
        ]);
    }
}
