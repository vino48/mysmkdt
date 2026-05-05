<?php

use Illuminate\Support\Facades\Route;
use App\Modules\MasterData\Controllers\{
    AcademicYearController,
    ClassRoomController,
    CompetencySkillController,
    StudentController,
    TeacherController,
    StudentImportController,
    StudentSyncController
};

/*
|--------------------------------------------------------------------------
| Modul Master Data Routes
|--------------------------------------------------------------------------
| Semua routes yang berkaitan dengan data master:
| - Tahun Ajaran
| - Kelas
| - Kompetensi Keahlian
| - Data Siswa
| - Data Guru/Pegawai
| - Import/Sync Siswa
*/

Route::middleware(['web', 'auth'])->group(function () {
    
    // ── TAHUN AJARAN (Admin, Waka, TU) ──
    Route::middleware('role:super_admin|waka_kurikulum')->group(function () {
        Route::resource('academic-years', AcademicYearController::class)->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);
        Route::post('/academic-years/{academicYear}/activate', [AcademicYearController::class, 'activate'])->name('academic-years.activate');
    });

    // ── KOMPETENSI KEAHLIAN (Admin, Waka, TU) ──
    Route::middleware('role:super_admin|waka_kurikulum|tata_usaha')->group(function () {
        Route::resource('competency-skills', CompetencySkillController::class)->except('show');
    });

    // ── KELAS (Admin, Waka, TU) ──
    Route::middleware('role:super_admin|waka_kurikulum|tata_usaha')->group(function () {
        Route::resource('classes', ClassRoomController::class)->except('show');
    });

    // ── DATA GURU/PEGAWAI (Admin, Waka, TU) ──
    Route::middleware('role:super_admin|waka_kurikulum|tata_usaha')->group(function () {
        Route::resource('teachers', TeacherController::class);
    });

    // ── DATA SISWA (Semua role bisa lihat, Admin/TU bisa edit) ──
    Route::resource('students', StudentController::class);

    // ── IMPORT & SYNC SISWA (Admin, TU) ──
    Route::middleware('role:super_admin|tata_usaha')->group(function () {
        Route::get('/students-import', [StudentImportController::class, 'showImportForm'])->name('students.import.form');
        Route::post('/students-import', [StudentImportController::class, 'import'])->name('students.import');
        Route::post('/students-sync', [StudentSyncController::class, 'sync'])->name('students.sync');
    });
});
