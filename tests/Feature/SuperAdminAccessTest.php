<?php

use App\Models\CatatanPembimbing;
use App\Models\Feature;
use App\Models\Laporan;
use App\Models\User;

beforeEach(function () {
    $this->withoutVite();
});

test('super admin dapat membuka seluruh halaman pembimbing', function () {
    $admin = User::factory()->admin()->create();

    foreach ([
        route('pembimbing.laporan.index'),
        route('pembimbing.testing.index'),
        route('pembimbing.temuan.index'),
        route('pembimbing.orders.index'),
        route('pembimbing.push.index'),
        route('pembimbing.weekly.index'),
        route('pembimbing.features.index'),
    ] as $url) {
        $this->actingAs($admin)
            ->get($url)
            ->assertOk();
    }
});

test('sidebar super admin menampilkan seluruh menu sistem', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('Super Admin')
        ->assertSee('Dashboard')
        ->assertSee('Laporan Harian')
        ->assertSee('Temuan Tester')
        ->assertSee('Bug / Request')
        ->assertSee('Aktivitas Push')
        ->assertSee('Weekly Meeting')
        ->assertSee('Master Feature')
        ->assertSee('Kelola User')
        ->assertSee(route('pembimbing.features.index'), false)
        ->assertSee(route('pembimbing.weekly.index'), false);
});

test('sidebar PM tetap hanya menampilkan menu yang menjadi haknya', function () {
    $pm = User::factory()->pembimbing()->create();

    $this->actingAs($pm)
        ->get(route('pembimbing.orders.index'))
        ->assertOk()
        ->assertSee('Laporan Harian')
        ->assertDontSee('Master Feature')
        ->assertDontSee('Kelola User');
});

test('role admin ditampilkan sebagai super admin', function () {
    $admin = User::factory()->admin()->create();

    expect($admin->isSuperAdmin())->toBeTrue()
        ->and($admin->roleLabel())->toBe('Super Admin');
});

test('super admin dapat menambah master feature', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->from(route('pembimbing.features.index'))
        ->post(route('pembimbing.features.store'), ['nama' => 'Feature Super Admin'])
        ->assertRedirect(route('pembimbing.features.index'));

    expect(Feature::where('nama', 'Feature Super Admin')->exists())->toBeTrue();
});

test('super admin dapat menambah, mengubah, dan menghapus catatan PM pada laporan', function () {
    $admin = User::factory()->admin()->create();
    $pm = User::factory()->pembimbing()->create();
    $siswa = User::factory()->create();

    $laporan = Laporan::create([
        'user_id' => $siswa->id,
        'tanggal' => now()->toDateString(),
        'judul' => 'Belajar testing modul',
        'kegiatan' => 'Menguji modul Document BC.',
    ]);

    $catatanPm = CatatanPembimbing::create([
        'laporan_id' => $laporan->id,
        'pembimbing_id' => $pm->id,
        'catatan' => 'Catatan awal PM',
    ]);

    // Super admin melihat detail laporan beserta catatan PM.
    $this->actingAs($admin)
        ->get(route('pembimbing.laporan.show', $laporan))
        ->assertOk()
        ->assertSee('Catatan awal PM');

    // Tambah catatan baru sebagai admin.
    $this->actingAs($admin)
        ->put(route('pembimbing.laporan.catatan.update', $laporan), ['catatan' => 'Catatan dari super admin'])
        ->assertRedirect();

    expect(CatatanPembimbing::where('laporan_id', $laporan->id)
        ->where('pembimbing_id', $admin->id)
        ->value('catatan'))->toBe('Catatan dari super admin');

    // Ubah catatan milik PM tanpa mengubah penulisnya.
    $this->actingAs($admin)
        ->put(route('pembimbing.laporan.catatan.update', $laporan), [
            'catatan_id' => $catatanPm->id,
            'catatan' => 'Catatan PM diedit admin',
        ])
        ->assertRedirect();

    expect($catatanPm->fresh()->catatan)->toBe('Catatan PM diedit admin')
        ->and($catatanPm->fresh()->pembimbing_id)->toBe($pm->id);

    // Hapus catatan milik PM.
    $this->actingAs($admin)
        ->delete(route('pembimbing.laporan.catatan.delete', $laporan), ['catatan_id' => $catatanPm->id])
        ->assertRedirect();

    expect(CatatanPembimbing::whereKey($catatanPm->id)->exists())->toBeFalse();
});

test('role selain admin tetap dibatasi oleh middleware role', function () {
    $pm = User::factory()->pembimbing()->create();

    $this->actingAs($pm)
        ->get(route('admin.dashboard'))
        ->assertForbidden();
});
