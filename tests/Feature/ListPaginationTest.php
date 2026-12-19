<?php

use App\Models\Order;
use App\Models\Project;
use App\Models\TestingCompany;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutVite();
});

test('pagination daftar order PM tetap di halaman 2 saat kembali dari detail, edit, dan forum', function () {
    $pm = User::factory()->pembimbing()->create();
    $programmer = User::factory()->programmer()->create();
    $company = TestingCompany::factory()->create();

    foreach (range(1, 6) as $index) {
        Order::factory()->create([
            'testing_company_id' => $company->id,
            'created_by' => $pm->id,
            'assigned_programmer_id' => $programmer->id,
        ]);
    }

    $listUrl = route('pembimbing.orders.index', ['jenis' => 'bug', 'page' => 2, 'show' => 5]);

    $this->actingAs($pm)
        ->get($listUrl)
        ->assertOk();

    $order = Order::query()->latest('id')->paginate(5, ['*'], 'page', 2)->first();

    $this->actingAs($pm)
        ->get(route('pembimbing.orders.show', $order))
        ->assertOk()
        ->assertSee('href="'.e($listUrl).'"', false);

    $this->actingAs($pm)
        ->get(route('pembimbing.orders.edit', $order))
        ->assertOk()
        ->assertSee('href="'.e($listUrl).'"', false);
});

test('pagination daftar order programmer tetap di halaman 2 saat kembali dari detail', function () {
    $pm = User::factory()->pembimbing()->create();
    $programmer = User::factory()->programmer()->create();
    $company = TestingCompany::factory()->create();

    foreach (range(1, 6) as $index) {
        Order::factory()->create([
            'testing_company_id' => $company->id,
            'created_by' => $pm->id,
            'assigned_programmer_id' => $programmer->id,
            'status' => Order::STATUS_ONGOING,
        ]);
    }

    $listUrl = route('programmer.orders.index', ['jenis' => 'bug', 'page' => 2, 'show' => 5]);

    $this->actingAs($programmer)
        ->get($listUrl)
        ->assertOk();

    $order = Order::query()
        ->where('assigned_programmer_id', $programmer->id)
        ->latest('id')
        ->paginate(5, ['*'], 'page', 2)
        ->first();

    $this->actingAs($programmer)
        ->get(route('programmer.orders.show', $order))
        ->assertOk()
        ->assertSee('href="'.e($listUrl).'"', false);
});

test('redirect kembali ke daftar setelah edit project tetap di halaman 2', function () {
    $pm = User::factory()->pembimbing()->create();
    $company = TestingCompany::factory()->create();

    foreach (range(1, 6) as $index) {
        Project::factory()->create([
            'testing_company_id' => $company->id,
            'created_by' => $pm->id,
        ]);
    }

    $listUrl = route('pembimbing.projects.index', ['page' => 2, 'show' => 5]);

    $this->actingAs($pm)
        ->get($listUrl)
        ->assertOk();

    $project = Project::query()->latest('id')->paginate(5, ['*'], 'page', 2)->first();

    $this->actingAs($pm)
        ->get(route('pembimbing.projects.edit', ['project' => $project, 'kembali' => 'daftar']))
        ->assertOk()
        ->assertSee('href="'.e($listUrl).'"', false);

    $this->actingAs($pm)
        ->put(route('pembimbing.projects.update', $project), [
            'nama_project' => 'Nama Project Diperbarui',
            'kategori_pt' => Project::KATEGORI_PT_LAMA,
            'testing_company_id' => $company->id,
            'tanggal_start' => '2026-12-01',
            'deadline' => '2026-12-31',
            'notes' => null,
            'return_to' => 'daftar',
        ])
        ->assertRedirect($listUrl);
});
