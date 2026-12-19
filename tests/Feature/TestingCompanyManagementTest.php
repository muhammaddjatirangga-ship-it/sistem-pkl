<?php

use App\Models\Testing;
use App\Models\TestingCompany;
use App\Models\User;
use Illuminate\Support\Facades\Route;

beforeEach(function () {
    $this->withoutVite();
});

test('PM dapat menambah dan mengubah PT dari halaman bug testing', function () {
    $pm = User::factory()->pembimbing()->create();

    $this->actingAs($pm)
        ->post(route('pembimbing.testing.company.store'), [
            'nama_pt' => 'PT Baru Sejahtera',
            'singkatan' => 'PBS',
        ])
        ->assertSessionHasNoErrors();

    $company = TestingCompany::where('singkatan', 'PBS')->firstOrFail();

    $this->actingAs($pm)
        ->put(route('pembimbing.testing.company.update', $company), [
            'nama_pt' => 'PT Baru Mandiri',
            'singkatan' => 'PBM',
        ])
        ->assertSessionHasNoErrors();

    expect($company->fresh()->nama_pt)->toBe('PT Baru Mandiri')
        ->and($company->fresh()->singkatan)->toBe('PBM');

    $this->actingAs($pm)
        ->get(route('pembimbing.testing.index'))
        ->assertOk()
        ->assertSee('Tambah PT')
        ->assertSee('PT Baru Mandiri')
        ->assertSee('Edit')
        ->assertSee('Hapus');
});

test('PM tidak dapat menghapus PT yang masih memiliki bug request', function () {
    $pm = User::factory()->pembimbing()->create();
    $tester = User::factory()->create();
    $company = TestingCompany::factory()->create();

    Testing::create([
        'testing_company_id' => $company->id,
        'user_id' => $tester->id,
        'modul' => 'Modul A',
        'feature' => 'Feature A',
        'laporan_testing' => 'Laporan testing.',
        'level' => 'Level 2',
        'priority' => 'Medium',
        'in_progress' => 'Ongoing',
        'approval_status' => Testing::APPROVAL_PENDING,
        'tester_name' => $tester->name,
        'date_found' => now()->toDateString(),
    ]);

    $this->actingAs($pm)
        ->delete(route('pembimbing.testing.company.destroy', $company))
        ->assertRedirect(route('pembimbing.testing.index'))
        ->assertSessionHas('error');

    expect($company->fresh())->not->toBeNull();

    $company->testings()->delete();

    $this->actingAs($pm)
        ->delete(route('pembimbing.testing.company.destroy', $company))
        ->assertRedirect(route('pembimbing.testing.index'))
        ->assertSessionHas('success');

    expect($company->fresh())->toBeNull();
});

test('PM dapat menambah dan mengedit PT dari halaman bug request', function () {
    $pm = User::factory()->pembimbing()->create();

    $response = $this->actingAs($pm)->post(route('pembimbing.testing.company.store'), [
        'nama_pt' => 'PT Baru Sejahtera',
        'singkatan' => 'PBS',
        'redirect' => 'orders',
    ]);

    $company = TestingCompany::where('singkatan', 'PBS')->firstOrFail();

    $response->assertSessionHasNoErrors()
        ->assertRedirect(route('pembimbing.orders.index', [
            'jenis' => 'bug',
            'company' => $company->id,
        ]));

    $this->actingAs($pm)
        ->put(route('pembimbing.testing.company.update', $company), [
            'nama_pt' => 'PT Baru Mandiri',
            'singkatan' => 'PBM',
            'redirect' => 'orders',
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('pembimbing.orders.index', [
            'jenis' => 'bug',
            'company' => $company->id,
        ]));

    expect($company->fresh()->nama_pt)->toBe('PT Baru Mandiri');

    $this->actingAs($pm)
        ->get(route('pembimbing.orders.index', ['jenis' => 'bug', 'company' => $company->id]))
        ->assertOk()
        ->assertSee('Tambah PT')
        ->assertSee('Edit PT')
        ->assertSee('Hapus PT')
        ->assertSee('Buat Order')
        ->assertSee('PT Baru Mandiri');
});

test('tester memilih PT dari dalam tabel dan memfilter status persetujuan', function () {
    $tester = User::factory()->create();
    $company = TestingCompany::factory()->create(['nama_pt' => 'PT Filter Tabel']);

    $buatTemuan = fn (string $status, string $modul) => Testing::create([
        'testing_company_id' => $company->id,
        'user_id' => $tester->id,
        'modul' => $modul,
        'feature' => 'Feature',
        'laporan_testing' => 'Laporan testing.',
        'level' => 'Level 2',
        'priority' => 'Medium',
        'in_progress' => 'Ongoing',
        'approval_status' => $status,
        'tester_name' => $tester->name,
        'date_found' => now()->toDateString(),
    ]);

    $buatTemuan(Testing::APPROVAL_PENDING, 'Modul Menunggu');
    $buatTemuan(Testing::APPROVAL_APPROVED, 'Modul Disetujui');

    $this->actingAs($tester)
        ->get(route('siswa.testing.index'))
        ->assertOk()
        ->assertSee('name="company"', false)
        ->assertSee('name="status"', false)
        ->assertSee('Semua PT')
        ->assertSee('Modul Menunggu')
        ->assertSee('Modul Disetujui')
        ->assertSee('title="'.$company->nama_pt.'"', false)
        ->assertSee('Buat Bug');

    $this->actingAs($tester)
        ->get(route('siswa.testing.index', [
            'jenis' => 'bug',
            'company' => $company->id,
            'status' => Testing::APPROVAL_APPROVED,
        ]))
        ->assertOk()
        ->assertSee('Buat Bug')
        ->assertSee('Modul Disetujui')
        ->assertDontSee('Modul Menunggu');
});

test('tester hanya dapat melihat PT dan membuat bug request', function () {
    $tester = User::factory()->create();
    $company = TestingCompany::factory()->create();

    $this->actingAs($tester)
        ->get(route('siswa.testing.index', ['company' => $company->id]))
        ->assertOk()
        ->assertSee($company->nama_pt)
        ->assertSee('Buat Bug')
        ->assertDontSee('Tambah PT')
        ->assertDontSee('Edit PT')
        ->assertDontSee('Hapus PT');

    expect(Route::has('siswa.testing.company.store'))->toBeFalse()
        ->and(Route::has('siswa.testing.company.update'))->toBeFalse()
        ->and(Route::has('siswa.testing.company.destroy'))->toBeFalse();
});
