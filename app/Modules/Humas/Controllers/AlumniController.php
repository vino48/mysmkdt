<?php

namespace App\Modules\Humas\Controllers;

use App\Http\Controllers\Controller;

use App\Models\Alumni;
use Illuminate\Http\Request;

class AlumniController extends Controller
{
    public function index(Request $request)
    {
        $query = Alumni::query();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_lengkap', 'like', '%' . $request->search . '%')
                  ->orWhere('nis', 'like', '%' . $request->search . '%')
                  ->orWhere('institusi', 'like', '%' . $request->search . '%');
            });
        }
        if ($request->filled('tahun_lulus')) {
            $query->where('tahun_lulus', $request->tahun_lulus);
        }
        if ($request->filled('status_setelah_lulus')) {
            $query->where('status_setelah_lulus', $request->status_setelah_lulus);
        }

        $alumni = $query->orderByDesc('tahun_lulus')->orderBy('nama_lengkap')->paginate(20);

        $summary = [
            'total' => Alumni::count(),
            'kuliah' => Alumni::where('status_setelah_lulus', 'kuliah')->count(),
            'bekerja' => Alumni::where('status_setelah_lulus', 'bekerja')->count(),
            'wirausaha' => Alumni::where('status_setelah_lulus', 'wirausaha')->count(),
        ];

        return view('humas.alumni.index', compact('alumni', 'summary'));
    }

    public function create()
    {
        return view('humas.alumni.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap' => 'required|max:255',
            'nis' => 'nullable|max:20',
            'nisn' => 'nullable|max:20',
            'tahun_lulus' => 'required|digits:4',
            'jurusan' => 'nullable|max:100',
            'no_hp' => 'nullable|max:20',
            'email' => 'nullable|email',
            'status_setelah_lulus' => 'required|in:kuliah,bekerja,wirausaha,belum_diketahui',
            'institusi' => 'nullable|max:255',
            'jabatan' => 'nullable|max:100',
            'alamat' => 'nullable',
            'testimoni' => 'nullable',
        ]);

        Alumni::create($validated);
        return redirect()->route('alumni.index')->with('success', 'Data alumni berhasil ditambahkan.');
    }

    public function edit(Alumni $alumnus)
    {
        return view('humas.alumni.form', ['alumni' => $alumnus]);
    }

    public function update(Request $request, Alumni $alumnus)
    {
        $validated = $request->validate([
            'nama_lengkap' => 'required|max:255',
            'nis' => 'nullable|max:20',
            'nisn' => 'nullable|max:20',
            'tahun_lulus' => 'required|digits:4',
            'jurusan' => 'nullable|max:100',
            'no_hp' => 'nullable|max:20',
            'email' => 'nullable|email',
            'status_setelah_lulus' => 'required|in:kuliah,bekerja,wirausaha,belum_diketahui',
            'institusi' => 'nullable|max:255',
            'jabatan' => 'nullable|max:100',
            'alamat' => 'nullable',
            'testimoni' => 'nullable',
        ]);

        $alumnus->update($validated);
        return redirect()->route('alumni.index')->with('success', 'Data alumni berhasil diperbarui.');
    }

    public function destroy(Alumni $alumnus)
    {
        $alumnus->delete();
        return redirect()->route('alumni.index')->with('success', 'Data alumni berhasil dihapus.');
    }
}

