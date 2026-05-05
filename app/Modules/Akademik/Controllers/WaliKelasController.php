<?php

namespace App\Modules\Akademik\Controllers;

use App\Http\Controllers\Controller;
use App\Models\ClassRoom;
use App\Models\HomeroomNote;
use App\Models\StudentBill;
use App\Models\ParentCommunication;
use App\Models\Student;
use Illuminate\Http\Request;

class WaliKelasController extends Controller
{
    public function dashboard()
    {
        $teacher = auth()->user();
        
        // Get homeroom class
        $homeroomClass = ClassRoom::where('wali_kelas_id', $teacher->id)
            ->with(['students', 'competencySkill'])
            ->first();

        if (!$homeroomClass) {
            return view('wali-kelas.no-class');
        }

        $students = $homeroomClass->students;
        $totalSiswa = $students->count();

        // Statistics
        $totalTagihan = StudentBill::whereIn('student_id', $students->pluck('id'))
            ->where('status', 'belum_bayar')
            ->count();

        $totalCatatan = HomeroomNote::where('class_id', $homeroomClass->id)
            ->whereMonth('tanggal', now()->month)
            ->count();

        $totalKomunikasi = ParentCommunication::where('teacher_id', $teacher->id)
            ->whereIn('student_id', $students->pluck('id'))
            ->where('is_read', false)
            ->count();

        // Recent notes
        $recentNotes = HomeroomNote::where('class_id', $homeroomClass->id)
            ->with('student')
            ->latest()
            ->take(5)
            ->get();

        // Bills summary
        $billsSummary = StudentBill::whereIn('student_id', $students->pluck('id'))
            ->selectRaw('status, COUNT(*) as total, SUM(nominal) as total_nominal')
            ->groupBy('status')
            ->get()
            ->keyBy('status');

        return view('wali-kelas.dashboard', compact(
            'homeroomClass',
            'students',
            'totalSiswa',
            'totalTagihan',
            'totalCatatan',
            'totalKomunikasi',
            'recentNotes',
            'billsSummary'
        ));
    }

    public function catatan()
    {
        $teacher = auth()->user();
        $homeroomClass = ClassRoom::where('wali_kelas_id', $teacher->id)->firstOrFail();

        $notes = HomeroomNote::where('class_id', $homeroomClass->id)
            ->with('student')
            ->latest()
            ->paginate(20);

        $students = $homeroomClass->students;

        return view('wali-kelas.catatan.index', compact('notes', 'students', 'homeroomClass'));
    }

    public function storeCatatan(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'tanggal' => 'required|date',
            'kategori' => 'required|in:akademik,sikap,kehadiran,prestasi,pelanggaran,lainnya',
            'catatan' => 'required|string',
            'prioritas' => 'required|in:rendah,sedang,tinggi',
            'notifikasi_ortu' => 'boolean',
        ]);

        $teacher = auth()->user();
        $homeroomClass = ClassRoom::where('wali_kelas_id', $teacher->id)->firstOrFail();

        HomeroomNote::create([
            'class_id' => $homeroomClass->id,
            'teacher_id' => $teacher->id,
            'student_id' => $request->student_id,
            'tanggal' => $request->tanggal,
            'kategori' => $request->kategori,
            'catatan' => $request->catatan,
            'prioritas' => $request->prioritas,
            'notifikasi_ortu' => $request->notifikasi_ortu ?? false,
            'notifikasi_sent_at' => $request->notifikasi_ortu ? now() : null,
        ]);

        return back()->with('success', 'Catatan berhasil ditambahkan!');
    }

    public function tagihan()
    {
        $teacher = auth()->user();
        $homeroomClass = ClassRoom::where('wali_kelas_id', $teacher->id)->firstOrFail();

        $students = $homeroomClass->students()
            ->with(['bills' => function ($q) {
                $q->latest();
            }])
            ->get();

        return view('wali-kelas.tagihan.index', compact('students', 'homeroomClass'));
    }

    public function komunikasi()
    {
        $teacher = auth()->user();
        $homeroomClass = ClassRoom::where('wali_kelas_id', $teacher->id)->firstOrFail();

        $communications = ParentCommunication::where('teacher_id', $teacher->id)
            ->whereIn('student_id', $homeroomClass->students->pluck('id'))
            ->with('student')
            ->latest()
            ->paginate(20);

        $students = $homeroomClass->students;

        return view('wali-kelas.komunikasi.index', compact('communications', 'students', 'homeroomClass'));
    }

    public function storeKomunikasi(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'jenis' => 'required|in:pengumuman,undangan,laporan,konsultasi,lainnya',
            'judul' => 'required|string|max:255',
            'pesan' => 'required|string',
            'lampiran' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $data = $request->only(['student_id', 'jenis', 'judul', 'pesan']);
        $data['teacher_id'] = auth()->id();

        if ($request->hasFile('lampiran')) {
            $data['lampiran'] = $request->file('lampiran')->store('komunikasi-ortu', 'public');
        }

        ParentCommunication::create($data);

        return back()->with('success', 'Pesan berhasil dikirim ke orang tua!');
    }
}
