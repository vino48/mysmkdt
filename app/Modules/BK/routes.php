<?php

use Illuminate\Support\Facades\Route;
use App\Modules\BK\Controllers\{
    CounselingController,
    CounselingReportController,
    BkDashboardController,
    BkSessionController,
    BkAppointmentController,
    BkReferralController,
    BkServicePlanController,
    DocumentController
};

/*
|--------------------------------------------------------------------------
| Modul BK (Bimbingan Konseling) Routes
|--------------------------------------------------------------------------
| Semua routes yang berkaitan dengan bimbingan konseling:
| - Dashboard BK
| - Konseling
| - Laporan BK
| - Sessions
| - Appointments
| - Referrals
| - Service Plans
| - Document Management System (DMS)
*/

Route::middleware(['web', 'auth'])->group(function () {
    
    // ── BIMBINGAN KONSELING (BK, Admin, Kepsek) ──
    Route::middleware('role:super_admin|guru_bk|kepala_sekolah')->group(function () {
        
        // Counseling CRUD
        Route::resource('counseling', CounselingController::class)->except('show');
        Route::get('/counseling-recap', [CounselingReportController::class, 'recap'])->name('counseling.recap');
        Route::get('/counseling-follow-up', [CounselingReportController::class, 'followUp'])->name('counseling.follow-up');
        
        // BK Dashboard & Advanced Features
        Route::prefix('bk')->name('bk.')->group(function () {
            Route::get('/dashboard', [BkDashboardController::class, 'index'])->name('dashboard');
            
            // Konseling Sessions
            Route::get('/sessions', [BkSessionController::class, 'index'])->name('sessions.index');
            Route::get('/sessions/create', [BkSessionController::class, 'create'])->name('sessions.create');
            Route::post('/sessions', [BkSessionController::class, 'store'])->name('sessions.store');
            Route::get('/sessions/{session}/edit', [BkSessionController::class, 'edit'])->name('sessions.edit');
            Route::put('/sessions/{session}', [BkSessionController::class, 'update'])->name('sessions.update');
            Route::delete('/sessions/{session}', [BkSessionController::class, 'destroy'])->name('sessions.destroy');
            
            // RPL (Rencana Pelayanan)
            Route::get('/rpl', [BkServicePlanController::class, 'index'])->name('rpl.index');
            Route::get('/rpl/create', [BkServicePlanController::class, 'create'])->name('rpl.create');
            Route::post('/rpl', [BkServicePlanController::class, 'store'])->name('rpl.store');
            Route::get('/rpl/{plan}/edit', [BkServicePlanController::class, 'edit'])->name('rpl.edit');
            Route::put('/rpl/{plan}', [BkServicePlanController::class, 'update'])->name('rpl.update');
            Route::delete('/rpl/{plan}', [BkServicePlanController::class, 'destroy'])->name('rpl.destroy');
            
            // Rujukan (Referrals)
            Route::get('/referrals', [BkReferralController::class, 'index'])->name('referrals.index');
            Route::get('/referrals/create', [BkReferralController::class, 'create'])->name('referrals.create');
            Route::post('/referrals', [BkReferralController::class, 'store'])->name('referrals.store');
            Route::post('/referrals/{referral}/update-status', [BkReferralController::class, 'updateStatus'])->name('referrals.update-status');
            Route::delete('/referrals/{referral}', [BkReferralController::class, 'destroy'])->name('referrals.destroy');
            
            // Janji Temu (Appointments)
            Route::get('/appointments', [BkAppointmentController::class, 'index'])->name('appointments.index');
            Route::get('/appointments/create', [BkAppointmentController::class, 'create'])->name('appointments.create');
            Route::post('/appointments', [BkAppointmentController::class, 'store'])->name('appointments.store');
            Route::post('/appointments/{appointment}/update-status', [BkAppointmentController::class, 'updateStatus'])->name('appointments.update-status');
            Route::delete('/appointments/{appointment}', [BkAppointmentController::class, 'destroy'])->name('appointments.destroy');
            
            // DMS (Document Management)
            Route::get('/documents', [DocumentController::class, 'index'])->name('documents.index');
            Route::get('/documents/upload', [DocumentController::class, 'create'])->name('documents.create');
            Route::post('/documents', [DocumentController::class, 'store'])->name('documents.store');
            Route::get('/documents/{document}/download', [DocumentController::class, 'download'])->name('documents.download');
            Route::delete('/documents/{document}', [DocumentController::class, 'destroy'])->name('documents.destroy');
        });
    });
});
