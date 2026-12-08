<?php

use App\Models\Modul;
use App\Models\TestingCompany;
use App\Models\User;

beforeEach(function () {
    $this->withoutVite();
});

test('tester dapat melihat tombol tambah modul di halaman buat bug request', function () {
    $siswa = User::factory()->create();
    $company = TestingCompany::factory()->create();

    $this->actingAs($siswa)
        ->get(route('siswa.testing.create', ['company' => $company->id]))
        ->assertOk()
        ->assertSee('Tambah Modul')
        ->assertSee('form-tambah-modul', false)
        ->assertSee('id="modul-options"', false)
        ->assertDontSee('Kelola daftar modul');
});

test('tester dapat menambahkan modul baru dari halaman buat bug request', function () {
    $siswa = User::factory()->create();
    $company = TestingCompany::factory()->create();

    $this->actingAs($siswa)
        ->post(route('siswa.testing.modul.store'), [
            'nama' => 'Modul Baru',
            'company' => $company->id,
        ])
        ->assertRedirect(route('siswa.testing.create', ['company' => $company->id]))
        ->assertSessionHas('success');

    expect(Modul::where('nama', 'Modul Baru')->exists())->toBeTrue();
});

test('nama modul baru tidak boleh duplikat', function () {
    $siswa = User::factory()->create();

    Modul::factory()->create(['nama' => 'Document BC']);

    $this->actingAs($siswa)
        ->post(route('siswa.testing.modul.store'), ['nama' => 'Document BC'])
        ->assertSessionHasErrors('nama');

    expect(Modul::where('nama', 'Document BC')->count())->toBe(1);
});

test('daftar modul bawaan tampil sebagai saran pada form buat bug request', function () {
    $siswa = User::factory()->create();

    $response = $this->actingAs($siswa)
        ->get(route('siswa.testing.create'))
        ->assertOk();

    foreach (Modul::DAFTAR_MODUL as $namaModul) {
        $response->assertSee($namaModul);
    }

    expect(Modul::DAFTAR_MODUL)->toHaveCount(65)
        ->and(Modul::query()->count())->toBe(65)
        ->and(substr_count($response->getContent(), 'role="option"'))->toBe(65)
        ->and(substr_count($response->getContent(), 'form="form-hapus-modul-'))->toBe(65);
});

test('tester dapat menghapus modul dari halaman buat bug request', function () {
    $siswa = User::factory()->create();
    $company = TestingCompany::factory()->create();
    $modul = Modul::where('nama', '(Set) Users')->firstOrFail();

    $this->actingAs($siswa)
        ->delete(route('siswa.testing.modul.destroy', $modul), ['company' => $company->id])
        ->assertRedirect(route('siswa.testing.create', ['company' => $company->id]))
        ->assertSessionHas('success');

    expect(Modul::where('nama', '(Set) Users')->exists())->toBeFalse();

    $this->actingAs($siswa)
        ->get(route('siswa.testing.create', ['company' => $company->id]))
        ->assertOk()
        ->assertDontSee('data-label="(Set) Users"', false);
});

test('tester dapat menghapus modul yang baru ditambahkan', function () {
    $siswa = User::factory()->create();
    $modul = Modul::factory()->create(['nama' => 'Modul Sementara']);

    $this->actingAs($siswa)
        ->delete(route('siswa.testing.modul.destroy', $modul))
        ->assertRedirect(route('siswa.testing.create'))
        ->assertSessionHas('success');

    expect(Modul::where('nama', 'Modul Sementara')->exists())->toBeFalse();
});

test('modul yang sudah ada tampil sebagai saran pada form buat bug request', function () {
    $siswa = User::factory()->create();

    Modul::factory()->create(['nama' => 'Document BC']);

    $this->actingAs($siswa)
        ->get(route('siswa.testing.create'))
        ->assertOk()
        ->assertSee('Document BC');
});
