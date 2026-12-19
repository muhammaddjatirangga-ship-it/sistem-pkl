<?php

use App\Models\Order;
use App\Models\Project;
use App\Models\TestingCompany;
use App\Models\User;
use Illuminate\Support\Facades\Route;

beforeEach(function () {
    $this->withoutVite();
});

/**
 * @param  array<string, mixed>  $overrides
 * @return array<string, mixed>
 */
function projectPayload(array $overrides = []): array
{
    $company = TestingCompany::factory()->create();

    return array_merge([
        'nama_project' => 'Project Baru',
        'kategori_pt' => Project::KATEGORI_PT_LAMA,
        'testing_company_id' => $company->id,
        'tanggal_start' => '2026-12-01',
        'deadline' => '2026-12-31',
        'notes' => null,
    ], $overrides);
}

/**
 * @param  array<string, mixed>  $overrides
 * @return array<string, mixed>
 */
function projectOrderPayload(TestingCompany $company, ?Project $project = null, array $overrides = []): array
{
    return array_merge([
        'testing_company_id' => $company->id,
        'assigned_programmer_id' => null,
        'modul' => 'Modul A',
        'feature' => 'Feature A',
        'laporan_testing' => 'Penjelasan order.',
        'level' => 'Level 2',
        'priority' => 'Medium',
        'deadline' => '2026-12-31',
        'project_id' => $project?->id,
    ], $overrides);
}

test('tester membuat project PT Lama dan semua tester dapat melihat seluruh project', function () {
    $testerA = User::factory()->create();
    $testerB = User::factory()->create();
    $company = TestingCompany::factory()->create(['nama_pt' => 'PT Sumber Makmur']);

    $this->actingAs($testerA)
        ->get(route('siswa.projects.create'))
        ->assertOk()
        ->assertSee('Buat Project');

    $this->actingAs($testerA)
        ->post(route('siswa.projects.store'), [
            'nama_project' => 'Project Website',
            'kategori_pt' => Project::KATEGORI_PT_LAMA,
            'testing_company_id' => $company->id,
            'tanggal_start' => '2026-12-01',
            'deadline' => '2026-12-31',
            'notes' => 'Catatan proyek.',
        ])
        ->assertSessionHasNoErrors();

    $project = Project::where('nama_project', 'Project Website')->firstOrFail();

    expect($project->no_project)->toBe('PRJ-001')
        ->and($project->status)->toBe(Project::STATUS_TERBUKA)
        ->and($project->created_by)->toBe($testerA->id)
        ->and($project->testing_company_id)->toBe($company->id);

    // Tester lain tetap dapat melihat daftar dan detail project yang sama.
    $this->actingAs($testerB)
        ->get(route('siswa.projects.index'))
        ->assertOk()
        ->assertSee('Project Website')
        ->assertSee('PRJ-001');

    $this->actingAs($testerB)
        ->get(route('siswa.projects.show', $project))
        ->assertOk()
        ->assertSee('Project Website')
        ->assertSee('PT Sumber Makmur');
});

test('nomor project berurutan PRJ-001 dan PRJ-002', function () {
    $tester = User::factory()->create();
    $company = TestingCompany::factory()->create();

    foreach (['Project Satu', 'Project Dua'] as $nama) {
        $this->actingAs($tester)
            ->post(route('siswa.projects.store'), projectPayload([
                'nama_project' => $nama,
                'testing_company_id' => $company->id,
            ]))
            ->assertSessionHasNoErrors();
    }

    expect(Project::orderBy('id')->pluck('no_project')->all())
        ->toBe(['PRJ-001', 'PRJ-002']);
});

test('validasi PT Lama dan Klien Baru diterapkan di backend', function () {
    $tester = User::factory()->create();
    $company = TestingCompany::factory()->create();

    // PT Lama tanpa PT ditolak.
    $this->actingAs($tester)
        ->post(route('siswa.projects.store'), [
            'nama_project' => 'Tanpa PT',
            'kategori_pt' => Project::KATEGORI_PT_LAMA,
            'testing_company_id' => null,
            'tanggal_start' => '2026-12-01',
            'deadline' => '2026-12-31',
        ])
        ->assertSessionHasErrors('testing_company_id');

    // Klien Baru tanpa Notes ditolak.
    $this->actingAs($tester)
        ->post(route('siswa.projects.store'), [
            'nama_project' => 'Tanpa Notes',
            'kategori_pt' => Project::KATEGORI_KLIEN_BARU,
            'tanggal_start' => '2026-12-01',
            'deadline' => '2026-12-31',
        ])
        ->assertSessionHasErrors('notes');

    // Deadline sebelum tanggal mulai ditolak.
    $this->actingAs($tester)
        ->post(route('siswa.projects.store'), projectPayload([
            'nama_project' => 'Tanggal Salah',
            'testing_company_id' => $company->id,
            'tanggal_start' => '2026-12-31',
            'deadline' => '2026-12-01',
        ]))
        ->assertSessionHasErrors('deadline');

    // Format tanggal MM/DD/YYYY ditolak; standar aplikasi YYYY-MM-DD.
    $this->actingAs($tester)
        ->post(route('siswa.projects.store'), projectPayload([
            'nama_project' => 'Format Amerika',
            'testing_company_id' => $company->id,
            'tanggal_start' => '12/01/2026',
            'deadline' => '12/31/2026',
        ]))
        ->assertSessionHasErrors(['tanggal_start', 'deadline']);

    expect(Project::count())->toBe(0);

    // Klien Baru tersimpan dengan PT yang dibuat otomatis dari nama di Notes.
    $this->actingAs($tester)
        ->post(route('siswa.projects.store'), [
            'nama_project' => 'Project Klien Baru',
            'kategori_pt' => Project::KATEGORI_KLIEN_BARU,
            'testing_company_id' => $company->id,
            'tanggal_start' => '2026-12-01',
            'deadline' => '2026-12-31',
            'notes' => 'PT Calon Klien Jaya',
        ])
        ->assertSessionHasNoErrors();

    $project = Project::where('nama_project', 'Project Klien Baru')->firstOrFail();
    $companyKlien = TestingCompany::where('nama_pt', 'PT Calon Klien Jaya')->firstOrFail();

    expect($project->kategori_pt)->toBe(Project::KATEGORI_KLIEN_BARU)
        ->and($project->testing_company_id)->toBe($companyKlien->id)
        ->and($project->testingCompany->nama_pt)->toBe('PT Calon Klien Jaya')
        ->and($companyKlien->singkatan)->not->toBeEmpty();
});

