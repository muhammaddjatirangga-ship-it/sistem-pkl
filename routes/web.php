<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\EvidenceController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\Pembimbing\DashboardController as PembimbingDashboardController;
use App\Http\Controllers\Pembimbing\FeatureController as PembimbingFeatureController;
use App\Http\Controllers\Pembimbing\LaporanController as PembimbingLaporanController;
use App\Http\Controllers\Pembimbing\ModulController as PembimbingModulController;
use App\Http\Controllers\Pembimbing\OrderController as PembimbingOrderController;
use App\Http\Controllers\Pembimbing\ProjectController as PembimbingProjectController;
use App\Http\Controllers\Pembimbing\PushController as PembimbingPushController;
use App\Http\Controllers\Pembimbing\SaranPerbaikanController as PembimbingSaranPerbaikanController;
use App\Http\Controllers\Pembimbing\TemuanController as PembimbingTemuanController;
use App\Http\Controllers\Pembimbing\TestingController as PembimbingTestingController;
use App\Http\Controllers\Pembimbing\WeeklyMeetingController as PembimbingWeeklyMeetingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Programmer\DashboardController as ProgrammerDashboardController;
use App\Http\Controllers\Programmer\LaporanController as ProgrammerLaporanController;
use App\Http\Controllers\Programmer\OrderController as ProgrammerOrderController;
use App\Http\Controllers\Programmer\WeeklyMeetingController as ProgrammerWeeklyMeetingController;
use App\Http\Controllers\Siswa\OrderController as SiswaOrderController;
use App\Http\Controllers\Siswa\ProjectController as SiswaProjectController;
use App\Http\Controllers\Siswa\SaranPerbaikanController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\TestingController;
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
        'programmer' => redirect()->route('programmer.dashboard'),
        'admin' => redirect()->route('admin.dashboard'),
        default => abort(403, 'Role tidak dikenali.'),
    };
})->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {

    // =====================================================
    // LAMPIRAN BUKTI
    // =====================================================

    Route::get('/bukti/{path}', [EvidenceController::class, 'show'])
        ->where('path', '.*')
        ->name('evidence.show');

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

        Route::post('/siswa/testing/modul', [TestingController::class, 'storeModul'])
            ->name('siswa.testing.modul.store');

        // TAMBAHAN: HAPUS MODUL TESTING
        Route::delete('/siswa/testing/modul/{modul}', [TestingController::class, 'destroyModul'])
            ->name('siswa.testing.modul.destroy');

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

        Route::delete('/siswa/testing/{testing}', [TestingController::class, 'destroy'])
            ->name('siswa.testing.destroy');

        // ORDER (HANYA BACA + FORUM UNTUK TESTER PELAPOR)
        Route::get('/siswa/orders/{order}', [SiswaOrderController::class, 'show'])
            ->name('siswa.orders.show');

        Route::post('/siswa/orders/{order}/forum', [SiswaOrderController::class, 'storeComment'])
            ->name('siswa.orders.forum.store');

        // PROJECT (akses bersama: semua Tester melihat seluruh Project)
        Route::get('/siswa/projects', [SiswaProjectController::class, 'index'])
            ->name('siswa.projects.index');

        Route::get('/siswa/projects/create', [SiswaProjectController::class, 'create'])
            ->name('siswa.projects.create');

        Route::post('/siswa/projects', [SiswaProjectController::class, 'store'])
            ->name('siswa.projects.store');

        Route::get('/siswa/projects/{project}/edit', [SiswaProjectController::class, 'edit'])
            ->name('siswa.projects.edit');

        Route::put('/siswa/projects/{project}', [SiswaProjectController::class, 'update'])
            ->name('siswa.projects.update');

        Route::delete('/siswa/projects/{project}', [SiswaProjectController::class, 'destroy'])
            ->name('siswa.projects.destroy');

        Route::get('/siswa/projects/{project}', [SiswaProjectController::class, 'show'])
            ->name('siswa.projects.show');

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

        // KELOLA PT (PM): tester hanya dapat memilih PT saat membuat Bug / Request.
        Route::post('/pembimbing/testing/company', [PembimbingTestingController::class, 'storeCompany'])
            ->name('pembimbing.testing.company.store');

        Route::put('/pembimbing/testing/company/{company}', [PembimbingTestingController::class, 'updateCompany'])
            ->name('pembimbing.testing.company.update');

        Route::delete('/pembimbing/testing/company/{company}', [PembimbingTestingController::class, 'destroyCompany'])
            ->name('pembimbing.testing.company.destroy');

        Route::get('/pembimbing/testing/{testing}', [PembimbingTestingController::class, 'show'])
            ->name('pembimbing.testing.show');

        // CATATAN TESTING
        Route::post('/pembimbing/testing/{testing}/catatan', [PembimbingTestingController::class, 'storeCatatan'])
            ->name('pembimbing.testing.catatan.store');

        Route::put('/pembimbing/testing/{testing}/catatan/{comment}', [PembimbingTestingController::class, 'updateCatatan'])
            ->name('pembimbing.testing.catatan.update');

        Route::delete('/pembimbing/testing/{testing}/catatan/{comment}', [PembimbingTestingController::class, 'destroyCatatan'])
            ->name('pembimbing.testing.catatan.destroy');

        // SARAN PERBAIKAN PEMBIMBING (review dilakukan dari halaman Bug / Request)
        Route::put('/pembimbing/saran/{saran}/status', [PembimbingSaranPerbaikanController::class, 'updateStatus'])
            ->name('pembimbing.saran.updateStatus');

        Route::put('/pembimbing/saran/{saran}/catatan', [PembimbingSaranPerbaikanController::class, 'updateCatatan'])
            ->name('pembimbing.saran.catatan.update');

        Route::delete('/pembimbing/saran/{saran}/catatan', [PembimbingSaranPerbaikanController::class, 'deleteCatatan'])
            ->name('pembimbing.saran.catatan.delete');

        // TEMUAN TESTER (APPROVAL MENJADI ORDER)
        Route::get('/pembimbing/temuan', [PembimbingTemuanController::class, 'index'])
            ->name('pembimbing.temuan.index');

        Route::post('/pembimbing/temuan/{testing}/reject', [PembimbingTemuanController::class, 'reject'])
            ->name('pembimbing.temuan.reject');

        Route::post('/pembimbing/temuan/{testing}/reopen', [PembimbingTemuanController::class, 'reopen'])
            ->name('pembimbing.temuan.reopen');

        // BUG / REQUEST (ORDER)
        Route::get('/pembimbing/orders', [PembimbingOrderController::class, 'index'])
            ->name('pembimbing.orders.index');

        Route::get('/pembimbing/orders/create', [PembimbingOrderController::class, 'create'])
            ->name('pembimbing.orders.create');

        Route::post('/pembimbing/orders', [PembimbingOrderController::class, 'store'])
            ->name('pembimbing.orders.store');

        Route::post('/pembimbing/orders/{order}/forum', [PembimbingOrderController::class, 'storeComment'])
            ->name('pembimbing.orders.forum.store');

        Route::post('/pembimbing/orders/{order}/status', [PembimbingOrderController::class, 'updateStatus'])
            ->name('pembimbing.orders.status');

        Route::get('/pembimbing/orders/{order}', [PembimbingOrderController::class, 'show'])
            ->name('pembimbing.orders.show');

        Route::get('/pembimbing/orders/{order}/reopen', [PembimbingOrderController::class, 'reopenForm'])
            ->name('pembimbing.orders.reopen.edit');

        Route::post('/pembimbing/orders/{order}/reopen', [PembimbingOrderController::class, 'reopen'])
            ->name('pembimbing.orders.reopen');

        Route::get('/pembimbing/orders/{order}/edit', [PembimbingOrderController::class, 'edit'])
            ->name('pembimbing.orders.edit');

        Route::put('/pembimbing/orders/{order}', [PembimbingOrderController::class, 'update'])
            ->name('pembimbing.orders.update');

        Route::delete('/pembimbing/orders/{order}', [PembimbingOrderController::class, 'destroy'])
            ->name('pembimbing.orders.destroy');

        // PROJECT
        Route::get('/pembimbing/projects', [PembimbingProjectController::class, 'index'])
            ->name('pembimbing.projects.index');

        Route::get('/pembimbing/projects/create', [PembimbingProjectController::class, 'create'])
            ->name('pembimbing.projects.create');

        Route::post('/pembimbing/projects', [PembimbingProjectController::class, 'store'])
            ->name('pembimbing.projects.store');

        Route::get('/pembimbing/projects/{project}/edit', [PembimbingProjectController::class, 'edit'])
            ->name('pembimbing.projects.edit');

        Route::put('/pembimbing/projects/{project}', [PembimbingProjectController::class, 'update'])
            ->name('pembimbing.projects.update');

        Route::post('/pembimbing/projects/{project}/status', [PembimbingProjectController::class, 'updateStatus'])
            ->name('pembimbing.projects.status');

        Route::delete('/pembimbing/projects/{project}', [PembimbingProjectController::class, 'destroy'])
            ->name('pembimbing.projects.destroy');

        Route::delete('/pembimbing/projects/{project}/orders/{order}', [PembimbingProjectController::class, 'destroyOrder'])
            ->name('pembimbing.projects.orders.destroy');

        Route::get('/pembimbing/projects/{project}', [PembimbingProjectController::class, 'show'])
            ->name('pembimbing.projects.show');

        // AKTIVITAS PUSH PROGRAMMER
        Route::get('/pembimbing/aktivitas-push', [PembimbingPushController::class, 'index'])
            ->name('pembimbing.push.index');

        // WEEKLY MEETING (AGENDA PER TANGGAL & PROGRAMMER)
        Route::get('/pembimbing/weekly-meeting', [PembimbingWeeklyMeetingController::class, 'index'])
            ->name('pembimbing.weekly.index');

        Route::get('/pembimbing/weekly-meeting/create', [PembimbingWeeklyMeetingController::class, 'create'])
            ->name('pembimbing.weekly.create');

        Route::post('/pembimbing/weekly-meeting', [PembimbingWeeklyMeetingController::class, 'store'])
            ->name('pembimbing.weekly.store');

        Route::post('/pembimbing/weekly-meeting/{weeklyMeeting}/orders/{order}', [PembimbingWeeklyMeetingController::class, 'updateOrder'])
            ->name('pembimbing.weekly.update');

        // MASTER MODUL
        Route::post('/pembimbing/modul', [PembimbingModulController::class, 'store'])
            ->name('pembimbing.modul.store');

        Route::delete('/pembimbing/modul/{modul}', [PembimbingModulController::class, 'destroy'])
            ->name('pembimbing.modul.destroy');

        // MASTER FEATURE
        Route::get('/pembimbing/features', [PembimbingFeatureController::class, 'index'])
            ->name('pembimbing.features.index');

        Route::post('/pembimbing/features', [PembimbingFeatureController::class, 'store'])
            ->name('pembimbing.features.store');

        Route::put('/pembimbing/features/{feature}', [PembimbingFeatureController::class, 'update'])
            ->name('pembimbing.features.update');

        Route::delete('/pembimbing/features/{feature}', [PembimbingFeatureController::class, 'destroy'])
            ->name('pembimbing.features.destroy');
    });

    // =====================================================
    // PROGRAMMER
    // =====================================================

    Route::middleware('role:programmer')
        ->prefix('programmer')
        ->name('programmer.')
        ->group(function () {

            Route::get('/dashboard', [ProgrammerDashboardController::class, 'index'])
                ->name('dashboard');

            Route::get('/laporan', [ProgrammerLaporanController::class, 'index'])
                ->name('laporan.index');

            Route::get('/laporan/create', [ProgrammerLaporanController::class, 'create'])
                ->name('laporan.create');

            Route::post('/laporan', [ProgrammerLaporanController::class, 'store'])
                ->name('laporan.store');

            Route::get('/laporan/{laporan}', [ProgrammerLaporanController::class, 'show'])
                ->name('laporan.show');

            Route::get('/laporan/{laporan}/edit', [ProgrammerLaporanController::class, 'edit'])
                ->name('laporan.edit');

            Route::put('/laporan/{laporan}', [ProgrammerLaporanController::class, 'update'])
                ->name('laporan.update');

            Route::delete('/laporan/{laporan}', [ProgrammerLaporanController::class, 'destroy'])
                ->name('laporan.destroy');

            Route::get('/orders', [ProgrammerOrderController::class, 'index'])
                ->name('orders.index');

            Route::post('/orders/{order}/status', [ProgrammerOrderController::class, 'updateStatus'])
                ->name('orders.status');

            Route::post('/orders/{order}/forum', [ProgrammerOrderController::class, 'storeComment'])
                ->name('orders.forum.store');

            Route::get('/orders/{order}', [ProgrammerOrderController::class, 'show'])
                ->name('orders.show');

            Route::get('/weekly-meeting', [ProgrammerWeeklyMeetingController::class, 'index'])
                ->name('weekly.index');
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

require __DIR__.'/auth.php';
