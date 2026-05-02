<?php

namespace App\Http\Controllers;

use App\Exports\StudentsExport;
use App\Exports\ScoresExport;
use App\Exports\TeachersExport;
use App\Exports\ViolationsExport;
use App\Exports\AchievementsExport;
use App\Exports\CounselingExport;
use App\Exports\JournalsExport;
use App\Exports\PaymentsExport;
use App\Exports\PayrollExport;
use App\Exports\StudentAttendanceExport;
use App\Exports\BkSessionsExport;
use App\Exports\BkReferralsExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;

class ExportController extends Controller
{
    public function students(Request $request)
    {
        $classId = $request->get('class_id');
        $filename = $classId ? 'siswa-kelas-' . $classId . '.xlsx' : 'data-siswa.xlsx';

        return Excel::download(new StudentsExport($classId), $filename);
    }

    public function scores(Request $request)
    {
        $request->validate([
            'class_id' => 'required',
            'subject_id' => 'required',
        ]);

        return Excel::download(
            new ScoresExport($request->class_id, $request->subject_id),
            'nilai-siswa.xlsx'
        );
    }

    public function teachers()
    {
        return Excel::download(new TeachersExport(), 'data-guru-' . now()->format('Y-m-d') . '.xlsx');
    }

    public function violations(Request $request)
    {
        $filters = $request->only(['kategori', 'status']);
        return Excel::download(new ViolationsExport($filters), 'data-pelanggaran-' . now()->format('Y-m-d') . '.xlsx');
    }

    public function achievements(Request $request)
    {
        $filters = $request->only(['jenis', 'tingkat']);
        return Excel::download(new AchievementsExport($filters), 'data-prestasi-' . now()->format('Y-m-d') . '.xlsx');
    }

    public function counseling(Request $request)
    {
        $filters = $request->only(['status']);
        return Excel::download(new CounselingExport($filters), 'data-bk-' . now()->format('Y-m-d') . '.xlsx');
    }

    public function journals(Request $request)
    {
        $filters = $request->only(['teacher_id']);
        return Excel::download(new JournalsExport($filters), 'jurnal-mengajar-' . now()->format('Y-m-d') . '.xlsx');
    }

    public function payments(Request $request)
    {
        $filters = $request->only(['bulan', 'status', 'class_id']);
        return Excel::download(new PaymentsExport($filters), 'pembayaran-' . now()->format('Y-m-d') . '.xlsx');
    }

    public function payroll(Request $request)
    {
        $periode = $request->get('periode', now()->format('Y-m'));
        return Excel::download(new PayrollExport($periode), 'penggajian-' . $periode . '.xlsx');
    }

    public function studentAttendance(Request $request)
    {
        $filters = $request->only(['tanggal', 'class_id']);
        return Excel::download(new StudentAttendanceExport($filters), 'absensi-siswa-' . now()->format('Y-m-d') . '.xlsx');
    }

    public function bkSessions(Request $request)
    {
        $filters = $request->only(['jenis', 'bidang', 'status']);
        return Excel::download(new BkSessionsExport($filters), 'sesi-konseling-' . now()->format('Y-m-d') . '.xlsx');
    }

    public function bkReferrals(Request $request)
    {
        $filters = $request->only(['status']);
        return Excel::download(new BkReferralsExport($filters), 'rujukan-bk-' . now()->format('Y-m-d') . '.xlsx');
    }
}
