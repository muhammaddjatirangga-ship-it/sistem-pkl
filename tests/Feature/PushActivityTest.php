<?php

use App\Models\Order;
use App\Models\OrderProgressLog;
use App\Models\TestingCompany;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutVite();
});

/**
 * Catat log push dengan waktu tertentu.
 */
function catatPush(User $programmer, Order $order, string $status, Carbon $waktu): OrderProgressLog
{
    $log = OrderProgressLog::create([
        'order_id' => $order->id,
        'user_id' => $programmer->id,
        'status' => $status,
    ]);

    $log->created_at = $waktu;
    $log->save();

    return $log;
}

test('modul aktivitas push menampilkan jumlah push per programmer', function () {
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

    // Raka push tiga kali hari ini, tetapi satu order dihitung satu push.
    catatPush($raka, $orderRaka, Order::STATUS_COMMIT, now());
    catatPush($raka, $orderRaka, Order::STATUS_COMMIT, now()->subMinutes(30));
    catatPush($raka, $orderRakaKedua, Order::STATUS_COMMIT, now());
    catatPush($dina, $orderDina, Order::STATUS_COMMIT, now());

    // Tidak dihitung: push di luar rentang default dan log status ongoing.
    catatPush($raka, $orderRaka, Order::STATUS_COMMIT, now()->subDays(10));
    catatPush($raka, $orderRaka, Order::STATUS_ONGOING, now());

    $this->actingAs($pm)
        ->get(route('pembimbing.push.index'))
        ->assertOk()
        ->assertSee('Log Push')
        ->assertSee('3 push')
        ->assertSee('Raka Programmer')
        ->assertSeeInOrder([
            '2 push',
            'Dina Programmer',
            '1 push',
            'Tio Programmer',
            'Belum push',
        ])
        ->assertSee('Rincian Push - Raka Programmer')
        ->assertSee('2 order di-push')
        ->assertSee('Cari no order, modul, atau feature')
        ->assertSee('Order tidak ditemukan.')
        ->assertSee($orderRaka->no_order)
        ->assertSee($orderRakaKedua->no_order)
        ->assertSee(route('pembimbing.orders.show', $orderRaka->id));
});

test('programmer tanpa push tidak punya rincian push', function () {
    $pm = User::factory()->pembimbing()->create();
    $programmer = User::factory()->programmer()->create(['name' => 'Raka Programmer']);

    Order::factory()->create([
        'created_by' => $pm->id,
        'assigned_programmer_id' => $programmer->id,
    ]);

    $this->actingAs($pm)
        ->get(route('pembimbing.push.index'))
        ->assertOk()
        ->assertSeeInOrder(['Raka Programmer', 'Belum push'])
        ->assertDontSee('Rincian Push -');
});

test('modul aktivitas push menampilkan aktivitas per hari', function () {
    $pm = User::factory()->pembimbing()->create();
    $raka = User::factory()->programmer()->create(['name' => 'Raka Programmer']);

    $order = Order::factory()->create([
        'created_by' => $pm->id,
        'assigned_programmer_id' => $raka->id,
    ]);

    catatPush($raka, $order, Order::STATUS_COMMIT, now());
    catatPush($raka, $order, Order::STATUS_COMMIT, now()->subDays(10));

    // Default hari ini: push 10 hari lalu tidak ikut dihitung.
    $this->actingAs($pm)
        ->get(route('pembimbing.push.index'))
        ->assertOk()
        ->assertSeeInOrder(['Raka Programmer', '1 push'])
        ->assertSee('1 order di-push');

    // Pilih tanggal 10 hari lalu lewat filter tanggal Log Push.
    $this->actingAs($pm)
        ->get(route('pembimbing.push.index', ['ltanggal' => now()->subDays(10)->toDateString()]))
        ->assertOk()
        ->assertSee(now()->subDays(10)->translatedFormat('d M Y'))
        ->assertSee('1 order di-push');
});

