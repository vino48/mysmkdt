<?php

namespace App\Modules\Akademik\Services;

use App\Models\SchoolSetting;
use App\Models\TimeSlot;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class TimeSlotService
{
    /**
     * Generate time slots based on school settings
     */
    public function generateTimeSlots(int $academicYearId): int
    {
        $settings = SchoolSetting::where('academic_year_id', $academicYearId)
            ->where('is_active', true)
            ->firstOrFail();

        $count = 0;
        DB::beginTransaction();
        try {
            // Delete existing time slots for this academic year
            TimeSlot::where('academic_year_id', $academicYearId)->delete();

            // Generate for each day
            for ($day = 1; $day <= $settings->academic_days; $day++) {
                $count += $this->generateTimeSlotsForDay(
                    $academicYearId,
                    $day,
                    $settings
                );
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }

        return $count;
    }

    /**
     * Generate time slots for a specific day
     */
    protected function generateTimeSlotsForDay(int $academicYearId, int $dayOfWeek, SchoolSetting $settings): int
    {
        $count = 0;
        $slotNumber = 1;
        $currentTime = Carbon::parse('07:00'); // Default start time

        // Check if this day has special rules
        $specialRules = $settings->getSpecialDayRulesFormatted();
        $dayName = $this->getDayName($dayOfWeek);
        $dayKey = strtolower($dayName);

        $slotsPerDay = $settings->time_slots_per_day;
        $lessonDuration = $settings->lesson_duration;

        // Apply special rules if exists
        if (isset($specialRules[$dayKey])) {
            $slotsPerDay = $specialRules[$dayKey]['slots'] ?? $slotsPerDay;
            $lessonDuration = $specialRules[$dayKey]['duration'] ?? $lessonDuration;
        }

        // Get break times
        $breakTimes = $settings->getBreakTimesFormatted();

        for ($i = 1; $i <= $slotsPerDay; $i++) {
            // Check if this slot should be a break
            $breakInfo = $this->getBreakInfo($i, $breakTimes);

            if ($breakInfo) {
                // Create break slot
                TimeSlot::create([
                    'academic_year_id' => $academicYearId,
                    'day_of_week' => $dayOfWeek,
                    'slot_number' => $slotNumber,
                    'start_time' => $currentTime->format('H:i'),
                    'end_time' => $currentTime->copy()->addMinutes($breakInfo['duration'])->format('H:i'),
                    'is_break' => true,
                    'break_duration' => $breakInfo['duration'],
                    'label' => $breakInfo['label'] ?? 'Istirahat',
                    'is_active' => true,
                ]);

                $currentTime->addMinutes($breakInfo['duration']);
                $slotNumber++;
                $count++;
            }

            // Create regular lesson slot
            $endTime = $currentTime->copy()->addMinutes($lessonDuration);

            TimeSlot::create([
                'academic_year_id' => $academicYearId,
                'day_of_week' => $dayOfWeek,
                'slot_number' => $slotNumber,
                'start_time' => $currentTime->format('H:i'),
                'end_time' => $endTime->format('H:i'),
                'is_break' => false,
                'break_duration' => 0,
                'label' => "Jam ke-{$i}",
                'is_active' => true,
            ]);

            $currentTime = $endTime;
            $slotNumber++;
            $count++;
        }

        return $count;
    }

    /**
     * Get break info for a specific slot
     */
    protected function getBreakInfo(int $slotNumber, array $breakTimes): ?array
    {
        foreach ($breakTimes as $break) {
            if (($break['after_slot'] ?? 0) == $slotNumber - 1) {
                return $break;
            }
        }

        return null;
    }

    /**
     * Get day name from number
     */
    protected function getDayName(int $dayOfWeek): string
    {
        $days = [
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
        ];

        return $days[$dayOfWeek] ?? 'Unknown';
    }

    /**
     * Get time slots grid for display
     */
    public function getTimeSlotsGrid(int $academicYearId): array
    {
        $settings = SchoolSetting::where('academic_year_id', $academicYearId)
            ->where('is_active', true)
            ->first();

        if (!$settings) {
            return [];
        }

        $grid = [];
        for ($day = 1; $day <= $settings->academic_days; $day++) {
            $slots = TimeSlot::where('academic_year_id', $academicYearId)
                ->where('day_of_week', $day)
                ->where('is_active', true)
                ->orderBy('slot_number')
                ->get();

            $grid[$day] = [
                'day_name' => $this->getDayName($day),
                'slots' => $slots,
                'regular_slots' => $slots->where('is_break', false),
                'break_slots' => $slots->where('is_break', true),
            ];
        }

        return $grid;
    }

    /**
     * Update time slot
     */
    public function updateTimeSlot(int $timeSlotId, array $data): TimeSlot
    {
        $timeSlot = TimeSlot::findOrFail($timeSlotId);
        $timeSlot->update($data);

        return $timeSlot->fresh();
    }

    /**
     * Bulk update time slots
     */
    public function bulkUpdateTimeSlots(array $updates): int
    {
        $count = 0;
        DB::beginTransaction();
        try {
            foreach ($updates as $update) {
                if (!isset($update['id'])) {
                    continue;
                }

                $timeSlot = TimeSlot::find($update['id']);
                if ($timeSlot) {
                    $timeSlot->update($update);
                    $count++;
                }
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }

        return $count;
    }

    /**
     * Get available time slots for scheduling
     */
    public function getAvailableTimeSlots(int $academicYearId, int $dayOfWeek): array
    {
        return TimeSlot::where('academic_year_id', $academicYearId)
            ->where('day_of_week', $dayOfWeek)
            ->where('is_active', true)
            ->where('is_break', false)
            ->orderBy('slot_number')
            ->get()
            ->toArray();
    }

    /**
     * Check if time slot is available for scheduling
     */
    public function isTimeSlotAvailable(int $timeSlotId, int $teacherId, int $classRoomId): bool
    {
        // Check if teacher has schedule at this time
        $teacherBusy = \App\Models\Schedule::where('time_slot_id', $timeSlotId)
            ->where('teacher_id', $teacherId)
            ->where('status', 'published')
            ->exists();

        if ($teacherBusy) {
            return false;
        }

        // Check if class has schedule at this time
        $classBusy = \App\Models\Schedule::where('time_slot_id', $timeSlotId)
            ->where('class_id', $classRoomId)
            ->where('status', 'published')
            ->exists();

        if ($classBusy) {
            return false;
        }

        return true;
    }
}
