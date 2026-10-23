<?php

use App\Models\SaranPerbaikan;
use App\Models\User;

beforeEach(function () {
    $this->withoutVite();
});

test('tabel saran perbaikan menampilkan lima data per halaman secara default', function () {
    $siswa = User::factory()->create();

    foreach (range(1, 11) as $nomor) {
        SaranPerbaikan::create([
            'user_id' => $siswa->id,
            'pt' => 'PT '.$nomor,
            'fitur' => 'Fitur '.$nomor,
            'temuan' => 'Temuan nomor '.$nomor.'.',
            'saran' => 'Saran nomor '.$nomor.'.',
            'status' => 'menunggu_review',
        ]);
    }

    $url = route('siswa.saran.index');

    $this->actingAs($siswa)
        ->get($url)
        ->assertOk()
        ->assertSee('class="lh-pager"', false)
        ->assertSee('page=2', false)
        ->assertSee('<option value="5" selected>', false)
        ->assertSee('PT 5')
        ->assertDontSee('PT 6');

    $this->actingAs($siswa)
        ->get($url.'?page=2')
        ->assertOk()
        ->assertSee('PT 6')
        ->assertDontSee('PT 5');
});

test('jumlah data tabel saran mengikuti pilihan dropdown show', function () {
    $siswa = User::factory()->create();

    foreach (range(1, 6) as $nomor) {
        SaranPerbaikan::create([
            'user_id' => $siswa->id,
            'pt' => 'PT '.$nomor,
            'fitur' => 'Fitur '.$nomor,
            'temuan' => 'Temuan nomor '.$nomor.'.',
            'saran' => 'Saran nomor '.$nomor.'.',
            'status' => 'menunggu_review',
        ]);
    }

    $url = route('siswa.saran.index', ['show' => 5]);

    $this->actingAs($siswa)
        ->get($url)
        ->assertOk()
        ->assertSee('name="show"', false)
        ->assertSee('changeShowData(this)', false)
        ->assertSee('<option value="5" selected>', false)
        ->assertSee('PT 5')
        ->assertDontSee('PT 6')
        ->assertSee('page=2', false);
});
