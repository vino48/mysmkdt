<?php

use Illuminate\Support\Facades\Route;
use App\Modules\Sarpras\Controllers\{
    AssetController,
    AssetLoanController,
    MaintenanceController,
    ProcurementController
};

/*
|--------------------------------------------------------------------------
| Modul Sarpras Routes
|--------------------------------------------------------------------------
| Semua routes yang berkaitan dengan sarana dan prasarana:
| - Inventaris Aset
| - Peminjaman Aset
| - Maintenance
| - Pengadaan
*/

Route::middleware(['web', 'auth'])->group(function () {
    
    // ── INVENTARIS ASET ──
    Route::get('/assets', [AssetController::class, 'index'])->name('assets.index');
    Route::get('/assets/create', [AssetController::class, 'create'])->name('assets.create');
    Route::post('/assets', [AssetController::class, 'store'])->name('assets.store');
    Route::get('/assets/{asset}/edit', [AssetController::class, 'edit'])->name('assets.edit');
    Route::put('/assets/{asset}', [AssetController::class, 'update'])->name('assets.update');
    Route::delete('/assets/{asset}', [AssetController::class, 'destroy'])->name('assets.destroy');
    Route::get('/assets/categories', [AssetController::class, 'categories'])->name('assets.categories');
    Route::post('/assets/categories', [AssetController::class, 'storeCategory'])->name('assets.store-category');
    Route::delete('/assets/categories/{category}', [AssetController::class, 'destroyCategory'])->name('assets.destroy-category');

    // ── PEMINJAMAN ASET ──
    Route::get('/asset-loans', [AssetLoanController::class, 'index'])->name('asset-loans.index');
    Route::get('/asset-loans/create', [AssetLoanController::class, 'create'])->name('asset-loans.create');
    Route::post('/asset-loans', [AssetLoanController::class, 'store'])->name('asset-loans.store');
    Route::post('/asset-loans/{loan}/return', [AssetLoanController::class, 'returnAsset'])->name('asset-loans.return');
    Route::delete('/asset-loans/{loan}', [AssetLoanController::class, 'destroy'])->name('asset-loans.destroy');

    // ── MAINTENANCE ──
    Route::get('/maintenance', [MaintenanceController::class, 'index'])->name('maintenance.index');
    Route::get('/maintenance/create', [MaintenanceController::class, 'create'])->name('maintenance.create');
    Route::post('/maintenance', [MaintenanceController::class, 'store'])->name('maintenance.store');
    Route::post('/maintenance/{maintenance}/update-status', [MaintenanceController::class, 'updateStatus'])->name('maintenance.update-status');
    Route::delete('/maintenance/{maintenance}', [MaintenanceController::class, 'destroy'])->name('maintenance.destroy');

    // ── PENGADAAN ──
    Route::get('/procurement', [ProcurementController::class, 'index'])->name('procurement.index');
    Route::get('/procurement/create', [ProcurementController::class, 'create'])->name('procurement.create');
    Route::post('/procurement', [ProcurementController::class, 'store'])->name('procurement.store');
    Route::post('/procurement/{procurement}/approve', [ProcurementController::class, 'approve'])->name('procurement.approve');
    Route::post('/procurement/{procurement}/update-status', [ProcurementController::class, 'updateStatus'])->name('procurement.update-status');
    Route::delete('/procurement/{procurement}', [ProcurementController::class, 'destroy'])->name('procurement.destroy');
});
