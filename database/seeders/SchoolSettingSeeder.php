<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\SchoolSetting;
use Illuminate\Database\Seeder;

class SchoolSettingSeeder extends Seeder
{
    public function run(): void
    {
        $activeAcademicYear = AcademicYear::where('is_active', true)->first();

        if (!$activeAcademicYear) {
            $this->command->warn('No active academic year found. Skipping SchoolSettingSeeder.');
            return;
        }

        SchoolSetting::create([
            'academic_year_id' => $activeAcademicYear->id,
            'academic_days' => 6, // Senin - Sabtu
            'time_slots_per_day' => 8,
            'lesson_duration' => 45, // menit
            'break_times' => [
                [
                    'after_slot' => 2,
                    'duration' => 15,
                    'label' => 'Istirahat 1',
                ],
                [
                    'after_slot' => 4,
                    'duration' => 30,
                    'label' => 'Istirahat 2 & Sholat Dzuhur',
                ],
                [
                    'after_slot' => 6,
                    'duration' => 15,
                    'label' => 'Istirahat 3',
                ],
            ],
            'special_day_rules' => [
                'jumat' => [
                    'slots' => 6,
                    'duration' => 40,
                    'note' => 'Jumat lebih pendek karena Sholat Jumat',
                ],
            ],
            'min_teacher_hours' => 18,
            'max_teacher_hours' => 30,
            'p5_enabled' => true,
            'p5_allocation_type' => 'integrated',
            'p5_projects_per_semester' => 3,
            'p5_hours_per_week' => 4,
            'pkl_duration_months' => 6,
            'pkl_schedule_type' => 'full_time',
            'is_active' => true,
            'notes' => 'Pengaturan default untuk tahun ajaran ' . $activeAcademicYear->nama_tahun_ajaran,
            'created_by' => 1, // Super Admin
        ]);

        $this->command->info('✅ School settings created successfully!');
    }
}
