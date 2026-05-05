<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Modules\Akademik\Services\TimeSlotService;
use Illuminate\Database\Seeder;

class TimeSlotSeeder extends Seeder
{
    public function run(): void
    {
        $activeAcademicYear = AcademicYear::where('is_active', true)->first();

        if (!$activeAcademicYear) {
            $this->command->warn('No active academic year found. Skipping TimeSlotSeeder.');
            return;
        }

        $service = new TimeSlotService();
        $count = $service->generateTimeSlots($activeAcademicYear->id);

        $this->command->info("✅ Generated {$count} time slots!");
    }
}
