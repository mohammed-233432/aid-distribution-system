<?php

use App\Http\Controllers\ActivityController;
use App\Http\Controllers\AlertController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DistributionController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\FamilyController;
use App\Http\Controllers\InventoryBatchController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StockCountController;
use App\Http\Controllers\StockTransferController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WarehouseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login']);
});

Route::post('logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/', fn (Request $request) => redirect()->route($request->user()->homeRouteName()));
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->middleware('permission:dashboard.view')->name('dashboard');
    Route::get('activity', [ActivityController::class, 'index'])
        ->middleware('permission:activity.view')->name('activity.index');

    Route::resource('warehouses', WarehouseController::class)
        ->middlewareFor(['index', 'show'], 'permission:warehouses.view')
        ->middlewareFor(['create', 'store'], 'permission:warehouses.create')
        ->middlewareFor(['edit', 'update'], 'permission:warehouses.update')
        ->middlewareFor('destroy', 'permission:warehouses.delete');
    Route::post('warehouses/{warehouse}/restore', [WarehouseController::class, 'restore'])
        ->whereNumber('warehouse')->middleware('permission:warehouses.delete')->name('warehouses.restore');

    Route::post('inventories/{inventory}/restore', [InventoryController::class, 'restore'])
        ->whereNumber('inventory')->middleware('permission:inventories.delete')->name('inventories.restore');
    Route::resource('inventories', InventoryController::class)
        ->middlewareFor(['index', 'show'], 'permission:inventories.view')
        ->middlewareFor(['create', 'store'], 'permission:inventories.create')
        ->middlewareFor(['edit', 'update'], 'permission:inventories.update')
        ->middlewareFor('destroy', 'permission:inventories.delete');

    Route::resource('inventory-batches', InventoryBatchController::class)->only(['index', 'show'])
        ->middleware('permission:inventory_batches.view');

    Route::resource('stock-counts', StockCountController::class)->except(['destroy'])
        ->middlewareFor(['index', 'show'], 'permission:stock_counts.view')
        ->middlewareFor(['create', 'store'], 'permission:stock_counts.create')
        ->middlewareFor(['edit', 'update'], 'permission:stock_counts.update');
    Route::post('stock-counts/{stock_count}/approve', [StockCountController::class, 'approve'])
        ->middleware('permission:stock_counts.approve')->name('stock-counts.approve');
    Route::post('stock-counts/{stock_count}/reject', [StockCountController::class, 'reject'])
        ->middleware('permission:stock_counts.approve')->name('stock-counts.reject');
    Route::delete('stock-counts/{stock_count}', [StockCountController::class, 'destroy'])
        ->middleware('permission:stock_counts.delete')->name('stock-counts.destroy');

    Route::resource('stock-transfers', StockTransferController::class)->except(['destroy'])
        ->middlewareFor(['index', 'show'], 'permission:stock_transfers.view')
        ->middlewareFor(['create', 'store'], 'permission:stock_transfers.create')
        ->middlewareFor(['edit', 'update'], 'permission:stock_transfers.update');
    Route::post('stock-transfers/{stock_transfer}/dispatch', [StockTransferController::class, 'dispatch'])
        ->middleware('permission:stock_transfers.dispatch')->name('stock-transfers.dispatch');
    Route::post('stock-transfers/{stock_transfer}/receive', [StockTransferController::class, 'receive'])
        ->middleware('permission:stock_transfers.receive')->name('stock-transfers.receive');
    Route::post('stock-transfers/{stock_transfer}/cancel', [StockTransferController::class, 'cancel'])
        ->middleware('permission:stock_transfers.cancel')->name('stock-transfers.cancel');

    Route::get('alerts', [AlertController::class, 'index'])
        ->middleware('permission:alerts.view')->name('alerts.index');
    Route::put('alerts/settings', [AlertController::class, 'updateSettings'])
        ->middleware('permission:alerts.settings')->name('alerts.settings.update');

    Route::get('families', [FamilyController::class, 'index'])
        ->middleware('permission:families.view')->name('families.index');
    Route::get('families/create', [FamilyController::class, 'create'])
        ->middleware('permission:families.create')->name('families.create');
    Route::post('families', [FamilyController::class, 'store'])
        ->middleware('permission:families.create')->name('families.store');
    Route::get('families/{family}/edit', [FamilyController::class, 'edit'])
        ->middleware('permission:families.update')->name('families.edit');
    Route::put('families/{family}', [FamilyController::class, 'update'])
        ->middleware('permission:families.update')->name('families.update');
    Route::delete('families/{family}', [FamilyController::class, 'destroy'])
        ->middleware('permission:families.delete')->name('families.destroy');
    Route::post('families/{family}/restore', [FamilyController::class, 'restore'])
        ->whereNumber('family')->middleware('permission:families.delete')->name('families.restore');
    Route::get('families/{family}/qr', [FamilyController::class, 'qr'])
        ->middleware('permission:families.view')->name('families.qr');
    Route::get('families/{family}', [FamilyController::class, 'show'])
        ->middleware('permission:families.view')->name('families.show');

    Route::get('organizations', [OrganizationController::class, 'index'])
        ->middleware('permission:organizations.view')->name('organizations.index');
    Route::get('organizations/{organization}', [OrganizationController::class, 'show'])
        ->whereNumber('organization')->middleware('permission:organizations.view')->name('organizations.show');
    Route::post('organizations/{organization}/restore', [OrganizationController::class, 'restore'])
        ->whereNumber('organization')->middleware('permission:organizations.archive')->name('organizations.restore');
    Route::resource('organizations', OrganizationController::class)->except(['index', 'show'])
        ->middlewareFor(['create', 'store'], 'permission:organizations.create')
        ->middlewareFor(['edit', 'update'], 'permission:organizations.update')
        ->middlewareFor('destroy', 'permission:organizations.archive');

    Route::get('campaigns', [CampaignController::class, 'index'])
        ->middleware('permission:campaigns.view')->name('campaigns.index');
    Route::get('campaigns/{campaign}', [CampaignController::class, 'show'])
        ->whereNumber('campaign')->middleware('permission:campaigns.view')->name('campaigns.show');
    Route::post('campaigns/{campaign}/restore', [CampaignController::class, 'restore'])
        ->whereNumber('campaign')->middleware('permission:campaigns.archive')->name('campaigns.restore');
    Route::resource('campaigns', CampaignController::class)->except(['index', 'show'])
        ->middlewareFor(['create', 'store'], 'permission:campaigns.create')
        ->middlewareFor(['edit', 'update'], 'permission:campaigns.update')
        ->middlewareFor('destroy', 'permission:campaigns.archive');

    Route::resource('donations', DonationController::class)->except(['destroy'])
        ->middlewareFor(['index', 'show'], 'permission:donations.view')
        ->middlewareFor(['create', 'store'], 'permission:donations.create')
        ->middlewareFor(['edit', 'update'], 'permission:donations.update');
    Route::post('donations/{donation}/receive', [DonationController::class, 'receive'])
        ->whereNumber('donation')->middleware('permission:donations.receive')->name('donations.receive');
    Route::post('donations/{donation}/cancel', [DonationController::class, 'cancel'])
        ->whereNumber('donation')->middleware('permission:donations.archive')->name('donations.cancel');
    Route::delete('donations/{donation}', [DonationController::class, 'destroy'])
        ->whereNumber('donation')->middleware('permission:donations.archive')->name('donations.destroy');
    Route::post('donations/{donation}/restore', [DonationController::class, 'restore'])
        ->whereNumber('donation')->middleware('permission:donations.archive')->name('donations.restore');

    Route::get('distributions', [DistributionController::class, 'index'])
        ->middleware('permission:distributions.view')->name('distributions.index');
    Route::get('distributions/create', [DistributionController::class, 'create'])
        ->middleware('permission:distributions.create')->name('distributions.create');
    Route::get('distributions/search/families', [DistributionController::class, 'searchFamilies'])
        ->middleware('permission:distributions.create')->name('distributions.search.families');
    Route::get('distributions/search/items', [DistributionController::class, 'searchItems'])
        ->middleware('permission:distributions.create')->name('distributions.search.items');
    Route::post('distributions', [DistributionController::class, 'store'])
        ->middleware('permission:distributions.create')->name('distributions.store');
    Route::delete('distributions/{distribution}', [DistributionController::class, 'destroy'])
        ->middleware('permission:distributions.cancel')->name('distributions.destroy');
    Route::get('distributions/{distribution}/receipt.pdf', [DistributionController::class, 'receipt'])
        ->middleware('permission:distributions.view')->name('distributions.receipt');

    Route::get('reports', [ReportController::class, 'index'])
        ->middleware('permission:reports.view')->name('reports.index');
    Route::get('reports/low-stock.pdf', [ReportController::class, 'pdfLowStock'])
        ->middleware('permission:reports.export')->name('reports.low-stock.pdf');
    Route::get('reports/distributions.pdf', [ReportController::class, 'pdfDistributions'])
        ->middleware('permission:reports.export')->name('reports.distributions.pdf');
    Route::get('reports/distributions.csv', [ReportController::class, 'csvDistributions'])
        ->middleware('permission:reports.export')->name('reports.distributions.csv');
    Route::get('reports/distributions.xlsx', [ReportController::class, 'xlsxDistributions'])
        ->middleware('permission:reports.export')->name('reports.distributions.xlsx');
    Route::get('reports/low-stock.xlsx', [ReportController::class, 'xlsxLowStock'])
        ->middleware('permission:reports.export')->name('reports.low-stock.xlsx');

    Route::get('backups', [BackupController::class, 'index'])
        ->middleware('permission:backups.view')->name('backups.index');
    Route::post('backups', [BackupController::class, 'store'])
        ->middleware('permission:backups.create')->name('backups.store');
    Route::get('backups/{filename}/download', [BackupController::class, 'download'])
        ->where('filename', '[A-Za-z0-9._-]+')->middleware('permission:backups.download')->name('backups.download');
    Route::post('backups/{filename}/restore', [BackupController::class, 'restore'])
        ->where('filename', '[A-Za-z0-9._-]+')->middleware('permission:backups.restore')->name('backups.restore');
    Route::delete('backups/{filename}', [BackupController::class, 'destroy'])
        ->where('filename', '[A-Za-z0-9._-]+')->middleware('permission:backups.delete')->name('backups.destroy');

    Route::get('users/{user}/permissions', [UserController::class, 'permissions'])
        ->middleware('permission:users.permissions')->name('users.permissions');
    Route::put('users/{user}/permissions', [UserController::class, 'updatePermissions'])
        ->middleware('permission:users.permissions')->name('users.permissions.update');
    Route::post('users/{user}/restore', [UserController::class, 'restore'])
        ->middleware('permission:users.deactivate')->name('users.restore');
    Route::resource('users', UserController::class)->except(['show'])
        ->middlewareFor('index', 'permission:users.view')
        ->middlewareFor(['create', 'store'], 'permission:users.create')
        ->middlewareFor(['edit', 'update'], 'permission:users.update')
        ->middlewareFor('destroy', 'permission:users.deactivate');
});
