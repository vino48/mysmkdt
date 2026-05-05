<?php

use Illuminate\Support\Facades\Route;
use App\Modules\Humas\Controllers\{
    EventController,
    AlumniController,
    PartnershipController
};

/*
|--------------------------------------------------------------------------
| Modul Humas Routes
|--------------------------------------------------------------------------
| Semua routes yang berkaitan dengan hubungan masyarakat:
| - Event/Kegiatan
| - Alumni
| - Kerjasama
*/

Route::middleware(['web', 'auth'])->group(function () {
    
    // ── EVENT/KEGIATAN ──
    Route::get('/events', [EventController::class, 'index'])->name('events.index');
    Route::get('/events/create', [EventController::class, 'create'])->name('events.create');
    Route::post('/events', [EventController::class, 'store'])->name('events.store');
    Route::get('/events/{event}/edit', [EventController::class, 'edit'])->name('events.edit');
    Route::put('/events/{event}', [EventController::class, 'update'])->name('events.update');
    Route::delete('/events/{event}', [EventController::class, 'destroy'])->name('events.destroy');
    Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show');

    // ── ALUMNI ──
    Route::get('/alumni', [AlumniController::class, 'index'])->name('alumni.index');
    Route::get('/alumni/create', [AlumniController::class, 'create'])->name('alumni.create');
    Route::post('/alumni', [AlumniController::class, 'store'])->name('alumni.store');
    Route::get('/alumni/{alumni}/edit', [AlumniController::class, 'edit'])->name('alumni.edit');
    Route::put('/alumni/{alumni}', [AlumniController::class, 'update'])->name('alumni.update');
    Route::delete('/alumni/{alumni}', [AlumniController::class, 'destroy'])->name('alumni.destroy');
    Route::get('/alumni/{alumni}', [AlumniController::class, 'show'])->name('alumni.show');

    // ── KERJASAMA ──
    Route::get('/partnerships', [PartnershipController::class, 'index'])->name('partnerships.index');
    Route::get('/partnerships/create', [PartnershipController::class, 'create'])->name('partnerships.create');
    Route::post('/partnerships', [PartnershipController::class, 'store'])->name('partnerships.store');
    Route::get('/partnerships/{partnership}/edit', [PartnershipController::class, 'edit'])->name('partnerships.edit');
    Route::put('/partnerships/{partnership}', [PartnershipController::class, 'update'])->name('partnerships.update');
    Route::delete('/partnerships/{partnership}', [PartnershipController::class, 'destroy'])->name('partnerships.destroy');
    Route::get('/partnerships/{partnership}', [PartnershipController::class, 'show'])->name('partnerships.show');
});
