<?php

use Illuminate\Support\Facades\Route;
use App\Modules\Kesiswaan\Controllers\{
    StudentAttendanceController,
    ViolationController,
    AchievementController,
    BukuIndukController,
    KartuPelajarController,
    KartuUjianController,
    StudentProfileController,
    StudentAttendanceReportController
};

/*
|--------------------------------------------------------------------------
| Modul Kesiswaan Routes
|--------------------------------------------------------------------------
| Semua routes yang berkaitan dengan kesiswaan:
| - Absensi Siswa
| - Pelanggaran
| - Prestasi
| - Buku Induk
| - Kartu Pelajar
| - Kartu Ujian
| - Profil Siswa
*/

Route::middleware(['web', 'auth'])->group(function () {
    
    // ── ABSENSI SISWA ──
    Route::get('/student-attendance', [StudentAttendanceController::class, 'index'])->name('student-attendance.index');
    Route::post('/student-attendance', [StudentAttendanceController::class, 'store'])->name('student-attendance.store');
    Route::get('/student-attendance/report', [StudentAttendanceReportController::class, 'index'])->name('student-attendance.report');
    Route::get('/student-attendance/report/pdf', [StudentAttendanceReportController::class, 'pdf'])->name('student-attendance.report.pdf');

    // ── PELANGGARAN & PRESTASI (Admin, BK, Waka, Kepsek) ──
    Route::middleware('role:super_admin|guru_bk|waka_kurikulum|kepala_sekolah')->group(function () {
        
        // Pelanggaran
        Route::get('/violations', [ViolationController::class, 'index'])->name('violations.index');
        Route::get('/violations/create', [ViolationController::class, 'create'])->name('violations.create');
        Route::post('/violations', [ViolationController::class, 'store'])->name('violations.store');
        Route::get('/violations/{violation}/edit', [ViolationController::class, 'edit'])->name('violations.edit');
        Route::put('/violations/{violation}', [ViolationController::class, 'update'])->name('violations.update');
        Route::delete('/violations/{violation}', [ViolationController::class, 'destroy'])->name('violations.destroy');
        Route::post('/violations/{violation}/resolve', [ViolationController::class, 'resolve'])->name('violations.resolve');
        
        // Prestasi
        Route::get('/achievements', [AchievementController::class, 'index'])->name('achievements.index');
        Route::get('/achievements/create', [AchievementController::class, 'create'])->name('achievements.create');
        Route::post('/achievements', [AchievementController::class, 'store'])->name('achievements.store');
        Route::get('/achievements/{achievement}/edit', [AchievementController::class, 'edit'])->name('achievements.edit');
        Route::put('/achievements/{achievement}', [AchievementController::class, 'update'])->name('achievements.update');
        Route::delete('/achievements/{achievement}', [AchievementController::class, 'destroy'])->name('achievements.destroy');
    });
    
    // ── BUKU INDUK (Admin, TU, Kepsek) ──
    Route::middleware('role:super_admin|tata_usaha|kepala_sekolah')->group(function () {
        Route::get('/buku-induk', [BukuIndukController::class, 'index'])->name('buku-induk.index');
        Route::get('/buku-induk/{student}', [BukuIndukController::class, 'show'])->name('buku-induk.show');
        Route::get('/buku-induk/{student}/print', [BukuIndukController::class, 'print'])->name('buku-induk.print');
        Route::post('/buku-induk/export', [BukuIndukController::class, 'export'])->name('buku-induk.export');
    });
    
    // ── KARTU PELAJAR (Admin, TU, Siswa) ──
    Route::middleware('role:super_admin|tata_usaha|siswa')->group(function () {
        Route::get('/kartu-pelajar', [KartuPelajarController::class, 'index'])->name('kartu-pelajar.index');
        Route::get('/kartu-pelajar/{student}/print', [KartuPelajarController::class, 'print'])->name('kartu-pelajar.print');
        Route::post('/kartu-pelajar/bulk-print', [KartuPelajarController::class, 'bulkPrint'])->name('kartu-pelajar.bulk-print');
    });
    
    // ── KARTU UJIAN (Admin, TU, Siswa) ──
    Route::middleware('role:super_admin|tata_usaha|siswa')->group(function () {
        Route::get('/kartu-ujian', [KartuUjianController::class, 'index'])->name('kartu-ujian.index');
        Route::get('/kartu-ujian/{student}/print', [KartuUjianController::class, 'print'])->name('kartu-ujian.print');
        Route::post('/kartu-ujian/bulk-print', [KartuUjianController::class, 'bulkPrint'])->name('kartu-ujian.bulk-print');
    });
    
    // ── PROFIL SISWA (Siswa) ──
    Route::middleware('role:siswa')->group(function () {
        Route::get('/student-profile', [StudentProfileController::class, 'index'])->name('student-profile.index');
        Route::put('/student-profile', [StudentProfileController::class, 'update'])->name('student-profile.update');
    });
});
