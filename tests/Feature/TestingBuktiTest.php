<?php

use App\Models\Testing;
use App\Models\TestingCompany;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    $this->withoutVite();
});

function dataBugRequest(User $siswa, TestingCompany $company, array $attributes = []): array
{
    return array_merge([
        'testing_company_id' => $company->id,
        'user_id' => $siswa->id,
        'modul' => 'Document BC',
        'feature' => 'Button Submit',
        'laporan_testing' => 'Tombol submit tidak merespons.',
        'level' => 'Level 2',
        'priority' => 'Medium',
        'in_progress' => 'Ongoing',
        'approval_status' => Testing::APPROVAL_PENDING,
        'tester_name' => $siswa->name,
        'date_found' => now()->toDateString(),
    ], $attributes);
}

test('tester dapat mengunggah bukti foto pada bug request', function () {
    Storage::fake('public');

    $siswa = User::factory()->create();
    $company = TestingCompany::factory()->create();

    $this->actingAs($siswa)
        ->post(route('siswa.testing.store'), [
            'testing_company_id' => $company->id,
            'modul' => 'Document BC',
            'feature' => 'Button Submit',
            'laporan_testing' => 'Tombol submit tidak merespons.',
            'level' => 'Level 2',
            'priority' => 'Medium',
            'bukti' => UploadedFile::fake()->image('bukti-bug.png', 120, 120),
        ])
        ->assertRedirect(route('siswa.testing.index', [
            'jenis' => 'bug',
            'company' => $company->id,
        ]));

    $testing = Testing::where('user_id', $siswa->id)->firstOrFail();

    expect($testing->bukti)->toStartWith('bukti-testing/');

    Storage::disk('public')->assertExists($testing->bukti);
});

test('tester dapat mengunggah bukti video pada bug request', function () {
    Storage::fake('public');

    $siswa = User::factory()->create();
    $company = TestingCompany::factory()->create();

    $this->actingAs($siswa)
        ->post(route('siswa.testing.store'), [
            'testing_company_id' => $company->id,
            'modul' => 'Document BC',
            'feature' => 'Button Submit',
            'laporan_testing' => 'Tombol submit tidak merespons.',
            'level' => 'Level 2',
            'priority' => 'Medium',
            'bukti' => UploadedFile::fake()->create('bukti-bug.mp4', 2048, 'video/mp4'),
        ])
        ->assertRedirect();

    $testing = Testing::where('user_id', $siswa->id)->firstOrFail();

    expect($testing->bukti)->toStartWith('bukti-testing/');

    Storage::disk('public')->assertExists($testing->bukti);
});

test('tabel bug request menampilkan tombol lihat bukti yang mengarah ke file bukti', function () {
    $siswa = User::factory()->create();
    $company = TestingCompany::factory()->create();

    Testing::create(dataBugRequest($siswa, $company, [
        'bukti' => 'testing-bukti/contoh-bug.mp4',
    ]));

    $buktiUrl = asset('storage/testing-bukti/contoh-bug.mp4');

    $this->actingAs($siswa)
        ->get(route('siswa.testing.index', [
            'jenis' => 'bug',
            'company' => $company->id,
        ]))
        ->assertOk()
        ->assertSee('Lihat Bukti')
        ->assertSee('data-evidence-url="'.$buktiUrl.'"', false)
        ->assertSee('evidenceVideo', false);
});

test('modal bukti menyediakan kontrol zoom untuk gambar', function () {
    $siswa = User::factory()->create();
    $company = TestingCompany::factory()->create();

    Testing::create(dataBugRequest($siswa, $company, [
        'bukti' => 'testing-bukti/contoh-bug.png',
    ]));

    $this->actingAs($siswa)
        ->get(route('siswa.testing.index', [
            'jenis' => 'bug',
            'company' => $company->id,
        ]))
        ->assertOk()
        ->assertSee('evidenceZoomToolbar', false)
        ->assertSee('evidenceZoomLevel', false)
        ->assertSee('evidenceImageStage', false)
        ->assertSee('min-h-0', false)
        ->assertSee('max-h-full', false)
        ->assertDontSee('max-h-[65vh]', false)
        ->assertSee('zoomEvidenceIn()', false)
        ->assertSee('zoomEvidenceOut()', false)
        ->assertSee('resetEvidenceZoom()', false)
        ->assertSee('100%');
});

test('tabel bug request menampilkan keterangan tidak ada bukti jika belum diunggah', function () {
    $siswa = User::factory()->create();
    $company = TestingCompany::factory()->create();

    Testing::create(dataBugRequest($siswa, $company));

    $this->actingAs($siswa)
        ->get(route('siswa.testing.index', [
            'jenis' => 'bug',
            'company' => $company->id,
        ]))
        ->assertOk()
        ->assertDontSee('Lihat Bukti')
        ->assertSee('Tidak ada');
});
