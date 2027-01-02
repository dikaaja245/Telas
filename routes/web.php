<?php

use App\Http\Controllers\AssetController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\MaintenanceLogController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProfileUpdateController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('landing');

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

// Katalog Aset (Public - dapat diakses tanpa login)
Route::get('/catalog', [BorrowingController::class, 'catalog'])->name('borrowings.catalog');
Route::get('/catalog/suggestions', [BorrowingController::class, 'catalogSuggestions'])->name('borrowings.catalog.suggestions');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Update Identitas
    Route::get('/profile/identity', [ProfileUpdateController::class, 'edit'])->name('profile.identity.edit');
    Route::patch('/profile/identity', [ProfileUpdateController::class, 'update'])->name('profile.identity.update');

    // Peminjaman
    Route::post('/borrowings', [BorrowingController::class, 'store'])->name('borrowings.store');
    Route::get('/borrowings', [BorrowingController::class, 'index'])->name('borrowings.index');
    Route::post('/borrowings/{borrowing}/return', [BorrowingController::class, 'submitReturn'])->name('borrowings.return');

    // Admin & Kajur Routes
    Route::resource('admin/assets', AssetController::class)->names('admin.assets');
    Route::post('admin/assets/{asset}/add-stock', [AssetController::class, 'addStock'])->name('admin.assets.add-stock');
    Route::get('admin/assets/export', [AssetController::class, 'export'])->name('admin.assets.export');
    Route::get('admin/assets/template', [AssetController::class, 'template'])->name('admin.assets.template');
    Route::post('admin/assets/import', [AssetController::class, 'import'])->name('admin.assets.import');
    Route::patch('/borrowings/{borrowing}/status', [BorrowingController::class, 'updateStatus'])->name('borrowings.update-status');

    // Pemeliharaan Aset (Maintenance Logs)
    Route::get('/admin/maintenance', [MaintenanceLogController::class, 'index'])->name('admin.maintenance.index');
    Route::get('/admin/maintenance/export', [MaintenanceLogController::class, 'exportCsv'])->name('admin.maintenance.export');
    Route::get('/admin/maintenance/print', [MaintenanceLogController::class, 'print'])->name('admin.maintenance.print');
    Route::get('/admin/maintenance/create', [MaintenanceLogController::class, 'create'])->name('admin.maintenance.create');
    Route::post('/admin/maintenance', [MaintenanceLogController::class, 'store'])->name('admin.maintenance.store');
    Route::patch('/admin/maintenance/{log}/resolve', [MaintenanceLogController::class, 'resolve'])->name('admin.maintenance.resolve');

    // Kategori
    Route::get('/admin/categories', [CategoryController::class, 'index'])->name('admin.categories.index');
    Route::post('/admin/categories', [CategoryController::class, 'store'])->name('admin.categories.store');
    Route::delete('/admin/categories/{category}', [CategoryController::class, 'destroy'])->name('admin.categories.destroy');

    // Notifikasi
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');

    // Laporan & Ekspor
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/print', [ReportController::class, 'print'])->name('reports.print');
    Route::get('/reports/csv', [ReportController::class, 'exportCsv'])->name('reports.csv');
});

require __DIR__.'/auth.php';
