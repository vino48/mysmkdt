<?php

namespace App\Modules\MasterData\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\ClassRoom;
use App\Models\StudentScore;
use App\Models\StudentAttendance;
use App\Models\StudentViolation;
use App\Models\StudentAchievement;
use App\Models\AcademicYear;
use App\Models\Subject;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $query = Student::with('classRoom.competencySkill')
            ->withCount('achievements');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_lengkap', 'like', '%' . $request->search . '%')
                  ->orWhere('nis', 'like', '%' . $request->search . '%')
                  ->orWhere('nisn', 'like', '%' . $request->search . '%')
                  ->orWhere('external_id', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $students = $query->orderBy('nama_lengkap')->paginate(30);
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
        $validated = $request->validate($this->dapodikRules());

        $validated['external_id'] = 'LOCAL-' . uniqid();
        $validated['sync_status'] = 'local';
        $validated['berkebutuhan_khusus'] = $request->boolean('berkebutuhan_khusus');
        $validated['penerima_kip'] = $request->boolean('penerima_kip');
        $validated['penerima_kps'] = $request->boolean('penerima_kps');
        $validated['is_santri'] = $request->boolean('is_santri');

        Student::create($validated);
        return redirect()->route('students.index')->with('success', 'Peserta didik berhasil ditambahkan.');
    }

    public function show(Student $student)
    {
        $student->load('classRoom.competencySkill', 'scores.subject', 'violations', 'achievements', 'payments');
        $academicYear = AcademicYear::where('is_active', true)->first();

        // Nilai per mapel
        $scores = $student->scores()
            ->where('academic_year_id', $academicYear?->id)
            ->with('subject')
            ->get()
            ->groupBy('subject_id');

        // Rekap absensi bulan ini
        $attendanceSummary = StudentAttendance::where('student_id', $student->id)
            ->whereMonth('tanggal', now()->month)
            ->whereYear('tanggal', now()->year)
            ->selectRaw("status, count(*) as total")
            ->groupBy('status')
            ->pluck('total', 'status');

        // Pelanggaran
        $violations = StudentViolation::where('student_id', $student->id)
            ->orderByDesc('tanggal')->take(5)->get();
        $totalPoin = StudentViolation::where('student_id', $student->id)->sum('poin');

        // Prestasi
        $achievements = StudentAchievement::where('student_id', $student->id)
            ->orderByDesc('tanggal')->take(5)->get();

        return view('master.students.show', compact('student', 'scores', 'attendanceSummary', 'academicYear', 'violations', 'totalPoin', 'achievements'));
    }

    public function edit(Student $student)
    {
        $classes = ClassRoom::where('is_active', true)->orderBy('nama_kelas')->get();
        return view('master.students.form', compact('student', 'classes'));
    }

    public function update(Request $request, Student $student)
    {
        $rules = $this->dapodikRules($student->id);
        $validated = $request->validate($rules);
        $validated['berkebutuhan_khusus'] = $request->boolean('berkebutuhan_khusus');
        $validated['penerima_kip'] = $request->boolean('penerima_kip');
        $validated['penerima_kps'] = $request->boolean('penerima_kps');
        $validated['is_santri'] = $request->boolean('is_santri');

        $student->update($validated);
        return redirect()->route('students.index')->with('success', 'Data peserta didik berhasil diperbarui.');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('students.index')->with('success', 'Peserta didik berhasil dihapus.');
    }

    private function dapodikRules($studentId = null): array
    {
        return [
            // Pribadi
            'nis' => 'required|unique:students,nis,' . $studentId,
            'nisn' => 'nullable|max:10|unique:students,nisn,' . $studentId,
            'nik' => 'nullable|max:16',
            'no_kk' => 'nullable|max:16',
            'no_akta_lahir' => 'nullable',
            'nama_lengkap' => 'required',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir' => 'nullable',
            'tanggal_lahir' => 'nullable|date',
            'agama' => 'nullable',
            'golongan_darah' => 'nullable',
            'tinggi_badan' => 'nullable|integer',
            'berat_badan' => 'nullable|integer',
            'anak_ke' => 'nullable|integer',
            'jumlah_saudara' => 'nullable|integer',
            // Alamat
            'alamat' => 'nullable',
            'rt' => 'nullable|max:5',
            'rw' => 'nullable|max:5',
            'dusun' => 'nullable',
            'kelurahan' => 'nullable',
            'kecamatan' => 'nullable',
            'kabupaten' => 'nullable',
            'provinsi' => 'nullable',
            'kode_pos' => 'nullable|max:10',
            'no_hp' => 'nullable',
            'email' => 'nullable|email',
            'moda_transportasi' => 'nullable',
            'berkebutuhan_khusus' => 'nullable',
            'jenis_kebutuhan_khusus' => 'nullable',
            // Pendidikan
            'class_id' => 'nullable|exists:classes,id',
            'tahun_masuk' => 'required',
            'jenis_pendaftaran' => 'nullable',
            'tanggal_masuk_sekolah' => 'nullable|date',
            'sekolah_asal' => 'nullable',
            'no_skhun' => 'nullable',
            'no_ijazah' => 'nullable',
            'no_peserta_ujian' => 'nullable',
            'penerima_kip' => 'nullable',
            'no_kip' => 'nullable',
            'penerima_kps' => 'nullable',
            'no_kps' => 'nullable',
            // Orang Tua
            'nama_ayah' => 'nullable',
            'nik_ayah' => 'nullable|max:16',
            'tempat_lahir_ayah' => 'nullable',
            'tanggal_lahir_ayah' => 'nullable|date',
            'pendidikan_ayah' => 'nullable',
            'pekerjaan_ayah' => 'nullable',
            'penghasilan_ayah' => 'nullable',
            'no_hp_ayah' => 'nullable',
            'nama_ibu' => 'nullable',
            'nik_ibu' => 'nullable|max:16',
            'tempat_lahir_ibu' => 'nullable',
            'tanggal_lahir_ibu' => 'nullable|date',
            'pendidikan_ibu' => 'nullable',
            'pekerjaan_ibu' => 'nullable',
            'penghasilan_ibu' => 'nullable',
            'no_hp_ibu' => 'nullable',
            'nama_wali' => 'nullable',
            'nik_wali' => 'nullable|max:16',
            'pekerjaan_wali' => 'nullable',
            'penghasilan_wali' => 'nullable',
            'no_hp_wali' => 'nullable',
            'alamat_ortu' => 'nullable',
            'no_hp_ortu' => 'nullable',
            // Pesantren
            'is_santri' => 'nullable',
            'nama_asrama' => 'nullable',
            'nomor_kamar' => 'nullable',
        ];
    }
}

