<?php

use App\Models\Feature;
use App\Models\Order;
use App\Models\User;
use Database\Seeders\FeatureSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutVite();
});

test('PM dapat melihat daftar feature dan dropdown feature pada buat order', function () {
    $pm = User::factory()->pembimbing()->create();

    Feature::create(['nama' => 'Button Submit']);

    $this->actingAs($pm)
        ->get(route('pembimbing.features.index'))
        ->assertOk()
        ->assertSee('Master Feature')
        ->assertSee('Button Submit')
        ->assertSee('Show')
        ->assertDontSee('/pembimbing/features/print', false)
        ->assertSee('Tambah Data');

    $this->actingAs($pm)
        ->get(route('pembimbing.orders.create'))
        ->assertOk()
        ->assertSee('id="feature"', false)
        ->assertSee('Button Submit')
        ->assertDontSee('Pilih Feature')
        ->assertDontSee('Lainnya (Other)')
        ->assertDontSee('Lihat Daftar')
        ->assertDontSee('Tambah Baru')
        ->assertDontSee('/pembimbing/features/print', false);
});

test('dropdown feature langsung berisi feature bawaan tanpa menjalankan seeder', function () {
    $pm = User::factory()->pembimbing()->create();

    $this->actingAs($pm)
        ->get(route('pembimbing.orders.create'))
        ->assertOk()
        ->assertSee('<select id="feature" name="feature" required', false)
        ->assertViewHas('features', fn ($features) => $features->all() === [
            'View List',
            'New Data',
            'Edit Data',
            'Print Data',
            'Page Feature',
            'ALL',
            'Other',
        ])
        ->assertSeeInOrder([
            'View List',
            'New Data',
            'Edit Data',
            'Print Data',
            'Page Feature',
            'ALL',
            'Other',
        ]);
});

test('dropdown feature tetap berisi feature bawaan saat tabel features kosong', function () {
    $pm = User::factory()->pembimbing()->create();

    Feature::query()->delete();

    expect(Feature::count())->toBe(0);

    $this->actingAs($pm)
        ->get(route('pembimbing.orders.create'))
        ->assertOk()
        ->assertSee('<select id="feature" name="feature" required', false)
        ->assertViewHas('features', fn ($features) => $features->all() === Feature::DEFAULT_NAMES)
        ->assertSeeInOrder(Feature::DEFAULT_NAMES);

    $this->actingAs($pm)
        ->get(route('pembimbing.orders.edit', Order::factory()->create(['feature' => 'View List'])))
        ->assertOk()
        ->assertViewHas('features', fn ($features) => $features->all() === Feature::DEFAULT_NAMES);
});

test('dropdown feature berisi daftar feature baru', function () {
    $pm = User::factory()->pembimbing()->create();

    $this->seed(FeatureSeeder::class);

    $this->actingAs($pm)
        ->get(route('pembimbing.orders.create'))
        ->assertOk()
        ->assertViewHas('features', fn ($features) => $features->all() === [
            'View List',
            'New Data',
            'Edit Data',
            'Print Data',
            'Page Feature',
            'ALL',
            'Other',
        ])
        ->assertSeeInOrder([
            'View List',
            'New Data',
            'Edit Data',
            'Print Data',
            'Page Feature',
            'ALL',
            'Other',
        ])
        ->assertDontSee('Pilih Feature')
        ->assertDontSee('Lainnya (Other)');
});

test('feature baru ditambahkan pada urutan paling akhir', function () {
    $pm = User::factory()->pembimbing()->create();

    $this->seed(FeatureSeeder::class);

    $this->actingAs($pm)
        ->post(route('pembimbing.features.store'), ['nama' => 'Feature Tambahan'])
        ->assertRedirect();

    $this->actingAs($pm)
        ->get(route('pembimbing.orders.create'))
        ->assertViewHas('features', fn ($features) => $features->last() === 'Feature Tambahan');
});

test('PM dapat menambah dan mengubah data feature', function () {
    $pm = User::factory()->pembimbing()->create();

    $this->actingAs($pm)
        ->post(route('pembimbing.features.store'), ['nama' => 'Filter Tanggal'])
        ->assertRedirect()
        ->assertSessionHas('success');

    $feature = Feature::where('nama', 'Filter Tanggal')->firstOrFail();

    $this->actingAs($pm)
        ->put(route('pembimbing.features.update', $feature), ['nama' => 'Filter Periode'])
        ->assertRedirect()
        ->assertSessionHas('success');

    expect($feature->fresh()->nama)->toBe('Filter Periode');
});

test('mengubah nama feature ikut memperbarui nama feature pada order', function () {
    $pm = User::factory()->pembimbing()->create();
    $feature = Feature::create(['nama' => 'Export PDF']);

    $order = Order::factory()->create(['feature' => 'Export PDF']);

    $this->actingAs($pm)
        ->put(route('pembimbing.features.update', $feature), ['nama' => 'Export Dokumen'])
        ->assertRedirect();

    expect($order->fresh()->feature)->toBe('Export Dokumen');
});

test('dropdown feature pada edit order tetap memuat feature lama yang belum ada di master', function () {
    $pm = User::factory()->pembimbing()->create();
    $order = Order::factory()->create(['feature' => 'Fitur Lama']);

    $this->actingAs($pm)
        ->get(route('pembimbing.orders.edit', $order))
        ->assertOk()
        ->assertSee('Fitur Lama')
        ->assertDontSee('Pilih Feature')
        ->assertDontSee('Lainnya (Other)')
        ->assertDontSee('Lihat Daftar')
        ->assertDontSee('Tambah Baru')
        ->assertDontSee('/pembimbing/features/print', false);
});

test('halaman print data feature sudah tidak tersedia', function () {
    expect(Route::has('pembimbing.features.print'))->toBeFalse();
});

test('paginasi feature memakai pilihan show 5 sampai 50', function () {
    $pm = User::factory()->pembimbing()->create();

    Feature::factory()->count(12)->create();

    foreach ([5, 10, 25, 50] as $jumlah) {
        $this->actingAs($pm)
            ->get(route('pembimbing.features.index', ['show' => (string) $jumlah]))
            ->assertOk()
            ->assertViewHas('features', fn ($features) => $features->perPage() === $jumlah);
    }

    // Pilihan lama (all/other) tidak lagi dikenali dan jatuh ke default 10.
    $this->actingAs($pm)
        ->get(route('pembimbing.features.index', ['show' => 'other', 'jumlah' => 5]))
        ->assertOk()
        ->assertViewHas('features', fn ($features) => $features->perPage() === 10);
});

test('PM dapat menghapus data feature', function () {
    $pm = User::factory()->pembimbing()->create();
    $feature = Feature::create(['nama' => 'Feature Sementara']);

    $this->actingAs($pm)
        ->delete(route('pembimbing.features.destroy', $feature))
        ->assertRedirect()
        ->assertSessionHas('success');

    expect(Feature::whereKey($feature->id)->exists())->toBeFalse();
});
