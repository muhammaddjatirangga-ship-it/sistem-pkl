
<?php

use App\Http\Controllers\Guru\LaporanController as GuruLaporanController;
use App\Http\Controllers\Guru\DashboardController as GuruDashboardController;
use App\Http\Controllers\Pembimbing\DashboardController as PembimbingDashboardController;
use App\Http\Controllers\Pembimbing\TestingController as PembimbingTestingController;
use App\Http\Controllers\Pembimbing\LaporanController as PembimbingLaporanController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TestingController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\Siswa\SaranPerbaikanController;
use App\Http\Controllers\Pembimbing\SaranPerbaikanController as PembimbingSaranPerbaikanController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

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

    // =====================================================
    // SISWA
    // =====================================================

    Route::middleware('role:siswa')->group(function () {

        // Dashboard siswa
        Route::get('/siswa/dashboard', [SiswaController::class, 'dashboard'])
            ->name('siswa.dashboard');

        // LAPORAN HARIAN
        Route::get('/siswa/laporan', [LaporanController::class, 'index'])
            ->name('siswa.laporan');

        Route::get('/siswa/laporan/create', [LaporanController::class, 'create'])
            ->name('siswa.laporan.create');

        Route::post('/siswa/laporan', [LaporanController::class, 'store'])
            ->name('siswa.laporan.store');

        Route::get('/siswa/laporan/{laporan}/edit', [LaporanController::class, 'edit'])
            ->name('siswa.laporan.edit');

        Route::get('/siswa/laporan/{laporan}', [LaporanController::class, 'show'])
            ->name('siswa.laporan.show');

        Route::put('/siswa/laporan/{laporan}', [LaporanController::class, 'update'])
            ->name('siswa.laporan.update');

        Route::delete('/siswa/laporan/{laporan}', [LaporanController::class, 'destroy'])
            ->name('siswa.laporan.destroy');

        // TESTING
        Route::get('/siswa/testing', [TestingController::class, 'index'])
            ->name('siswa.testing.index');

        Route::post('/siswa/testing/company', [TestingController::class, 'storeCompany'])
            ->name('siswa.testing.company.store');

        Route::put('/siswa/testing/company/{company}', [TestingController::class, 'updateCompany'])
            ->name('siswa.testing.company.update');

        Route::get('/siswa/testing/create', [TestingController::class, 'create'])
            ->name('siswa.testing.create');

        Route::post('/siswa/testing', [TestingController::class, 'store'])
            ->name('siswa.testing.store');

        Route::get('/siswa/testing/{testing}', [TestingController::class, 'show'])
            ->name('siswa.testing.show');

        Route::get('/siswa/testing/{testing}/edit', [TestingController::class, 'edit'])
            ->name('siswa.testing.edit');

        Route::put('/siswa/testing/{testing}', [TestingController::class, 'update'])
            ->name('siswa.testing.update');

        Route::delete('/siswa/testing/company/{company}', [TestingController::class, 'destroyCompany'])
            ->name('siswa.testing.company.destroy');

        Route::delete('/siswa/testing/{testing}', [TestingController::class, 'destroy'])
            ->name('siswa.testing.destroy');

        // SARAN PERBAIKAN
        Route::get('/siswa/saran', [SaranPerbaikanController::class, 'index'])
            ->name('siswa.saran.index');

        Route::get('/siswa/saran/tambah', [SaranPerbaikanController::class, 'create'])
            ->name('siswa.saran.create');

        Route::post('/siswa/saran', [SaranPerbaikanController::class, 'store'])
            ->name('siswa.saran.store');

        Route::get('/siswa/saran/{saran}/edit', [SaranPerbaikanController::class, 'edit'])
            ->name('siswa.saran.edit');

        Route::put('/siswa/saran/{saran}', [SaranPerbaikanController::class, 'update'])
            ->name('siswa.saran.update');

        Route::delete('/siswa/saran/{saran}', [SaranPerbaikanController::class, 'destroy'])
            ->name('siswa.saran.destroy');
    });


    // =====================================================
    // PEMBIMBING
    // =====================================================

    Route::middleware('role:pembimbing')->group(function () {

        // Dashboard Pembimbing
        Route::get('/pembimbing/dashboard', [PembimbingDashboardController::class, 'index'])
            ->name('pembimbing.dashboard');

        // LAPORAN HARIAN
        Route::get('/pembimbing/laporan', [PembimbingLaporanController::class, 'index'])
            ->name('pembimbing.laporan.index');

        Route::get('/pembimbing/laporan/{laporan}', [PembimbingLaporanController::class, 'show'])
            ->name('pembimbing.laporan.show');

        Route::put('/pembimbing/laporan/{laporan}/catatan', [PembimbingLaporanController::class, 'updateCatatan'])
            ->name('pembimbing.laporan.catatan.update');

        Route::delete('/pembimbing/laporan/{laporan}/catatan', [PembimbingLaporanController::class, 'deleteCatatan'])
            ->name('pembimbing.laporan.catatan.delete');

        // TESTING PEMBIMBING
        Route::get('/pembimbing/testing', [PembimbingTestingController::class, 'index'])
            ->name('pembimbing.testing.index');

        Route::get('/pembimbing/testing/{testing}', [PembimbingTestingController::class, 'show'])
            ->name('pembimbing.testing.show');

        // CATATAN TESTING
        Route::post('/pembimbing/testing/{testing}/catatan', [PembimbingTestingController::class, 'storeCatatan'])
            ->name('pembimbing.testing.catatan.store');

        Route::put('/pembimbing/testing/{testing}/catatan/{comment}', [PembimbingTestingController::class, 'updateCatatan'])
            ->name('pembimbing.testing.catatan.update');

        Route::delete('/pembimbing/testing/{testing}/catatan/{comment}', [PembimbingTestingController::class, 'destroyCatatan'])
            ->name('pembimbing.testing.catatan.destroy');

        // SARAN PERBAIKAN PEMBIMBING
        Route::get('/pembimbing/saran', [PembimbingSaranPerbaikanController::class, 'index'])
            ->name('pembimbing.saran.index');

        Route::put('/pembimbing/saran/{saran}/status', [PembimbingSaranPerbaikanController::class, 'updateStatus'])
            ->name('pembimbing.saran.updateStatus');

        Route::put('/pembimbing/saran/{saran}/catatan', [PembimbingSaranPerbaikanController::class, 'updateCatatan'])
            ->name('pembimbing.saran.catatan.update');

        Route::delete('/pembimbing/saran/{saran}/catatan', [PembimbingSaranPerbaikanController::class, 'deleteCatatan'])
            ->name('pembimbing.saran.catatan.delete');
    });


    // =====================================================
    // GURU
    // =====================================================

    Route::middleware('role:guru')->group(function () {

        // Dashboard Guru
        Route::get('/guru/dashboard', [
            GuruDashboardController::class,
            'index'
        ])->name('guru.dashboard');

        // LAPORAN HARIAN GURU
        Route::get('/guru/laporan', [GuruLaporanController::class, 'index'])
            ->name('guru.laporan.index');

        Route::get('/guru/laporan/{laporan}', [GuruLaporanController::class, 'show'])
            ->name('guru.laporan.show');
    });


    // =====================================================
    // ADMIN
    // =====================================================

    Route::middleware('role:admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {

            // Dashboard Admin
            Route::get('/dashboard', [AdminDashboardController::class, 'index'])
                ->name('dashboard');

            // USER
            Route::get('/user', [AdminUserController::class, 'index'])
                ->name('user.index');

            Route::get('/user/create', [AdminUserController::class, 'create'])
                ->name('user.create');

            Route::post('/user', [AdminUserController::class, 'store'])
                ->name('user.store');

            Route::get('/user/{user}/edit', [AdminUserController::class, 'edit'])
                ->name('user.edit');

            Route::put('/user/{user}', [AdminUserController::class, 'update'])
                ->name('user.update');

            Route::delete('/user/{user}', [AdminUserController::class, 'destroy'])
                ->name('user.destroy');
        });


    // =====================================================
    // PROFILE
    // =====================================================

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__ . '/auth.php';
