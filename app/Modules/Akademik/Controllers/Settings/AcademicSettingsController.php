<?php

namespace App\Modules\Akademik\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\SchoolSetting;
use Illuminate\Http\Request;

class AcademicSettingsController extends Controller
{
    public function __construct()
    {
        //
    }

    public function index()
    {
        $academicYears = AcademicYear::orderBy('tahun_mulai', 'desc')->get();
        $settings = SchoolSetting::with('academicYear')->latest()->paginate(10);

        return view('akademik.settings.index', compact('settings', 'academicYears'));
    }

    public function create()
    {
        $academicYears = AcademicYear::orderBy('tahun_mulai', 'desc')->get();

        return view('akademik.settings.create', compact('academicYears'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'academic_year_id' => 'required|exists:academic_years,id',
            'academic_days' => 'required|integer|min:5|max:6',
            'time_slots_per_day' => 'required|integer|min:6|max:12',
            'lesson_duration' => 'required|integer|min:30|max:60',
            'break_times' => 'nullable|json',
            'special_day_rules' => 'nullable|json',
            'min_teacher_hours' => 'required|integer|min:12|max:24',
            'max_teacher_hours' => 'required|integer|min:24|max:40',
            'p5_enabled' => 'required|boolean',
            'p5_allocation_type' => 'required|in:separate_schedule,integrated,block_schedule',
            'p5_projects_per_semester' => 'nullable|integer|min:1|max:6',
            'p5_hours_per_week' => 'nullable|integer|min:2|max:8',
            'pkl_duration_months' => 'required|integer|min:3|max:12',
            'pkl_schedule_type' => 'required|in:full_time,part_time',
            'notes' => 'nullable|string',
        ]);

        // Deactivate other settings for this academic year
        SchoolSetting::where('academic_year_id', $validated['academic_year_id'])
            ->update(['is_active' => false]);

        $validated['is_active'] = true;
        $validated['created_by'] = auth()->id();

        // Parse JSON fields
        if ($request->has('break_times')) {
            $validated['break_times'] = json_decode($request->break_times, true);
        }
        if ($request->has('special_day_rules')) {
            $validated['special_day_rules'] = json_decode($request->special_day_rules, true);
        }

        $setting = SchoolSetting::create($validated);

        return redirect()
            ->route('akademik.settings.index')
            ->with('success', 'Pengaturan akademik berhasil disimpan');
    }

    public function edit(SchoolSetting $setting)
    {
        $academicYears = AcademicYear::orderBy('tahun_mulai', 'desc')->get();

        return view('akademik.settings.edit', compact('setting', 'academicYears'));
    }

    public function update(Request $request, SchoolSetting $setting)
    {
        $validated = $request->validate([
            'academic_year_id' => 'required|exists:academic_years,id',
            'academic_days' => 'required|integer|min:5|max:6',
            'time_slots_per_day' => 'required|integer|min:6|max:12',
            'lesson_duration' => 'required|integer|min:30|max:60',
            'break_times' => 'nullable|json',
            'special_day_rules' => 'nullable|json',
            'min_teacher_hours' => 'required|integer|min:12|max:24',
            'max_teacher_hours' => 'required|integer|min:24|max:40',
            'p5_enabled' => 'required|boolean',
            'p5_allocation_type' => 'required|in:separate_schedule,integrated,block_schedule',
            'p5_projects_per_semester' => 'nullable|integer|min:1|max:6',
            'p5_hours_per_week' => 'nullable|integer|min:2|max:8',
            'pkl_duration_months' => 'required|integer|min:3|max:12',
            'pkl_schedule_type' => 'required|in:full_time,part_time',
            'notes' => 'nullable|string',
        ]);

        $validated['updated_by'] = auth()->id();

        // Parse JSON fields
        if ($request->has('break_times')) {
            $validated['break_times'] = json_decode($request->break_times, true);
        }
        if ($request->has('special_day_rules')) {
            $validated['special_day_rules'] = json_decode($request->special_day_rules, true);
        }

        $setting->update($validated);

        return redirect()
            ->route('akademik.settings.index')
            ->with('success', 'Pengaturan akademik berhasil diperbarui');
    }

    public function activate(SchoolSetting $setting)
    {
        // Deactivate other settings for this academic year
        SchoolSetting::where('academic_year_id', $setting->academic_year_id)
            ->update(['is_active' => false]);

        $setting->update(['is_active' => true]);

        return back()->with('success', 'Pengaturan berhasil diaktifkan');
    }

    public function destroy(SchoolSetting $setting)
    {
        if ($setting->is_active) {
            return back()->with('error', 'Tidak dapat menghapus pengaturan yang sedang aktif');
        }

        $setting->delete();

        return back()->with('success', 'Pengaturan berhasil dihapus');
    }
}
