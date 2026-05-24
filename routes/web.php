<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DistributionController;
use App\Http\Controllers\FamilyController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WarehouseController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login']);
});

Route::post('logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::redirect('/', '/dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::middleware('role:Manager,Storekeeper')->group(function () {
        Route::resource('warehouses', WarehouseController::class);
        Route::resource('inventories', InventoryController::class)->except(['show']);
    });

    Route::get('families', [FamilyController::class, 'index'])->name('families.index');

    Route::middleware('role:Manager,Storekeeper')->group(function () {
        Route::get('families/create', [FamilyController::class, 'create'])->name('families.create');
        Route::post('families', [FamilyController::class, 'store'])->name('families.store');
        Route::get('families/{family}/edit', [FamilyController::class, 'edit'])->name('families.edit');
        Route::put('families/{family}', [FamilyController::class, 'update'])->name('families.update');
        Route::delete('families/{family}', [FamilyController::class, 'destroy'])->name('families.destroy');
    });

    Route::get('families/{family}/qr', [FamilyController::class, 'qr'])->name('families.qr');
    Route::get('families/{family}', [FamilyController::class, 'show'])->name('families.show');

    Route::get('distributions', [DistributionController::class, 'index'])->name('distributions.index');
    Route::get('distributions/create', [DistributionController::class, 'create'])->name('distributions.create');
    Route::post('distributions', [DistributionController::class, 'store'])->name('distributions.store');
    Route::delete('distributions/{distribution}', [DistributionController::class, 'destroy'])
        ->middleware('role:Manager,Storekeeper')
        ->name('distributions.destroy');

    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/distributions.csv', [ReportController::class, 'exportDistributionsCsv'])->name('reports.distributions.csv');
    Route::get('reports/inventory.csv', [ReportController::class, 'exportInventoryCsv'])->name('reports.inventory.csv');
    Route::get('reports/low-stock.pdf', [ReportController::class, 'pdfLowStock'])->name('reports.low-stock.pdf');
    Route::get('reports/distributions.pdf', [ReportController::class, 'pdfDistributions'])->name('reports.distributions.pdf');

    Route::middleware('role:Manager')->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
        Route::get('backup', [BackupController::class, 'download'])->name('backup.download');
    });
});
