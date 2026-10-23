<?php

use App\Models\Testing;
use App\Models\TestingCompany;
use App\Models\User;

beforeEach(function () {
    $this->withoutVite();
});

test('tabel bug request menampilkan lima data per halaman secara default', function () {
    $siswa = User::factory()->create();
    $company = TestingCompany::factory()->create();

    foreach (range(1, 11) as $nomor) {
        Testing::create([
            'testing_company_id' => $company->id,
            'user_id' => $siswa->id,
            'modul' => 'Modul '.$nomor,
            'feature' => 'Feature '.$nomor,
            'laporan_testing' => 'Laporan testing nomor '.$nomor.'.',
            'level' => 'Level 2',
            'priority' => 'Medium',
            'in_progress' => 'Ongoing',
            'approval_status' => Testing::APPROVAL_PENDING,
            'tester_name' => $siswa->name,
            'date_found' => now()->toDateString(),
        ]);
    }

    $url = route('siswa.testing.index', [
        'jenis' => 'bug',
        'company' => $company->id,
    ]);

    $this->actingAs($siswa)
        ->get($url)
        ->assertOk()
        ->assertSee('class="lh-pager"', false)
        ->assertSee('page=2', false)
        ->assertSee('<option value="5" selected>', false)
        ->assertSee('Modul 5')
        ->assertDontSee('Modul 6');

    $this->actingAs($siswa)
        ->get($url.'&page=2')
        ->assertOk()
        ->assertSee('Modul 6')
        ->assertDontSee('Modul 5');
});

test('jumlah data tabel bug request mengikuti pilihan dropdown show', function () {
    $siswa = User::factory()->create();
    $company = TestingCompany::factory()->create();

    foreach (range(1, 6) as $nomor) {
        Testing::create([
            'testing_company_id' => $company->id,
            'user_id' => $siswa->id,
            'modul' => 'Modul '.$nomor,
            'feature' => 'Feature '.$nomor,
            'laporan_testing' => 'Laporan testing nomor '.$nomor.'.',
            'level' => 'Level 2',
            'priority' => 'Medium',
            'in_progress' => 'Ongoing',
            'approval_status' => Testing::APPROVAL_PENDING,
            'tester_name' => $siswa->name,
            'date_found' => now()->toDateString(),
        ]);
    }

    $url = route('siswa.testing.index', [
        'jenis' => 'bug',
        'company' => $company->id,
        'show' => 5,
    ]);

    $this->actingAs($siswa)
        ->get($url)
        ->assertOk()
        ->assertSee('name="show"', false)
        ->assertSee('changeShowData(this)', false)
        ->assertSee('<option value="5" selected>', false)
        ->assertSee('Modul 5')
        ->assertDontSee('Modul 6')
        ->assertSee('page=2', false);
});
