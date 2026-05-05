<?php

namespace App\Modules\MasterData\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class TeacherService
{
    /**
     * Get filtered teachers with pagination
     */
    public function getFilteredTeachers($filters = [], $perPage = 20)
    {
        $query = User::with(['competencySkill', 'roles']);

        // Filter by search
        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                  ->orWhere('nip', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter by status kepegawaian
        if (!empty($filters['status_kepegawaian'])) {
            $query->where('status_kepegawaian', $filters['status_kepegawaian']);
        }

        // Filter by competency skill
        if (!empty($filters['competency_skill_id'])) {
            $query->where('competency_skill_id', $filters['competency_skill_id']);
        }

        return $query->latest()->paginate($perPage);
    }

    /**
     * Create new teacher
     */
    public function createTeacher(array $data)
    {
        DB::beginTransaction();
        try {
            // Handle photo upload
            if (!empty($data['foto'])) {
                $data['foto'] = $data['foto']->store('teachers', 'public');
            }

            // Hash password
            if (!empty($data['password'])) {
                $data['password'] = Hash::make($data['password']);
            }

            $teacher = User::create($data);

            // Assign role
            if (!empty($data['role'])) {
                $teacher->assignRole($data['role']);
            }

            DB::commit();
            return $teacher;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Update teacher
     */
    public function updateTeacher(User $teacher, array $data)
    {
        DB::beginTransaction();
        try {
            // Handle photo upload
            if (!empty($data['foto'])) {
                // Delete old photo
                if ($teacher->foto) {
                    Storage::disk('public')->delete($teacher->foto);
                }
                $data['foto'] = $data['foto']->store('teachers', 'public');
            }

            // Hash password if provided
            if (!empty($data['password'])) {
                $data['password'] = Hash::make($data['password']);
            } else {
                unset($data['password']);
            }

            $teacher->update($data);

            // Update role
            if (!empty($data['role'])) {
                $teacher->syncRoles([$data['role']]);
            }

            DB::commit();
            return $teacher;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Delete teacher
     */
    public function deleteTeacher(User $teacher)
    {
        DB::beginTransaction();
        try {
            // Delete photo
            if ($teacher->foto) {
                Storage::disk('public')->delete($teacher->foto);
            }

            $teacher->delete();

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Get teacher statistics
     */
    public function getStatistics()
    {
        return [
            'total' => User::count(),
            'pns' => User::where('status_kepegawaian', 'PNS')->count(),
            'pppk' => User::where('status_kepegawaian', 'PPPK')->count(),
            'gtk' => User::where('status_kepegawaian', 'GTK')->count(),
            'honorer' => User::where('status_kepegawaian', 'Honorer')->count(),
            'sertifikasi' => User::where('is_sertifikasi', true)->count(),
        ];
    }
}
