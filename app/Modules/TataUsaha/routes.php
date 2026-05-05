<?php

use Illuminate\Support\Facades\Route;
use App\Modules\TataUsaha\Controllers\{
    LetterController,
    AnnouncementController,
    AgendaController,
    IncomingLetterController,
    OutgoingLetterController,
    LetterTemplateController,
    TuSettingController
};

/*
|--------------------------------------------------------------------------
| Modul Tata Usaha Routes
|--------------------------------------------------------------------------
| Semua routes yang berkaitan dengan tata usaha:
| - Surat Keterangan
| - Pengumuman
| - Agenda
| - Surat Masuk/Keluar
| - Template Surat
| - Pengaturan TU
*/

Route::middleware(['web', 'auth'])->group(function () {
    
    // ── SURAT KETERANGAN (Admin, TU, Kepsek) ──
    Route::middleware('role:super_admin|tata_usaha|kepala_sekolah')->group(function () {
        Route::get('/letters', [LetterController::class, 'index'])->name('letters.index');
        Route::get('/letters/create', [LetterController::class, 'create'])->name('letters.create');
        Route::post('/letters', [LetterController::class, 'store'])->name('letters.store');
        Route::get('/letters/{letter}/print', [LetterController::class, 'print'])->name('letters.print');
        Route::delete('/letters/{letter}', [LetterController::class, 'destroy'])->name('letters.destroy');
    });

    // ── PENGUMUMAN (semua role) ──
    Route::resource('announcements', AnnouncementController::class)->except('show');
    
    // ── TU ADVANCED FEATURES (Admin, TU, Kepsek) ──
    Route::middleware('role:super_admin|tata_usaha|kepala_sekolah')->prefix('tu')->name('tu.')->group(function () {
        
        // Dashboard & Rekap TU
        Route::get('/dashboard', [TuSettingController::class, 'dashboard'])->name('dashboard');
        Route::get('/rekap', [TuSettingController::class, 'rekap'])->name('rekap.index');
        Route::get('/rekap/pdf', [TuSettingController::class, 'rekapPdf'])->name('rekap.pdf');
        
        // Buku Agenda
        Route::get('/agenda', [AgendaController::class, 'agenda'])->name('agenda.index');
        
        // Buku Tamu
        Route::get('/buku-tamu', [AgendaController::class, 'bukuTamu'])->name('buku-tamu.index');
        Route::post('/buku-tamu', [AgendaController::class, 'storeTamu'])->name('buku-tamu.store');
        Route::post('/buku-tamu/{tamu}/keluar', [AgendaController::class, 'tamuKeluar'])->name('buku-tamu.keluar');
        
        // Notulen Rapat
        Route::get('/notulen', [AgendaController::class, 'notulen'])->name('notulen.index');
        Route::get('/notulen/create', [AgendaController::class, 'createNotulen'])->name('notulen.create');
        Route::post('/notulen', [AgendaController::class, 'storeNotulen'])->name('notulen.store');
        Route::delete('/notulen/{notulen}', [AgendaController::class, 'destroyNotulen'])->name('notulen.destroy');
        
        // Template Surat
        Route::get('/template', [LetterTemplateController::class, 'index'])->name('template.index');
        Route::get('/template/create', [LetterTemplateController::class, 'create'])->name('template.create');
        Route::post('/template', [LetterTemplateController::class, 'store'])->name('template.store');
        Route::get('/template/{template}/edit', [LetterTemplateController::class, 'edit'])->name('template.edit');
        Route::put('/template/{template}', [LetterTemplateController::class, 'update'])->name('template.update');
        Route::delete('/template/{template}', [LetterTemplateController::class, 'destroy'])->name('template.destroy');
        
        // Surat Keluar
        Route::get('/surat-keluar', [OutgoingLetterController::class, 'index'])->name('surat-keluar.index');
        Route::get('/surat-keluar/create', [OutgoingLetterController::class, 'create'])->name('surat-keluar.create');
        Route::post('/surat-keluar', [OutgoingLetterController::class, 'store'])->name('surat-keluar.store');
        Route::get('/surat-keluar/{suratKeluar}', [OutgoingLetterController::class, 'show'])->name('surat-keluar.show');
        Route::get('/surat-keluar/{suratKeluar}/print', [OutgoingLetterController::class, 'print'])->name('surat-keluar.print');
        Route::delete('/surat-keluar/{suratKeluar}', [OutgoingLetterController::class, 'destroy'])->name('surat-keluar.destroy');
        
        // Surat Masuk
        Route::get('/surat-masuk', [IncomingLetterController::class, 'index'])->name('surat-masuk.index');
        Route::get('/surat-masuk/create', [IncomingLetterController::class, 'create'])->name('surat-masuk.create');
        Route::post('/surat-masuk', [IncomingLetterController::class, 'store'])->name('surat-masuk.store');
        Route::get('/surat-masuk/{suratMasuk}', [IncomingLetterController::class, 'show'])->name('surat-masuk.show');
        Route::post('/surat-masuk/{suratMasuk}/disposisi', [IncomingLetterController::class, 'disposisi'])->name('surat-masuk.disposisi');
        Route::delete('/surat-masuk/{suratMasuk}', [IncomingLetterController::class, 'destroy'])->name('surat-masuk.destroy');
        
        // Setting KOP & Penomoran
        Route::get('/settings', [TuSettingController::class, 'index'])->name('settings.index');
        Route::post('/settings/kop', [TuSettingController::class, 'updateKop'])->name('settings.update-kop');
        Route::put('/settings/format/{format}', [TuSettingController::class, 'updateFormat'])->name('settings.update-format');
        Route::post('/settings/format/{format}/reset', [TuSettingController::class, 'resetCounter'])->name('settings.reset-counter');
    });
});
