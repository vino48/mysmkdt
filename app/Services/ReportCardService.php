<?php

namespace App\Services;

use App\Models\Student;
use App\Models\FinalScore;
use App\Models\CompetencyReport;
use App\Models\P5Assessment;
use App\Models\HomeroomComment;
use App\Models\PklReport;
use App\Models\ReportCardGeneration;
use App\Models\StudentAttendance;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class ReportCardService
{
    /**
     * Generate E-Rapor PDF untuk satu siswa
     */
    public function generateReportCard(
        int $studentId,
        int $academicYearId,
        string $semester
    ): ?ReportCardGeneration {
        $student = Student::with(['class'])->findOrFail($studentId);

        // Kumpulkan semua data rapor
        $reportData = $this->collectReportData($student, $academicYearId, $semester);

        // Generate PDF
        $pdf = Pdf::loadView('reports.e-rapor', $reportData);
        $pdf->setPaper('a4', 'portrait');

        // Save PDF
        $fileName = $this->generateFileName($student, $academicYearId, $semester);
        $filePath = 'report-cards/' . $academicYearId . '/' . $semester . '/' . $fileName;
        
        Storage::put($filePath, $pdf->output());

        // Create generation record
        $generation = ReportCardGeneration::create([
            'student_id' => $studentId,
            'class_id' => $student->class_id,
            'academic_year_id' => $academicYearId,
            'semester' => $semester,
            'file_path' => $filePath,
            'file_name' => $fileName,
            'file_size' => Storage::size($filePath),
            'status' => 'draft',
            'generated_at' => now(),
            'generated_by' => auth()->id(),
        ]);

        return $generation;
    }

    /**
     * Generate E-Rapor untuk seluruh kelas
     */
    public function generateClassReportCards(
        int $classId,
        int $academicYearId,
        string $semester
    ): array {
        $students = Student::where('class_id', $classId)->get();
        $results = [];

        foreach ($students as $student) {
            try {
                $generation = $this->generateReportCard(
                    $student->id,
                    $academicYearId,
                    $semester
                );

                $results[] = [
                    'student_id' => $student->id,
                    'student_name' => $student->name,
                    'status' => 'success',
                    'generation' => $generation,
                ];
            } catch (\Exception $e) {
                $results[] = [
                    'student_id' => $student->id,
                    'student_name' => $student->name,
                    'status' => 'failed',
                    'error' => $e->getMessage(),
                ];
            }
        }

        return $results;
    }

    /**
     * Kumpulkan semua data untuk rapor
     */
    private function collectReportData(
        Student $student,
        int $academicYearId,
        string $semester
    ): array {
        // A. Rapor Akademik (Nilai Pengetahuan)
        $academicScores = FinalScore::where('student_id', $student->id)
            ->where('academic_year_id', $academicYearId)
            ->where('semester', $semester)
            ->with(['subject', 'kktpSetting'])
            ->get();

        // B. Rapor Kompetensi
        $competencyReports = CompetencyReport::where('student_id', $student->id)
            ->where('academic_year_id', $academicYearId)
            ->where('semester', $semester)
            ->with('competencySkill')
            ->get();

        // C. Profil Pelajar Pancasila (P5)
        $p5Assessments = P5Assessment::where('student_id', $student->id)
            ->where('academic_year_id', $academicYearId)
            ->where('semester', $semester)
            ->get();

        // D. PKL & Teaching Factory
        $pklReport = PklReport::where('student_id', $student->id)
            ->where('academic_year_id', $academicYearId)
            ->first();

        $teachingFactoryReports = \App\Models\TeachingFactoryReport::where('student_id', $student->id)
            ->where('academic_year_id', $academicYearId)
            ->where('semester', $semester)
            ->get();

        // E. Ekstrakurikuler & Prestasi
        $extracurriculars = \App\Models\ExtracurricularReport::where('student_id', $student->id)
            ->where('academic_year_id', $academicYearId)
            ->where('semester', $semester)
            ->get();

        $achievements = \App\Models\StudentAchievementsReport::where('student_id', $student->id)
            ->where('academic_year_id', $academicYearId)
            ->where('semester', $semester)
            ->get();

        // F. Ketidakhadiran
        $attendance = [
            'sakit' => StudentAttendance::where('student_id', $student->id)
                ->where('academic_year_id', $academicYearId)
                ->where('status', 'sakit')
                ->count(),
            'izin' => StudentAttendance::where('student_id', $student->id)
                ->where('academic_year_id', $academicYearId)
                ->where('status', 'izin')
                ->count(),
            'alpha' => StudentAttendance::where('student_id', $student->id)
                ->where('academic_year_id', $academicYearId)
                ->where('status', 'alpha')
                ->count(),
        ];

        // G. Catatan Wali Kelas
        $homeroomComment = HomeroomComment::where('student_id', $student->id)
            ->where('academic_year_id', $academicYearId)
            ->where('semester', $semester)
            ->with('homeroomTeacher.user')
            ->first();

        return [
            'student' => $student,
            'academic_year' => \App\Models\AcademicYear::find($academicYearId),
            'semester' => $semester,
            'academic_scores' => $academicScores,
            'competency_reports' => $competencyReports,
            'p5_assessments' => $p5Assessments,
            'pkl_report' => $pklReport,
            'teaching_factory_reports' => $teachingFactoryReports,
            'extracurriculars' => $extracurriculars,
            'achievements' => $achievements,
            'attendance' => $attendance,
            'homeroom_comment' => $homeroomComment,
        ];
    }

    /**
     * Generate file name untuk rapor
     */
    private function generateFileName(
        Student $student,
        int $academicYearId,
        string $semester
    ): string {
        $studentName = str_replace(' ', '_', $student->name);
        $nisn = $student->nisn ?? $student->id;
        $timestamp = now()->format('YmdHis');

        return "RAPOR_{$nisn}_{$studentName}_{$academicYearId}_{$semester}_{$timestamp}.pdf";
    }

    /**
     * Check kelengkapan data rapor
     */
    public function checkReportCompleteness(
        int $studentId,
        int $academicYearId,
        string $semester
    ): array {
        $completeness = [
            'academic_scores' => false,
            'competency_reports' => false,
            'p5_assessments' => false,
            'homeroom_comment' => false,
            'is_complete' => false,
            'missing_items' => [],
        ];

        // Check nilai akademik
        $academicScoresCount = FinalScore::where('student_id', $studentId)
            ->where('academic_year_id', $academicYearId)
            ->where('semester', $semester)
            ->whereNotNull('final_score')
            ->count();

        $completeness['academic_scores'] = $academicScoresCount > 0;
        if (!$completeness['academic_scores']) {
            $completeness['missing_items'][] = 'Nilai akademik belum lengkap';
        }

        // Check rapor kompetensi
        $competencyCount = CompetencyReport::where('student_id', $studentId)
            ->where('academic_year_id', $academicYearId)
            ->where('semester', $semester)
            ->count();

        $completeness['competency_reports'] = $competencyCount > 0;
        if (!$completeness['competency_reports']) {
            $completeness['missing_items'][] = 'Rapor kompetensi belum diisi';
        }

        // Check P5
        $p5Count = P5Assessment::where('student_id', $studentId)
            ->where('academic_year_id', $academicYearId)
            ->where('semester', $semester)
            ->count();

        $completeness['p5_assessments'] = $p5Count >= 6; // 6 dimensi
        if (!$completeness['p5_assessments']) {
            $completeness['missing_items'][] = 'Penilaian P5 belum lengkap (harus 6 dimensi)';
        }

        // Check catatan wali kelas
        $homeroomComment = HomeroomComment::where('student_id', $studentId)
            ->where('academic_year_id', $academicYearId)
            ->where('semester', $semester)
            ->exists();

        $completeness['homeroom_comment'] = $homeroomComment;
        if (!$completeness['homeroom_comment']) {
            $completeness['missing_items'][] = 'Catatan wali kelas belum diisi';
        }

        // Overall completeness
        $completeness['is_complete'] = 
            $completeness['academic_scores'] &&
            $completeness['competency_reports'] &&
            $completeness['p5_assessments'] &&
            $completeness['homeroom_comment'];

        return $completeness;
    }
}
