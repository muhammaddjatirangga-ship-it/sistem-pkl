<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

// Dashboard utama setelah login
Route::get('/dashboard', function () {
    $role = Auth::user()->role;

    return match ($role) {
        'siswa' => redirect()->route('siswa.dashboard'),
        'pembimbing' => redirect()->route('pembimbing.dashboard'),
        'guru' => redirect()->route('guru.dashboard'),
        'admin' => redirect()->route('admin.dashboard'),
        default => abort(403, 'Role tidak dikenali.'),
    };
})->middleware('auth')->name('dashboard');


Route::middleware('auth')->group(function () {

    // Dashboard Siswa
Route::middleware('role:siswa')->group(function () {

    Route::get('/siswa/dashboard', function () {
        return view('dashboard.siswa');
    })->name('siswa.dashboard');

    Route::get('/siswa/laporan', function () {
        return view('siswa.laporan.index');
    })->name('siswa.laporan');

});

    // Dashboard Pembimbing PT
    Route::middleware('role:pembimbing')->group(function () {
        Route::get('/pembimbing/dashboard', function () {
            return view('dashboard.pembimbing');
        })->name('pembimbing.dashboard');
    });

    // Dashboard Guru
    Route::middleware('role:guru')->group(function () {
        Route::get('/guru/dashboard', function () {
            return view('dashboard.guru');
        })->name('guru.dashboard');
    });

    // Dashboard Admin
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/dashboard', function () {
            return view('dashboard.admin');
        })->name('admin.dashboard');
    });

    // Profile Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__.'/auth.php';