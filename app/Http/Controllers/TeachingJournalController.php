<?php

namespace App\Http\Controllers;

use App\Models\TeachingJournal;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Carbon\Carbon;

class TeachingJournalController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $tanggal = $request->get('tanggal', Carbon::today()->format('Y-m-d'));

        $query = TeachingJournal::with(['schedule.subject', 'schedule.classRoom', 'teacher']);

        // Guru hanya lihat miliknya, admin lihat semua
        if (!$user->hasRole('super_admin') && !$user->hasRole('waka_kurikulum')) {
            $query->where('teacher_id', $user->id);
        }

        if ($request->filled('tanggal')) {
            $query->where('tanggal', $tanggal);
        }

        $journals = $query->orderByDesc('tanggal')->orderBy('created_at', 'desc')->paginate(20);

        return view('journals.index', compact('journals', 'tanggal'));
    }

    public function create()
    {
        $user = auth()->user();
        $query = Schedule::with(['subject', 'classRoom'])->where('is_active', true);

        // Admin/Waka bisa lihat semua jadwal, guru hanya miliknya
        if (!$user->hasAnyRole(['super_admin', 'waka_kurikulum'])) {
            $query->where('teacher_id', $user->id);
        }

        $schedules = $query->orderBy('hari')->orderBy('jam_ke')->get();

        return view('journals.form', compact('schedules'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'schedule_id' => 'required|exists:schedules,id',
            'tanggal' => 'required|date',
            'materi_ajar' => 'required',
            'kegiatan_pembelajaran' => 'nullable',
            'catatan' => 'nullable',
        ]);

        $schedule = Schedule::findOrFail($validated['schedule_id']);

        TeachingJournal::create([
            ...$validated,
            'teacher_id' => auth()->id(),
            'attendance_teaching_id' => 1, // placeholder
        ]);

        return redirect()->route('journals.index')->with('success', 'Jurnal mengajar berhasil disimpan.');
    }

    public function edit(TeachingJournal $journal)
    {
        $user = auth()->user();
        $query = Schedule::with(['subject', 'classRoom'])->where('is_active', true);

        if (!$user->hasAnyRole(['super_admin', 'waka_kurikulum'])) {
            $query->where('teacher_id', $user->id);
        }

        $schedules = $query->get();

        return view('journals.form', compact('journal', 'schedules'));
    }

    public function update(Request $request, TeachingJournal $journal)
    {
        $validated = $request->validate([
            'schedule_id' => 'required|exists:schedules,id',
            'tanggal' => 'required|date',
            'materi_ajar' => 'required',
            'kegiatan_pembelajaran' => 'nullable',
            'catatan' => 'nullable',
        ]);

        $journal->update($validated);
        return redirect()->route('journals.index')->with('success', 'Jurnal mengajar berhasil diperbarui.');
    }

    public function destroy(TeachingJournal $journal)
    {
        $journal->delete();
        return redirect()->route('journals.index')->with('success', 'Jurnal berhasil dihapus.');
    }
}