test('klien baru memakai PT dari notes tanpa membuat duplikat', function () {
    $pm = User::factory()->pembimbing()->create();
    $tester = User::factory()->create();
    $companyExisting = TestingCompany::factory()->create(['nama_pt' => 'PT Tanimas']);

    // Nama PT yang sudah terdaftar dipakai ulang, bukan dibuat duplikat.
    $this->actingAs($tester)
        ->post(route('siswa.projects.store'), [
            'nama_project' => 'Project Klien Lama jadi Baru',
            'kategori_pt' => Project::KATEGORI_KLIEN_BARU,
            'tanggal_start' => '2026-12-01',
            'deadline' => '2026-12-31',
            'notes' => '  pt   tanimas  ',
        ])
        ->assertSessionHasNoErrors();

    $projectPertama = Project::where('nama_project', 'Project Klien Lama jadi Baru')->firstOrFail();

    expect($projectPertama->testing_company_id)->toBe($companyExisting->id)
        ->and(TestingCompany::whereRaw('LOWER(nama_pt) = ?', ['pt tanimas'])->count())->toBe(1);

    // Dua Project Klien Baru dengan nama PT baru yang sama hanya membuat satu PT.
    foreach (['Project Klien A', 'Project Klien B'] as $namaProject) {
        $this->actingAs($tester)
            ->post(route('siswa.projects.store'), [
                'nama_project' => $namaProject,
                'kategori_pt' => Project::KATEGORI_KLIEN_BARU,
                'tanggal_start' => '2026-12-01',
                'deadline' => '2026-12-31',
                'notes' => 'PT Mitra Baru',
            ])
            ->assertSessionHasNoErrors();
    }

    $projectA = Project::where('nama_project', 'Project Klien A')->firstOrFail();
    $projectB = Project::where('nama_project', 'Project Klien B')->firstOrFail();

    expect(TestingCompany::where('nama_pt', 'PT Mitra Baru')->count())->toBe(1)
        ->and($projectA->testing_company_id)->toBe($projectB->testing_company_id)
        ->and($projectA->testingCompany->nama_pt)->toBe('PT Mitra Baru');

    // Nama PT baru tanpa singkatan yang sama tetap membuat satu PT baru.
    $this->actingAs($tester)
        ->post(route('siswa.projects.store'), [
            'nama_project' => 'Project Klien Mirip',
            'kategori_pt' => Project::KATEGORI_KLIEN_BARU,
            'tanggal_start' => '2026-12-01',
            'deadline' => '2026-12-31',
            'notes' => 'PT Merapi Indah',
        ])
        ->assertSessionHasNoErrors();

    $projectMirip = Project::where('nama_project', 'Project Klien Mirip')->firstOrFail();

    expect($projectMirip->testingCompany->nama_pt)->toBe('PT Merapi Indah')
        ->and(TestingCompany::count())->toBe(3);
});