test('filter tanggal ringkasan dan log push berjalan terpisah', function () {
    $pm = User::factory()->pembimbing()->create();
    $raka = User::factory()->programmer()->create(['name' => 'Raka Programmer']);
    $dina = User::factory()->programmer()->create(['name' => 'Dina Programmer']);

    $orderRaka = Order::factory()->create([
        'created_by' => $pm->id,
        'assigned_programmer_id' => $raka->id,
    ]);

    $orderDina = Order::factory()->create([
        'created_by' => $pm->id,
        'assigned_programmer_id' => $dina->id,
    ]);

    catatPush($raka, $orderRaka, Order::STATUS_COMMIT, now()->subDays(2));
    catatPush($dina, $orderDina, Order::STATUS_COMMIT, now());

    $labelHariIni = today()->translatedFormat('d M Y');
    $labelDuaHari = now()->subDays(2)->translatedFormat('d M Y');

    // Tanggal ringkasan: ringkasan pindah ke 2 hari lalu, log tetap hari ini.
    $this->actingAs($pm)
        ->get(route('pembimbing.push.index', ['tanggal' => now()->subDays(2)->toDateString()]))
        ->assertOk()
        ->assertSee('Hanya push pada '.$labelDuaHari)
        ->assertDontSee('Hanya push pada '.$labelHariIni)
        ->assertSeeInOrder(['Raka Programmer', '1 push', 'Dina Programmer', 'Belum push']);

    // Tanggal log: log pindah ke 2 hari lalu, ringkasan tetap hari ini.
    $this->actingAs($pm)
        ->get(route('pembimbing.push.index', ['ltanggal' => now()->subDays(2)->toDateString()]))
        ->assertOk()
        ->assertSee('Hanya push pada '.$labelHariIni)
        ->assertDontSee('Hanya push pada '.$labelDuaHari)
        ->assertSeeInOrder(['Dina Programmer', '1 push', 'Raka Programmer', 'Belum push']);
});

test('kartu statistik mengikuti tanggal tab masing-masing', function () {
    $pm = User::factory()->pembimbing()->create();
    $raka = User::factory()->programmer()->create(['name' => 'Raka Programmer']);
    $dina = User::factory()->programmer()->create(['name' => 'Dina Programmer']);

    $orderRaka = Order::factory()->count(2)->create([
        'created_by' => $pm->id,
        'assigned_programmer_id' => $raka->id,
    ]);

    $orderDina = Order::factory()->create([
        'created_by' => $pm->id,
        'assigned_programmer_id' => $dina->id,
    ]);

    $orderRaka->each(fn (Order $order) => catatPush($raka, $order, Order::STATUS_COMMIT, now()->subDays(2)));
    catatPush($dina, $orderDina, Order::STATUS_COMMIT, now()->subDays(3));

    $labelDuaHari = now()->subDays(2)->translatedFormat('d M Y');
    $labelTigaHari = now()->subDays(3)->translatedFormat('d M Y');

    $response = $this->actingAs($pm)
        ->get(route('pembimbing.push.index', [
            'tanggal' => now()->subDays(2)->toDateString(),
            'ltanggal' => now()->subDays(3)->toDateString(),
        ]))
        ->assertOk();

    // Angka kartu diambil dari data tab masing-masing.
    expect($response->viewData('totalPushRingkasan'))->toBe(2)
        ->and($response->viewData('programmerAktifRingkasan'))->toBe(1)
        ->and($response->viewData('totalPush'))->toBe(1)
        ->and($response->viewData('programmerAktif'))->toBe(1);

    $html = $response->getContent();
    $panelRingkasan = strstr($html, 'data-push-panel="ringkasan"');
    $htmlLog = strstr($html, 'data-push-panel="log"');
    $panelRingkasan = substr($panelRingkasan, 0, strpos($panelRingkasan, 'data-push-panel="log"'));

    expect($panelRingkasan)->toContain($labelDuaHari)
        ->not->toContain($labelTigaHari)
        ->and($htmlLog)->toContain($labelTigaHari);
});

test('reset filter log hanya membersihkan filter log', function () {
    $pm = User::factory()->pembimbing()->create();
    $tanggalRingkasan = now()->subDay()->toDateString();

    $response = $this->actingAs($pm)
        ->get(route('pembimbing.push.index', [
            'tab' => 'log',
            'cari' => 'ORD',
            'tanggal' => $tanggalRingkasan,
            'ltanggal' => now()->subDays(2)->toDateString(),
        ]))
        ->assertOk();

    $html = $response->getContent();

    expect($html)->toContain('data-push-panel="log" role="tabpanel"');
    expect($html)->toContain('data-push-panel="ringkasan" role="tabpanel" class="hidden"');
    expect($html)->toContain('?tab=log&amp;tanggal='.$tanggalRingkasan.'" class="sp-resetbtn"');
});

