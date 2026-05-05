<?php

namespace App\Modules\Akademik\Controllers;

use App\Http\Controllers\Controller;
use App\Models\LearningAchievement;
use App\Models\Subject;
use App\Models\CompetencySkill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LearningAchievementController extends Controller
{
    public function index(Request $request)
    {
        $query = LearningAchievement::with(['subject', 'competencySkill', 'creator'])
            ->orderBy('created_at', 'desc');

        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->subject_id);
        }

        if ($request->filled('phase')) {
            $query->where('phase', $request->phase);
        }

        if ($request->filled('grade_level')) {
            $query->where('grade_level', $request->grade_level);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $achievements = $query->paginate(20);

        return response()->json($achievements);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'phase' => 'required|in:E,F',
            'grade_level' => 'required|in:X,XI,XII',
            'competency_skill_id' => 'nullable|exists:competency_skills,id',
            'knowledge_achievement' => 'required|string',
            'skill_achievement' => 'required|string',
            'attitude_achievement' => 'required|string',
            'established_date' => 'required|date',
            'status' => 'nullable|in:draft,published',
        ]);

        $validated['created_by'] = auth()->id();
        $validated['status'] = $validated['status'] ?? 'published';

        $achievement = LearningAchievement::create($validated);

        return response()->json([
            'message' => 'Capaian Pembelajaran berhasil dibuat',
            'data' => $achievement->load(['subject', 'competencySkill', 'creator'])
        ], 201);
    }

    public function show(LearningAchievement $learningAchievement)
    {
        $learningAchievement->load([
            'subject',
            'competencySkill',
            'creator',
            'learningObjectives' => fn($q) => $q->orderBy('order_number'),
            'learningObjectiveFlows',
            'teachingModules'
        ]);

        return response()->json($learningAchievement);
    }

    public function update(Request $request, LearningAchievement $learningAchievement)
    {
        $validated = $request->validate([
            'subject_id' => 'sometimes|exists:subjects,id',
            'phase' => 'sometimes|in:E,F',
            'grade_level' => 'sometimes|in:X,XI,XII',
            'competency_skill_id' => 'nullable|exists:competency_skills,id',
            'knowledge_achievement' => 'sometimes|string',
            'skill_achievement' => 'sometimes|string',
            'attitude_achievement' => 'sometimes|string',
            'established_date' => 'sometimes|date',
            'status' => 'sometimes|in:draft,published',
        ]);

        $learningAchievement->update($validated);

        return response()->json([
            'message' => 'Capaian Pembelajaran berhasil diperbarui',
            'data' => $learningAchievement->load(['subject', 'competencySkill', 'creator'])
        ]);
    }

    public function destroy(LearningAchievement $learningAchievement)
    {
        $learningAchievement->delete();

        return response()->json([
            'message' => 'Capaian Pembelajaran berhasil dihapus'
        ]);
    }

    public function publish(LearningAchievement $learningAchievement)
    {
        $learningAchievement->update(['status' => 'published']);

        return response()->json([
            'message' => 'Capaian Pembelajaran berhasil dipublikasikan',
            'data' => $learningAchievement
        ]);
    }

    public function getBySubject(Subject $subject)
    {
        $achievements = LearningAchievement::where('subject_id', $subject->id)
            ->published()
            ->with(['competencySkill'])
            ->orderBy('phase')
            ->orderBy('grade_level')
            ->get();

        return response()->json($achievements);
    }
}
