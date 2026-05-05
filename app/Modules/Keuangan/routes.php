<?php

use Illuminate\Support\Facades\Route;
use App\Modules\Keuangan\Controllers\{
    PaymentController,
    KeuanganController
};

/*
|--------------------------------------------------------------------------
| Modul Keuangan Routes
|--------------------------------------------------------------------------
| Semua routes yang berkaitan dengan keuangan:
| - Pembayaran SPP
*/

Route::middleware(['web', 'auth'])->group(function () {
    
    // ── PEMBAYARAN SPP ──
    Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
    Route::post('/payments/generate', [PaymentController::class, 'generate'])->name('payments.generate');
    Route::post('/payments/{payment}/pay', [PaymentController::class, 'pay'])->name('payments.pay');
    Route::get('/payments/types', [PaymentController::class, 'types'])->name('payments.types');
    Route::post('/payments/types', [PaymentController::class, 'storeType'])->name('payments.store-type');
    Route::get('/payments/types/{paymentType}/edit', [PaymentController::class, 'editType'])->name('payments.edit-type');
    Route::put('/payments/types/{paymentType}', [PaymentController::class, 'updateType'])->name('payments.update-type');
    Route::delete('/payments/types/{paymentType}', [PaymentController::class, 'destroyType'])->name('payments.destroy-type');

    // ── KEUANGAN (RKAS / BOS / BKU) ──
    Route::middleware('role:super_admin|tata_usaha|kepala_sekolah')->prefix('keuangan')->name('keuangan.')->group(function () {
        Route::get('/', [KeuanganController::class, 'dashboard'])->name('dashboard');
        
        // RKAS
        Route::get('/rkas', [KeuanganController::class, 'rkasIndex'])->name('rkas.index');
        Route::get('/rkas/create', [KeuanganController::class, 'rkasCreate'])->name('rkas.create');
        Route::post('/rkas', [KeuanganController::class, 'rkasStore'])->name('rkas.store');
        Route::post('/rkas/{rkas}/approve', [KeuanganController::class, 'rkasApprove'])->name('rkas.approve');
        Route::delete('/rkas/{rkas}', [KeuanganController::class, 'rkasDestroy'])->name('rkas.destroy');
        
        // Kas Umum / BKU
        Route::get('/kas', [KeuanganController::class, 'kasIndex'])->name('kas.index');
        Route::post('/kas', [KeuanganController::class, 'kasStore'])->name('kas.store');
        Route::delete('/kas/{kas}', [KeuanganController::class, 'kasDestroy'])->name('kas.destroy');
        
        // Laporan PDF
        Route::get('/laporan/bku', [KeuanganController::class, 'laporanBku'])->name('laporan.bku');
        Route::get('/laporan/rkas', [KeuanganController::class, 'laporanRkas'])->name('laporan.rkas');
    });
});