test('PM dapat mengubah project dan menghitung order selesai', function () {
    $pm = User::factory()->pembimbing()->create();
    $tester = User::factory()->create();
    $company = TestingCompany::factory()->create();
    $project = Project::factory()->create([
        'testing_company_id' => $company->id,
        'created_by' => $tester->id,
    ]);

    Order::factory()->create([
        'project_id' => $project->id,
        'testing_company_id' => $company->id,
        'status' => Order::STATUS_LIVE,
    ]);
    Order::factory()->create([
        'project_id' => $project->id,
        'testing_company_id' => $company->id,
        'status' => Order::STATUS_QC,
    ]);

    $this->actingAs($pm)
        ->get(route('pembimbing.projects.show', $project))
        ->assertOk()
        ->assertSee('1 / 2 selesai')
        ->assertSee('Edit Project')
        ->assertSee('Tutup Project');

    $this->actingAs($pm)
        ->put(route('pembimbing.projects.update', $project), [
            'nama_project' => 'Nama Project Diperbarui',
            'kategori_pt' => Project::KATEGORI_PT_LAMA,
            'testing_company_id' => $company->id,
            'tanggal_start' => '2026-12-02',
            'deadline' => '2027-01-15',
            'notes' => 'Catatan baru.',
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('pembimbing.projects.show', $project));

    expect($project->fresh()->nama_project)->toBe('Nama Project Diperbarui');

    // Edit project dari tabel daftar project kembali ke daftar project setelah disimpan.
    $this->actingAs($pm)
        ->get(route('pembimbing.projects.edit', ['project' => $project, 'kembali' => 'daftar']))
        ->assertOk()
        ->assertSee(route('pembimbing.projects.index'), false)
        ->assertSee('return_to', false);

    $this->actingAs($pm)
        ->put(route('pembimbing.projects.update', $project), [
            'nama_project' => 'Dari Daftar Project',
            'kategori_pt' => Project::KATEGORI_PT_LAMA,
            'testing_company_id' => $company->id,
            'tanggal_start' => '2026-12-02',
            'deadline' => '2027-01-15',
            'notes' => 'Catatan baru.',
            'return_to' => 'daftar',
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('pembimbing.projects.index'));
});

test('checklist order pada detail project memiliki pagination dan pilihan show', function () {
    $pm = User::factory()->pembimbing()->create();
    $tester = User::factory()->create();
    $company = TestingCompany::factory()->create();
    $project = Project::factory()->create([
        'testing_company_id' => $company->id,
        'created_by' => $tester->id,
    ]);

    foreach (range(1, 6) as $urutan) {
        Order::factory()->create([
            'project_id' => $project->id,
            'testing_company_id' => $company->id,
            'status' => Order::STATUS_LIVE,
        ]);
    }

    foreach ([
        'pembimbing.projects.show' => $pm,
        'siswa.projects.show' => $tester,
    ] as $routeName => $user) {
        $this->actingAs($user)
            ->get(route($routeName, [$project, 'show' => 5]))
            ->assertOk()
            ->assertSee('Show')
            ->assertSee('name="show"', false)
            ->assertSee('Menampilkan')
            ->assertSee('lh-pager', false)
            ->assertSee('6 / 6 selesai');

        $this->actingAs($user)
            ->get(route($routeName, [$project, 'show' => 5, 'page' => 2]))
            ->assertOk()
            ->assertSee('lh-pg num on">2', false)
            ->assertSee('6 / 6 selesai');
    }
});

test('project tidak dapat ditutup jika masih ada order belum selesai', function () {
    $pm = User::factory()->pembimbing()->create();
    $company = TestingCompany::factory()->create();
    $project = Project::factory()->create(['testing_company_id' => $company->id]);

    foreach ([Order::STATUS_ONGOING, Order::STATUS_COMMIT, Order::STATUS_DEV, Order::STATUS_QC] as $status) {
        Order::factory()->create([
            'project_id' => $project->id,
            'testing_company_id' => $company->id,
            'status' => $status,
        ]);
    }

    $this->actingAs($pm)
        ->get(route('pembimbing.projects.show', $project))
        ->assertOk()
        ->assertSee('Checklist Order')
        ->assertSee('0 / 4 selesai')
        ->assertDontSee('Project belum dapat ditutup sampai seluruh Order berstatus');

    $this->actingAs($pm)
        ->post(route('pembimbing.projects.status', $project), ['aksi' => 'tutup'])
        ->assertRedirect(route('pembimbing.projects.show', $project))
        ->assertSessionHas('error');

    expect($project->fresh()->status)->toBe(Project::STATUS_TERBUKA)
        ->and($project->fresh()->closed_at)->toBeNull();
});

test('kriteria selesai hanya status live dan isFinished tidak berubah', function () {
    $order = new Order(['status' => Order::STATUS_ONGOING]);

    foreach ([Order::STATUS_ONGOING, Order::STATUS_COMMIT, Order::STATUS_DEV, Order::STATUS_QC] as $status) {
        $order->status = $status;

        expect($order->isCompleted())->toBeFalse();
    }

    $order->status = Order::STATUS_LIVE;

    expect($order->isCompleted())->toBeTrue()
        ->and($order->isFinished())->toBeTrue();

    // Definisi isFinished() yang lama tetap: commit, dev, qc, live.
    foreach ([Order::STATUS_COMMIT, Order::STATUS_DEV, Order::STATUS_QC, Order::STATUS_LIVE] as $status) {
        $order->status = $status;

        expect($order->isFinished())->toBeTrue();
    }

    $order->status = Order::STATUS_ONGOING;

    expect($order->isFinished())->toBeFalse();
});

test('project dapat ditutup setelah seluruh order live dan project kosong juga boleh ditutup', function () {
    $pm = User::factory()->pembimbing()->create();
    $company = TestingCompany::factory()->create();
    $project = Project::factory()->create(['testing_company_id' => $company->id]);

    $orders = collect([
        Order::STATUS_ONGOING,
        Order::STATUS_COMMIT,
        Order::STATUS_QC,
    ])->map(fn (string $status) => Order::factory()->create([
        'project_id' => $project->id,
        'testing_company_id' => $company->id,
        'status' => $status,
    ]));

    foreach ($orders as $order) {
        $this->actingAs($pm)
            ->post(route('pembimbing.orders.status', $order), ['status' => Order::STATUS_LIVE])
            ->assertRedirect(route('pembimbing.orders.show', $order));
    }

    $this->actingAs($pm)
        ->get(route('pembimbing.projects.show', $project))
        ->assertOk()
        ->assertSee('3 / 3 selesai');

    $this->actingAs($pm)
        ->post(route('pembimbing.projects.status', $project), ['aksi' => 'tutup'])
        ->assertRedirect(route('pembimbing.projects.show', $project))
        ->assertSessionHas('success');

    expect($project->fresh()->status)->toBe(Project::STATUS_TERTUTUP)
        ->and($project->fresh()->closed_at)->not->toBeNull();

    // Project kosong boleh ditutup.
    $projectKosong = Project::factory()->create(['testing_company_id' => $company->id]);

    $this->actingAs($pm)
        ->post(route('pembimbing.projects.status', $projectKosong), ['aksi' => 'tutup'])
        ->assertSessionHas('success');

    expect($projectKosong->fresh()->isClosed())->toBeTrue();
});

test('PM dapat membuka kembali project yang sudah ditutup', function () {
    $pm = User::factory()->pembimbing()->create();
    $project = Project::factory()->tertutup()->create();

    $this->actingAs($pm)
        ->post(route('pembimbing.projects.status', $project), ['aksi' => 'buka'])
        ->assertRedirect(route('pembimbing.projects.show', $project))
        ->assertSessionHas('success');

    expect($project->fresh()->status)->toBe(Project::STATUS_TERBUKA)
        ->and($project->fresh()->closed_at)->toBeNull();

    // Membuka project yang sudah terbuka tidak mengubah apa pun.
    $this->actingAs($pm)
        ->post(route('pembimbing.projects.status', $project), ['aksi' => 'buka'])
        ->assertSessionHas('error');

    // Menutup project yang sudah tertutup ditolak.
    $projectTertutup = Project::factory()->tertutup()->create();

    $this->actingAs($pm)
        ->post(route('pembimbing.projects.status', $projectTertutup), ['aksi' => 'tutup'])
        ->assertSessionHas('error');

    expect($projectTertutup->fresh()->isClosed())->toBeTrue();
});

test('order hanya dapat memakai project milik PT yang sama', function () {
    $pm = User::factory()->pembimbing()->create();
    $companyA = TestingCompany::factory()->create();
    $companyB = TestingCompany::factory()->create();

    $projectA = Project::factory()->create(['testing_company_id' => $companyA->id]);
    $projectKlienBaru = Project::factory()->klienBaru()->create();
    $companyKlienBaru = $projectKlienBaru->testingCompany;

    // Project Current PT milik PT yang sama: berhasil.
    $this->actingAs($pm)
        ->post(route('pembimbing.orders.store'), projectOrderPayload($companyA, $projectA, [
            'feature' => 'Feature A',
        ]))
        ->assertSessionHasNoErrors();

    $order = Order::where('project_id', $projectA->id)->firstOrFail();

    $this->actingAs($pm)
        ->get(route('pembimbing.orders.show', $order))
        ->assertOk()
        ->assertSee($projectA->no_project)
        ->assertSee($projectA->nama_project);

    // Project Current PT milik PT lain: ditolak.
    $this->actingAs($pm)
        ->post(route('pembimbing.orders.store'), projectOrderPayload($companyB, $projectA, [
            'feature' => 'Feature B',
        ]))
        ->assertSessionHasErrors('testing_company_id');

    // Project Klien Baru milik PT lain: ditolak.
    $this->actingAs($pm)
        ->post(route('pembimbing.orders.store'), projectOrderPayload($companyB, $projectKlienBaru, [
            'feature' => 'Feature C',
        ]))
        ->assertSessionHasErrors('testing_company_id');

    expect(Order::where('project_id', $projectKlienBaru->id)->exists())->toBeFalse();

    // Project Klien Baru milik PT-nya sendiri: berhasil.
    $this->actingAs($pm)
        ->post(route('pembimbing.orders.store'), projectOrderPayload($companyKlienBaru, $projectKlienBaru, [
            'feature' => 'Feature E',
        ]))
        ->assertSessionHasNoErrors();

    $orderKlienBaru = Order::where('project_id', $projectKlienBaru->id)->firstOrFail();

    expect($orderKlienBaru->testing_company_id)->toBe($companyKlienBaru->id);

    // Order lama tanpa project tetap berfungsi.
    $this->actingAs($pm)
        ->post(route('pembimbing.orders.store'), projectOrderPayload($companyB, null, [
            'feature' => 'Feature D',
        ]))
        ->assertSessionHasNoErrors();

    $orderLama = Order::where('feature', 'Feature D')->firstOrFail();

    expect($orderLama->project_id)->toBeNull()
        ->and($orderLama->testing_company_id)->toBe($companyB->id);
});

test('PT klien baru dari notes muncul di dropdown perusahaan dan dapat dibuatkan order', function () {
    $pm = User::factory()->pembimbing()->create();

    $this->actingAs($pm)
        ->post(route('pembimbing.projects.store'), [
            'nama_project' => 'Project Klien Baru PM',
            'kategori_pt' => Project::KATEGORI_KLIEN_BARU,
            'tanggal_start' => '2026-12-01',
            'deadline' => '2026-12-31',
            'notes' => 'PT Pelanggan Baru',
        ])
        ->assertSessionHasNoErrors();

    $project = Project::where('nama_project', 'Project Klien Baru PM')->firstOrFail();
    $company = $project->testingCompany;

    expect($company)->not->toBeNull()
        ->and($company->nama_pt)->toBe('PT Pelanggan Baru');

    $this->actingAs($pm)
        ->get(route('pembimbing.orders.create'))
        ->assertOk()
        ->assertSee('PT Pelanggan Baru ('.strtoupper($company->singkatan).')')
        ->assertSee($project->no_project);

    $this->actingAs($pm)
        ->post(route('pembimbing.orders.store'), projectOrderPayload($company, $project))
        ->assertSessionHasNoErrors();

    expect(Order::where('project_id', $project->id)->where('testing_company_id', $company->id)->exists())->toBeTrue();

    // Ubah Notes ke nama PT yang sudah ada: Project memakai PT yang sama, tanpa duplikat.
    $companyLain = TestingCompany::factory()->create(['nama_pt' => 'PT Sudah Ada']);

    $this->actingAs($pm)
        ->put(route('pembimbing.projects.update', $project), [
            'nama_project' => 'Project Klien Baru PM',
            'kategori_pt' => Project::KATEGORI_KLIEN_BARU,
            'tanggal_start' => '2026-12-01',
            'deadline' => '2026-12-31',
            'notes' => 'PT Sudah Ada',
        ])
        ->assertSessionHasNoErrors();

    expect($project->fresh()->testing_company_id)->toBe($companyLain->id)
        ->and(TestingCompany::where('nama_pt', 'PT Sudah Ada')->count())->toBe(1);
});

test('dropdown project di form order menampilkan nama calon klien dari notes', function () {
    $pm = User::factory()->pembimbing()->create();
    $company = TestingCompany::factory()->create(['nama_pt' => 'PT Sumber Makmur']);
    $projectPtLama = Project::factory()->create([
        'no_project' => 'PRJ-003',
        'nama_project' => 'Project Lama',
        'testing_company_id' => $company->id,
    ]);
    $projectKlienBaru = Project::factory()->klienBaru()->create([
        'no_project' => 'PRJ-001',
        'nama_project' => 'Project Baru',
        'notes' => 'PT Calon Klien Jaya',
    ]);

    $this->actingAs($pm)
        ->get(route('pembimbing.orders.create'))
        ->assertOk()
        ->assertSee('PRJ-003 · Project Lama · PT Sumber Makmur')
        ->assertSee('PRJ-001 · Project Baru · PT Calon Klien Jaya (Klien Baru)');

    $order = Order::factory()->create([
        'project_id' => $projectKlienBaru->id,
        'testing_company_id' => $company->id,
        'created_by' => $pm->id,
    ]);

    $this->actingAs($pm)
        ->get(route('pembimbing.orders.edit', $order))
        ->assertOk()
        ->assertSee('PRJ-001 · Project Baru · PT Calon Klien Jaya (Klien Baru)');
});

test('pilihan project di form order memuat penanda PT dan kategori untuk penyaringan', function () {
    $pm = User::factory()->pembimbing()->create();
    $companyA = TestingCompany::factory()->create();
    $companyB = TestingCompany::factory()->create();
    $projectA = Project::factory()->create(['testing_company_id' => $companyA->id]);
    $projectB = Project::factory()->create(['testing_company_id' => $companyB->id]);
    $projectKlienBaru = Project::factory()->klienBaru()->create();
    $companyKlienBaru = $projectKlienBaru->testingCompany;

    $this->actingAs($pm)
        ->get(route('pembimbing.orders.create'))
        ->assertOk()
        ->assertSee('data-company-id="'.$companyA->id.'"', false)
        ->assertSee('data-company-id="'.$companyB->id.'"', false)
        ->assertSee('data-company-id="'.$companyKlienBaru->id.'"', false)
        ->assertDontSee('data-company-id=""', false)
        ->assertSee('data-klien-baru="1"', false)
        ->assertSee($projectA->no_project)
        ->assertSee($projectB->no_project)
        ->assertSee($projectKlienBaru->no_project);
});

test('kategori PT Lama tampil sebagai Current PT', function () {
    $pm = User::factory()->pembimbing()->create();
    $project = Project::factory()->create(['testing_company_id' => TestingCompany::factory()->create()->id]);

    $this->actingAs($pm)
        ->get(route('pembimbing.projects.index'))
        ->assertOk()
        ->assertSee('Current PT')
        ->assertDontSee('PT Lama');

    expect($project->kategoriLabel())->toBe('Current PT')
        ->and(Project::kategoriOptions()[Project::KATEGORI_PT_LAMA])->toBe('Current PT');
});

test('project tertutup tidak dapat dipilih untuk order baru atau pemindahan project', function () {
    $pm = User::factory()->pembimbing()->create();
    $company = TestingCompany::factory()->create();
    $projectTertutup = Project::factory()->tertutup()->create(['testing_company_id' => $company->id]);
    $projectLain = Project::factory()->create(['testing_company_id' => $company->id]);

    $this->actingAs($pm)
        ->post(route('pembimbing.orders.store'), projectOrderPayload($company, $projectTertutup))
        ->assertSessionHasErrors('project_id');

    expect(Order::count())->toBe(0);

    $order = Order::factory()->create([
        'project_id' => $projectLain->id,
        'testing_company_id' => $company->id,
        'modul' => 'Modul A',
        'feature' => 'Feature A',
    ]);

    $this->actingAs($pm)
        ->put(route('pembimbing.orders.update', $order), projectOrderPayload($company, $projectTertutup))
        ->assertSessionHasErrors('project_id');

    expect($order->fresh()->project_id)->toBe($projectLain->id);
});

test('order pada project tertutup tetap dapat diubah jika project tidak diganti', function () {
    $pm = User::factory()->pembimbing()->create();
    $company = TestingCompany::factory()->create();
    $project = Project::factory()->tertutup()->create(['testing_company_id' => $company->id]);
    $order = Order::factory()->create([
        'project_id' => $project->id,
        'testing_company_id' => $company->id,
        'modul' => 'Modul Lama',
    ]);

    $this->actingAs($pm)
        ->put(route('pembimbing.orders.update', $order), projectOrderPayload($company, $project, [
            'modul' => 'Modul Baru',
        ]))
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('pembimbing.orders.show', $order));

    expect($order->fresh()->modul)->toBe('Modul Baru')
        ->and($order->fresh()->project_id)->toBe($project->id);
});

test('order yang dibuka kembali pada project tertutup tetap membuat project tertutup sampai PM membukanya', function () {
    $pm = User::factory()->pembimbing()->create();
    $company = TestingCompany::factory()->create();
    $project = Project::factory()->tertutup()->create(['testing_company_id' => $company->id]);
    $order = Order::factory()->create([
        'project_id' => $project->id,
        'testing_company_id' => $company->id,
        'status' => Order::STATUS_LIVE,
        'modul' => 'Modul Lama',
        'feature' => 'Feature Lama',
        'laporan_testing' => 'Penjelasan lama.',
        'level' => 'Level 2',
        'priority' => 'Medium',
        'deadline' => '2026-12-31',
    ]);

    $this->actingAs($pm)
        ->get(route('pembimbing.orders.reopen.edit', $order))
        ->assertOk()
        ->assertSee($project->no_project);

    $this->actingAs($pm)
        ->post(route('pembimbing.orders.reopen', $order), projectOrderPayload($company, $project))
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('pembimbing.orders.show', $order));

    expect($order->fresh()->status)->toBe(Order::STATUS_ONGOING)
        ->and($order->fresh()->project_id)->toBe($project->id)
        ->and($project->fresh()->status)->toBe(Project::STATUS_TERTUTUP)
        ->and($project->fresh()->closed_at)->not->toBeNull();

    $this->actingAs($pm)
        ->get(route('pembimbing.projects.show', $project))
        ->assertOk()
        ->assertSee('0 / 1 selesai')
        ->assertSee('dibuka kembali')
        ->assertSee('Buka Kembali Project');

    // Project tetap tidak dapat ditutup ulang selama order belum live.
    $this->actingAs($pm)
        ->post(route('pembimbing.projects.status', $project), ['aksi' => 'tutup'])
        ->assertSessionHas('error');
});

