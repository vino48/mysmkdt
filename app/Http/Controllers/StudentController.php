<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\ClassRoom;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $query = Student::with('classRoom.competencySkill');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_lengkap', 'like', '%' . $request->search . '%')
                  ->orWhere('nis', 'like', '%' . $request->search . '%')
                  ->orWhere('nisn', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $students = $query->orderBy('nama_lengkap')->paginate(25);
        $classes = ClassRoom::orderBy('nama_kelas')->get();

        return view('master.students.index', compact('students', 'classes'));
    }

    public function create()
    {
        $classes = ClassRoom::where('is_active', true)->orderBy('nama_kelas')->get();
        return view('master.students.form', compact('classes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nis' => 'required|unique:students',
            'nisn' => 'nullable|unique:students',
            'nama_lengkap' => 'required',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir' => 'nullable',
            'tanggal_lahir' => 'nullable|date',
            'agama' => 'nullable',
            'alamat' => 'nullable',
            'no_hp' => 'nullable',
            'email' => 'nullable|email',
            'nama_ayah' => 'nullable',
            'nama_ibu' => 'nullable',
            'no_hp_ortu' => 'nullable',
            'class_id' => 'nullable|exists:classes,id',
            'tahun_masuk' => 'required',
        ]);

        $validated['external_id'] = 'LOCAL-' . uniqid();
        $validated['sync_status'] = 'local';

        Student::create($validated);
        return redirect()->route('students.index')->with('success', 'Siswa berhasil ditambahkan.');
    }

    public function show(Student $student)
    {
        $student->load('classRoom.competencySkill');
        return view('master.students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        $classes = ClassRoom::where('is_active', true)->orderBy('nama_kelas')->get();
        return view('master.students.form', compact('student', 'classes'));
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'nis' => 'required|unique:students,nis,' . $student->id,
            'nisn' => 'nullable|unique:students,nisn,' . $student->id,
            'nama_lengkap' => 'required',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir' => 'nullable',
            'tanggal_lahir' => 'nullable|date',
            'agama' => 'nullable',
            'alamat' => 'nullable',
            'no_hp' => 'nullable',
            'email' => 'nullable|email',
            'nama_ayah' => 'nullable',
            'nama_ibu' => 'nullable',
            'no_hp_ortu' => 'nullable',
            'class_id' => 'nullable|exists:classes,id',
            'tahun_masuk' => 'required',
        ]);

        $student->update($validated);
        return redirect()->route('students.index')->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('students.index')->with('success', 'Siswa berhasil dihapus.');
    }
}
