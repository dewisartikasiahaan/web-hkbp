<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PendetaController;
use App\Http\Controllers\JemaatController;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Halaman utama (langsung arahkan ke login)
Route::get('/', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Redirect ke dashboard sesuai role user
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

// Dashboard untuk masing-masing role
Route::middleware('auth')->group(function () {
    // Admin
    Route::get('/admin/dashboard', [AdminController::class, 'index'])
        ->name('admin.dashboard');

    // Pendeta
    Route::get('/pendeta/dashboard', [PendetaController::class, 'index'])
        ->name('pendeta.dashboard');

    // Jemaat
    Route::get('/jemaat/dashboard', [JemaatController::class, 'index'])
        ->name('jemaat.dashboard');
});