test('admin hanya dapat melihat project tanpa aksi membuat mengubah membuka atau menutup', function () {
    $admin = User::factory()->admin()->create();
    $pm = User::factory()->pembimbing()->create();
    $company = TestingCompany::factory()->create();
    $project = Project::factory()->create([
        'testing_company_id' => $company->id,
        'nama_project' => 'Project Admin Lihat',
    ]);

    $this->actingAs($admin)
        ->get(route('pembimbing.projects.index'))
        ->assertOk()
        ->assertSee('Project Admin Lihat')
        ->assertDontSee('Buat Project');

    $this->actingAs($admin)
        ->get(route('pembimbing.projects.show', $project))
        ->assertOk()
        ->assertSee('Project Admin Lihat')
        ->assertDontSee('Edit Project')
        ->assertDontSee('Tutup Project')
        ->assertDontSee('Buka Kembali Project')
        ->assertDontSee('Hapus Project');

    $this->actingAs($admin)
        ->get(route('pembimbing.projects.edit', $project))
        ->assertForbidden();

    $this->actingAs($admin)
        ->put(route('pembimbing.projects.update', $project), [
            'nama_project' => 'Diubah Admin',
            'kategori_pt' => Project::KATEGORI_PT_LAMA,
            'testing_company_id' => $company->id,
            'tanggal_start' => '2026-12-01',
            'deadline' => '2026-12-31',
        ])
        ->assertForbidden();

    $this->actingAs($admin)
        ->post(route('pembimbing.projects.status', $project), ['aksi' => 'tutup'])
        ->assertForbidden();

    $this->actingAs($admin)
        ->delete(route('pembimbing.projects.destroy', $project))
        ->assertForbidden();

    $this->actingAs($admin)
        ->get(route('siswa.projects.create'))
        ->assertForbidden();

    $this->actingAs($admin)
        ->post(route('siswa.projects.store'), projectPayload([
            'nama_project' => 'Dibuat Admin',
            'testing_company_id' => $company->id,
        ]))
        ->assertForbidden();

    expect($project->fresh()->nama_project)->toBe('Project Admin Lihat')
        ->and($project->fresh()->status)->toBe(Project::STATUS_TERBUKA)
        ->and(Project::where('nama_project', 'Dibuat Admin')->exists())->toBeFalse();

    // PM tetap dapat mengelola.
    $this->actingAs($pm)
        ->get(route('pembimbing.projects.edit', $project))
        ->assertOk();
});

