<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SoilScanController;
use App\Http\Controllers\PlantScanController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

// Landing Page
Route::get('/', function () {
    return view('landing');
});

// Dashboard (All authenticated users)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

// Super Admin Only Routes
Route::middleware(['auth', 'role:super_admin'])->group(function () {
    // Companies Management
    Route::resource('companies', CompanyController::class);

    // Users Management (All users)
    Route::get('/users/admins', [UserController::class, 'admins'])->name('users.admins');
    Route::get('/users/staff', [UserController::class, 'staff'])->name('users.staff');
    Route::resource('users', UserController::class);

    // All Activity Logs
    Route::get('/logs', function () {
        $logs = \App\Models\ActivityLog::with('user')
            ->latest()
            ->paginate(20);
        return view('logs.index', compact('logs'));
    })->name('logs.index');
});

// System Admin Routes (Company-scoped)
Route::middleware(['auth', 'role:admin'])->group(function () {
    // Staff Management
    Route::get('/staff', [UserController::class, 'staffIndex'])->name('staff.index');
    Route::get('/staff/create', [UserController::class, 'staffCreate'])->name('staff.create');
    Route::post('/staff', [UserController::class, 'staffStore'])->name('staff.store');
    Route::get('/staff/{user}/edit', [UserController::class, 'staffEdit'])->name('staff.edit');
    Route::put('/staff/{user}', [UserController::class, 'staffUpdate'])->name('staff.update');
    Route::delete('/staff/{user}', [UserController::class, 'staffDestroy'])->name('staff.destroy');

    // Company Activity Logs
    Route::get('/logs/company', function () {
        $logs = \App\Models\ActivityLog::with('user')
            ->where('company_id', auth()->user()->company_id)
            ->latest()
            ->paginate(20);
        return view('logs.company', compact('logs'));
    })->name('logs.company');
});

// Scanning Routes (All authenticated users can scan)
Route::middleware(['auth'])->group(function () {
    // Soil Scans
    Route::get('/soil-scans', [SoilScanController::class, 'index'])->name('soil-scans.index');
    Route::get('/soil-scans/create', [SoilScanController::class, 'create'])->name('soil-scans.create');
    Route::post('/soil-scans', [SoilScanController::class, 'store'])->name('soil-scans.store');
    Route::get('/soil-scans/{soilScan}', [SoilScanController::class, 'show'])->name('soil-scans.show');
    // Role/company checks happen in the controller (admin/super_admin only).
    Route::delete('/soil-scans/{soilScan}', [SoilScanController::class, 'destroy'])->name('soil-scans.destroy');

    // Plant Scans
    Route::get('/plant-scans', [PlantScanController::class, 'index'])->name('plant-scans.index');
    Route::get('/plant-scans/create', [PlantScanController::class, 'create'])->name('plant-scans.create');
    Route::post('/plant-scans', [PlantScanController::class, 'store'])->name('plant-scans.store');
    Route::get('/plant-scans/{plantScan}', [PlantScanController::class, 'show'])->name('plant-scans.show');
    // Role/company checks happen in the controller (admin/super_admin only).
    Route::delete('/plant-scans/{plantScan}', [PlantScanController::class, 'destroy'])->name('plant-scans.destroy');

    // Unified Scan Routes for Staff
    Route::get('/scans/create', function () {
        return view('scans.create');
    })->name('scans.create');

    Route::get('/scans/my-results', function () {
        $user = auth()->user();
        $soilScans = \App\Models\SoilScan::where('user_id', $user->id)->latest()->get();
        $plantScans = \App\Models\PlantScan::where('user_id', $user->id)->latest()->get();
        return view('scans.my-results', compact('soilScans', 'plantScans'));
    })->name('scans.my-results');
});

// Settings Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/settings/profile', function () {
        return view('settings.profile');
    })->name('settings.profile');

    Route::get('/settings/system', function () {
        return view('settings.system');
    })->name('settings.system')->middleware('role:super_admin');
});

// Profile Routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