test('ringkasan per programmer bisa difilter programmer dan dipaginasi', function () {
    $pm = User::factory()->pembimbing()->create();
    $programmers = User::factory()->programmer()->count(12)->create();

    $this->actingAs($pm)
        ->get(route('pembimbing.push.index'))
        ->assertOk()
        ->assertSee('Menampilkan')
        ->assertSeeInOrder(['1', '10', '12', 'programmer'])
        ->assertSee('?rpage=2', false);

    $this->actingAs($pm)
        ->get(route('pembimbing.push.index', ['rprogrammer' => $programmers->first()->id]))
        ->assertOk()
        ->assertSee('value="'.$programmers->first()->id.'" selected', false)
        ->assertSee('1 programmer')
        ->assertSee('Reset');
});

test('modul aktivitas push memfilter programmer dan kata kunci order', function () {
    $pm = User::factory()->pembimbing()->create();
    $raka = User::factory()->programmer()->create(['name' => 'Raka Programmer']);
    $dina = User::factory()->programmer()->create(['name' => 'Dina Programmer']);

    $orderRaka = Order::factory()->create([
        'created_by' => $pm->id,
        'assigned_programmer_id' => $raka->id,
        'no_order' => 'ORD-PUSH-RAKA',
    ]);

    $orderDina = Order::factory()->create([
        'created_by' => $pm->id,
        'assigned_programmer_id' => $dina->id,
        'no_order' => 'ORD-PUSH-DINA',
    ]);

    catatPush($raka, $orderRaka, Order::STATUS_COMMIT, now());
    catatPush($dina, $orderDina, Order::STATUS_COMMIT, now());

    $this->actingAs($pm)
        ->get(route('pembimbing.push.index', ['programmer' => $raka->id]))
        ->assertOk()
        ->assertSee('ORD-PUSH-RAKA')
        ->assertDontSee('ORD-PUSH-DINA')
        // Dropdown programmer tetap berisi semua programmer walau filter aktif.
        ->assertSee('Dina Programmer');

    $this->actingAs($pm)
        ->get(route('pembimbing.push.index', ['cari' => 'ORD-PUSH-DINA']))
        ->assertOk()
        ->assertSee('ORD-PUSH-DINA')
        ->assertDontSee('ORD-PUSH-RAKA');
});

test('aktivitas push bukan programmer tidak ikut dihitung', function () {
    $pm = User::factory()->pembimbing()->create();
    $programmer = User::factory()->programmer()->create(['name' => 'Raka Programmer']);

    $order = Order::factory()->create([
        'created_by' => $pm->id,
        'assigned_programmer_id' => $programmer->id,
    ]);

    catatPush($pm, $order, Order::STATUS_COMMIT, now());

    $this->actingAs($pm)
        ->get(route('pembimbing.push.index'))
        ->assertOk()
        ->assertSeeInOrder(['Raka Programmer', 'Belum push']);
});

test('modul aktivitas push memfilter push berdasarkan PT order', function () {
    $pm = User::factory()->pembimbing()->create();
    $raka = User::factory()->programmer()->create(['name' => 'Raka Programmer']);

    $ptSatu = TestingCompany::factory()->create(['nama_pt' => 'PT Satu', 'singkatan' => 'satu']);
    $ptDua = TestingCompany::factory()->create(['nama_pt' => 'PT Dua', 'singkatan' => 'dua']);

    $orderSatu = Order::factory()->create([
        'created_by' => $pm->id,
        'assigned_programmer_id' => $raka->id,
        'testing_company_id' => $ptSatu->id,
    ]);

    $orderDua = Order::factory()->create([
        'created_by' => $pm->id,
        'assigned_programmer_id' => $raka->id,
        'testing_company_id' => $ptDua->id,
    ]);

    catatPush($raka, $orderSatu, Order::STATUS_COMMIT, now());
    catatPush($raka, $orderDua, Order::STATUS_COMMIT, now());

    $this->actingAs($pm)
        ->get(route('pembimbing.push.index', ['pt' => $ptSatu->id]))
        ->assertOk()
        ->assertSeeInOrder(['Raka Programmer', '1 push'])
        ->assertSee($orderSatu->no_order)
        ->assertDontSee($orderDua->no_order);
});

