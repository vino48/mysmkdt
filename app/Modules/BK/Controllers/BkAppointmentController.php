<?php

namespace App\Modules\BK\Controllers;

use App\Http\Controllers\Controller;

use App\Models\BkAppointment;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;

class BkAppointmentController extends Controller
{
    public function index(Request $request)
    {
        $query = BkAppointment::with(['student.classRoom', 'counselor']);
        if ($request->filled('status')) { $query->where('status', $request->status); }

        $appointments = $query->orderByDesc('tanggal')->paginate(20);
        return view('bk.appointments.index', compact('appointments'));
    }

    public function create()
    {
        $students = Student::where('status', 'aktif')->orderBy('nama_lengkap')->get();
        $counselors = User::role('guru_bk')->orderBy('nama_lengkap')->get();
        return view('bk.appointments.form', compact('students', 'counselors'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'counselor_id' => 'required|exists:users,id',
            'tanggal' => 'required|date',
            'jam' => 'required',
            'keperluan' => 'required|max:255',
        ]);

        $validated['requested_by'] = auth()->id();
        $validated['status'] = 'pending';
        BkAppointment::create($validated);

        return redirect()->route('bk.appointments.index')->with('success', 'Janji temu berhasil dibuat.');
    }

    public function updateStatus(Request $request, BkAppointment $appointment)
    {
        $request->validate([
            'status' => 'required|in:approved,declined,selesai,tidak_hadir',
            'catatan_counselor' => 'nullable',
        ]);

        $data = ['status' => $request->status];
        if ($request->filled('catatan_counselor')) $data['catatan_counselor'] = $request->catatan_counselor;

        $appointment->update($data);
        return back()->with('success', 'Status janji temu berhasil diperbarui.');
    }

    public function destroy(BkAppointment $appointment)
    {
        $appointment->delete();
        return back()->with('success', 'Janji temu berhasil dihapus.');
    }
}

