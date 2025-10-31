<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PendetaController;
use App\Http\Controllers\JemaatController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\PengumumanController; // <-- TAMBAHKAN IMPORT INI

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ===========================
// 🔹 HALAMAN LOGIN
// ===========================
Route::get('/', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ===========================
// 🔹 REDIRECT DASHBOARD SESUAI ROLE
// ===========================
Route::get('/dashboard', function () {
    $user = auth()->user();

    if (!$user) {
        return redirect()->route('login');
    }

    switch ($user->role) {
        case 'admin':
            return redirect()->route('admin.dashboard');
        case 'pendeta':
            return redirect()->route('pendeta.dashboard');
        case 'jemaat':
            return redirect()->route('jemaat.dashboard');
        default:
            Auth::logout();
            return redirect()->route('login')->withErrors(['email' => 'Role tidak dikenali.']);
    }
})->middleware('auth')->name('dashboard');

// ===========================
// 🔹 ROUTE UNTUK SETIAP ROLE
// ===========================
Route::middleware('auth')->group(function () {

    // ===========================
    // 🔸 ADMIN
    // ===========================
    Route::prefix('admin')->group(function () {
        // Dashboard
        Route::get('/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');

        // CRUD Jadwal Ibadah
        Route::resource('jadwal', JadwalController::class);
        // Sekarang otomatis punya nama:
        // admin.jadwal.index, admin.jadwal.create, admin.jadwal.store, dst.

        
        // ==========================================================
        // 🔹 CRUD PENGUMUMAN (DITAMBAHKAN DI SINI)
        // ==========================================================
        Route::resource('pengumuman', PengumumanController::class);
        // Ini akan membuat route:
        // admin.pengumuman.index, admin.pengumuman.store, 
        // admin.pengumuman.update, admin.pengumuman.destroy


        // Tambahkan route jemaat (kalau dibutuhkan di sidebar)
        Route::get('/jemaat', [JemaatController::class, 'index'])->name('jemaat.index');
    });

    // ===========================
    // 🔸 PENDETA
    // ===========================
    Route::prefix('pendeta')->group(function () {
        Route::get('/dashboard', [PendetaController::class, 'index'])->name('pendeta.dashboard');
    });

    // ===========================
    // 🔸 JEMAAT
    // ===========================
    Route::prefix('jemaat')->group(function () {
        Route::get('/dashboard', [JemaatController::class, 'index'])->name('jemaat.dashboard');
        Route::get('/jadwal', [JadwalController::class, 'showForJemaat'])->name('jemaat.jadwal');
    });
});