test('rincian push menampilkan status order saat ini', function () {
    $pm = User::factory()->pembimbing()->create();
    $programmer = User::factory()->programmer()->create(['name' => 'Raka Programmer']);

    $order = Order::factory()->create([
        'created_by' => $pm->id,
        'assigned_programmer_id' => $programmer->id,
        'status' => Order::STATUS_QC,
    ]);

    catatPush($programmer, $order, Order::STATUS_COMMIT, now());

    $this->actingAs($pm)
        ->get(route('pembimbing.push.index'))
        ->assertOk()
        ->assertSee('Done QC');
});

test('hanya PM dan super admin yang bisa membuka modul aktivitas push', function () {
    $programmer = User::factory()->programmer()->create();

    $this->actingAs($programmer)
        ->get(route('pembimbing.push.index'))
        ->assertForbidden();
});

test('modul aktivitas push mengikuti jumlah data per halaman', function () {
    $pm = User::factory()->pembimbing()->create();
    $programmer = User::factory()->programmer()->create(['name' => 'Raka Programmer']);

    Order::factory()->count(7)->create([
        'created_by' => $pm->id,
        'assigned_programmer_id' => $programmer->id,
    ])->each(fn (Order $order) => catatPush($programmer, $order, Order::STATUS_COMMIT, now()));

    $response = $this->actingAs($pm)
        ->get(route('pembimbing.push.index', ['show' => 5]))
        ->assertOk();

    expect($response->viewData('logPush')->perPage())->toBe(5)
        ->and($response->viewData('logPush')->count())->toBe(5)
        ->and($response->viewData('logPush')->total())->toBe(7);

    // Nilai show di luar pilihan diabaikan dan kembali ke 15 per halaman.
    $fallback = $this->actingAs($pm)
        ->get(route('pembimbing.push.index', ['show' => 7]))
        ->assertOk();

    expect($fallback->viewData('logPush')->perPage())->toBe(15);
});

test('dashboard PM menampilkan ringkasan push hari ini dan tautan modul', function () {
    $pm = User::factory()->pembimbing()->create();
    $raka = User::factory()->programmer()->create(['name' => 'Raka Programmer']);
    $dina = User::factory()->programmer()->create(['name' => 'Dina Programmer']);

    $order = Order::factory()->create([
        'created_by' => $pm->id,
        'assigned_programmer_id' => $raka->id,
    ]);

    catatPush($raka, $order, Order::STATUS_COMMIT, now());
    catatPush($raka, $order, Order::STATUS_COMMIT, now()->subMinutes(20));

    $this->actingAs($pm)
        ->get(route('pembimbing.dashboard'))
        ->assertOk()
        ->assertSee('Aktivitas Push Programmer')
        ->assertSee('Total Push Hari Ini')
        ->assertSee('Programmer Sudah Push')
        ->assertSee(route('pembimbing.push.index'), false)
        ->assertDontSee('Rincian Push - Raka Programmer', false);
});

test('modul aktivitas push menampilkan programmer yang belum push pada tanggal terpilih', function () {
    $pm = User::factory()->pembimbing()->create();
    $raka = User::factory()->programmer()->create(['name' => 'Raka Programmer']);
    $dina = User::factory()->programmer()->create(['name' => 'Dina Programmer']);

    $orderRaka = Order::factory()->create([
        'created_by' => $pm->id,
        'assigned_programmer_id' => $raka->id,
    ]);

    $orderDina = Order::factory()->create([
        'created_by' => $pm->id,
        'assigned_programmer_id' => $dina->id,
    ]);

    // Raka push hari ini, Dina hanya push kemarin.
    catatPush($raka, $orderRaka, Order::STATUS_COMMIT, now());
    catatPush($dina, $orderDina, Order::STATUS_COMMIT, now()->subDay());

    $hariIni = $this->actingAs($pm)
        ->get(route('pembimbing.push.index'))
        ->assertOk();

    expect($hariIni->viewData('belumPush'))->toBe(['Dina Programmer']);

    // Saat tanggal Ringkasan diganti ke kemarin, yang belum push jadi Raka.
    $kemarin = $this->actingAs($pm)
        ->get(route('pembimbing.push.index', ['tanggal' => now()->subDay()->toDateString()]))
        ->assertOk();

    expect($kemarin->viewData('belumPush'))->toBe(['Raka Programmer']);
});

