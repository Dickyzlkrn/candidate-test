<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LayerController;
use App\Http\Controllers\LayupController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\SupplierExportController;
use App\Http\Controllers\SupplierImportController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware('auth')->scopeBindings()->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('suppliers', SupplierController::class);
    Route::get('suppliers/{supplier}/export', [SupplierExportController::class, 'download'])->name('suppliers.export');
    Route::get('suppliers/{supplier}/import', [SupplierImportController::class, 'create'])->name('suppliers.import.create');
    Route::post('suppliers/{supplier}/import/preview', [SupplierImportController::class, 'preview'])->name('suppliers.import.preview');
    Route::post('suppliers/{supplier}/import/resolve', [SupplierImportController::class, 'resolve'])->name('suppliers.import.resolve');
    Route::resource('suppliers.layups', LayupController::class)->except(['index']);
    Route::post('suppliers/{supplier}/layups/{layup}/layers', [LayerController::class, 'store'])->name('suppliers.layups.layers.store');
    Route::get('suppliers/{supplier}/layups/{layup}/layers/{layer}/edit', [LayerController::class, 'edit'])->name('suppliers.layups.layers.edit');
    Route::put('suppliers/{supplier}/layups/{layup}/layers/{layer}', [LayerController::class, 'update'])->name('suppliers.layups.layers.update');
    Route::delete('suppliers/{supplier}/layups/{layup}/layers/{layer}', [LayerController::class, 'destroy'])->name('suppliers.layups.layers.destroy');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
