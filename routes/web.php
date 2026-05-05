<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\MyScheduleController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\KepsekDashboardController;
use App\Http\Controllers\AccreditationExportController;
use App\Http\Controllers\MonthlyReportController;

// ── Auth Routes ──
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// ── Load Modular Routes ──
foreach (glob(app_path('Modules/*/routes.php')) as $routeFile) {
    require $routeFile;
}

// ── Protected Routes ──
Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // ── Jadwal Saya ──
    Route::get('/my-schedule', [MyScheduleController::class, 'index'])->name('my-schedule.index');

    // ── Laporan Ringkasan ──
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');

    // ── Profil ──
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // ── Geofence Zones (Admin only) ──
    Route::middleware('role:super_admin')->group(function () {
        Route::get('/geofence', [App\Http\Controllers\GeofenceController::class, 'index'])->name('geofence.index');
        Route::post('/geofence', [App\Http\Controllers\GeofenceController::class, 'store'])->name('geofence.store');
        Route::put('/geofence/{zone}', [App\Http\Controllers\GeofenceController::class, 'update'])->name('geofence.update');
        Route::delete('/geofence/{zone}', [App\Http\Controllers\GeofenceController::class, 'destroy'])->name('geofence.destroy');
        Route::post('/geofence/{zone}/toggle', [App\Http\Controllers\GeofenceController::class, 'toggleActive'])->name('geofence.toggle');
    });
    Route::post('/geofence/check-point', [App\Http\Controllers\GeofenceController::class, 'checkPoint'])->name('geofence.check-point');

    // ── Excel Export ──
    Route::get('/export/students', [ExportController::class, 'students'])->name('export.students');
    Route::get('/export/scores', [ExportController::class, 'scores'])->name('export.scores');
    Route::get('/export/teachers', [ExportController::class, 'teachers'])->name('export.teachers');
    Route::get('/export/violations', [ExportController::class, 'violations'])->name('export.violations');
    Route::get('/export/achievements', [ExportController::class, 'achievements'])->name('export.achievements');
    Route::get('/export/counseling', [ExportController::class, 'counseling'])->name('export.counseling');
    Route::get('/export/journals', [ExportController::class, 'journals'])->name('export.journals');
    Route::get('/export/payments', [ExportController::class, 'payments'])->name('export.payments');
    Route::get('/export/payroll', [ExportController::class, 'payroll'])->name('export.payroll');
    Route::get('/export/student-attendance', [ExportController::class, 'studentAttendance'])->name('export.student-attendance');
    Route::get('/export/bk-sessions', [ExportController::class, 'bkSessions'])->name('export.bk-sessions');
    Route::get('/export/bk-referrals', [ExportController::class, 'bkReferrals'])->name('export.bk-referrals');

    // ── PDF Export ──
    Route::get('/pdf/attendance', [App\Http\Controllers\PdfExportController::class, 'attendanceReport'])->name('pdf.attendance');
    Route::get('/pdf/schedule', [App\Http\Controllers\PdfExportController::class, 'scheduleReport'])->name('pdf.schedule');
    Route::get('/pdf/student-report', [App\Http\Controllers\PdfExportController::class, 'studentReport'])->name('pdf.student-report');
    Route::get('/pdf/teacher-schedule', [App\Http\Controllers\PdfExportController::class, 'teacherScheduleReport'])->name('pdf.teacher-schedule');
    Route::get('/pdf/bk-sessions', [App\Http\Controllers\PdfExportController::class, 'bkSessionsReport'])->name('pdf.bk-sessions');

    // ── ANJUNGAN CETAK MANDIRI ──
    Route::prefix('anjungan')->name('anjungan.')->group(function () {
        Route::get('/', [App\Http\Controllers\AnjunganCetakController::class, 'index'])->name('index');
        Route::post('/cari', [App\Http\Controllers\AnjunganCetakController::class, 'cariSiswa'])->name('cari');
        Route::post('/preview', [App\Http\Controllers\AnjunganCetakController::class, 'preview'])->name('preview');
        Route::post('/cetak', [App\Http\Controllers\AnjunganCetakController::class, 'cetak'])->name('cetak');
    });

    // ── Excel Export ──
    Route::get('/export/students', [ExportController::class, 'students'])->name('export.students');
    Route::get('/export/teachers', [ExportController::class, 'teachers'])->name('export.teachers');

    // ── KEPALA SEKOLAH DASHBOARD ──
    Route::middleware('role:super_admin|kepala_sekolah')->prefix('kepsek')->name('kepsek.')->group(function () {
        Route::get('/', [App\Http\Controllers\KepsekDashboardController::class, 'index'])->name('dashboard');
        
        // Reports
        Route::get('/reports/attendance', [App\Http\Controllers\KepsekDashboardController::class, 'attendanceReport'])->name('reports.attendance');
        Route::get('/reports/financial', [App\Http\Controllers\KepsekDashboardController::class, 'financialReport'])->name('reports.financial');
        Route::get('/reports/achievement', [App\Http\Controllers\KepsekDashboardController::class, 'achievementReport'])->name('reports.achievement');
    });

    // ── ACCREDITATION EXPORT ──
    Route::middleware('role:super_admin|kepala_sekolah|waka_kurikulum')->prefix('accreditation')->name('accreditation.')->group(function () {
        Route::get('/', [App\Http\Controllers\AccreditationExportController::class, 'index'])->name('index');
        Route::get('/export/skl', [App\Http\Controllers\AccreditationExportController::class, 'exportSKL'])->name('export.skl');
        Route::get('/export/isi', [App\Http\Controllers\AccreditationExportController::class, 'exportIsi'])->name('export.isi');
        Route::get('/export/proses', [App\Http\Controllers\AccreditationExportController::class, 'exportProses'])->name('export.proses');
        Route::get('/export/ptk', [App\Http\Controllers\AccreditationExportController::class, 'exportPTK'])->name('export.ptk');
        Route::get('/export/sarpras', [App\Http\Controllers\AccreditationExportController::class, 'exportSarpras'])->name('export.sarpras');
        Route::get('/export/pengelolaan', [App\Http\Controllers\AccreditationExportController::class, 'exportPengelolaan'])->name('export.pengelolaan');
        Route::get('/export/pembiayaan', [App\Http\Controllers\AccreditationExportController::class, 'exportPembiayaan'])->name('export.pembiayaan');
        Route::get('/export/penilaian', [App\Http\Controllers\AccreditationExportController::class, 'exportPenilaian'])->name('export.penilaian');
        Route::get('/export/all', [App\Http\Controllers\AccreditationExportController::class, 'exportAll'])->name('export.all');
    });

    // ── MONTHLY REPORTS ──
    Route::middleware('role:super_admin|kepala_sekolah|waka_kurikulum')->prefix('monthly-reports')->name('monthly-reports.')->group(function () {
        Route::get('/', [App\Http\Controllers\MonthlyReportController::class, 'index'])->name('index');
        Route::get('/akademik', [App\Http\Controllers\MonthlyReportController::class, 'generateAkademik'])->name('akademik');
        Route::get('/keuangan', [App\Http\Controllers\MonthlyReportController::class, 'generateKeuangan'])->name('keuangan');
        Route::get('/kepegawaian', [App\Http\Controllers\MonthlyReportController::class, 'generateKepegawaian'])->name('kepegawaian');
    });
});
