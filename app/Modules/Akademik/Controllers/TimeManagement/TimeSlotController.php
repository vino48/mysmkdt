<?php

namespace App\Modules\Akademik\Controllers\TimeManagement;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\TimeSlot;
use App\Modules\Akademik\Services\TimeSlotService;
use Illuminate\Http\Request;

class TimeSlotController extends Controller
{
    protected TimeSlotService $service;

    public function __construct(TimeSlotService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $academicYearId = $request->get('academic_year_id', AcademicYear::where('is_active', true)->first()?->id);

        $grid = $this->service->getTimeSlotsGrid($academicYearId);

        $academicYears = AcademicYear::orderBy('tahun_mulai', 'desc')->get();

        return view('akademik.time-slots.index', compact('grid', 'academicYears', 'academicYearId'));
    }

    public function generate(Request $request)
    {
        $request->validate([
            'academic_year_id' => 'required|exists:academic_years,id',
        ]);

        try {
            $count = $this->service->generateTimeSlots($request->academic_year_id);

            return back()->with('success', "Berhasil generate {$count} time slots");
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal generate time slots: ' . $e->getMessage());
        }
    }

    public function edit(TimeSlot $timeSlot)
    {
        return view('akademik.time-slots.edit', compact('timeSlot'));
    }

    public function update(Request $request, TimeSlot $timeSlot)
    {
        $validated = $request->validate([
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'label' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
            'is_active' => 'required|boolean',
        ]);

        $timeSlot->update($validated);

        return redirect()
            ->route('akademik.time-slots.index', ['academic_year_id' => $timeSlot->academic_year_id])
            ->with('success', 'Time slot berhasil diperbarui');
    }

    public function bulkUpdate(Request $request)
    {
        $request->validate([
            'updates' => 'required|array',
            'updates.*.id' => 'required|exists:time_slots,id',
            'updates.*.start_time' => 'required|date_format:H:i',
            'updates.*.end_time' => 'required|date_format:H:i',
        ]);

        try {
            $count = $this->service->bulkUpdateTimeSlots($request->updates);

            return back()->with('success', "Berhasil update {$count} time slots");
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal update time slots: ' . $e->getMessage());
        }
    }

    public function destroy(TimeSlot $timeSlot)
    {
        // Check if time slot is used in schedules
        if ($timeSlot->schedules()->exists()) {
            return back()->with('error', 'Time slot tidak dapat dihapus karena sudah digunakan dalam jadwal');
        }

        $timeSlot->delete();

        return back()->with('success', 'Time slot berhasil dihapus');
    }
}