test('tester dapat mengubah project siapa pun tetapi hanya dapat menghapus project miliknya sendiri', function () {
    $tester = User::factory()->create();
    $testerLain = User::factory()->create();
    $pm = User::factory()->pembimbing()->create();
    $company = TestingCompany::factory()->create();
    $project = Project::factory()->create([
        'nama_project' => 'Project Awal',
        'testing_company_id' => $company->id,
        'created_by' => $tester->id,
    ]);

    $this->actingAs($tester)
        ->get(route('siswa.projects.index'))
        ->assertOk()
        ->assertSee(route('siswa.projects.edit', ['project' => $project, 'kembali' => 'daftar']), false)
        ->assertSee('Konfirmasi Hapus Project');

    $this->actingAs($tester)
        ->get(route('siswa.projects.show', $project))
        ->assertOk()
        ->assertSee('Edit Project')
        ->assertSee('Hapus Project')
        ->assertSee(route('siswa.projects.destroy', $project), false);

    $this->actingAs($tester)
        ->get(route('siswa.projects.edit', $project))
        ->assertOk()
        ->assertSee('Edit Project');

    $this->actingAs($tester)
        ->put(route('siswa.projects.update', $project), projectPayload([
            'nama_project' => 'Diubah Tester',
            'testing_company_id' => $company->id,
        ]))
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('siswa.projects.show', $project));

    expect($project->fresh()->nama_project)->toBe('Diubah Tester');

    // Edit project dari tabel daftar project kembali ke daftar project setelah disimpan.
    $this->actingAs($tester)
        ->get(route('siswa.projects.edit', ['project' => $project, 'kembali' => 'daftar']))
        ->assertOk()
        ->assertSee(route('siswa.projects.index'), false)
        ->assertSee('return_to', false);

    $this->actingAs($tester)
        ->put(route('siswa.projects.update', $project), array_merge(
            projectPayload(['testing_company_id' => $company->id]),
            ['return_to' => 'daftar'],
        ))
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('siswa.projects.index'));

    $this->actingAs($tester)
        ->get(route('pembimbing.projects.edit', $project))
        ->assertForbidden();

    $this->actingAs($tester)
        ->post(route('pembimbing.projects.status', $project), ['aksi' => 'tutup'])
        ->assertForbidden();

    $this->actingAs($tester)
        ->delete(route('pembimbing.projects.destroy', $project))
        ->assertForbidden();

    expect(Route::has('siswa.projects.destroy'))->toBeTrue()
        ->and(Route::has('pembimbing.projects.destroy'))->toBeTrue();

    // Hapus project milik tester yang belum memiliki order.
    $this->actingAs($tester)
        ->delete(route('siswa.projects.destroy', $project))
        ->assertRedirect(route('siswa.projects.index'))
        ->assertSessionHas('success');

    expect(Project::find($project->id))->toBeNull();

    // Project buatan PM dapat diubah tester, tetapi tidak dapat dihapus.
    $projectPm = Project::factory()->create([
        'nama_project' => 'Project PM',
        'testing_company_id' => $company->id,
        'created_by' => $pm->id,
    ]);

    $this->actingAs($tester)
        ->get(route('siswa.projects.index'))
        ->assertOk()
        ->assertSee('Project PM')
        ->assertSee(route('siswa.projects.edit', ['project' => $projectPm, 'kembali' => 'daftar']), false)
        ->assertDontSee('Konfirmasi Hapus Project');

    $this->actingAs($tester)
        ->get(route('siswa.projects.show', $projectPm))
        ->assertOk()
        ->assertSee('Edit Project')
        ->assertDontSee('Hapus Project');

    $this->actingAs($tester)
        ->get(route('siswa.projects.edit', $projectPm))
        ->assertOk()
        ->assertSee('Edit Project');

    $this->actingAs($tester)
        ->put(route('siswa.projects.update', $projectPm), projectPayload([
            'nama_project' => 'Diubah Tester',
            'testing_company_id' => $company->id,
        ]))
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('siswa.projects.show', $projectPm));

    expect($projectPm->fresh()->nama_project)->toBe('Diubah Tester');

    $this->actingAs($tester)
        ->delete(route('siswa.projects.destroy', $projectPm))
        ->assertForbidden();

    expect(Project::find($projectPm->id))->not->toBeNull();

    // Project milik tester lain dapat diubah tetapi tidak dapat dihapus.
    $projectLain = Project::factory()->create([
        'nama_project' => 'Project Tester Lain',
        'testing_company_id' => $company->id,
        'created_by' => $testerLain->id,
    ]);

    $this->actingAs($tester)
        ->get(route('siswa.projects.edit', $projectLain))
        ->assertOk();

    $this->actingAs($tester)
        ->put(route('siswa.projects.update', $projectLain), projectPayload([
            'nama_project' => 'Diubah Tester Lain',
            'testing_company_id' => $company->id,
        ]))
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('siswa.projects.show', $projectLain));

    $this->actingAs($tester)
        ->delete(route('siswa.projects.destroy', $projectLain))
        ->assertForbidden();

    expect(Project::find($projectLain->id))->not->toBeNull();

    // Project milik tester yang masih memiliki Order tidak dapat dihapus.
    $projectBerisiOrder = Project::factory()->create([
        'testing_company_id' => $company->id,
        'created_by' => $tester->id,
    ]);

    Order::factory()->create([
        'project_id' => $projectBerisiOrder->id,
        'testing_company_id' => $company->id,
    ]);

    $this->actingAs($tester)
        ->delete(route('siswa.projects.destroy', $projectBerisiOrder))
        ->assertRedirect(route('siswa.projects.show', $projectBerisiOrder))
        ->assertSessionHas('error');

    expect(Project::find($projectBerisiOrder->id))->not->toBeNull();
});

