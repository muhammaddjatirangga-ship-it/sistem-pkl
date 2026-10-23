<?php

use App\Models\Order;
use App\Models\SaranPerbaikan;
use App\Models\User;

beforeEach(function () {
    $this->withoutVite();
});

test('programmer dapat memilih jumlah data order yang ditampilkan', function () {
    $programmer = User::factory()->programmer()->create();

    Order::factory()->count(3)->create([
        'assigned_programmer_id' => $programmer->id,
    ]);

    $this->actingAs($programmer)
        ->get(route('programmer.orders.index', ['jenis' => 'bug']))
        ->assertOk()
        ->assertSee('data')
        ->assertSee('value="5" selected', false)
        ->assertViewHas('orders', fn ($orders) => $orders->perPage() === 5)
        ->assertViewHas('perPage', 5);

    $this->actingAs($programmer)
        ->get(route('programmer.orders.index', ['jenis' => 'bug', 'show' => 25]))
        ->assertOk()
        ->assertViewHas('orders', fn ($orders) => $orders->perPage() === 25)
        ->assertViewHas('perPage', 25);

    $this->actingAs($programmer)
        ->get(route('programmer.orders.index', ['jenis' => 'bug', 'show' => 7]))
        ->assertOk()
        ->assertViewHas('orders', fn ($orders) => $orders->perPage() === 5);
});

test('programmer dapat memilih jumlah data saran yang ditampilkan', function () {
    $programmer = User::factory()->programmer()->create();
    $siswa = User::factory()->create();

    SaranPerbaikan::create([
        'user_id' => $siswa->id,
        'pt' => 'PT Contoh',
        'fitur' => 'Fitur',
        'temuan' => 'Temuan.',
        'saran' => 'Saran.',
        'status' => 'menunggu_review',
    ]);

    $this->actingAs($programmer)
        ->get(route('programmer.orders.index', ['jenis' => 'saran', 'show' => 50]))
        ->assertOk()
        ->assertViewHas('saran', fn ($saran) => $saran->perPage() === 50);
});

test('PM dapat memilih jumlah data order yang ditampilkan', function () {
    $pm = User::factory()->pembimbing()->create();

    Order::factory()->count(3)->create();

    $this->actingAs($pm)
        ->get(route('pembimbing.orders.index', ['jenis' => 'bug', 'show' => 15]))
        ->assertOk()
        ->assertViewHas('orders', fn ($orders) => $orders->perPage() === 15)
        ->assertViewHas('perPage', 15);

    $this->actingAs($pm)
        ->get(route('pembimbing.orders.index', ['jenis' => 'bug']))
        ->assertOk()
        ->assertSee('value="5" selected', false)
        ->assertViewHas('orders', fn ($orders) => $orders->perPage() === 5);
});

test('memilih jumlah data tidak mengosongkan tabel walau filter lain kosong', function () {
    $programmer = User::factory()->programmer()->create();

    $order = Order::factory()->create([
        'assigned_programmer_id' => $programmer->id,
        'modul' => 'Modul Tetap Tampil',
    ]);

    $siswa = User::factory()->create();

    SaranPerbaikan::create([
        'user_id' => $siswa->id,
        'pt' => 'PT Tetap Tampil',
        'fitur' => 'Fitur',
        'temuan' => 'Temuan.',
        'saran' => 'Saran.',
        'status' => 'menunggu_review',
    ]);

    // Form filter mengirim cari/company/status kosong, yang oleh middleware
    // ConvertEmptyStringsToNull diubah menjadi null.
    $this->actingAs($programmer)
        ->get(route('programmer.orders.index', [
            'jenis' => 'bug',
            'show' => 5,
            'cari' => '',
            'company' => '',
            'status' => '',
        ]))
        ->assertOk()
        ->assertSee('Modul Tetap Tampil')
        ->assertSee('value="5" selected', false)
        ->assertViewHas('orders', fn ($orders) => $orders->total() === 1 && $orders->perPage() === 5);

    $this->actingAs($programmer)
        ->get(route('programmer.orders.index', [
            'jenis' => 'saran',
            'show' => 5,
            'cari' => '',
            'status' => '',
        ]))
        ->assertOk()
        ->assertSee('PT Tetap Tampil')
        ->assertSee('value="5" selected', false)
        ->assertViewHas('saran', fn ($saran) => $saran->total() === 1 && $saran->perPage() === 5);
});

test('PM dapat memilih jumlah data saran yang ditampilkan', function () {
    $pm = User::factory()->pembimbing()->create();
    $siswa = User::factory()->create();

    SaranPerbaikan::create([
        'user_id' => $siswa->id,
        'pt' => 'PT Contoh',
        'fitur' => 'Fitur',
        'temuan' => 'Temuan.',
        'saran' => 'Saran.',
        'status' => 'menunggu_review',
    ]);

    $this->actingAs($pm)
        ->get(route('pembimbing.orders.index', ['jenis' => 'saran', 'show' => 100]))
        ->assertOk()
        ->assertViewHas('saran', fn ($saran) => $saran->perPage() === 100);
});
