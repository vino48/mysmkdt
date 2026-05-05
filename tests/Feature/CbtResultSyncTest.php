<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\ClassRoom;
use App\Models\CompetencySkill;
use App\Models\Student;
use App\Models\Subject;
use App\Models\User;
use App\Services\CbtApiService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class CbtResultSyncTest extends TestCase
{
    use RefreshDatabase;

    public function test_waka_can_sync_cbt_results_from_cbt_api()
    {
        Role::create(['name' => 'waka_kurikulum', 'guard_name' => 'web']);
        $user = User::factory()->create([
            'nama_lengkap' => 'Waka Test',
            'email' => 'waka@example.com',
            'password' => Hash::make('password'),
        ]);
        $user->assignRole('waka_kurikulum');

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

        $mock = $this->mock(CbtApiService::class, function ($mock) use ($academicYear, $classRoom, $subject, $student) {
            $mock->shouldReceive('syncResults')
                ->once()
                ->andReturn(collect([
                    [
                        'student_id' => $student->id,
                        'subject_id' => $subject->id,
                        'academic_year_id' => $academicYear->id,
                        'semester' => (string) $academicYear->semester,
                        'jenis_penilaian' => 'uts',
                        'nilai' => 82.50,
                        'source' => 'cbt_api',
                        'payload' => ['source' => 'cbt_api'],
                        'imported_at' => now(),
                    ],
                    [
                        'student_id' => $student->id,
                        'subject_id' => $subject->id,
                        'academic_year_id' => $academicYear->id,
                        'semester' => (string) $academicYear->semester,
                        'jenis_penilaian' => 'uas',
                        'nilai' => 88.00,
                        'source' => 'cbt_api',
                        'payload' => ['source' => 'cbt_api'],
                        'imported_at' => now(),
                    ],
                ]));
        });

        $response = $this->actingAs($user)
            ->post(route('cbt-results.sync'), [
                'class_id' => $classRoom->id,
                'subject_id' => $subject->id,
                'academic_year_id' => $academicYear->id,
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('cbt_results', [
            'student_id' => $student->id,
            'subject_id' => $subject->id,
            'jenis_penilaian' => 'uts',
            'nilai' => 82.50,
        ]);
        $this->assertDatabaseHas('cbt_results', [
            'student_id' => $student->id,
            'subject_id' => $subject->id,
            'jenis_penilaian' => 'uas',
            'nilai' => 88.00,
        ]);
    }
}
