<?php

namespace App\Modules\Akademik\Services;

use App\Models\LearningAchievement;
use App\Models\LearningObjective;
use App\Models\Subject;
use App\Models\AcademicYear;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PerangkatAjarService
{
    /**
     * Get dashboard statistics
     */
    public function getDashboardStats(): array
    {
        $userId = Auth::id();
        $userRole = Auth::user()->roles->first()?->name;

        $query = LearningAchievement::query();
        
        if ($userRole === 'guru_mapel') {
            $query->where('teacher_id', $userId);
        }

        return [
            'cp_total' => (clone $query)->count(),
            'cp_approved' => (clone $query)->where('status', 'approved')->count(),
            'tp_total' => LearningObjective::count(),
            'tp_approved' => LearningObjective::where('status', 'approved')->count(),
            'atp_total' => 0, // Will be implemented later
            'modul_total' => 0, // Will be implemented later
            'kktp_total' => 0, // Will be implemented later
        ];
    }

    /**
     * Get recent CPs
     */
    public function getRecentCPs(int $limit = 5)
    {
        $userId = Auth::id();
        $userRole = Auth::user()->roles->first()?->name;

        $query = LearningAchievement::with(['subject', 'teacher', 'academicYear'])
            ->latest();
        
        if ($userRole === 'guru_mapel') {
            $query->where('teacher_id', $userId);
        }

        return $query->limit($limit)->get();
    }

    /**
     * Get filtered CPs with pagination
     */
    public function getFilteredCPs(array $filters = [])
    {
        $query = LearningAchievement::with(['subject', 'teacher', 'academicYear']);

        if (!empty($filters['subject_id'])) {
            $query->where('subject_id', $filters['subject_id']);
        }

        if (!empty($filters['phase'])) {
            $query->where('phase', $filters['phase']);
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        return $query->latest()->paginate(20);
    }

    /**
     * Create new CP
     */
    public function createCP(array $data): LearningAchievement
    {
        $data['teacher_id'] = Auth::id();
        $data['status'] = 'draft';

        return LearningAchievement::create($data);
    }

    /**
     * Update CP
     */
    public function updateCP(int $id, array $data): LearningAchievement
    {
        $achievement = LearningAchievement::findOrFail($id);
        $achievement->update($data);
        
        return $achievement;
    }

    /**
     * Delete CP
     */
    public function deleteCP(int $id): bool
    {
        $achievement = LearningAchievement::findOrFail($id);
        return $achievement->delete();
    }

    /**
     * Approve CP
     */
    public function approveCP(int $id): LearningAchievement
    {
        $achievement = LearningAchievement::findOrFail($id);
        
        $achievement->update([
            'status' => 'approved',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
            'rejection_note' => null,
        ]);

        return $achievement;
    }

    /**
     * Reject CP
     */
    public function rejectCP(int $id, string $note): LearningAchievement
    {
        $achievement = LearningAchievement::findOrFail($id);
        
        $achievement->update([
            'status' => 'rejected',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
            'rejection_note' => $note,
        ]);

        return $achievement;
    }

    /**
     * Get filtered TPs with pagination
     */
    public function getFilteredTPs(array $filters = [])
    {
        $query = LearningObjective::with(['subject', 'teacher', 'learningAchievement', 'academicYear']);

        if (!empty($filters['subject_id'])) {
            $query->where('subject_id', $filters['subject_id']);
        }

        if (!empty($filters['learning_achievement_id'])) {
            $query->where('learning_achievement_id', $filters['learning_achievement_id']);
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        return $query->latest()->paginate(20);
    }

    /**
     * Create new TP
     */
    public function createTP(array $data): LearningObjective
    {
        $data['teacher_id'] = Auth::id();
        $data['status'] = 'draft';

        return LearningObjective::create($data);
    }

    /**
     * Update TP
     */
    public function updateTP(int $id, array $data): LearningObjective
    {
        $objective = LearningObjective::findOrFail($id);
        $objective->update($data);
        
        return $objective;
    }

    /**
     * Delete TP
     */
    public function deleteTP(int $id): bool
    {
        $objective = LearningObjective::findOrFail($id);
        return $objective->delete();
    }

    /**
     * Approve TP
     */
    public function approveTP(int $id): LearningObjective
    {
        $objective = LearningObjective::findOrFail($id);
        
        $objective->update([
            'status' => 'approved',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
            'rejection_note' => null,
        ]);

        return $objective;
    }

    /**
     * Reject TP
     */
    public function rejectTP(int $id, string $note): LearningObjective
    {
        $objective = LearningObjective::findOrFail($id);
        
        $objective->update([
            'status' => 'rejected',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
            'rejection_note' => $note,
        ]);

        return $objective;
    }

    /**
     * Get master data for forms
     */
    public function getMasterData(): array
    {
        return [
            'subjects' => Subject::orderBy('nama_mapel')->get(),
            'academicYears' => AcademicYear::orderBy('year', 'desc')->get(),
            'achievements' => LearningAchievement::where('status', 'approved')->orderBy('element')->get(),
        ];
    }
}
