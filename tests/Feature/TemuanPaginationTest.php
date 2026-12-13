<?php

use App\Models\Testing;
use App\Models\TestingCompany;
use App\Models\User;

beforeEach(function () {
    $this->withoutVite();
});

function buatTemuanUntukPagination(User $siswa, TestingCompany $company, int $nomor): Testing
{
    return Testing::create([
        'testing_company_id' => $company->id,
        'user_id' => $siswa->id,
        'modul' => sprintf('Modul %02d', $nomor),
        'feature' => sprintf('Feature %02d', $nomor),
        'laporan_testing' => 'Laporan testing nomor '.$nomor.'.',
        'level' => 'Level 2',
        'priority' => 'Medium',
        'in_progress' => 'Ongoing',
        'approval_status' => Testing::APPROVAL_PENDING,
        'tester_name' => $siswa->name,
        'date_found' => now()->toDateString(),
    ]);
}

test('tabel temuan tester menampilkan lima data per halaman secara default', function () {
    $pm = User::factory()->pembimbing()->create();
    $siswa = User::factory()->create();
    $company = TestingCompany::factory()->create();

    foreach (range(1, 11) as $nomor) {
        buatTemuanUntukPagination($siswa, $company, $nomor);
    }

    $url = route('pembimbing.temuan.index');

    $this->actingAs($pm)
        ->get($url)
        ->assertOk()
        // Dropdown show ada di dalam form filter temuan.
        ->assertSeeInOrder(['id="temuan-filter"', 'name="show"'])
        ->assertSee('Modul 11')
        ->assertDontSee('Modul 06');

    $this->actingAs($pm)
        ->get($url.'?page=3')
        ->assertOk()
        ->assertSee('Modul 01')
        ->assertDontSee('Modul 11');
});

test('dropdown show mengubah jumlah data per halaman temuan tester', function () {
    $pm = User::factory()->pembimbing()->create();
    $siswa = User::factory()->create();
    $company = TestingCompany::factory()->create();

    foreach (range(1, 11) as $nomor) {
        buatTemuanUntukPagination($siswa, $company, $nomor);
    }

    $url = route('pembimbing.temuan.index');

    $this->actingAs($pm)
        ->get($url.'?show=15')
        ->assertOk()
        ->assertSee('Modul 11')
        ->assertSee('Modul 01');

    $this->actingAs($pm)
        ->get($url.'?show=5&page=3')
        ->assertOk()
        ->assertSee('Modul 01')
        ->assertDontSee('Modul 11');

    $this->actingAs($pm)
        ->get($url.'?show=999')
        ->assertOk()
        ->assertSee('Modul 11')
        ->assertDontSee('Modul 06');
});
