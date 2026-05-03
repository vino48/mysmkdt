<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\LetterTemplate;
use App\Models\OutgoingLetter;
use App\Models\LetterAgenda;
use App\Models\LetterNumberingFormat;
use App\Models\TuSetting;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class AnjunganCetakController extends Controller
{
    /**
     * Halaman utama Anjungan Cetak Mandiri (kiosk mode)
     */
    public function index()
    {
        return view('anjungan.index');
    }

    /**
     * Cari siswa berdasarkan NIS/NISN
     */
    public function cariSiswa(Request $request)
    {
        $request->validate(['keyword' => 'required|min:3']);

        $siswa = Student::where('status', 'aktif')
            ->where(function ($q) use ($request) {
                $q->where('nis', $request->keyword)
                  ->orWhere('nisn', $request->keyword)
                  ->orWhere('nama_lengkap', 'like', '%' . $request->keyword . '%');
            })
            ->with('classRoom.competencySkill')
            ->first();

        if (!$siswa) {
            return back()->with('error', 'Siswa tidak ditemukan. Pastikan NIS/NISN benar.');
        }

        $templates = LetterTemplate::where('is_active', true)
            ->where('target', 'siswa')
            ->orderBy('kategori')
            ->get();

        return view('anjungan.pilih-surat', compact('siswa', 'templates'));
    }

    /**
     * Preview surat sebelum cetak
     */
    public function preview(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'template_id' => 'required|exists:letter_templates,id',
        ]);

        $siswa = Student::with('classRoom.competencySkill')->findOrFail($request->student_id);
        $template = LetterTemplate::findOrFail($request->template_id);
        $kop = TuSetting::getGroup('kop');

        // Replace placeholders
        $isiSurat = $this->replacePlaceholders($template->body_template, $siswa, $kop);

        return view('anjungan.preview', compact('siswa', 'template', 'isiSurat', 'kop'));
    }

    /**
     * Cetak surat (generate PDF + auto-create outgoing letter)
     */
    public function cetak(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'template_id' => 'required|exists:letter_templates,id',
        ]);

        $siswa = Student::with('classRoom.competencySkill')->findOrFail($request->student_id);
        $template = LetterTemplate::findOrFail($request->template_id);
        $kop = TuSetting::getGroup('kop');

        // Generate nomor surat otomatis
        $numberingFormat = LetterNumberingFormat::where('kategori_surat', $template->kategori)->first()
            ?? LetterNumberingFormat::where('kategori_surat', 'custom')->first();
        $nomorSurat = $numberingFormat->generateNomor();

        // Replace placeholders
        $isiSurat = $this->replacePlaceholders($template->body_template, $siswa, $kop);

        // Create outgoing letter record
        $letter = OutgoingLetter::create([
            'nomor_surat' => $nomorSurat,
            'kode_klasifikasi' => $numberingFormat->kode_klasifikasi,
            'template_id' => $template->id,
            'perihal' => $template->nama_template . ' - ' . $siswa->nama_lengkap,
            'isi_surat' => $isiSurat,
            'tanggal_surat' => now(),
            'tujuan' => 'Yang Berkepentingan',
            'sifat' => 'biasa',
            'student_id' => $siswa->id,
            'status' => 'dicetak',
            'qr_code' => url('/verify/surat/' . md5($nomorSurat . now()->timestamp)),
            'created_by' => auth()->id() ?? null,
            'printed_at' => now(),
            'print_count' => 1,
        ]);

        // Auto agenda
        $agendaCount = LetterAgenda::where('jenis', 'keluar')->whereYear('tanggal', now()->year)->count() + 1;
        LetterAgenda::create([
            'jenis' => 'keluar',
            'nomor_agenda' => 'K-' . str_pad($agendaCount, 4, '0', STR_PAD_LEFT),
            'tanggal' => now(),
            'nomor_surat' => $nomorSurat,
            'asal_tujuan' => 'Anjungan Cetak Mandiri',
            'perihal' => $template->nama_template . ' - ' . $siswa->nama_lengkap,
            'outgoing_letter_id' => $letter->id,
            'recorded_by' => auth()->id() ?? null,
        ]);

        // Generate PDF
        $pdf = Pdf::loadView('pdf.anjungan-surat', compact('siswa', 'template', 'isiSurat', 'kop', 'nomorSurat', 'letter'));
        $pdf->setPaper('A4', 'portrait');

        return $pdf->download('surat-' . $nomorSurat . '.pdf');
    }

    /**
     * Replace template placeholders with actual data
     */
    private function replacePlaceholders(string $body, Student $siswa, array $kop): string
    {
        $tahunAjaran = $siswa->classRoom?->tahun_ajaran ?? date('Y') . '/' . (date('Y') + 1);

        $replacements = [
            '{nama_siswa}' => $siswa->nama_lengkap,
            '{nis}' => $siswa->nis ?? '-',
            '{nisn}' => $siswa->nisn ?? '-',
            '{nik}' => $siswa->nik ?? '-',
            '{kelas}' => $siswa->classRoom?->nama_kelas ?? '-',
            '{jurusan}' => $siswa->classRoom?->competencySkill?->nama ?? '-',
            '{ttl}' => ($siswa->tempat_lahir ?? '-') . ', ' . ($siswa->tanggal_lahir?->translatedFormat('d F Y') ?? '-'),
            '{tempat_lahir}' => $siswa->tempat_lahir ?? '-',
            '{tanggal_lahir}' => $siswa->tanggal_lahir?->translatedFormat('d F Y') ?? '-',
            '{jenis_kelamin}' => $siswa->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan',
            '{agama}' => $siswa->agama ?? 'Islam',
            '{alamat}' => $siswa->alamat ?? '-',
            '{nama_ayah}' => $siswa->nama_ayah ?? '-',
            '{nama_ibu}' => $siswa->nama_ibu ?? '-',
            '{nama_wali}' => $siswa->nama_wali ?? '-',
            '{tahun_ajaran}' => $tahunAjaran,
            '{tahun_masuk}' => $siswa->tahun_masuk ?? '-',
            '{sekolah_asal}' => $siswa->sekolah_asal ?? '-',
            '{nama_sekolah}' => $kop['nama_sekolah'] ?? 'SMK Darut Taqwa',
            '{npsn}' => $kop['npsn'] ?? '-',
            '{alamat_sekolah}' => $kop['alamat_sekolah'] ?? '-',
            '{nama_yayasan}' => $kop['nama_yayasan'] ?? '-',
            '{tanggal_sekarang}' => now()->translatedFormat('d F Y'),
        ];

        return str_replace(array_keys($replacements), array_values($replacements), $body);
    }
}