test('edit project tidak menyimpan jika tidak ada perubahan', function () {
    $pm = User::factory()->pembimbing()->create();
    $tester = User::factory()->create();
    $company = TestingCompany::factory()->create();
    $project = Project::factory()->create([
        'nama_project' => 'Project Tetap',
        'testing_company_id' => $company->id,
        'kategori_pt' => Project::KATEGORI_PT_LAMA,
        'tanggal_start' => '2026-12-01',
        'deadline' => '2026-12-31',
        'notes' => 'Catatan tetap.',
        'created_by' => $tester->id,
    ]);

    $payload = [
        'nama_project' => 'Project Tetap',
        'kategori_pt' => Project::KATEGORI_PT_LAMA,
        'testing_company_id' => $company->id,
        'tanggal_start' => '2026-12-01',
        'deadline' => '2026-12-31',
        'notes' => 'Catatan tetap.',
    ];

    $project->forceFill(['updated_at' => now()->subDay()])->saveQuietly();
    $updatedAt = $project->fresh()->updated_at->toDateTimeString();

    $this->actingAs($pm)
        ->from(route('pembimbing.projects.edit', $project))
        ->put(route('pembimbing.projects.update', $project), $payload)
        ->assertRedirect(route('pembimbing.projects.edit', $project));

    $this->actingAs($tester)
        ->from(route('siswa.projects.edit', $project))
        ->put(route('siswa.projects.update', $project), $payload)
        ->assertRedirect(route('siswa.projects.edit', $project));

    expect($project->fresh()->updated_at->toDateTimeString())->toBe($updatedAt);
});

