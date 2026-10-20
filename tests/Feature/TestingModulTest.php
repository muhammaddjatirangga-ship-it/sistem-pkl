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
        ->assertSee('form-tambah-modul', false);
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

test('modul yang sudah ada tampil sebagai saran pada form buat bug request', function () {
    $siswa = User::factory()->create();

    Modul::factory()->create(['nama' => 'Document BC']);

    $this->actingAs($siswa)
        ->get(route('siswa.testing.create'))
        ->assertOk()
        ->assertSee('Document BC');
});
