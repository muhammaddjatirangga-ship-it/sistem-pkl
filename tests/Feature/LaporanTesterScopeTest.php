<?php

use App\Models\Laporan;
use App\Models\User;

beforeEach(function () {
    $this->withoutVite();
});

function buatLaporanHarian(User $siswa, string $judul): Laporan
{
    return Laporan::create([
        'user_id' => $siswa->id,
        'tanggal' => now()->toDateString(),
        'judul' => $judul,
        'kegiatan' => 'Kegiatan untuk '.$judul.'.',
    ]);
}

test('tester hanya melihat laporan yang ia buat sendiri di daftar laporan harian', function () {
    $tester = User::factory()->create();
    $testerLain = User::factory()->create(['kelompok' => $tester->kelompok]);

    buatLaporanHarian($tester, 'Laporan Milik Sendiri');
    buatLaporanHarian($testerLain, 'Laporan Milik Tester Lain');

    $this->actingAs($tester)
        ->get(route('siswa.laporan'))
        ->assertOk()
        ->assertSee('Laporan Milik Sendiri')
        ->assertDontSee('Laporan Milik Tester Lain')
        ->assertSee('Januari')
        ->assertSee('Desember');
});

test('tester tidak dapat membuka detail laporan milik tester lain', function () {
    $tester = User::factory()->create();
    $testerLain = User::factory()->create(['kelompok' => $tester->kelompok]);

    $laporanSendiri = buatLaporanHarian($tester, 'Laporan Milik Sendiri');
    $laporanLain = buatLaporanHarian($testerLain, 'Laporan Milik Tester Lain');

    $this->actingAs($tester)
        ->get(route('siswa.laporan.show', $laporanSendiri))
        ->assertOk();

    $this->actingAs($tester)
        ->get(route('siswa.laporan.show', $laporanLain))
        ->assertForbidden();
});
