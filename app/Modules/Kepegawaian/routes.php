<?php

use Illuminate\Support\Facades\Route;
use App\Modules\Kepegawaian\Controllers\{
    AttendanceController,
    PayrollController,
    TeacherSignatureController,
    KpiMonitoringController
};

/*
|--------------------------------------------------------------------------
| Modul Kepegawaian Routes
|--------------------------------------------------------------------------
| Semua routes yang berkaitan dengan kepegawaian:
| - Absensi Pegawai
| - Penggajian
*/

Route::middleware(['web', 'auth'])->group(function () {
    
    // ── ABSENSI PEGAWAI (semua role) ──
    Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
    Route::post('/attendance/checkin', [AttendanceController::class, 'checkin'])->name('attendance.checkin');
    Route::post('/attendance/checkout', [AttendanceController::class, 'checkout'])->name('attendance.checkout');
    Route::get('/attendance/report', [AttendanceController::class, 'report'])->name('attendance.report');

    // ── PENGGAJIAN (Admin, TU) ──
    Route::middleware('role:super_admin|tata_usaha')->group(function () {
        Route::get('/payroll', [PayrollController::class, 'index'])->name('payroll.index');
        Route::post('/payroll/generate', [PayrollController::class, 'generate'])->name('payroll.generate');
        Route::post('/payroll/approve', [PayrollController::class, 'approve'])->name('payroll.approve');
        Route::get('/payroll/components', [PayrollController::class, 'components'])->name('payroll.components');
        Route::post('/payroll/components', [PayrollController::class, 'storeComponent'])->name('payroll.store-component');
        Route::get('/payroll/components/{component}/edit', [PayrollController::class, 'editComponent'])->name('payroll.edit-component');
        Route::put('/payroll/components/{component}', [PayrollController::class, 'updateComponent'])->name('payroll.update-component');
        Route::delete('/payroll/components/{component}', [PayrollController::class, 'destroyComponent'])->name('payroll.destroy-component');
        Route::get('/payroll/{record}/slip', [PayrollController::class, 'slip'])->name('payroll.slip');
    });

    // ── TEACHER SIGNATURE (Guru TTD Digital) ──
    Route::middleware('role:super_admin|guru_mapel|guru_bk|waka_kurikulum|kepala_sekolah')->prefix('signature')->name('signature.')->group(function () {
        Route::get('/', [TeacherSignatureController::class, 'index'])->name('index');
        Route::post('/upload', [TeacherSignatureController::class, 'upload'])->name('upload');
        Route::delete('/delete', [TeacherSignatureController::class, 'delete'])->name('delete');
    });
    Route::get('/signature/verify/{hash}', [TeacherSignatureController::class, 'verify'])->name('signature.verify');

    // ── KPI MONITORING (Monitoring Kinerja Guru) ──
    Route::middleware('role:super_admin|waka_kurikulum|kepala_sekolah')->prefix('kpi')->name('kpi.')->group(function () {
        // KPI Criteria
        Route::get('/criteria', [KpiMonitoringController::class, 'criteriaIndex'])->name('criteria.index');
        Route::post('/criteria', [KpiMonitoringController::class, 'criteriaStore'])->name('criteria.store');
        Route::put('/criteria/{criteria}', [KpiMonitoringController::class, 'criteriaUpdate'])->name('criteria.update');
        Route::delete('/criteria/{criteria}', [KpiMonitoringController::class, 'criteriaDestroy'])->name('criteria.destroy');
        
        // KPI Scoring
        Route::get('/scores', [KpiMonitoringController::class, 'scoresIndex'])->name('scores.index');
        Route::post('/scores', [KpiMonitoringController::class, 'scoresStore'])->name('scores.store');
        Route::put('/scores/{score}', [KpiMonitoringController::class, 'scoresUpdate'])->name('scores.update');
        
        // Teaching Device Completeness
        Route::get('/teaching-device', [KpiMonitoringController::class, 'teachingDeviceIndex'])->name('teaching-device.index');
        Route::post('/teaching-device', [KpiMonitoringController::class, 'teachingDeviceStore'])->name('teaching-device.store');
        
        // Teaching Implementation Monitoring
        Route::get('/teaching-monitoring', [KpiMonitoringController::class, 'teachingMonitoringIndex'])->name('teaching-monitoring.index');
        Route::post('/teaching-monitoring', [KpiMonitoringController::class, 'teachingMonitoringStore'])->name('teaching-monitoring.store');
        
        // Reports
        Route::get('/reports', [KpiMonitoringController::class, 'reports'])->name('reports');
        Route::get('/reports/{teacher}', [KpiMonitoringController::class, 'teacherReport'])->name('reports.teacher');
    });
});
