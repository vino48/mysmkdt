<?php

namespace App\Modules\Akademik\Controllers;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\TeacherAvailability;
use App\Models\TeacherAvailabilityDetail;
use App\Models\User;
use Illuminate\Http\Request;

class TeacherAvailabilityController extends Controller
{
    /**
     * Dashboard kesanggupan mengajar (untuk Waka Kurikulum)
     * Menampilkan semua guru dan status kesanggupan mereka
     */
    public function index(Request $request)
    {
        $academicYearId = $request->get('academic_year_id', AcademicYear::where('is_active', true)->first()?->id);

        $availabilities = TeacherAvailability::with(['teacher', 'details', 'approver'])
            ->when($academicYearId, fn($q) => $q->where('academic_year_id', $academicYearId))
            ->orderBy('status')
            ->get();

        // Guru yang belum mengisi
        $teacherIds = $availabilities->pluck('teacher_id')->toArray();
        $teachersWithoutAvailability = User::whereNotIn('id', $teacherIds)
            ->whereHas('roles', fn($q) => $q->whereIn('name', ['guru_mapel', 'waka_kurikulum']))
            ->orderBy('nama_lengkap')
            ->get();

        $academicYears = AcademicYear::orderBy('tanggal_mulai', 'desc')->get();

        return view('akademik.teacher-availability.index', compact(
            'availabilities', 'teachersWithoutAvailability', 'academicYears', 'academicYearId'
        ));
    }

    /**
     * Form kesanggupan mengajar (untuk Guru)
     */
    public function form(Request $request)
    {
        $academicYear = AcademicYear::where('is_active', true)->firstOrFail();

        $availability = TeacherAvailability::with('details')
            ->where('teacher_id', auth()->id())
            ->where('academic_year_id', $academicYear->id)
            ->first();

        // Jika belum ada, buat draft
        if (!$availability) {
            $availability = TeacherAvailability::create([
                'teacher_id' => auth()->id(),
                'academic_year_id' => $academicYear->id,
                'status' => 'draft',
            ]);

            // Buat detail untuk setiap hari (default: semua tersedia)
            foreach (TeacherAvailability::DAYS as $dayNum => $dayName) {
                TeacherAvailabilityDetail::create([
                    'teacher_availability_id' => $availability->id,
                    'day_of_week' => $dayNum,
                    'is_available' => true,
                    'available_slots' => null, // null = semua slot
                ]);
            }

            $availability->load('details');
        }

        return view('akademik.teacher-availability.form', compact('availability', 'academicYear'));
    }

    /**
     * Simpan/update kesanggupan mengajar (Guru submit)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'days' => 'required|array|min:4', // Minimal 4 hari
            'days.*.day_of_week' => 'required|integer|between:1,6',
            'days.*.is_available' => 'required|boolean',
            'days.*.available_slots' => 'nullable|array',
            'days.*.available_slots.*' => 'integer|between:1,8',
            'days.*.alasan' => 'nullable|string|max:255',
            'catatan_guru' => 'nullable|string|max:1000',
        ]);

        $academicYear = AcademicYear::where('is_active', true)->firstOrFail();

        $availability = TeacherAvailability::firstOrCreate(
            ['teacher_id' => auth()->id(), 'academic_year_id' => $academicYear->id],
            ['status' => 'draft']
        );

        // Update details
        foreach ($validated['days'] as $dayData) {
            TeacherAvailabilityDetail::updateOrCreate(
                [
                    'teacher_availability_id' => $availability->id,
                    'day_of_week' => $dayData['day_of_week'],
                ],
                [
                    'is_available' => $dayData['is_available'],
                    'available_slots' => $dayData['is_available'] ? ($dayData['available_slots'] ?? null) : null,
                    'alasan' => !$dayData['is_available'] ? ($dayData['alasan'] ?? null) : null,
                ]
            );
        }

        // Update catatan
        $availability->update(['catatan_guru' => $validated['catatan_guru'] ?? null]);

        // Recalculate totals
        $availability->recalculateTotals();

        return back()->with('success', 'Kesanggupan mengajar berhasil disimpan.');
    }

    /**
     * Submit kesanggupan (Guru kirim ke Waka)
     */
    public function submit(TeacherAvailability $availability)
    {
        // Pastikan milik guru yang login
        if ($availability->teacher_id !== auth()->id()) {
            abort(403);
        }

        if (!$availability->submit()) {
            return back()->with('error', 'Minimal harus bersedia ' . TeacherAvailability::MIN_DAYS_REQUIRED . ' hari kerja.');
        }

        return back()->with('success', 'Kesanggupan mengajar berhasil dikirim untuk persetujuan.');
    }

    /**
     * Approve kesanggupan (Waka Kurikulum)
     */
    public function approve(TeacherAvailability $availability)
    {
        $availability->approve(auth()->id());

        return back()->with('success', 'Kesanggupan mengajar ' . $availability->teacher->nama_lengkap . ' berhasil disetujui.');
    }

    /**
     * Reject kesanggupan (Waka Kurikulum)
     */
    public function reject(Request $request, TeacherAvailability $availability)
    {
        $request->validate(['catatan_admin' => 'nullable|string|max:1000']);

        $availability->reject(auth()->id(), $request->catatan_admin);

        return back()->with('success', 'Kesanggupan mengajar ' . $availability->teacher->nama_lengkap . ' ditolak.');
    }

    /**
     * Bulk approve (Waka Kurikulum)
     */
    public function bulkApprove(Request $request)
    {
        $request->validate(['ids' => 'required|array', 'ids.*' => 'exists:teacher_availabilities,id']);

        TeacherAvailability::whereIn('id', $request->ids)
            ->where('status', 'submitted')
            ->each(fn($a) => $a->approve(auth()->id()));

        return back()->with('success', count($request->ids) . ' kesanggupan berhasil disetujui.');
    }

    /**
     * Print surat kesanggupan (PDF)
     */
    public function print(TeacherAvailability $availability)
    {
        $availability->load(['teacher', 'details', 'academicYear']);

        return view('akademik.teacher-availability.print', compact('availability'));
    }

    /**
     * Detail kesanggupan guru (untuk Waka lihat detail)
     */
    public function show(TeacherAvailability $availability)
    {
        $availability->load(['teacher', 'details', 'academicYear', 'approver']);

        return view('akademik.teacher-availability.show', compact('availability'));
    }
}
