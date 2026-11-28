<?php

use App\Models\Laporan;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutVite();
});

function buatLaporanDashboard(User $tester, string $judul): Laporan
{
    return Laporan::create([
        'user_id' => $tester->id,
        'tanggal' => now()->toDateString(),
        'judul' => $judul,
        'kegiatan' => 'Kegiatan untuk '.$judul.'.',
    ]);
}

test('laporan terbaru pada dashboard PM bisa diklik ke detail laporan', function () {
    $pm = User::factory()->pembimbing()->create();
    $tester = User::factory()->create();
    $laporan = buatLaporanDashboard($tester, 'Laporan Dashboard PM');

    $this->actingAs($pm)
        ->get(route('pembimbing.dashboard'))
        ->assertOk()
        ->assertSee('Laporan Dashboard PM')
        ->assertSee(route('pembimbing.laporan.show', $laporan), false);
});

test('laporan terbaru pada dashboard tester bisa diklik ke detail laporan', function () {
    $tester = User::factory()->create();
    $laporan = buatLaporanDashboard($tester, 'Laporan Dashboard Tester');

    $this->actingAs($tester)
        ->get(route('siswa.dashboard'))
        ->assertOk()
        ->assertSee('Laporan Dashboard Tester')
        ->assertSee(route('siswa.laporan.show', $laporan), false);
});

test('deadline terdekat pada dashboard programmer bisa diklik ke detail order', function () {
    $programmer = User::factory()->programmer()->create();

    $order = Order::factory()->create([
        'assigned_programmer_id' => $programmer->id,
        'status' => Order::STATUS_ONGOING,
        'deadline' => now()->addDays(3)->toDateString(),
    ]);

    $this->actingAs($programmer)
        ->get(route('programmer.dashboard'))
        ->assertOk()
        ->assertSee($order->no_order)
        ->assertSee(route('programmer.orders.show', $order), false);
});
