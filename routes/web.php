<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MobilController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController; // TAMBAHKAN INI
use Illuminate\Support\Facades\DB;

// Landing Page (Public)
Route::get('/', function () {
    return view('landing');
})->name('landing');

// Breeze Authentication Routes
require __DIR__ . '/auth.php';

// Protected Routes (Harus Login)
Route::middleware(['auth'])->group(function () {
    // Dashboard - Redirect langsung ke mobils
    Route::get('/dashboard', function () {
        return redirect()->route('mobils.index');
    })->name('dashboard');

    // Profile Routes - TAMBAHKAN INI
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Mobil CRUD Routes
    Route::resource('mobils', MobilController::class);

    // Admin Routes (Harus Admin)
    Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/users', [AdminController::class, 'users'])->name('users');
        Route::get('/reports', [AdminController::class, 'reports'])->name('reports');
    });
});

// Public route untuk testing
Route::get('/test-db', function () {
    try {
        DB::connection()->getPdo();
        return response()->json([
            'status' => 'success',
            'message' => 'Database connected successfully',
            'database' => DB::connection()->getDatabaseName()
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Database connection failed: ' . $e->getMessage()
        ], 500);
    }
});