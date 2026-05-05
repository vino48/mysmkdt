<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\CbtResult;
use App\Models\ClassRoom;
use App\Models\CompetencySkill;
use App\Models\Student;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class StudentScoreTest extends TestCase
{
    use RefreshDatabase;

    private function createBasicAcademicData(): array
    {
        $competencySkill = CompetencySkill::create([
            'kode_kompetensi' => 'TKJ01',
            'nama_kompetensi' => 'Teknologi Informasi',
        ]);
        $academicYear = AcademicYear::create([
            'tahun_ajaran' => '2025/2026',
            'semester' => 2,
            'tanggal_mulai' => '2025-07-01',
            'tanggal_selesai' => '2026-06-30',
            'is_active' => true,
            'status' => 'aktif',
        ]);
        $classRoom = ClassRoom::create([
            'nama_kelas' => 'X TKJ 1',
            'tingkat' => 10,
            'nomor_kelas' => 1,
            'competency_skill_id' => $competencySkill->id,
            'tahun_ajaran' => '2025/2026',
            'is_active' => true,
        ]);
        $subject = Subject::create([
            'kode_mapel' => 'MATH01',
            'nama_mapel' => 'Matematika',
            'kategori' => 'Umum',
            'competency_skill_id' => $competencySkill->id,
            'jam_per_minggu' => 4,
            'kkm' => 75,
            'is_active' => true,
        ]);
        $student = Student::create([
            'external_id' => 'S0001',
            'nis' => '1001',
            'nama_lengkap' => 'Budi',
            'jenis_kelamin' => 'L',
            'tahun_masuk' => '2025',
            'class_id' => $classRoom->id,
            'status' => 'aktif',
        ]);

        return compact('competencySkill', 'academicYear', 'classRoom', 'subject', 'student');
    }

    public function test_uts_uas_scores_are_rejected_when_cbt_data_is_missing()
    {
        $user = User::factory()->create([
            'nama_lengkap' => 'Guru Test',
            'email' => 'guru@example.com',
            'password' => Hash::make('password'),
        ]);

        extract($this->createBasicAcademicData());

        $response = $this->actingAs($user)
            ->post(route('scores.store'), [
                'class_id' => $classRoom->id,
                'subject_id' => $subject->id,
                'academic_year_id' => $academicYear->id,
                'jenis_penilaian' => 'uts',
                'scores' => [
                    [
                        'student_id' => $student->id,
                        'nilai' => 90,
                    ],
                ],
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('error');
        $this->assertDatabaseMissing('student_scores', [
            'student_id' => $student->id,
            'subject_id' => $subject->id,
            'academic_year_id' => $academicYear->id,
            'jenis_penilaian' => 'uts',
        ]);
    }

    public function test_uts_uas_scores_use_cbt_results_when_available()
    {
        $user = User::factory()->create([
            'nama_lengkap' => 'Guru Test',
            'email' => 'guru2@example.com',
            'password' => Hash::make('password'),
        ]);

        extract($this->createBasicAcademicData());

        CbtResult::create([
            'student_id' => $student->id,
            'subject_id' => $subject->id,
            'academic_year_id' => $academicYear->id,
            'semester' => (string) $academicYear->semester,
            'jenis_penilaian' => 'uts',
            'nilai' => 78.5,
            'source' => 'cbt_api',
            'payload' => ['source' => 'cbt_api'],
            'imported_at' => now(),
        ]);

        $response = $this->actingAs($user)
            ->post(route('scores.store'), [
                'class_id' => $classRoom->id,
                'subject_id' => $subject->id,
                'academic_year_id' => $academicYear->id,
                'jenis_penilaian' => 'uts',
                'scores' => [
                    [
                        'student_id' => $student->id,
                        'nilai' => 90,
                    ],
                ],
            ]);

        $response->assertRedirect(route('scores.index', [
            'class_id' => $classRoom->id,
            'subject_id' => $subject->id,
        ]));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('student_scores', [
            'student_id' => $student->id,
            'subject_id' => $subject->id,
            'academic_year_id' => $academicYear->id,
            'jenis_penilaian' => 'uts',
            'nilai' => 78.5,
        ]);
    }
}
