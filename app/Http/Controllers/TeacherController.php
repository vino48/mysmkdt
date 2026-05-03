<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\CompetencySkill;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with('competencySkill');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_lengkap', 'like', '%' . $request->search . '%')
                  ->orWhere('nip', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        $teachers = $query->orderBy('nama_lengkap')->paginate(25);
        return view('master.teachers.index', compact('teachers'));
    }

    public function create()
    {
        $skills = CompetencySkill::where('is_active', true)->orderBy('kode_kompetensi')->get();
        return view('master.teachers.form', compact('skills'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->gtkValidationRules());

        $validated['id_kepegawaian'] = 'GTK-' . uniqid();
        $validated['password'] = bcrypt('password');
        $validated['sync_status'] = 'local';
        $validated['is_sertifikasi'] = $request->boolean('is_sertifikasi');

        $user = User::create($validated);
        $user->assignRole('guru_mapel');

        return redirect()->route('teachers.index')->with('success', 'Data GTK berhasil ditambahkan.');
    }

    public function edit(User $teacher)
    {
        $skills = CompetencySkill::where('is_active', true)->orderBy('kode_kompetensi')->get();
        return view('master.teachers.form', compact('teacher', 'skills'));
    }

    public function update(Request $request, User $teacher)
    {
        $rules = $this->gtkValidationRules($teacher->id);
        $validated = $request->validate($rules);
        $validated['is_sertifikasi'] = $request->boolean('is_sertifikasi');

        $teacher->update($validated);
        return redirect()->route('teachers.index')->with('success', 'Data GTK berhasil diperbarui.');
    }

    private function gtkValidationRules($userId = null): array
    {
        return [
            // Identitas
            'nama_lengkap' => 'required',
            'email' => 'required|email|unique:users,email,' . $userId,
            'nip' => 'nullable|unique:users,nip,' . $userId,
            'nik' => 'nullable|max:16',
            'nuptk' => 'nullable|max:20',
            'nrg' => 'nullable',
            'no_karpeg' => 'nullable',
            'jenis_kelamin' => 'nullable|in:L,P',
            'tempat_lahir' => 'nullable',
            'tanggal_lahir' => 'nullable|date',
            'agama' => 'nullable',
            'alamat' => 'nullable',
            'no_hp' => 'nullable',
            // Kepegawaian
            'jenis_ptk' => 'nullable',
            'status_pegawai' => 'nullable',
            'status_kepegawaian' => 'nullable',
            'jabatan' => 'nullable',
            'pangkat_golongan' => 'nullable',
            'tmt_pangkat' => 'nullable',
            'sumber_gaji' => 'nullable',
            'sk_pengangkatan' => 'nullable',
            'tmt_pengangkatan' => 'nullable|date',
            'lembaga_pengangkat' => 'nullable',
            'tanggal_masuk' => 'nullable|date',
            'competency_skill_id' => 'nullable|exists:competency_skills,id',
            // Pendidikan
            'pendidikan_terakhir' => 'nullable',
            'jurusan_pendidikan' => 'nullable',
            'universitas' => 'nullable',
            'tahun_lulus' => 'nullable|integer|min:1970|max:2030',
            // Sertifikasi
            'is_sertifikasi' => 'nullable',
            'no_sertifikasi' => 'nullable',
            'tahun_sertifikasi' => 'nullable|integer|min:2000|max:2030',
            'bidang_studi_sertifikasi' => 'nullable',
            // Keuangan
            'beban_jam_mengajar' => 'nullable|integer|min:0|max:50',
            'tarif_per_jam' => 'nullable|numeric|min:0',
            'no_rekening' => 'nullable',
            'nama_bank' => 'nullable',
            'npwp' => 'nullable',
            // Lainnya
            'golongan_darah' => 'nullable',
            'status_perkawinan' => 'nullable',
            'nama_pasangan' => 'nullable',
            'pekerjaan_pasangan' => 'nullable',
            'jumlah_tanggungan' => 'nullable|integer|min:0',
            'no_bpjs_kesehatan' => 'nullable',
            'no_bpjs_ketenagakerjaan' => 'nullable',
            'kode_guru_legacy' => 'nullable|integer',
        ];
    }

    public function destroy(User $teacher)
    {
        $teacher->delete();
        return redirect()->route('teachers.index')->with('success', 'Guru/Pegawai berhasil dihapus.');
    }
}
