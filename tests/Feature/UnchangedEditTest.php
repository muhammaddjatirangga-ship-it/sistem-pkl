<?php

use App\Models\Feature;
use App\Models\Laporan;
use App\Models\Order;
use App\Models\User;
use App\Models\WeeklyMeeting;

test('edit laporan tanpa perubahan tidak memperbarui data atau menampilkan sukses', function () {
    $user = User::factory()->create(['role' => 'siswa', 'kelompok' => 'Kelompok 1']);

    $laporan = Laporan::create([
        'user_id' => $user->id,
        'tanggal' => '2026-01-05',
        'judul' => 'Laporan Awal',
        'kegiatan' => 'Kegiatan awal.',
    ]);

    $updatedAt = $laporan->updated_at;

    $this->travel(1)->minutes();

    $this->actingAs($user)
        ->from(route('siswa.laporan.edit', $laporan))
        ->put(route('siswa.laporan.update', $laporan), [
            'tanggal' => '2026-01-05',
            'judul' => 'Laporan Awal',
            'kegiatan' => 'Kegiatan awal.',
        ])
        ->assertRedirect(route('siswa.laporan.edit', $laporan))
        ->assertSessionMissing('success');

    $laporan->refresh();

    expect($laporan->judul)->toBe('Laporan Awal')
        ->and($laporan->updated_at->equalTo($updatedAt))->toBeTrue();
});

test('edit laporan dengan perubahan tetap memperbarui data dan menampilkan sukses', function () {
    $user = User::factory()->create(['role' => 'siswa', 'kelompok' => 'Kelompok 1']);

    $laporan = Laporan::create([
        'user_id' => $user->id,
        'tanggal' => '2026-01-05',
        'judul' => 'Laporan Awal',
        'kegiatan' => 'Kegiatan awal.',
    ]);

    $this->actingAs($user)
        ->put(route('siswa.laporan.update', $laporan), [
            'tanggal' => '2026-01-06',
            'judul' => 'Laporan Diperbarui',
            'kegiatan' => 'Kegiatan yang sudah diubah.',
        ])
        ->assertRedirect(route('siswa.laporan'))
        ->assertSessionHas('success');

    expect($laporan->fresh()->judul)->toBe('Laporan Diperbarui');
});

test('edit profile tanpa perubahan tidak menampilkan status berhasil', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->from('/profile')
        ->patch('/profile', [
            'name' => $user->name,
            'username' => $user->username,
        ])
        ->assertRedirect('/profile')
        ->assertSessionMissing('status');
});

test('edit feature tanpa perubahan tidak menampilkan sukses', function () {
    $pm = User::factory()->pembimbing()->create();
    $feature = Feature::create(['nama' => 'Filter Tanggal']);

    $this->actingAs($pm)
        ->put(route('pembimbing.features.update', $feature), [
            'nama' => 'Filter Tanggal',
        ])
        ->assertRedirect()
        ->assertSessionMissing('success');

    expect($feature->fresh()->nama)->toBe('Filter Tanggal');
});

test('edit order tanpa perubahan tidak memperbarui data atau menampilkan sukses', function () {
    $pm = User::factory()->pembimbing()->create();
    $order = Order::factory()->create();

    $updatedAt = $order->updated_at;

    $this->travel(1)->minutes();

    $this->actingAs($pm)
        ->from(route('pembimbing.orders.edit', $order))
        ->put(route('pembimbing.orders.update', $order), [
            'testing_company_id' => $order->testing_company_id,
            'assigned_programmer_id' => $order->assigned_programmer_id,
            'modul' => $order->modul,
            'feature' => $order->feature,
            'laporan_testing' => $order->laporan_testing,
            'level' => $order->level,
            'priority' => $order->priority,
            'deadline' => $order->deadline?->toDateString(),
        ])
        ->assertRedirect(route('pembimbing.orders.edit', $order))
        ->assertSessionMissing('success');

    expect($order->fresh()->updated_at->equalTo($updatedAt))->toBeTrue();
});

test('simpan status weekly meeting tanpa perubahan tidak menampilkan sukses', function () {
    $pm = User::factory()->pembimbing()->create();
    $programmer = User::factory()->programmer()->create();
    $order = Order::factory()->create([
        'status' => Order::STATUS_ONGOING,
        'assigned_programmer_id' => $programmer->id,
    ]);

    $this->actingAs($pm)->post(route('pembimbing.weekly.store'), [
        'agenda_date' => '2026-10-19',
        'programmer_id' => $programmer->id,
    ]);

    $agenda = WeeklyMeeting::firstOrFail();

    $this->actingAs($pm)
        ->post(route('pembimbing.weekly.update', [$agenda, $order]), [
            'status' => Order::WEEKLY_ON_PROGRESS,
        ])
        ->assertSessionHas('success');

    $this->actingAs($pm)
        ->post(route('pembimbing.weekly.update', [$agenda, $order]), [
            'status' => Order::WEEKLY_ON_PROGRESS,
        ])
        ->assertRedirect()
        ->assertSessionMissing('success');
});

test('edit user admin tanpa perubahan tidak menampilkan sukses', function () {
    $admin = User::factory()->admin()->create();
    $user = User::factory()->create([
        'role' => 'siswa',
        'kelompok' => 'Kelompok 1',
    ]);

    $this->actingAs($admin)
        ->from(route('admin.user.edit', $user))
        ->put(route('admin.user.update', $user), [
            'name' => $user->name,
            'username' => $user->username,
            'role' => $user->role,
            'kelompok' => $user->kelompok,
        ])
        ->assertRedirect(route('admin.user.edit', $user))
        ->assertSessionMissing('success');
});
