<?php

namespace App\Modules\BK\Controllers;

use App\Http\Controllers\Controller;

use App\Models\BkServicePlan;
use Illuminate\Http\Request;

class BkServicePlanController extends Controller
{
    public function index(Request $request)
    {
        $query = BkServicePlan::with('counselor');
        if ($request->filled('status')) { $query->where('status', $request->status); }
        if ($request->filled('bidang')) { $query->where('bidang', $request->bidang); }

        $plans = $query->orderByDesc('created_at')->paginate(15);
        return view('bk.rpl.index', compact('plans'));
    }

    public function create()
    {
        return view('bk.rpl.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|max:255',
            'semester' => 'required|in:ganjil,genap',
            'tahun_ajaran' => 'required',
            'jenis_layanan' => 'required',
            'bidang' => 'required|in:pribadi,sosial,belajar,karir',
            'tujuan' => 'required',
            'materi' => 'nullable',
            'metode' => 'nullable',
            'sasaran' => 'nullable',
            'rencana_evaluasi' => 'nullable',
        ]);

        $validated['counselor_id'] = auth()->id();
        BkServicePlan::create($validated);
        return redirect()->route('bk.rpl.index')->with('success', 'RPL berhasil dibuat.');
    }

    public function edit(BkServicePlan $plan)
    {
        return view('bk.rpl.form', compact('plan'));
    }

    public function update(Request $request, BkServicePlan $plan)
    {
        $validated = $request->validate([
            'judul' => 'required|max:255',
            'semester' => 'required|in:ganjil,genap',
            'tahun_ajaran' => 'required',
            'jenis_layanan' => 'required',
            'bidang' => 'required|in:pribadi,sosial,belajar,karir',
            'tujuan' => 'required',
            'materi' => 'nullable',
            'metode' => 'nullable',
            'sasaran' => 'nullable',
            'rencana_evaluasi' => 'nullable',
            'status' => 'nullable|in:draft,aktif,selesai',
        ]);

        $plan->update($validated);
        return redirect()->route('bk.rpl.index')->with('success', 'RPL berhasil diperbarui.');
    }

    public function destroy(BkServicePlan $plan)
    {
        $plan->delete();
        return back()->with('success', 'RPL berhasil dihapus.');
    }
}

