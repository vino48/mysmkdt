<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\ClassRoom;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CbtResultSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $academicYear = AcademicYear::where('is_active', true)->first();
        $classRoom = ClassRoom::where('is_active', true)->first();
        $subject = Subject::where('is_active', true)->first();
        $student = Student::whereNotNull('class_id')->where('class_id', $classRoom?->id)->first();

        if (! $academicYear || ! $classRoom || ! $subject || ! $student) {
            return;
        }

        DB::table('cbt_results')->updateOrInsert([
            'student_id' => $student->id,
            'subject_id' => $subject->id,
            'academic_year_id' => $academicYear->id,
            'semester' => (string) $academicYear->semester,
            'jenis_penilaian' => 'uts',
        ], [
            'nilai' => 80.00,
            'source' => 'seeded_cbt',
            'payload' => json_encode(['seed' => true]),
            'imported_at' => Carbon::now(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        DB::table('cbt_results')->updateOrInsert([
            'student_id' => $student->id,
            'subject_id' => $subject->id,
            'academic_year_id' => $academicYear->id,
            'semester' => (string) $academicYear->semester,
            'jenis_penilaian' => 'uas',
        ], [
            'nilai' => 85.00,
            'source' => 'seeded_cbt',
            'payload' => json_encode(['seed' => true]),
            'imported_at' => Carbon::now(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);
    }
}
