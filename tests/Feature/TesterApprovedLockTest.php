<?php

use App\Models\SaranPerbaikan;
use App\Models\Testing;
use App\Models\TestingCompany;
use App\Models\User;

beforeEach(function () {
    $this->withoutVite();
});

function buatSaranTester(User $siswa, string $status): SaranPerbaikan
{
    return SaranPerbaikan::create([
        'user_id' => $siswa->id,
        'pt' => 'PT Mitra Inovasi Unggul',
        'fitur' => 'Fitur Login',
        'temuan' => 'Tombol login tidak merespons.',
        'saran' => 'Perbaiki event handler tombol login.',
        'status' => $status,
    ]);
}

function buatBugTester(User $siswa, TestingCompany $company, string $approvalStatus): Testing
{
    return Testing::create([
        'testing_company_id' => $company->id,
        'user_id' => $siswa->id,
        'modul' => 'Document BC',
        'feature' => 'Button Submit',
        'laporan_testing' => 'Tombol submit tidak merespons.',
        'level' => 'Level 2',
        'priority' => 'Medium',
        'in_progress' => 'Ongoing',
        'approval_status' => $approvalStatus,
        'tester_name' => $siswa->name,
        'date_found' => now()->toDateString(),
    ]);
}

test('tester tidak dapat mengubah atau menghapus saran perbaikan yang sudah disetujui', function () {
    $siswa = User::factory()->create();
    $saran = buatSaranTester($siswa, 'disetujui');

    $this->actingAs($siswa)
        ->get(route('siswa.saran.edit', $saran))
        ->assertForbidden();

    $this->actingAs($siswa)
        ->put(route('siswa.saran.update', $saran), [
            'pt' => 'PT Diubah',
            'fitur' => 'Fitur Diubah',
            'temuan' => 'Temuan diubah.',
            'saran' => 'Saran diubah.',
        ])
        ->assertForbidden();

    $this->actingAs($siswa)
        ->delete(route('siswa.saran.destroy', $saran))
        ->assertForbidden();

    expect($saran->fresh()?->fitur)->toBe('Fitur Login');
});

test('tester masih dapat mengubah saran perbaikan yang belum disetujui', function () {
    $siswa = User::factory()->create();
    $saran = buatSaranTester($siswa, 'menunggu_review');

    $this->actingAs($siswa)
        ->get(route('siswa.saran.edit', $saran))
        ->assertOk();

    $this->actingAs($siswa)
        ->put(route('siswa.saran.update', $saran), [
            'pt' => 'PT Mitra Inovasi Unggul',
            'fitur' => 'Fitur Login Diperbarui',
            'temuan' => 'Tombol login tidak merespons.',
            'saran' => 'Perbaiki event handler tombol login.',
        ])
        ->assertRedirect(route('siswa.testing.index', ['jenis' => 'saran']));

    expect($saran->fresh()->fitur)->toBe('Fitur Login Diperbarui');
});

test('tester tidak dapat mengubah atau menghapus bug request yang sudah disetujui', function () {
    $siswa = User::factory()->create();
    $company = TestingCompany::factory()->create();
    $testing = buatBugTester($siswa, $company, Testing::APPROVAL_APPROVED);

    $this->actingAs($siswa)
        ->get(route('siswa.testing.edit', $testing))
        ->assertForbidden();

    $this->actingAs($siswa)
        ->put(route('siswa.testing.update', $testing), [
            'testing_company_id' => $company->id,
            'modul' => 'Document BC Diubah',
            'feature' => 'Button Submit',
            'laporan_testing' => 'Tombol submit tidak merespons.',
            'level' => 'Level 2',
            'priority' => 'Medium',
        ])
        ->assertForbidden();

    $this->actingAs($siswa)
        ->delete(route('siswa.testing.destroy', $testing))
        ->assertForbidden();

    expect($testing->fresh()?->modul)->toBe('Document BC');
});

test('tombol edit dan hapus bug request disembunyikan setelah disetujui', function () {
    $siswa = User::factory()->create();
    $company = TestingCompany::factory()->create();
    $disetujui = buatBugTester($siswa, $company, Testing::APPROVAL_APPROVED);

    $this->actingAs($siswa)
        ->get(route('siswa.testing.index', [
            'jenis' => 'bug',
            'company' => $company->id,
        ]))
        ->assertOk()
        ->assertDontSee(route('siswa.testing.edit', $disetujui), false)
        ->assertDontSee("Yakin ingin menghapus laporan ini?", false);
});

test('tombol edit dan hapus bug request tetap tampil sebelum disetujui', function () {
    $siswa = User::factory()->create();
    $company = TestingCompany::factory()->create();
    $menunggu = buatBugTester($siswa, $company, Testing::APPROVAL_PENDING);

    $this->actingAs($siswa)
        ->get(route('siswa.testing.index', [
            'jenis' => 'bug',
            'company' => $company->id,
        ]))
        ->assertOk()
        ->assertSee(route('siswa.testing.edit', $menunggu), false)
        ->assertSee("Yakin ingin menghapus laporan ini?", false);
});

test('tombol edit dan hapus saran perbaikan disembunyikan setelah disetujui', function () {
    $siswa = User::factory()->create();
    $disetujui = buatSaranTester($siswa, 'disetujui');
    $menunggu = buatSaranTester($siswa, 'menunggu_review');

    $this->actingAs($siswa)
        ->get(route('siswa.saran.index'))
        ->assertOk()
        ->assertDontSee(route('siswa.saran.edit', $disetujui), false)
        ->assertDontSee(route('siswa.saran.destroy', $disetujui), false)
        ->assertSee(route('siswa.saran.edit', $menunggu), false)
        ->assertSee(route('siswa.saran.destroy', $menunggu), false);
});