test('pm dapat menghapus project yang belum memiliki order', function () {
    $pm = User::factory()->pembimbing()->create();
    $project = Project::factory()->create(['nama_project' => 'Project Kosong']);

    $this->actingAs($pm)
        ->get(route('pembimbing.projects.index'))
        ->assertOk()
        ->assertSee(route('pembimbing.projects.destroy', $project), false);

    $this->actingAs($pm)
        ->get(route('pembimbing.projects.show', $project))
        ->assertOk()
        ->assertSee('Hapus Project');

    $this->actingAs($pm)
        ->delete(route('pembimbing.projects.destroy', $project))
        ->assertRedirect(route('pembimbing.projects.index'))
        ->assertSessionHas('success');

    expect(Project::find($project->id))->toBeNull();
});

test('pm tidak dapat menghapus project yang masih memiliki order', function () {
    $pm = User::factory()->pembimbing()->create();
    $company = TestingCompany::factory()->create();
    $project = Project::factory()->create(['testing_company_id' => $company->id]);

    Order::factory()->create([
        'project_id' => $project->id,
        'testing_company_id' => $company->id,
    ]);

    $this->actingAs($pm)
        ->delete(route('pembimbing.projects.destroy', $project))
        ->assertRedirect(route('pembimbing.projects.show', $project))
        ->assertSessionHas('error');

    expect(Project::find($project->id))->not->toBeNull();
});

test('PT yang masih memiliki project tidak dapat dihapus', function () {
    $pm = User::factory()->pembimbing()->create();
    $company = TestingCompany::factory()->create();
    $project = Project::factory()->create(['testing_company_id' => $company->id]);

    $this->actingAs($pm)
        ->delete(route('pembimbing.testing.company.destroy', $company))
        ->assertRedirect(route('pembimbing.testing.index'))
        ->assertSessionHas('error');

    expect($company->fresh())->not->toBeNull();

    $project->update(['testing_company_id' => null]);

    $this->actingAs($pm)
        ->delete(route('pembimbing.testing.company.destroy', $company))
        ->assertSessionHas('success');

    expect($company->fresh())->toBeNull();
});

test('perubahan project pada order tercatat di riwayat order', function () {
    $pm = User::factory()->pembimbing()->create();
    $company = TestingCompany::factory()->create();
    $project = Project::factory()->create(['testing_company_id' => $company->id]);
    $order = Order::factory()->create([
        'project_id' => null,
        'testing_company_id' => $company->id,
        'modul' => 'Modul Lama',
    ]);

    $this->actingAs($pm)
        ->put(route('pembimbing.orders.update', $order), projectOrderPayload($company, $project))
        ->assertSessionHasNoErrors();

    expect($order->fresh()->project_id)->toBe($project->id);

    $history = $order->fresh()->histories()->where('field', 'project_id')->first();

    expect($history)->not->toBeNull()
        ->and($history->new_value)->toContain($project->no_project)
        ->and($history->description)->toContain('Project order diubah');
});

test('dropdown project pada form order menampilkan project terbuka dan menyembunyikan project tertutup', function () {
    $pm = User::factory()->pembimbing()->create();
    $company = TestingCompany::factory()->create();
    $projectTerbuka = Project::factory()->create(['testing_company_id' => $company->id]);
    $projectTertutup = Project::factory()->tertutup()->create(['testing_company_id' => $company->id]);
    $order = Order::factory()->create([
        'project_id' => $projectTerbuka->id,
        'testing_company_id' => $company->id,
    ]);

    // Form Buat Order.
    $this->actingAs($pm)
        ->get(route('pembimbing.orders.create'))
        ->assertOk()
        ->assertSee($projectTerbuka->no_project)
        ->assertDontSee($projectTertutup->no_project);

    // Form Ubah Order.
    $this->actingAs($pm)
        ->get(route('pembimbing.orders.edit', $order))
        ->assertOk()
        ->assertSee($projectTerbuka->no_project)
        ->assertDontSee($projectTertutup->no_project);

    // Form Buka Kembali Order menampilkan project order saat ini meski sudah tertutup.
    $orderTertutup = Order::factory()->create([
        'project_id' => $projectTertutup->id,
        'testing_company_id' => $company->id,
        'status' => Order::STATUS_LIVE,
    ]);

    $this->actingAs($pm)
        ->get(route('pembimbing.orders.reopen.edit', $orderTertutup))
        ->assertOk()
        ->assertSee($projectTerbuka->no_project)
        ->assertSee($projectTertutup->no_project);
});

test('admin dapat melihat daftar dan detail project dari menu siswa dan pembimbing', function () {
    $admin = User::factory()->admin()->create();
    $project = Project::factory()->create(['nama_project' => 'Project Admin Lihat']);

    $this->actingAs($admin)
        ->get(route('siswa.projects.index'))
        ->assertOk()
        ->assertSee('Project Admin Lihat');

    $this->actingAs($admin)
        ->get(route('siswa.projects.show', $project))
        ->assertOk()
        ->assertSee('Project Admin Lihat')
        ->assertDontSee('Tutup Project');
});

test('PM dapat membuat project dari menu project', function () {
    $pm = User::factory()->pembimbing()->create();
    $company = TestingCompany::factory()->create();

    $this->actingAs($pm)
        ->get(route('pembimbing.projects.index'))
        ->assertOk()
        ->assertSee('Buat Project')
        ->assertSee(route('pembimbing.projects.create'), false);

    $this->actingAs($pm)
        ->get(route('pembimbing.projects.create'))
        ->assertOk()
        ->assertSee('Buat Project')
        ->assertSee(route('pembimbing.projects.store'), false);

    $this->actingAs($pm)
        ->post(route('pembimbing.projects.store'), projectPayload([
            'nama_project' => 'Project Buatan PM',
            'testing_company_id' => $company->id,
        ]))
        ->assertSessionHasNoErrors();

    $project = Project::where('nama_project', 'Project Buatan PM')->firstOrFail();

    expect($project->no_project)->toBe('PRJ-001')
        ->and($project->status)->toBe(Project::STATUS_TERBUKA)
        ->and($project->created_by)->toBe($pm->id);

    // Tester tidak dapat mengakses form buat project milik PM.
    $tester = User::factory()->create();

    $this->actingAs($tester)
        ->get(route('pembimbing.projects.create'))
        ->assertForbidden();

    $this->actingAs($tester)
        ->post(route('pembimbing.projects.store'), projectPayload(['testing_company_id' => $company->id]))
        ->assertForbidden();
});

