<?php

namespace App\Modules\Akademik\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Akademik\Services\PerangkatAjarService;
use App\Models\{LearningAchievement, LearningObjective};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PerangkatAjarController extends Controller
{
    protected $service;

    public function __construct(PerangkatAjarService $service)
    {
        $this->service = $service;
    }

    // ============================================
    // DASHBOARD PERANGKAT AJAR
    // ============================================
    
    public function dashboard()
    {
        $stats = $this->service->getDashboardStats();
        $recentCP = $this->service->getRecentCPs(5);
        $recentTP = collect([]); // Empty collection for now

        return view('akademik.perangkat-ajar.dashboard', compact('stats', 'recentCP', 'recentTP'));
    }

    // ============================================
    // CAPAIAN PEMBELAJARAN (CP)
    // ============================================
    
    public function index(Request $request)
    {
        $achievements = $this->service->getFilteredCPs($request->only(['subject_id', 'phase', 'status']));
        $masterData = $this->service->getMasterData();

        return view('akademik.perangkat-ajar.cp.index', compact('achievements') + $masterData);
    }

    public function create()
    {
        $masterData = $this->service->getMasterData();
        return view('akademik.perangkat-ajar.cp.create', $masterData);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'subject_id' => 'required|exists:subjects,id',
            'academic_year_id' => 'required|exists:academic_years,id',
            'phase' => 'required|in:E,F',
            'element' => 'required|string',
            'description' => 'required|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $this->service->createCP($request->only([
            'subject_id',
            'academic_year_id',
            'phase',
            'element',
            'description'
        ]));

        return redirect()->route('akademik.perangkat-ajar.cp.index')
            ->with('success', 'Capaian Pembelajaran berhasil ditambahkan');
    }

    public function edit($id)
    {
        $achievement = LearningAchievement::findOrFail($id);
        $masterData = $this->service->getMasterData();
        
        return view('akademik.perangkat-ajar.cp.edit', compact('achievement') + $masterData);
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'subject_id' => 'required|exists:subjects,id',
            'academic_year_id' => 'required|exists:academic_years,id',
            'phase' => 'required|in:E,F',
            'element' => 'required|string',
            'description' => 'required|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $this->service->updateCP($id, $request->only([
            'subject_id',
            'academic_year_id',
            'phase',
            'element',
            'description',
        ]));

        return redirect()->route('akademik.perangkat-ajar.cp.index')
            ->with('success', 'Capaian Pembelajaran berhasil diupdate');
    }

    public function destroy($id)
    {
        $this->service->deleteCP($id);

        return redirect()->route('akademik.perangkat-ajar.cp.index')
            ->with('success', 'Capaian Pembelajaran berhasil dihapus');
    }

    public function approve($id)
    {
        $this->service->approveCP($id);

        return redirect()->route('akademik.perangkat-ajar.cp.index')
            ->with('success', 'Capaian Pembelajaran berhasil disetujui');
    }

    public function reject(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'rejection_note' => 'required|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $this->service->rejectCP($id, $request->rejection_note);

        return redirect()->route('akademik.perangkat-ajar.cp.index')
            ->with('success', 'Capaian Pembelajaran ditolak');
    }

    // ============================================
    // TUJUAN PEMBELAJARAN (TP)
    // ============================================
    
    public function tpIndex(Request $request)
    {
        $objectives = $this->service->getFilteredTPs($request->only(['subject_id', 'learning_achievement_id', 'status']));
        $masterData = $this->service->getMasterData();

        return view('akademik.perangkat-ajar.tp.index', compact('objectives') + $masterData);
    }

    public function tpCreate()
    {
        $masterData = $this->service->getMasterData();
        return view('akademik.perangkat-ajar.tp.create', $masterData);
    }

    public function tpStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'learning_achievement_id' => 'required|exists:learning_achievements,id',
            'subject_id' => 'required|exists:subjects,id',
            'academic_year_id' => 'required|exists:academic_years,id',
            'code' => 'required|string|max:50',
            'description' => 'required|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $this->service->createTP($request->only([
            'learning_achievement_id',
            'subject_id',
            'academic_year_id',
            'code',
            'description',
        ]));

        return redirect()->route('akademik.perangkat-ajar.tp.index')
            ->with('success', 'Tujuan Pembelajaran berhasil dibuat');
    }

    public function tpEdit($id)
    {
        $objective = LearningObjective::with(['subject', 'teacher', 'academicYear', 'learningAchievement'])->findOrFail($id);
        $masterData = $this->service->getMasterData();
        
        return view('akademik.perangkat-ajar.tp.edit', compact('objective') + $masterData);
    }

    public function tpUpdate(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'learning_achievement_id' => 'required|exists:learning_achievements,id',
            'subject_id' => 'required|exists:subjects,id',
            'academic_year_id' => 'required|exists:academic_years,id',
            'code' => 'required|string|max:50',
            'description' => 'required|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $this->service->updateTP($id, $request->only([
            'learning_achievement_id',
            'subject_id',
            'academic_year_id',
            'code',
            'description',
        ]));

        return redirect()->route('akademik.perangkat-ajar.tp.index')
            ->with('success', 'Tujuan Pembelajaran berhasil diupdate');
    }

    public function tpDestroy($id)
    {
        $this->service->deleteTP($id);

        return redirect()->route('akademik.perangkat-ajar.tp.index')
            ->with('success', 'Tujuan Pembelajaran berhasil dihapus');
    }

    public function tpApprove($id)
    {
        $this->service->approveTP($id);

        return redirect()->route('akademik.perangkat-ajar.tp.index')
            ->with('success', 'Tujuan Pembelajaran berhasil disetujui');
    }

    public function tpReject(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'rejection_note' => 'required|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $this->service->rejectTP($id, $request->rejection_note);

        return redirect()->route('akademik.perangkat-ajar.tp.index')
            ->with('success', 'Tujuan Pembelajaran ditolak');
    }
}



