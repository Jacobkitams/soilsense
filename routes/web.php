<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SoilScanController;
use Illuminate\Support\Facades\Route;

// Landing Page
Route::get('/', function () {
    return view('landing');
})->name('home');

// Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Authenticated Routes
Route::middleware('auth')->group(function () {
    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Soil Scans
    Route::get('/soil-scans', [SoilScanController::class, 'index'])->name('soil-scans.index');
    Route::get('/soil-scans/create', [SoilScanController::class, 'create'])->name('soil-scans.create');
    Route::post('/soil-scans', [SoilScanController::class, 'store'])->name('soil-scans.store');
    Route::get('/soil-scans/{soilScan}', [SoilScanController::class, 'show'])->name('soil-scans.show');
});

require __DIR__.'/auth.php';