test('checklist order pada detail project PM memiliki aksi detail edit dan hapus', function () {
    $pm = User::factory()->pembimbing()->create();
    $tester = User::factory()->create();
    $company = TestingCompany::factory()->create();
    $project = Project::factory()->create(['testing_company_id' => $company->id]);
    $order = Order::factory()->create([
        'project_id' => $project->id,
        'testing_company_id' => $company->id,
    ]);

    $this->actingAs($pm)
        ->get(route('pembimbing.projects.show', $project))
        ->assertOk()
        ->assertSee('Aksi')
        ->assertSee(route('pembimbing.orders.show', ['order' => $order, 'kembali' => 'project']), false)
        ->assertSee(route('pembimbing.orders.edit', ['order' => $order, 'kembali' => 'project']), false)
        ->assertSee(route('pembimbing.projects.orders.destroy', [$project, $order]), false);

    // Detail order dari checklist project kembali ke tab checklist project.
    $this->actingAs($pm)
        ->get(route('pembimbing.orders.show', ['order' => $order, 'kembali' => 'project']))
        ->assertOk()
        ->assertSee(route('pembimbing.projects.show', $project).'#checklist', false);

    // Tanpa penanda project, detail order tetap kembali ke menu Bug / Request.
    $this->actingAs($pm)
        ->get(route('pembimbing.orders.show', $order))
        ->assertOk()
        ->assertSee(route('pembimbing.orders.index'), false);

    // Edit order dari tabel project kembali ke detail order setelah disimpan.
    $this->actingAs($pm)
        ->get(route('pembimbing.orders.edit', ['order' => $order, 'kembali' => 'project']))
        ->assertOk()
        ->assertSee(route('pembimbing.projects.show', $project).'#checklist', false)
        ->assertSee('return_to', false);

    $this->actingAs($pm)
        ->put(route('pembimbing.orders.update', $order), array_merge(
            projectOrderPayload($company, $project),
            ['return_to' => 'project', 'modul' => 'Modul Diperbarui'],
        ))
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('pembimbing.orders.show', ['order' => $order, 'kembali' => 'project']));

    // Tanpa penanda project, tombol kembali edit order menuju daftar Bug / Request,
    // sedangkan simpan dengan perubahan tetap menuju detail order.
    $this->actingAs($pm)
        ->get(route('pembimbing.orders.edit', $order))
        ->assertOk()
        ->assertDontSee('return_to', false)
        ->assertSee('Kembali ke daftar order')
        ->assertSee('href="'.route('pembimbing.orders.index').'"', false)
        ->assertDontSee('Kembali ke detail order');

    $this->actingAs($pm)
        ->put(route('pembimbing.orders.update', $order), array_merge(
            projectOrderPayload($company, $project),
            ['modul' => 'Modul Diperbarui', 'priority' => 'High'],
        ))
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('pembimbing.orders.show', $order));

    // Hapus order dari checklist project hanya melepas order dari project.
    $this->actingAs($pm)
        ->delete(route('pembimbing.projects.orders.destroy', [$project, $order]))
        ->assertRedirect(route('pembimbing.projects.show', $project))
        ->assertSessionHas('success');

    expect(Order::find($order->id))->not->toBeNull()
        ->and($order->fresh()->project_id)->toBeNull();

    // Order tetap tampil di menu Bug / Request.
    $this->actingAs($pm)
        ->get(route('pembimbing.orders.index', ['jenis' => 'bug', 'cari' => $order->no_order]))
        ->assertOk()
        ->assertSee($order->no_order)
        ->assertSee('Modul Diperbarui');

    // Tester hanya melihat nomor order tanpa aksi detail edit hapus.
    $orderLain = Order::factory()->create([
        'project_id' => $project->id,
        'testing_company_id' => $company->id,
    ]);

    $this->actingAs($tester)
        ->get(route('siswa.projects.show', $project))
        ->assertOk()
        ->assertDontSee(route('pembimbing.orders.edit', $orderLain), false)
        ->assertDontSee(route('pembimbing.projects.orders.destroy', [$project, $orderLain]), false)
        ->assertDontSee('Aksi');

    $this->actingAs($tester)
        ->delete(route('pembimbing.projects.orders.destroy', [$project, $orderLain]))
        ->assertForbidden();

    expect($orderLain->fresh()->project_id)->toBe($project->id);
});

test('menu project tampil di seluruh halaman tester', function () {
    $tester = User::factory()->create();
    $project = Project::factory()->create();
    $projectUrl = route('siswa.projects.index');

    foreach ([
        route('siswa.dashboard'),
        route('siswa.laporan'),
        route('siswa.saran.index'),
        route('siswa.testing.index'),
        route('siswa.projects.index'),
        route('siswa.projects.show', $project),
    ] as $url) {
        $this->actingAs($tester)
            ->get($url)
            ->assertOk()
            ->assertSee($projectUrl, false);
    }

    // PM juga melihat menu Project di halaman dashboard.
    $pm = User::factory()->pembimbing()->create();

    $this->actingAs($pm)
        ->get(route('pembimbing.dashboard'))
        ->assertOk()
        ->assertSee(route('pembimbing.projects.index'), false);
});

test('daftar order PM dapat difilter berdasarkan project', function () {
    $pm = User::factory()->pembimbing()->create();
    $company = TestingCompany::factory()->create();
    $projectA = Project::factory()->create(['testing_company_id' => $company->id]);
    $projectB = Project::factory()->create(['testing_company_id' => $company->id]);

    Order::factory()->create([
        'project_id' => $projectA->id,
        'testing_company_id' => $company->id,
        'modul' => 'Modul Project A',
    ]);
    Order::factory()->create([
        'project_id' => $projectB->id,
        'testing_company_id' => $company->id,
        'modul' => 'Modul Project B',
    ]);
    Order::factory()->create([
        'project_id' => null,
        'testing_company_id' => $company->id,
        'modul' => 'Modul Tanpa Project',
    ]);

    $this->actingAs($pm)
        ->get(route('pembimbing.orders.index', ['jenis' => 'bug', 'project' => $projectA->id]))
        ->assertOk()
        ->assertSee('Modul Project A')
        ->assertDontSee('Modul Project B')
        ->assertDontSee('Modul Tanpa Project');
});
