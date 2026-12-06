<?php

use App\Models\User;

test('sidebar tester hanya menampilkan menu milik tester', function () {
    $siswa = User::factory()->create();

    $html = $this->actingAs($siswa)
        ->get(route('siswa.laporan'))
        ->assertOk()
        ->assertSee('Dashboard')
        ->assertSee('Laporan Harian')
        ->assertSee('Bug / Request')
        ->assertDontSee('Temuan Tester')
        ->assertDontSee('Weekly Meeting')
        ->assertDontSee('Master Feature')
        ->assertDontSee('Kelola User')
        ->assertDontSee('data-locked-menu', false)
        ->getContent();

    expect(substr_count($html, 'data-locked-menu="'))->toBe(0);
});

test('sidebar PM menampilkan menu PM tanpa Master Feature', function () {
    $pm = User::factory()->pembimbing()->create();

    $html = $this->actingAs($pm)
        ->get(route('pembimbing.orders.index'))
        ->assertOk()
        ->assertSee('Dashboard')
        ->assertSee('Laporan Harian')
        ->assertSee('Temuan Tester')
        ->assertSee('Bug / Request')
        ->assertSee('Weekly Meeting')
        ->assertDontSee('Master Feature')
        ->assertDontSee('Kelola User')
        ->assertDontSee('data-locked-menu', false)
        ->getContent();

    expect(substr_count($html, 'data-locked-menu="'))->toBe(0);
});

test('sidebar programmer hanya membuka menu yang menjadi haknya', function () {
    $programmer = User::factory()->programmer()->create();

    $html = $this->actingAs($programmer)
        ->get(route('programmer.orders.index'))
        ->assertOk()
        ->assertSee('Dashboard')
        ->assertSee('Laporan Harian')
        ->assertSee('Weekly Meeting')
        ->assertDontSee('Temuan Tester')
        ->assertDontSee('Master Feature')
        ->assertDontSee('Kelola User')
        ->assertDontSee('data-locked-menu', false)
        ->getContent();

    expect(substr_count($html, 'data-locked-menu="'))->toBe(0)
        ->and($html)->toContain(route('programmer.laporan.index'))
        ->and($html)->toContain(route('programmer.weekly.index'));
});

test('admin super melihat semua menu terbuka dan dapat membuka halaman PM', function () {
    $admin = User::factory()->admin()->create();

    $html = $this->actingAs($admin)
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('Super Admin')
        ->assertSee('Master Feature')
        ->getContent();

    expect(substr_count($html, 'data-locked-menu="'))->toBe(0)
        ->and($html)->toContain(route('pembimbing.laporan.index'))
        ->and($html)->toContain(route('pembimbing.temuan.index'))
        ->and($html)->toContain(route('pembimbing.weekly.index'))
        ->and($html)->toContain(route('pembimbing.features.index'));

    $this->actingAs($admin)
        ->get(route('pembimbing.laporan.index'))
        ->assertOk();

    $this->actingAs($admin)
        ->get(route('pembimbing.weekly.index'))
        ->assertOk();

    $this->actingAs($admin)
        ->get(route('pembimbing.temuan.index'))
        ->assertOk();

    $this->actingAs($admin)
        ->get(route('pembimbing.orders.index'))
        ->assertOk();

    $this->actingAs($admin)
        ->get(route('pembimbing.features.index'))
        ->assertOk()
        ->assertSee('Master Feature');
});
