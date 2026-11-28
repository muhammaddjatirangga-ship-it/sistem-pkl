<?php

use App\Models\Order;
use App\Models\OrderProgressLog;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutVite();
});

test('dashboard PM menampilkan jumlah push hari ini per programmer', function () {
    $pm = User::factory()->pembimbing()->create();
    $raka = User::factory()->programmer()->create(['name' => 'Raka Programmer']);
    $dina = User::factory()->programmer()->create(['name' => 'Dina Programmer']);
    $tio = User::factory()->programmer()->create(['name' => 'Tio Programmer']);

    $orderRaka = Order::factory()->create([
        'created_by' => $pm->id,
        'assigned_programmer_id' => $raka->id,
    ]);

    $orderRakaKedua = Order::factory()->create([
        'created_by' => $pm->id,
        'assigned_programmer_id' => $raka->id,
    ]);

    $orderDina = Order::factory()->create([
        'created_by' => $pm->id,
        'assigned_programmer_id' => $dina->id,
    ]);

    $catatLog = function (User $programmer, Order $order, string $status, Carbon $waktu) {
        $log = OrderProgressLog::create([
            'order_id' => $order->id,
            'user_id' => $programmer->id,
            'status' => $status,
        ]);

        $log->created_at = $waktu;
        $log->save();

        return $log;
    };

    // Raka push tiga kali hari ini, tetapi satu order dihitung satu push.
    $catatLog($raka, $orderRaka, Order::STATUS_COMMIT, now());
    $catatLog($raka, $orderRaka, Order::STATUS_COMMIT, now()->subMinutes(30));
    $catatLog($raka, $orderRakaKedua, Order::STATUS_COMMIT, now());
    $catatLog($dina, $orderDina, Order::STATUS_COMMIT, now());

    // Tidak dihitung: push kemarin dan log status ongoing.
    $catatLog($raka, $orderRaka, Order::STATUS_COMMIT, now()->subDay());
    $catatLog($raka, $orderRaka, Order::STATUS_ONGOING, now());

    $this->actingAs($pm)
        ->get(route('pembimbing.dashboard'))
        ->assertOk()
        ->assertSee('Aktivitas Push Programmer')
        ->assertSee('3 push')
        ->assertSeeInOrder([
            'Raka Programmer',
            '2 push',
            'Dina Programmer',
            '1 push',
            'Tio Programmer',
            '0 push',
        ])
        ->assertSee('Rincian Push - Raka Programmer')
        ->assertSee('2 order di-push')
        ->assertSee('Cari no order, modul, atau feature')
        ->assertSee('Order tidak ditemukan.')
        ->assertSee($orderRaka->no_order)
        ->assertSee($orderRakaKedua->no_order)
        ->assertSee(route('pembimbing.orders.show', $orderRaka->id));
});

test('karyawan tanpa push tidak punya rincian push', function () {
    $pm = User::factory()->pembimbing()->create();
    $programmer = User::factory()->programmer()->create(['name' => 'Raka Programmer']);

    Order::factory()->create([
        'created_by' => $pm->id,
        'assigned_programmer_id' => $programmer->id,
    ]);

    $this->actingAs($pm)
        ->get(route('pembimbing.dashboard'))
        ->assertOk()
        ->assertSeeInOrder(['Raka Programmer', '0 push'])
        ->assertDontSee('Rincian Push -');
});

test('dashboard PM bisa menampilkan push pada tanggal tertentu', function () {
    $pm = User::factory()->pembimbing()->create();
    $raka = User::factory()->programmer()->create(['name' => 'Raka Programmer']);
    $tio = User::factory()->programmer()->create(['name' => 'Tio Programmer']);

    $order = Order::factory()->create([
        'created_by' => $pm->id,
        'assigned_programmer_id' => $raka->id,
    ]);

    $catatLog = function (Order $order, Carbon $waktu) {
        $log = OrderProgressLog::create([
            'order_id' => $order->id,
            'user_id' => $order->assigned_programmer_id,
            'status' => Order::STATUS_COMMIT,
        ]);

        $log->created_at = $waktu;
        $log->save();
    };

    $catatLog($order, now());
    $catatLog($order, now()->subMinutes(15));
    $catatLog($order, now()->subDays(3));

    // Default hari ini: dua log pada order yang sama tetap 1 push.
    $this->actingAs($pm)
        ->get(route('pembimbing.dashboard'))
        ->assertOk()
        ->assertSeeInOrder(['Raka Programmer', '1 push'])
        ->assertSee('1 order di-push')
        ->assertSee(route('pembimbing.orders.show', $order->id));

    // Pilih tanggal 3 hari lalu: cuma menampilkan 1 push hari itu.
    $this->actingAs($pm)
        ->get(route('pembimbing.dashboard', ['tanggal' => now()->subDays(3)->toDateString()]))
        ->assertOk()
        ->assertSee('Raka Programmer')
        ->assertSeeInOrder(['Raka Programmer', '1 push'])
        ->assertSee('Sudah push pada tanggal ini');
});

test('aktivitas push bukan programmer tidak ikut dihitung', function () {
    $pm = User::factory()->pembimbing()->create();
    $programmer = User::factory()->programmer()->create(['name' => 'Raka Programmer']);

    $order = Order::factory()->create([
        'created_by' => $pm->id,
        'assigned_programmer_id' => $programmer->id,
    ]);

    OrderProgressLog::create([
        'order_id' => $order->id,
        'user_id' => $pm->id,
        'status' => Order::STATUS_COMMIT,
    ]);

    $this->actingAs($pm)
        ->get(route('pembimbing.dashboard'))
        ->assertOk()
        ->assertSeeInOrder(['Raka Programmer', '0 push']);
});
