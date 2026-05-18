<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return redirect('/login');
});

// ======================
// Authentication Routes
// ======================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ======================
// Admin Routes
// Hanya dapat diakses oleh role = admin
// ======================
Route::middleware(['auth', 'role:admin'])->group(function () {
    // Dashboard admin
    Route::get('/admin', [AdminController::class, 'index'])
        ->name('admin.index');

    // Update status laporan
    Route::put('/admin/laporan/{id}/status', [AdminController::class, 'updateStatus'])
        ->name('admin.updateStatus');
});

// ======================
// User Routes
// Harus login terlebih dahulu
// ======================
Route::middleware('auth')->group(function () {
    // Dashboard user
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard.index');

    // CRUD laporan
    Route::resource('laporan', LaporanController::class);

    // Profil
    Route::get('/profile', [ProfileController::class, 'index'])
        ->name('profile.index');

    Route::put('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');
});