<?php

use App\Models\Feature;
use App\Models\Testing;
use App\Models\TestingCompany;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutVite();
});

function buatTemuanDenganFeature(User $siswa, TestingCompany $company, string $feature): Testing
{
    return Testing::create([
        'testing_company_id' => $company->id,
        'user_id' => $siswa->id,
        'modul' => 'Document BC',
        'feature' => $feature,
        'laporan_testing' => 'Tombol submit tidak merespons.',
        'level' => 'Level 2',
        'priority' => 'Medium',
        'in_progress' => 'Ongoing',
        'approval_status' => Testing::APPROVAL_PENDING,
        'tester_name' => $siswa->name,
        'date_found' => now()->toDateString(),
    ]);
}

test('form buat bug tester memakai dropdown feature yang sama dengan master feature PM', function () {
    $siswa = User::factory()->create();
    $company = TestingCompany::factory()->create();

    Feature::create([
        'nama' => 'Button Submit',
        'urutan' => (int) Feature::max('urutan') + 1,
    ]);

    $this->actingAs($siswa)
        ->get(route('siswa.testing.create', ['company' => $company->id]))
        ->assertOk()
        ->assertSee('<select name="feature" id="feature" required', false)
        ->assertDontSee('name="feature" id="feature" value=', false)
        ->assertViewHas('features', fn ($features) => $features->all() === [
            'View List',
            'New Data',
            'Edit Data',
            'Print Data',
            'Page Feature',
            'ALL',
            'Other',
            'Button Submit',
        ])
        ->assertSeeInOrder([
            'View List',
            'New Data',
            'Edit Data',
            'Print Data',
            'Page Feature',
            'ALL',
            'Other',
            'Button Submit',
        ]);
});

test('form edit bug tester memakai dropdown feature dan tetap memuat feature lama', function () {
    $siswa = User::factory()->create();
    $company = TestingCompany::factory()->create();
    $testing = buatTemuanDenganFeature($siswa, $company, 'Fitur Lama');

    $this->actingAs($siswa)
        ->get(route('siswa.testing.edit', $testing))
        ->assertOk()
        ->assertSee('<select id="feature" name="feature" required', false)
        ->assertDontSee('type="text" id="feature"', false)
        ->assertViewHas('features', fn ($features) => $features->last() === 'Fitur Lama')
        ->assertSee('Fitur Lama');
});

test('dropdown feature tester tetap berisi feature bawaan saat tabel features kosong', function () {
    $siswa = User::factory()->create();
    $company = TestingCompany::factory()->create();

    Feature::query()->delete();

    expect(Feature::count())->toBe(0);

    $this->actingAs($siswa)
        ->get(route('siswa.testing.create', ['company' => $company->id]))
        ->assertOk()
        ->assertSee('<select name="feature" id="feature" required', false)
        ->assertViewHas('features', fn ($features) => $features->all() === Feature::DEFAULT_NAMES)
        ->assertSeeInOrder(Feature::DEFAULT_NAMES);
});
