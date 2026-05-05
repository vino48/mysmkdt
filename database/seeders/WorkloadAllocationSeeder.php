<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\ClassRoom;
use App\Models\Subject;
use App\Models\TeacherWorkloadAllocation;
use App\Models\User;
use App\Modules\Akademik\Services\WorkloadAllocationService;
use Illuminate\Database\Seeder;

class WorkloadAllocationSeeder extends Seeder
{
    public function run(): void
    {
        $activeAcademicYear = AcademicYear::where('is_active', true)->first();

        if (!$activeAcademicYear) {
            $this->command->warn('No active academic year found. Skipping WorkloadAllocationSeeder.');
            return;
        }

        // Get sample teachers (guru_mapel)
        $teachers = User::role('guru_mapel')->take(5)->get();

        if ($teachers->isEmpty()) {
            $this->command->warn('No teachers found. Skipping WorkloadAllocationSeeder.');
            return;
        }

        // Get sample subjects
        $subjects = Subject::where('is_active', true)->take(10)->get();

        if ($subjects->isEmpty()) {
            $this->command->warn('No subjects found. Skipping WorkloadAllocationSeeder.');
            return;
        }

        // Get sample classes
        $classes = ClassRoom::take(6)->get();

        if ($classes->isEmpty()) {
            $this->command->warn('No classes found. Skipping WorkloadAllocationSeeder.');
            return;
        }

        $service = new WorkloadAllocationService();
        $count = 0;

        foreach ($teachers as $teacher) {
            // Each teacher gets 3-4 allocations
            $numAllocations = rand(3, 4);

            for ($i = 0; $i < $numAllocations; $i++) {
                $subject = $subjects->random();
                $class = $classes->random();

                // Check if allocation already exists
                $exists = TeacherWorkloadAllocation::where('teacher_id', $teacher->id)
                    ->where('subject_id', $subject->id)
                    ->where('class_room_id', $class->id)
                    ->where('academic_year_id', $activeAcademicYear->id)
                    ->exists();

                if ($exists) {
                    continue;
                }

                $allocation = TeacherWorkloadAllocation::create([
                    'academic_year_id' => $activeAcademicYear->id,
                    'teacher_id' => $teacher->id,
                    'subject_id' => $subject->id,
                    'class_room_id' => $class->id,
                    'allocated_hours' => rand(4, 8), // 4-8 jam per minggu
                    'allocation_type' => 'regular',
                    'status' => 'active',
                    'notes' => 'Alokasi otomatis dari seeder',
                    'created_by' => 1,
                    'approved_by' => 1,
                    'submitted_at' => now(),
                    'approved_at' => now(),
                ]);

                $count++;
            }

            // Calculate workload summary
            $service->calculateTeacherWorkload($teacher->id, $activeAcademicYear->id);
        }

        $this->command->info("✅ Created {$count} workload allocations!");
    }
}
