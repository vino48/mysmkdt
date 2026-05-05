<?php

namespace App\Modules\Akademik\Controllers;

use App\Http\Controllers\Controller;
use App\Models\LearningObjective;
use App\Models\LearningAchievement;
use Illuminate\Http\Request;

class LearningObjectiveController extends Controller
{
    public function index(Request $request)
    {
        $query = LearningObjective::with(['learningAchievement.subject', 'teacher.user', 'approver'])
            ->orderBy('order_number');

        if ($request->filled('learning_achievement_id')) {
            $query->where('learning_achievement_id', $request->learning_achievement_id);
        }

        if ($request->filled('teacher_id')) {
            $query->where('teacher_id', $request->teacher_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $objectives = $query->paginate(50);

        return response()->json($objectives);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'learning_achievement_id' => 'required|exists:learning_achievements,id',
            'teacher_id' => 'required|exists:teachers,id',
            'order_number' => 'required|integer|min:1',
            'objective_description' => 'required|string',
            'achievement_criteria' => 'required|string',
            'time_allocation' => 'required|integer|min:1',
        ]);

        $validated['status'] = 'draft';

        $objective = LearningObjective::create($validated);

        return response()->json([
            'message' => 'Tujuan Pembelajaran berhasil dibuat',
            'data' => $objective->load(['learningAchievement', 'teacher'])
        ], 201);
    }

    public function show(LearningObjective $learningObjective)
    {
        $learningObjective->load([
            'learningAchievement.subject',
            'teacher.user',
            'approver'
        ]);

        return response()->json($learningObjective);
    }

    public function update(Request $request, LearningObjective $learningObjective)
    {
        $validated = $request->validate([
            'order_number' => 'sometimes|integer|min:1',
            'objective_description' => 'sometimes|string',
            'achievement_criteria' => 'sometimes|string',
            'time_allocation' => 'sometimes|integer|min:1',
        ]);

        $learningObjective->update($validated);

        return response()->json([
            'message' => 'Tujuan Pembelajaran berhasil diperbarui',
            'data' => $learningObjective
        ]);
    }

    public function destroy(LearningObjective $learningObjective)
    {
        $learningObjective->delete();

        return response()->json([
            'message' => 'Tujuan Pembelajaran berhasil dihapus'
        ]);
    }

    public function submit(LearningObjective $learningObjective)
    {
        if ($learningObjective->status !== 'draft') {
            return response()->json([
                'message' => 'Hanya TP dengan status draft yang bisa diajukan'
            ], 422);
        }

        $learningObjective->update(['status' => 'submitted']);

        return response()->json([
            'message' => 'Tujuan Pembelajaran berhasil diajukan untuk approval',
            'data' => $learningObjective
        ]);
    }

    public function approve(Request $request, LearningObjective $learningObjective)
    {
        if ($learningObjective->status !== 'submitted') {
            return response()->json([
                'message' => 'Hanya TP dengan status submitted yang bisa disetujui'
            ], 422);
        }

        $learningObjective->approve(auth()->id());

        return response()->json([
            'message' => 'Tujuan Pembelajaran berhasil disetujui',
            'data' => $learningObjective->load('approver')
        ]);
    }

    public function reject(Request $request, LearningObjective $learningObjective)
    {
        $validated = $request->validate([
            'rejection_reason' => 'required|string|min:10'
        ]);

        if ($learningObjective->status !== 'submitted') {
            return response()->json([
                'message' => 'Hanya TP dengan status submitted yang bisa ditolak'
            ], 422);
        }

        $learningObjective->reject(auth()->id(), $validated['rejection_reason']);

        return response()->json([
            'message' => 'Tujuan Pembelajaran ditolak',
            'data' => $learningObjective->load('approver')
        ]);
    }

    public function bulkApprove(Request $request)
    {
        $validated = $request->validate([
            'objective_ids' => 'required|array',
            'objective_ids.*' => 'exists:learning_objectives,id'
        ]);

        $objectives = LearningObjective::whereIn('id', $validated['objective_ids'])
            ->where('status', 'submitted')
            ->get();

        foreach ($objectives as $objective) {
            $objective->approve(auth()->id());
        }

        return response()->json([
            'message' => count($objectives) . ' Tujuan Pembelajaran berhasil disetujui'
        ]);
    }
}
