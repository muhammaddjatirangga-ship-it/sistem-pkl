<?php

use App\Http\Controllers\LaporanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/


// =====================================================
// HALAMAN AWAL
// =====================================================

Route::get('/', function () {
    return redirect()->route('login');
});


// =====================================================
// DASHBOARD UTAMA SETELAH LOGIN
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
    // DASHBOARD SISWA
    // =================================================

    Route::middleware('role:siswa')->group(function () {

        // Dashboard Siswa
        Route::get('/siswa/dashboard', [SiswaController::class, 'dashboard'])
            ->name('siswa.dashboard');


        // =============================================
        // LAPORAN HARIAN SISWA
        // =============================================

        // Daftar semua laporan
        Route::get('/siswa/laporan', [LaporanController::class, 'index'])
            ->name('siswa.laporan');

        // Form buat laporan
        // Dipakai oleh tombol "Buat Laporan Harian"
        Route::get('/siswa/laporan/create', [LaporanController::class, 'create'])
            ->name('siswa.laporan.create');

        // Simpan laporan
        Route::post('/siswa/laporan', [LaporanController::class, 'store'])
            ->name('siswa.laporan.store');

        // Form edit laporan
        Route::get('/siswa/laporan/{laporan}/edit', [LaporanController::class, 'edit'])
            ->name('siswa.laporan.edit');

        // Update laporan
        Route::put('/siswa/laporan/{laporan}', [LaporanController::class, 'update'])
            ->name('siswa.laporan.update');

        // Hapus laporan
        Route::delete('/siswa/laporan/{laporan}', [LaporanController::class, 'destroy'])
            ->name('siswa.laporan.destroy');

    });


    // =================================================
    // DASHBOARD PEMBIMBING PT
    // =================================================

    Route::middleware('role:pembimbing')->group(function () {

        Route::get('/pembimbing/dashboard', function () {
            return view('dashboard.pembimbing');
        })->name('pembimbing.dashboard');

    });


    // =================================================
    // DASHBOARD GURU
    // =================================================

    Route::middleware('role:guru')->group(function () {

        Route::get('/guru/dashboard', function () {
            return view('dashboard.guru');
        })->name('guru.dashboard');

    });


    // =================================================
    // DASHBOARD ADMIN
    // =================================================

    Route::middleware('role:admin')->group(function () {

        Route::get('/admin/dashboard', function () {
            return view('dashboard.admin');
        })->name('admin.dashboard');

    });


    // =================================================
    // PROFILE BREEZE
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