test('daftar belum push mengikuti filter programmer pada tab ringkasan', function () {
    $pm = User::factory()->pembimbing()->create();
    $raka = User::factory()->programmer()->create(['name' => 'Raka Programmer']);
    $dina = User::factory()->programmer()->create(['name' => 'Dina Programmer']);

    $orderRaka = Order::factory()->create([
        'created_by' => $pm->id,
        'assigned_programmer_id' => $raka->id,
    ]);

    Order::factory()->create([
        'created_by' => $pm->id,
        'status' => Order::STATUS_ONGOING,
        'assigned_programmer_id' => $dina->id,
    ]);

    catatPush($raka, $orderRaka, Order::STATUS_COMMIT, now());

    $terfilter = $this->actingAs($pm)
        ->get(route('pembimbing.push.index', ['rprogrammer' => $raka->id]))
        ->assertOk();

    expect($terfilter->viewData('belumPush'))->toBe([]);

    $responsDina = $this->actingAs($pm)
        ->get(route('pembimbing.push.index', ['rprogrammer' => $dina->id]))
        ->assertOk();

    expect($responsDina->viewData('belumPush'))->toBe(['Dina Programmer']);
});

test('programmer tanpa order aktif tidak masuk daftar belum push', function () {
    $pm = User::factory()->pembimbing()->create();
    $sibuk = User::factory()->programmer()->create(['name' => 'Sibuk Programmer']);
    $kosong = User::factory()->programmer()->create(['name' => 'Kosong Programmer']);

    // Order yang sudah selesai tidak perlu di-push lagi.
    Order::factory()->create([
        'created_by' => $pm->id,
        'status' => Order::STATUS_LIVE,
        'assigned_programmer_id' => $kosong->id,
    ]);

    Order::factory()->create([
        'created_by' => $pm->id,
        'status' => Order::STATUS_ONGOING,
        'assigned_programmer_id' => $sibuk->id,
    ]);

    $respons = $this->actingAs($pm)
        ->get(route('pembimbing.push.index'))
        ->assertOk();

    expect($respons->viewData('belumPush'))->toBe(['Sibuk Programmer']);
});

test('satu order yang dibuka ulang lalu di-push lagi tetap dihitung satu push', function () {
    $pm = User::factory()->pembimbing()->create();
    $programmer = User::factory()->programmer()->create(['name' => 'Raka Programmer']);

    $order = Order::factory()->create([
        'created_by' => $pm->id,
        'status' => Order::STATUS_ONGOING,
        'assigned_programmer_id' => $programmer->id,
    ]);

    // Push pertama hari ini.
    $this->actingAs($programmer)
        ->post(route('programmer.orders.status', $order), [
            'status' => Order::STATUS_COMMIT,
            'catatan' => 'Sudah push pertama.',
        ])
        ->assertRedirect(route('programmer.orders.show', $order));

    // Order dibuka kembali ke Ongoing, lalu di-push lagi di hari yang sama.
    $this->actingAs($programmer)
        ->post(route('programmer.orders.status', $order), [
            'status' => Order::STATUS_ONGOING,
            'catatan' => 'Masih ada revisi.',
        ])
        ->assertRedirect(route('programmer.orders.show', $order));

    $this->actingAs($programmer)
        ->post(route('programmer.orders.status', $order), [
            'status' => Order::STATUS_COMMIT,
            'catatan' => 'Sudah push setelah revisi.',
        ])
        ->assertRedirect(route('programmer.orders.show', $order));

    // Dua log status commit tersimpan, tetapi satu order tetap satu push.
    expect(OrderProgressLog::query()
        ->where('order_id', $order->id)
        ->where('status', Order::STATUS_COMMIT)
        ->count())->toBe(2);

    $modul = $this->actingAs($pm)
        ->get(route('pembimbing.push.index'))
        ->assertOk();

    expect($modul->viewData('totalPush'))->toBe(1)
        ->and($modul->viewData('belumPush'))->toBe([]);

    $dashboard = $this->actingAs($pm)
        ->get(route('pembimbing.dashboard'))
        ->assertOk();

    expect($dashboard->viewData('totalPushHariIni'))->toBe(1);
});
