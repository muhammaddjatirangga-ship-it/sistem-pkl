<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;


// =====================================================
// HALAMAN AWAL
// =====================================================

Route::get('/', function () {
    return redirect()->route('login');
});


// =====================================================
// DASHBOARD BERDASARKAN ROLE
// =====================================================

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


// =====================================================
// ROUTE YANG MEMBUTUHKAN LOGIN
// =====================================================

Route::middleware('auth')->group(function () {


    // =================================================
    // SISWA
    // =================================================

    Route::middleware('role:siswa')->group(function () {

        // Dashboard siswa
        Route::get('/siswa/dashboard', [SiswaController::class, 'dashboard'])
            ->name('siswa.dashboard');


        // ---------------------------------------------
        // LAPORAN HARIAN
        // ---------------------------------------------

        Route::get('/siswa/laporan', [LaporanController::class, 'index'])
            ->name('siswa.laporan');

        Route::get('/siswa/laporan/create', [LaporanController::class, 'create'])
            ->name('siswa.laporan.create');

        Route::post('/siswa/laporan', [LaporanController::class, 'store'])
            ->name('siswa.laporan.store');

        Route::get('/siswa/laporan/{laporan}/edit', [LaporanController::class, 'edit'])
            ->name('siswa.laporan.edit');

        Route::put('/siswa/laporan/{laporan}', [LaporanController::class, 'update'])
            ->name('siswa.laporan.update');

        Route::delete('/siswa/laporan/{laporan}', [LaporanController::class, 'destroy'])
            ->name('siswa.laporan.destroy');

    });


    // =================================================
    // PEMBIMBING
    // =================================================

    Route::middleware('role:pembimbing')->group(function () {

        Route::get('/pembimbing/dashboard', function () {
            return view('dashboard.pembimbing');
        })->name('pembimbing.dashboard');

    });


    // =================================================
    // GURU
    // =================================================

    Route::middleware('role:guru')->group(function () {

        Route::get('/guru/dashboard', function () {
            return view('dashboard.guru');
        })->name('guru.dashboard');

    });


    // =================================================
    // ADMIN
    // =================================================

    Route::middleware('role:admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {


            // -----------------------------------------
            // DASHBOARD ADMIN
            // -----------------------------------------

            Route::get('/dashboard', [AdminDashboardController::class, 'index'])
                ->name('dashboard');


            // -----------------------------------------
            // KELOLA USER
            // -----------------------------------------

            // Daftar user
            Route::get('/user', [AdminUserController::class, 'index'])
                ->name('user.index');


            // Form tambah user
            // HARUS sebelum /user/{user}
            Route::get('/user/create', [AdminUserController::class, 'create'])
                ->name('user.create');


            // Proses tambah user
            Route::post('/user', [AdminUserController::class, 'store'])
                ->name('user.store');


            // Form edit user
            Route::get('/user/{user}/edit', [AdminUserController::class, 'edit'])
                ->name('user.edit');


            // Proses update user
            Route::put('/user/{user}', [AdminUserController::class, 'update'])
                ->name('user.update');


            // Hapus user
            Route::delete('/user/{user}', [AdminUserController::class, 'destroy'])
                ->name('user.destroy');

        });


    // =================================================
    // PROFILE
    // =================================================

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});


// =====================================================
// AUTHENTICATION BREEZE
// =====================================================

require __DIR__ . '/auth.php';