<?php

use App\Models\User;

test('sidebar tester menampilkan semua menu dengan menu terlarang terkunci', function () {
    $siswa = User::factory()->create();

    $html = $this->actingAs($siswa)
        ->get(route('siswa.laporan'))
        ->assertOk()
        ->assertSee('Dashboard')
        ->assertSee('Laporan Harian')
        ->assertSee('Temuan Tester')
        ->assertSee('Bug / Request')
        ->assertSee('Weekly Meeting')
        ->assertSee('Kelola User')
        ->assertSee('data-locked-menu="Temuan Tester"', false)
        ->assertSee('data-locked-menu="Weekly Meeting"', false)
        ->assertSee('data-locked-menu="Kelola User"', false)
        ->getContent();

    expect(substr_count($html, 'data-locked-menu="'))->toBe(3);
});

test('sidebar programmer hanya membuka menu yang menjadi haknya', function () {
    $programmer = User::factory()->programmer()->create();

    $html = $this->actingAs($programmer)
        ->get(route('programmer.orders.index'))
        ->assertOk()
        ->assertSee('Temuan Tester')
        ->assertSee('Kelola User')
        ->getContent();

    expect(substr_count($html, 'data-locked-menu="'))->toBe(2)
        ->and($html)->toContain(route('programmer.laporan.index'))
        ->and($html)->toContain(route('programmer.weekly.index'));
});

test('admin super melihat semua menu terbuka dan dapat membuka halaman PM', function () {
    $admin = User::factory()->admin()->create();

    $html = $this->actingAs($admin)
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('Super Admin')
        ->getContent();

    expect(substr_count($html, 'data-locked-menu="'))->toBe(0)
        ->and($html)->toContain(route('pembimbing.laporan.index'))
        ->and($html)->toContain(route('pembimbing.temuan.index'))
        ->and($html)->toContain(route('pembimbing.weekly.index'));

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
});
