<?php

namespace App\Modules\MasterData\Services;

use App\Models\Student;
use App\Models\ClassRoom;
use App\Models\AcademicYear;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class StudentService
{
    /**
     * Get filtered students with pagination
     */
    public function getFilteredStudents($filters = [], $perPage = 20)
    {
        $query = Student::with(['classRoom', 'classRoom.competencySkill']);

        // Filter by search
        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                  ->orWhere('nis', 'like', "%{$search}%")
                  ->orWhere('nisn', 'like', "%{$search}%");
            });
        }

        // Filter by class
        if (!empty($filters['class_id'])) {
            $query->where('class_id', $filters['class_id']);
        }

        // Filter by status
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        // Filter by gender
        if (!empty($filters['jenis_kelamin'])) {
            $query->where('jenis_kelamin', $filters['jenis_kelamin']);
        }

        return $query->latest()->paginate($perPage);
    }

    /**
     * Create new student
     */
    public function createStudent(array $data)
    {
        DB::beginTransaction();
        try {
            // Handle photo upload
            if (!empty($data['foto'])) {
                $data['foto'] = $data['foto']->store('students', 'public');
            }

            $student = Student::create($data);

            DB::commit();
            return $student;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Update student
     */
    public function updateStudent(Student $student, array $data)
    {
        DB::beginTransaction();
        try {
            // Handle photo upload
            if (!empty($data['foto'])) {
                // Delete old photo
                if ($student->foto) {
                    Storage::disk('public')->delete($student->foto);
                }
                $data['foto'] = $data['foto']->store('students', 'public');
            }

            $student->update($data);

            DB::commit();
            return $student;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Delete student
     */
    public function deleteStudent(Student $student)
    {
        DB::beginTransaction();
        try {
            // Delete photo
            if ($student->foto) {
                Storage::disk('public')->delete($student->foto);
            }

            $student->delete();

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Get student statistics
     */
    public function getStatistics()
    {
        return [
            'total' => Student::count(),
            'aktif' => Student::where('status', 'aktif')->count(),
            'lulus' => Student::where('status', 'lulus')->count(),
            'pindah' => Student::where('status', 'pindah')->count(),
            'keluar' => Student::where('status', 'keluar')->count(),
            'laki_laki' => Student::where('jenis_kelamin', 'L')->count(),
            'perempuan' => Student::where('jenis_kelamin', 'P')->count(),
        ];
    }

    /**
     * Get students by class
     */
    public function getStudentsByClass($classId)
    {
        return Student::where('class_id', $classId)
            ->where('status', 'aktif')
            ->orderBy('nama_lengkap')
            ->get();
    }
}
