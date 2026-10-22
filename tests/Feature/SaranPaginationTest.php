<?php

use App\Models\SaranPerbaikan;
use App\Models\User;

beforeEach(function () {
    $this->withoutVite();
});

test('tabel saran perbaikan menampilkan sepuluh data per halaman', function () {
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
        ->assertSee('PT 10')
        ->assertDontSee('PT 11');

    $this->actingAs($siswa)
        ->get($url.'?page=2')
        ->assertOk()
        ->assertSee('PT 11')
        ->assertDontSee('PT 10');
});
