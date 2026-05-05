<?php

use Illuminate\Support\Facades\Route;
use App\Modules\Akademik\Controllers\{
    PerangkatAjarController,
    ScheduleController,
    ScheduleImportController,
    AttendanceTeachingController,
    TeachingJournalController,
    LessonPlanController,
    StudentScoreController,
    RaporController,
    HomeroomNoteController,
    MonitoringController,
    PromotionController,
    SubjectController,
    WaliKelasController,
    KktpSettingController,
    LearningAchievementController,
    LearningObjectiveController,
    ReportCardController,
    ScheduleEnhancementController,
    ScoringController,
    TeachingModuleController,
    CbtResultController
};

/*
|--------------------------------------------------------------------------
| Modul Akademik Routes
|--------------------------------------------------------------------------
| Semua routes yang berkaitan dengan akademik:
| - Jadwal Pelajaran
| - Absensi Mengajar
| - Jurnal Mengajar
| - Modul Ajar (RPP/Lesson Plans)
| - Nilai Siswa
| - E-Rapor
| - Catatan Wali Kelas
| - Monitoring Guru
| - Kenaikan Kelas
| - Perangkat Ajar (CP, TP, ATP, Modul Ajar, KKTP)
| - Mata Pelajaran
*/

Route::middleware(['web', 'auth'])->group(function () {
    
    // ── JADWAL PELAJARAN ──
    Route::resource('schedules', ScheduleController::class)->except('show');
    Route::middleware('role:super_admin|waka_kurikulum')->group(function () {
        Route::get('/schedules-import', [ScheduleImportController::class, 'showForm'])->name('schedules.import.form');
        Route::post('/schedules-import', [ScheduleImportController::class, 'import'])->name('schedules.import');
    });

    // ── ABSENSI MENGAJAR ──
    Route::get('/attendance-teaching', [AttendanceTeachingController::class, 'index'])->name('attendance-teaching.index');
    Route::post('/attendance-teaching/checkin', [AttendanceTeachingController::class, 'checkin'])->name('attendance-teaching.checkin');
    Route::post('/attendance-teaching/update-status', [AttendanceTeachingController::class, 'updateStatus'])->name('attendance-teaching.update-status');

    // ── JURNAL MENGAJAR ──
    Route::resource('journals', TeachingJournalController::class)->except('show');

    // ── MODUL AJAR (RPP / Lesson Plans) ──
    Route::resource('lesson-plans', LessonPlanController::class)->except('show');
    Route::post('/lesson-plans/{lessonPlan}/approve', [LessonPlanController::class, 'approve'])
        ->middleware('role:super_admin|waka_kurikulum')
        ->name('lesson-plans.approve');
    Route::post('/lesson-plans/{lessonPlan}/reject', [LessonPlanController::class, 'reject'])
        ->middleware('role:super_admin|waka_kurikulum')
        ->name('lesson-plans.reject');
    Route::get('/lesson-plans/{lessonPlan}/pdf', [LessonPlanController::class, 'pdf'])->name('lesson-plans.pdf');

    // ── NILAI SISWA ──
    Route::get('/scores', [StudentScoreController::class, 'index'])->name('scores.index');
    Route::get('/scores/create', [StudentScoreController::class, 'create'])->name('scores.create');
    Route::post('/scores', [StudentScoreController::class, 'store'])->name('scores.store');
    Route::delete('/scores/{score}', [StudentScoreController::class, 'destroy'])->name('scores.destroy');

    // ── E-RAPOR ──
    Route::get('/rapor', [RaporController::class, 'index'])->name('rapor.index');
    Route::get('/rapor/print', [RaporController::class, 'print'])->name('rapor.print');
    Route::get('/rapor/print-bulk', [RaporController::class, 'printBulk'])->name('rapor.print-bulk');

    // ── CATATAN WALI KELAS ──
    Route::get('/homeroom', [HomeroomNoteController::class, 'index'])->name('homeroom.index');
    Route::get('/homeroom/{student}/edit', [HomeroomNoteController::class, 'edit'])->name('homeroom.edit');
    Route::post('/homeroom', [HomeroomNoteController::class, 'store'])->name('homeroom.store');
    Route::delete('/homeroom/{note}', [HomeroomNoteController::class, 'destroy'])->name('homeroom.destroy');

    // ── MONITORING GURU ──
    Route::middleware('role:super_admin|waka_kurikulum|kepala_sekolah')->group(function () {
        Route::get('/monitoring', [MonitoringController::class, 'index'])->name('monitoring.index');
        Route::get('/monitoring/{teacher}', [MonitoringController::class, 'show'])->name('monitoring.show');
    });

    // ── KENAIKAN KELAS ──
    Route::middleware('role:super_admin|waka_kurikulum')->group(function () {
        Route::get('/promotion', [PromotionController::class, 'index'])->name('promotion.index');
        Route::get('/promotion/show', [PromotionController::class, 'show'])->name('promotion.show');
        Route::post('/promotion/promote', [PromotionController::class, 'promote'])->name('promotion.promote');
    });

    // ── MATA PELAJARAN (Master Data) ──
    Route::middleware('role:super_admin|waka_kurikulum|tata_usaha')->group(function () {
        Route::resource('subjects', SubjectController::class)->except('show');
    });

    // ── PERANGKAT AJAR (Waka Kurikulum & Guru Mapel) ──
    Route::middleware('role:super_admin|waka_kurikulum|guru_mapel')
        ->prefix('akademik')
        ->name('akademik.')
        ->group(function () {
            
            Route::prefix('perangkat-ajar')->name('perangkat-ajar.')->group(function () {
                
                // Dashboard
                Route::get('/', [PerangkatAjarController::class, 'dashboard'])->name('dashboard');
                
                // Capaian Pembelajaran (CP)
                Route::get('/cp', [PerangkatAjarController::class, 'index'])->name('cp.index');
                Route::get('/cp/create', [PerangkatAjarController::class, 'create'])->name('cp.create');
                Route::post('/cp', [PerangkatAjarController::class, 'store'])->name('cp.store');
                Route::get('/cp/{id}/edit', [PerangkatAjarController::class, 'edit'])->name('cp.edit');
                Route::put('/cp/{id}', [PerangkatAjarController::class, 'update'])->name('cp.update');
                Route::delete('/cp/{id}', [PerangkatAjarController::class, 'destroy'])->name('cp.destroy');
                Route::post('/cp/{id}/approve', [PerangkatAjarController::class, 'approve'])->name('cp.approve');
                Route::post('/cp/{id}/reject', [PerangkatAjarController::class, 'reject'])->name('cp.reject');
                
                // Tujuan Pembelajaran (TP)
                Route::get('/tp', [PerangkatAjarController::class, 'tpIndex'])->name('tp.index');
                Route::get('/tp/create', [PerangkatAjarController::class, 'tpCreate'])->name('tp.create');
                Route::post('/tp', [PerangkatAjarController::class, 'tpStore'])->name('tp.store');
                Route::get('/tp/{id}/edit', [PerangkatAjarController::class, 'tpEdit'])->name('tp.edit');
                Route::put('/tp/{id}', [PerangkatAjarController::class, 'tpUpdate'])->name('tp.update');
                Route::delete('/tp/{id}', [PerangkatAjarController::class, 'tpDestroy'])->name('tp.destroy');
                Route::post('/tp/{id}/approve', [PerangkatAjarController::class, 'tpApprove'])->name('tp.approve');
                Route::post('/tp/{id}/reject', [PerangkatAjarController::class, 'tpReject'])->name('tp.reject');
            });
        });

    // ── WALI KELAS DASHBOARD ──
    Route::middleware('role:super_admin|guru_mapel')->prefix('wali-kelas')->name('wali-kelas.')->group(function () {
        Route::get('/', [WaliKelasController::class, 'dashboard'])->name('dashboard');
        
        // Catatan Siswa
        Route::get('/catatan', [WaliKelasController::class, 'catatanIndex'])->name('catatan.index');
        Route::post('/catatan', [WaliKelasController::class, 'catatanStore'])->name('catatan.store');
        
        // Tagihan SPP
        Route::get('/tagihan', [WaliKelasController::class, 'tagihanIndex'])->name('tagihan.index');
        
        // Komunikasi Orang Tua
        Route::get('/komunikasi', [WaliKelasController::class, 'komunikasiIndex'])->name('komunikasi.index');
        Route::post('/komunikasi', [WaliKelasController::class, 'komunikasiStore'])->name('komunikasi.store');
    });

    // ── KKTP SETTINGS (Kriteria Ketercapaian Tujuan Pembelajaran) ──
    Route::middleware('role:super_admin|waka_kurikulum|guru_mapel')->prefix('kktp')->name('kktp.')->group(function () {
        Route::get('/', [KktpSettingController::class, 'index'])->name('index');
        Route::get('/create', [KktpSettingController::class, 'create'])->name('create');
        Route::post('/', [KktpSettingController::class, 'store'])->name('store');
        Route::get('/{kktp}/edit', [KktpSettingController::class, 'edit'])->name('edit');
        Route::put('/{kktp}', [KktpSettingController::class, 'update'])->name('update');
        Route::delete('/{kktp}', [KktpSettingController::class, 'destroy'])->name('destroy');
    });

    // ── LEARNING ACHIEVEMENTS (Capaian Pembelajaran) ──
    Route::middleware('role:super_admin|waka_kurikulum|guru_mapel')->prefix('learning-achievements')->name('learning-achievements.')->group(function () {
        Route::get('/', [LearningAchievementController::class, 'index'])->name('index');
        Route::get('/create', [LearningAchievementController::class, 'create'])->name('create');
        Route::post('/', [LearningAchievementController::class, 'store'])->name('store');
        Route::get('/{achievement}/edit', [LearningAchievementController::class, 'edit'])->name('edit');
        Route::put('/{achievement}', [LearningAchievementController::class, 'update'])->name('update');
        Route::delete('/{achievement}', [LearningAchievementController::class, 'destroy'])->name('destroy');
    });

    // ── LEARNING OBJECTIVES (Tujuan Pembelajaran) ──
    Route::middleware('role:super_admin|waka_kurikulum|guru_mapel')->prefix('learning-objectives')->name('learning-objectives.')->group(function () {
        Route::get('/', [LearningObjectiveController::class, 'index'])->name('index');
        Route::get('/create', [LearningObjectiveController::class, 'create'])->name('create');
        Route::post('/', [LearningObjectiveController::class, 'store'])->name('store');
        Route::get('/{objective}/edit', [LearningObjectiveController::class, 'edit'])->name('edit');
        Route::put('/{objective}', [LearningObjectiveController::class, 'update'])->name('update');
        Route::delete('/{objective}', [LearningObjectiveController::class, 'destroy'])->name('destroy');
    });

    // ── TEACHING MODULES (Modul Ajar) ──
    Route::middleware('role:super_admin|waka_kurikulum|guru_mapel')->prefix('teaching-modules')->name('teaching-modules.')->group(function () {
        Route::get('/', [TeachingModuleController::class, 'index'])->name('index');
        Route::get('/create', [TeachingModuleController::class, 'create'])->name('create');
        Route::post('/', [TeachingModuleController::class, 'store'])->name('store');
        Route::get('/{module}/edit', [TeachingModuleController::class, 'edit'])->name('edit');
        Route::put('/{module}', [TeachingModuleController::class, 'update'])->name('update');
        Route::delete('/{module}', [TeachingModuleController::class, 'destroy'])->name('destroy');
        Route::post('/{module}/approve', [TeachingModuleController::class, 'approve'])->name('approve');
        Route::post('/{module}/reject', [TeachingModuleController::class, 'reject'])->name('reject');
    });

    // ── SCHEDULE ENHANCEMENT (Jadwal Lanjutan) ──
    Route::middleware('role:super_admin|waka_kurikulum')->prefix('schedule-enhancement')->name('schedule-enhancement.')->group(function () {
        // Templates
        Route::get('/templates', [ScheduleEnhancementController::class, 'getTemplates'])->name('templates.index');
        Route::post('/templates', [ScheduleEnhancementController::class, 'saveTemplate'])->name('templates.store');
        Route::post('/templates/{template}/apply', [ScheduleEnhancementController::class, 'applyTemplate'])->name('templates.apply');
        
        // Conflicts
        Route::get('/conflicts', [ScheduleEnhancementController::class, 'getConflicts'])->name('conflicts.index');
        Route::post('/conflicts/{conflict}/resolve', [ScheduleEnhancementController::class, 'resolveConflict'])->name('conflicts.resolve');
        
        // Workload
        Route::get('/workload', [ScheduleEnhancementController::class, 'getWorkload'])->name('workload.index');
        
        // Room Availability
        Route::get('/rooms', [ScheduleEnhancementController::class, 'getRoomAvailability'])->name('rooms.index');
    });

    // ── SCORING (Penilaian) ──
    Route::middleware('role:super_admin|waka_kurikulum|guru_mapel')->prefix('scoring')->name('scoring.')->group(function () {
        // Daily Scores (NH)
        Route::get('/daily', [ScoringController::class, 'getDailyScores'])->name('daily.index');
        Route::post('/daily', [ScoringController::class, 'storeDailyScore'])->name('daily.store');
        Route::put('/daily/{score}', [ScoringController::class, 'updateDailyScore'])->name('daily.update');
        Route::delete('/daily/{score}', [ScoringController::class, 'destroyDailyScore'])->name('daily.destroy');
        
        // Quiz Scores
        Route::get('/quiz', [ScoringController::class, 'getQuizScores'])->name('quiz.index');
        Route::post('/quiz', [ScoringController::class, 'storeQuizScore'])->name('quiz.store');
        Route::put('/quiz/{score}', [ScoringController::class, 'updateQuizScore'])->name('quiz.update');
        Route::delete('/quiz/{score}', [ScoringController::class, 'destroyQuizScore'])->name('quiz.destroy');
        
        // Exam Scores
        Route::get('/exam', [ScoringController::class, 'getExamScores'])->name('exam.index');
        Route::post('/exam', [ScoringController::class, 'storeExamScore'])->name('exam.store');
        Route::put('/exam/{score}', [ScoringController::class, 'updateExamScore'])->name('exam.update');
        Route::delete('/exam/{score}', [ScoringController::class, 'destroyExamScore'])->name('exam.destroy');
        
        // Final Scores
        Route::get('/final', [ScoringController::class, 'getFinalScores'])->name('final.index');
        Route::post('/final/calculate', [ScoringController::class, 'calculateFinalScores'])->name('final.calculate');
    });

    // ── REPORT CARDS (Rapor) ──
    Route::middleware('role:super_admin|waka_kurikulum|guru_mapel')->prefix('report-cards')->name('report-cards.')->group(function () {
        // Competency Reports
        Route::get('/competency', [ReportCardController::class, 'getCompetencyReports'])->name('competency.index');
        Route::post('/competency', [ReportCardController::class, 'storeCompetencyReport'])->name('competency.store');
        Route::put('/competency/{report}', [ReportCardController::class, 'updateCompetencyReport'])->name('competency.update');
        
        // P5 Assessments
        Route::get('/p5', [ReportCardController::class, 'getP5Assessments'])->name('p5.index');
        Route::post('/p5', [ReportCardController::class, 'storeP5Assessment'])->name('p5.store');
        Route::put('/p5/{assessment}', [ReportCardController::class, 'updateP5Assessment'])->name('p5.update');
        
        // Homeroom Comments
        Route::get('/comments', [ReportCardController::class, 'getHomeroomComments'])->name('comments.index');
        Route::post('/comments', [ReportCardController::class, 'storeHomeroomComment'])->name('comments.store');
        Route::put('/comments/{comment}', [ReportCardController::class, 'updateHomeroomComment'])->name('comments.update');
        
        // PKL Reports
        Route::get('/pkl', [ReportCardController::class, 'getPklReports'])->name('pkl.index');
        Route::post('/pkl', [ReportCardController::class, 'storePklReport'])->name('pkl.store');
        Route::put('/pkl/{report}', [ReportCardController::class, 'updatePklReport'])->name('pkl.update');
        
        // Generate Report Cards
        Route::post('/generate', [ReportCardController::class, 'generateReportCards'])->name('generate');
        Route::get('/download/{generation}', [ReportCardController::class, 'downloadReportCard'])->name('download');
    });

    // ── CBT RESULTS (Hasil CBT) ──
    Route::middleware('role:super_admin|waka_kurikulum|guru_mapel')->prefix('cbt-results')->name('cbt-results.')->group(function () {
        Route::post('/sync', [CbtResultController::class, 'sync'])->name('sync');
        Route::get('/', [CbtResultController::class, 'index'])->name('index');
    });

    // ── WORKLOAD ALLOCATION (Alokasi Jam Mengajar) ──
    Route::middleware('role:super_admin|waka_kurikulum')->prefix('akademik')->name('akademik.')->group(function () {
        
        // Dashboard Beban Mengajar
        Route::get('/workload/dashboard', [\App\Modules\Akademik\Controllers\Workload\WorkloadDashboardController::class, 'index'])
            ->name('workload.dashboard');
        Route::get('/workload/teacher/{teacher}', [\App\Modules\Akademik\Controllers\Workload\WorkloadDashboardController::class, 'teacherDetail'])
            ->name('workload.teacher-detail');
        Route::post('/workload/recalculate', [\App\Modules\Akademik\Controllers\Workload\WorkloadDashboardController::class, 'recalculate'])
            ->name('workload.recalculate');
        Route::get('/workload/export', [\App\Modules\Akademik\Controllers\Workload\WorkloadDashboardController::class, 'export'])
            ->name('workload.export');
        
        // CRUD Alokasi
        Route::resource('workload', \App\Modules\Akademik\Controllers\Workload\WorkloadAllocationController::class)
            ->except('show');
        
        // Workflow Actions
        Route::post('/workload/{allocation}/submit', [\App\Modules\Akademik\Controllers\Workload\WorkloadAllocationController::class, 'submit'])
            ->name('workload.submit');
        Route::post('/workload/{allocation}/approve', [\App\Modules\Akademik\Controllers\Workload\WorkloadAllocationController::class, 'approve'])
            ->name('workload.approve');
        Route::post('/workload/{allocation}/reject', [\App\Modules\Akademik\Controllers\Workload\WorkloadAllocationController::class, 'reject'])
            ->name('workload.reject');
        Route::post('/workload/{allocation}/activate', [\App\Modules\Akademik\Controllers\Workload\WorkloadAllocationController::class, 'activate'])
            ->name('workload.activate');
        
        // Bulk Actions
        Route::post('/workload/bulk-submit', [\App\Modules\Akademik\Controllers\Workload\WorkloadAllocationController::class, 'bulkSubmit'])
            ->name('workload.bulk-submit');
        Route::post('/workload/bulk-approve', [\App\Modules\Akademik\Controllers\Workload\WorkloadAllocationController::class, 'bulkApprove'])
            ->name('workload.bulk-approve');
        
        // Check Conflict
        Route::post('/workload/check-conflict', [\App\Modules\Akademik\Controllers\Workload\WorkloadAllocationController::class, 'checkConflict'])
            ->name('workload.check-conflict');
    });

    // ── ACADEMIC SETTINGS (Pengaturan Akademik) ──
    Route::middleware('role:super_admin|waka_kurikulum')->prefix('akademik')->name('akademik.')->group(function () {
        Route::resource('settings', \App\Modules\Akademik\Controllers\Settings\AcademicSettingsController::class);
        Route::post('/settings/{setting}/activate', [\App\Modules\Akademik\Controllers\Settings\AcademicSettingsController::class, 'activate'])
            ->name('settings.activate');
    });

    // ── TIME SLOTS (Jam Pelajaran) ──
    Route::middleware('role:super_admin|waka_kurikulum')->prefix('akademik')->name('akademik.')->group(function () {
        Route::get('/time-slots', [\App\Modules\Akademik\Controllers\TimeManagement\TimeSlotController::class, 'index'])
            ->name('time-slots.index');
        Route::post('/time-slots/generate', [\App\Modules\Akademik\Controllers\TimeManagement\TimeSlotController::class, 'generate'])
            ->name('time-slots.generate');
        Route::get('/time-slots/{timeSlot}/edit', [\App\Modules\Akademik\Controllers\TimeManagement\TimeSlotController::class, 'edit'])
            ->name('time-slots.edit');
        Route::put('/time-slots/{timeSlot}', [\App\Modules\Akademik\Controllers\TimeManagement\TimeSlotController::class, 'update'])
            ->name('time-slots.update');
        Route::delete('/time-slots/{timeSlot}', [\App\Modules\Akademik\Controllers\TimeManagement\TimeSlotController::class, 'destroy'])
            ->name('time-slots.destroy');
        Route::post('/time-slots/bulk-update', [\App\Modules\Akademik\Controllers\TimeManagement\TimeSlotController::class, 'bulkUpdate'])
            ->name('time-slots.bulk-update');
    });

    // ── SCHEDULE BUILDER (Penyusunan Jadwal) ──
    Route::middleware('role:super_admin|waka_kurikulum')->prefix('akademik')->name('akademik.')->group(function () {
        // Main Builder Interface
        Route::get('/schedule-builder', [\App\Modules\Akademik\Controllers\Schedule\ScheduleBuilderController::class, 'index'])
            ->name('schedule-builder.index');
        
        // Create & Manage Schedules
        Route::post('/schedule-builder', [\App\Modules\Akademik\Controllers\Schedule\ScheduleBuilderController::class, 'store'])
            ->name('schedule-builder.store');
        Route::post('/schedule-builder/bulk', [\App\Modules\Akademik\Controllers\Schedule\ScheduleBuilderController::class, 'bulkStore'])
            ->name('schedule-builder.bulk-store');
        Route::post('/schedule-builder/{schedule}/move', [\App\Modules\Akademik\Controllers\Schedule\ScheduleBuilderController::class, 'move'])
            ->name('schedule-builder.move');
        Route::delete('/schedule-builder/{schedule}', [\App\Modules\Akademik\Controllers\Schedule\ScheduleBuilderController::class, 'destroy'])
            ->name('schedule-builder.destroy');
        
        // Auto-Generate
        Route::post('/schedule-builder/auto-generate', [\App\Modules\Akademik\Controllers\Schedule\ScheduleBuilderController::class, 'autoGenerate'])
            ->name('schedule-builder.auto-generate');
        
        // Conflict Detection
        Route::post('/schedule-builder/check-conflicts', [\App\Modules\Akademik\Controllers\Schedule\ScheduleBuilderController::class, 'checkConflicts'])
            ->name('schedule-builder.check-conflicts');
        Route::get('/schedule-builder/all-conflicts', [\App\Modules\Akademik\Controllers\Schedule\ScheduleBuilderController::class, 'getAllConflicts'])
            ->name('schedule-builder.all-conflicts');
        
        // Available Slots
        Route::post('/schedule-builder/available-slots', [\App\Modules\Akademik\Controllers\Schedule\ScheduleBuilderController::class, 'getAvailableSlots'])
            ->name('schedule-builder.available-slots');
        Route::post('/schedule-builder/suggest-slot', [\App\Modules\Akademik\Controllers\Schedule\ScheduleBuilderController::class, 'suggestTimeSlot'])
            ->name('schedule-builder.suggest-slot');
        
        // Get Allocations for Class
        Route::get('/schedule-builder/allocations', [\App\Modules\Akademik\Controllers\Schedule\ScheduleBuilderController::class, 'getAllocations'])
            ->name('schedule-builder.allocations');
        
        // Allocation Details
        Route::get('/schedule-builder/allocation/{allocation}', [\App\Modules\Akademik\Controllers\Schedule\ScheduleBuilderController::class, 'getAllocationDetails'])
            ->name('schedule-builder.allocation-details');
        
        // Save Schedule
        Route::post('/schedule-builder/save', [\App\Modules\Akademik\Controllers\Schedule\ScheduleBuilderController::class, 'saveSchedule'])
            ->name('schedule-builder.save');
        
        // Publish
        Route::post('/schedule-builder/publish', [\App\Modules\Akademik\Controllers\Schedule\ScheduleBuilderController::class, 'publish'])
            ->name('schedule-builder.publish');
    });
});
