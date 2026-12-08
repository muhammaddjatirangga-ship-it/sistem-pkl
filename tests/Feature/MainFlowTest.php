<?php

use App\Models\Order;
use App\Models\OrderAssignment;
use App\Models\Testing;
use App\Models\TestingCompany;
use App\Models\User;
use App\Models\WeeklyMeeting;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutVite();
});

test('alur tester melapor sampai programmer update progres tersambung tanpa putus', function () {
    $pm = User::factory()->pembimbing()->create();
    $tester = User::factory()->create();
    $programmer = User::factory()->programmer()->create();
    $company = TestingCompany::factory()->create(['singkatan' => 'MIU']);

    // 1. Tester membuat laporan bug di menu Bug / Request.
    $this->actingAs($tester)
        ->post(route('siswa.testing.store'), [
            'testing_company_id' => $company->id,
            'modul' => 'Document BC',
            'feature' => 'Button Submit',
            'laporan_testing' => 'Tombol submit tidak merespons.',
            'level' => 'Level 2',
            'priority' => 'High',
        ])
        ->assertRedirect();

    $testing = Testing::firstOrFail();

    expect($testing->approval_status)->toBe(Testing::APPROVAL_PENDING)
        ->and(Order::count())->toBe(0);

    // 2. PM meninjau temuan lewat form Lihat Order sebelum approve / tolak.
    $this->actingAs($pm)
        ->get(route('pembimbing.temuan.index'))
        ->assertOk()
        ->assertSee(route('pembimbing.orders.create', ['testing' => $testing->id]), false);

    $this->actingAs($pm)
        ->get(route('pembimbing.orders.create', ['testing' => $testing->id]))
        ->assertOk()
        ->assertSee('Tombol submit tidak merespons.')
        ->assertSee(route('pembimbing.temuan.reject', $testing), false);

    expect($testing->fresh()->approval_status)->toBe(Testing::APPROVAL_PENDING);

    // Agenda weekly sudah ada sebelum order dibuat (kondisi nyata di tengah minggu).
    $this->actingAs($pm)
        ->post(route('pembimbing.weekly.store'), [
            'agenda_date' => '2026-10-19',
            'programmer_id' => $programmer->id,
        ])
        ->assertRedirect();

    $agenda = WeeklyMeeting::firstOrFail();

    // 3. PM approve dengan assign programmer dan menyimpan order.
    $this->actingAs($pm)
        ->post(route('pembimbing.orders.store'), [
            'testing_id' => $testing->id,
            'testing_company_id' => $company->id,
            'assigned_programmer_id' => $programmer->id,
            'modul' => 'Document BC',
            'feature' => 'Button Submit',
            'laporan_testing' => 'Tombol submit tidak merespons.',
            'level' => 'Level 2',
            'priority' => 'High',
            'deadline' => '2026-10-30',
        ])
        ->assertRedirect();

    $order = Order::firstOrFail();

    expect($order->status)->toBe(Order::STATUS_ONGOING)
        ->and($order->testing_id)->toBe($testing->id)
        ->and($testing->fresh()->approval_status)->toBe(Testing::APPROVAL_APPROVED)
        ->and($order->assigned_programmer_id)->toBe($programmer->id)
        ->and($order->weekly_meeting_status)->toBe(Order::WEEKLY_NOT_DISCUSSED)
        ->and(OrderAssignment::where('order_id', $order->id)
            ->where('programmer_id', $programmer->id)
            ->exists())->toBeTrue();

    // 4. Order langsung masuk agenda Weekly Meeting tanpa harus dibuka PM dulu.
    expect($agenda->orders()->where('orders.id', $order->id)->exists())->toBeTrue();

    // 5. Order tampil di menu Bug / Request PM.
    $this->actingAs($pm)
        ->get(route('pembimbing.orders.index', ['jenis' => 'bug']))
        ->assertOk()
        ->assertSee($order->no_order)
        ->assertSee('Ongoing');

    // 6. Programmer yang di-assign melihat order dan agenda weekly-nya.
    $this->actingAs($programmer)
        ->get(route('programmer.orders.index'))
        ->assertOk()
        ->assertSee($order->no_order);

    $this->actingAs($programmer)
        ->get(route('programmer.weekly.index'))
        ->assertOk()
        ->assertSee($order->no_order);

    // 7. Programmer memperbarui progres lewat aksi Done Commit & Push.
    $this->actingAs($programmer)
        ->post(route('programmer.orders.status', $order), [
            'status' => Order::STATUS_COMMIT,
            'catatan' => 'Sudah commit dan push.',
        ])
        ->assertRedirect(route('programmer.orders.show', $order));

    $order->refresh();

    expect($order->status)->toBe(Order::STATUS_COMMIT)
        ->and($order->progressLogs()->count())->toBe(1)
        ->and($agenda->orders()->first()->pivot->status)->toBe(Order::WEEKLY_ON_QC);

    // 8. PM melihat hasil update programmer di menu Bug / Request.
    $this->actingAs($pm)
        ->get(route('pembimbing.orders.index', ['jenis' => 'bug']))
        ->assertOk()
        ->assertSee($order->no_order)
        ->assertSee('Done Commit &amp; Push', false);
});

test('PM dapat langsung membuat order dan programmer melihatnya di weekly meeting', function () {
    $pm = User::factory()->pembimbing()->create();
    $programmer = User::factory()->programmer()->create();
    $company = TestingCompany::factory()->create(['singkatan' => 'MIU']);

    $this->actingAs($pm)
        ->post(route('pembimbing.weekly.store'), [
            'agenda_date' => '2026-10-19',
            'programmer_id' => $programmer->id,
        ])
        ->assertRedirect();

    $agenda = WeeklyMeeting::firstOrFail();

    // PM membuat order langsung tanpa lewat temuan tester.
    $this->actingAs($pm)
        ->post(route('pembimbing.orders.store'), [
            'testing_company_id' => $company->id,
            'assigned_programmer_id' => $programmer->id,
            'modul' => 'Document BC',
            'feature' => 'Button Submit',
            'laporan_testing' => 'Permintaan perbaikan langsung dari PM.',
            'level' => 'Level 3',
            'priority' => 'Medium',
            'deadline' => '2026-10-30',
        ])
        ->assertRedirect();

    $order = Order::firstOrFail();

    expect($order->testing_id)->toBeNull()
        ->and($order->status)->toBe(Order::STATUS_ONGOING)
        ->and(Testing::count())->toBe(0)
        ->and($agenda->orders()->where('orders.id', $order->id)->exists())->toBeTrue();

    $this->actingAs($pm)
        ->get(route('pembimbing.orders.index', ['jenis' => 'bug']))
        ->assertOk()
        ->assertSee($order->no_order);

    $this->actingAs($programmer)
        ->get(route('programmer.weekly.index'))
        ->assertOk()
        ->assertSee($order->no_order);
});
