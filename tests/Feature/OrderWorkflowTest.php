<?php

use App\Models\CatatanSaran;
use App\Models\Laporan;
use App\Models\Modul;
use App\Models\Order;
use App\Models\OrderComment;
use App\Models\OrderProgressLog;
use App\Models\SaranPerbaikan;
use App\Models\Testing;
use App\Models\TestingCompany;
use App\Models\User;
use App\Models\WeeklyMeeting;
use App\Support\Evidence;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutVite();
});

function buatTemuan(User $siswa, TestingCompany $company): Testing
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
        'approval_status' => Testing::APPROVAL_PENDING,
        'tester_name' => $siswa->name,
        'date_found' => now()->toDateString(),
    ]);
}

test('halaman temuan tidak lagi menampilkan kartu master modul', function () {
    $pm = User::factory()->pembimbing()->create();

    $this->actingAs($pm)
        ->get(route('pembimbing.temuan.index'))
        ->assertOk()
        ->assertDontSee('Master Modul')
        ->assertDontSee('Tambah Modul')
        ->assertSee('Daftar Temuan');
});

test('PM dapat menambahkan modul dari halaman laporan testing', function () {
    $pm = User::factory()->pembimbing()->create();

    $this->actingAs($pm)
        ->get(route('pembimbing.testing.index'))
        ->assertOk()
        ->assertSee('Tambah Modul');

    $this->actingAs($pm)
        ->from(route('pembimbing.testing.index'))
        ->post(route('pembimbing.modul.store'), ['nama' => 'Modul Testing'])
        ->assertRedirect(route('pembimbing.testing.index'));

    expect(Modul::where('nama', 'Modul Testing')->exists())->toBeTrue();
});

test('PM dapat menambah dan menghapus modul dari halaman buat order', function () {
    $pm = User::factory()->pembimbing()->create();
    $modul = Modul::factory()->create(['nama' => 'Modul Order']);

    $this->actingAs($pm)
        ->get(route('pembimbing.orders.create'))
        ->assertOk()
        ->assertSee('Tambah Modul')
        ->assertSee('id="modul-options"', false)
        ->assertSee('id="modul-search"', false)
        ->assertSee('#modul-options li[hidden]', false)
        ->assertSee('form-tambah-modul', false)
        ->assertSee('form-hapus-modul-'.$modul->id, false)
        ->assertSee('Modul Order')
        ->assertDontSee('Modul baru bisa ditambahkan dari halaman Temuan Tester.');

    $this->actingAs($pm)
        ->from(route('pembimbing.orders.create'))
        ->post(route('pembimbing.modul.store'), ['nama' => 'Modul Baru Order'])
        ->assertRedirect(route('pembimbing.orders.create'))
        ->assertSessionHas('success');

    expect(Modul::where('nama', 'Modul Baru Order')->exists())->toBeTrue();

    $this->actingAs($pm)
        ->from(route('pembimbing.orders.create'))
        ->delete(route('pembimbing.modul.destroy', $modul))
        ->assertRedirect(route('pembimbing.orders.create'))
        ->assertSessionHas('success');

    expect(Modul::where('nama', 'Modul Order')->exists())->toBeFalse();
});

test('admin dapat membuat akun programmer', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->post(route('admin.user.store'), [
            'name' => 'Programmer Baru',
            'username' => 'progbaru',
            'password' => 'password123',
            'role' => 'programmer',
            'kelompok' => null,
        ])
        ->assertRedirect(route('admin.user.index'));

    expect(User::where('username', 'progbaru')->first()?->role)
        ->toBe('programmer');

    $this->actingAs($admin)
        ->get(route('admin.user.index'))
        ->assertOk()
        ->assertSee('Programmer Baru');
});

test('role guru sudah dihapus dari sistem', function () {
    $admin = User::factory()->admin()->create();

    // Role guru tidak lagi bisa dipilih saat admin membuat akun.
    $this->actingAs($admin)
        ->post(route('admin.user.store'), [
            'name' => 'Akun Guru',
            'username' => 'akunguru',
            'password' => 'password123',
            'role' => 'guru',
            'kelompok' => null,
        ])
        ->assertSessionHasErrors('role');

    expect(User::where('username', 'akunguru')->exists())->toBeFalse();

    // Halaman guru sudah tidak ada.
    $this->actingAs($admin)
        ->get('/guru/dashboard')
        ->assertNotFound();
});

test('kelola user mendukung pencarian dan pilihan jumlah data', function () {
    $admin = User::factory()->admin()->create();

    User::factory()->create(['name' => 'Tester Dicari', 'username' => 'testerdicari']);
    User::factory()->count(3)->create();

    $this->actingAs($admin)
        ->get(route('admin.user.index', ['search' => 'testerdicari']))
        ->assertOk()
        ->assertSee('Tester Dicari')
        ->assertViewHas('userList', fn ($userList) => $userList->total() === 1);

    $this->actingAs($admin)
        ->get(route('admin.user.index', ['show' => 25]))
        ->assertOk()
        ->assertViewHas('userList', fn ($userList) => $userList->perPage() === 25);
});

test('halaman kelola user menampilkan 10 data per halaman', function () {
    $admin = User::factory()->admin()->create();

    User::factory()->count(11)->create();

    $this->actingAs($admin)
        ->get(route('admin.user.index'))
        ->assertOk()
        ->assertViewHas('userList', function ($userList) {
            return $userList->perPage() === 10
                && $userList->count() === 10
                && $userList->total() === 11
                && $userList->lastPage() === 2;
        });
});

test('tester hanya melaporkan temuan dan nama/tanggal dikunci server', function () {
    $siswa = User::factory()->create();
    $company = TestingCompany::factory()->create();

    $this->actingAs($siswa)
        ->post(route('siswa.testing.store'), [
            'testing_company_id' => $company->id,
            'modul' => 'Document BC',
            'feature' => 'Button Submit',
            'laporan_testing' => 'Tombol submit tidak merespons.',
            'level' => 'Level 2',
            'priority' => 'High',
            'tester_name' => 'Nama Palsu',
            'date_found' => '2020-01-01',
        ])
        ->assertRedirect();

    $testing = Testing::firstOrFail();

    expect($testing->tester_name)->toBe($siswa->name)
        ->and($testing->date_found->format('Y-m-d'))->toBe(now()->toDateString())
        ->and($testing->approval_status)->toBe(Testing::APPROVAL_PENDING)
        ->and(Order::count())->toBe(0);
});

test('tester pelapor dapat membuka order dan forum, tester lain tidak', function () {
    $pm = User::factory()->pembimbing()->create();
    $siswa = User::factory()->create();
    $testerLain = User::factory()->create();
    $company = TestingCompany::factory()->create();
    $testing = buatTemuan($siswa, $company);

    $order = Order::factory()->create([
        'testing_id' => $testing->id,
        'testing_company_id' => $company->id,
        'created_by' => $pm->id,
    ]);

    // Halaman detail bug/request tidak lagi menyediakan tombol ke order & forum.
    $this->actingAs($siswa)
        ->get(route('siswa.testing.show', $testing))
        ->assertOk()
        ->assertDontSee('Lihat Order', false)
        ->assertDontSee('Edit Testing', false);

    $this->actingAs($siswa)
        ->get(route('siswa.orders.show', $order))
        ->assertOk()
        ->assertSee('Forum Diskusi Order')
        ->assertSee($order->no_order);

    $this->actingAs($siswa)
        ->post(route('siswa.orders.forum.store', $order), [
            'body' => 'Bukti tambahan sudah saya lampirkan.',
        ])
        ->assertRedirect(route('siswa.orders.show', $order));

    expect($order->comments()->count())->toBe(1);

    $this->actingAs($testerLain)
        ->get(route('siswa.orders.show', $order))
        ->assertForbidden();
});

test('PM dapat approve temuan dari form lihat order dengan nomor otomatis', function () {
    $pm = User::factory()->pembimbing()->create();
    $siswa = User::factory()->create();
    $company = TestingCompany::factory()->create(['singkatan' => 'MIU']);
    $testing = buatTemuan($siswa, $company);

    // Form lihat order menyediakan aksi approve / tolak setelah PM meninjau temuan.
    $this->actingAs($pm)
        ->get(route('pembimbing.orders.create', ['testing' => $testing->id]))
        ->assertOk()
        ->assertSee('Approve')
        ->assertSee(route('pembimbing.temuan.reject', $testing), false);

    $this->actingAs($pm)
        ->get(route('pembimbing.orders.create', ['testing' => $testing->id]))
        ->assertOk()
        ->assertSee('Tombol submit tidak merespons.');

    $this->actingAs($pm)
        ->post(route('pembimbing.orders.store'), [
            'testing_id' => $testing->id,
            'testing_company_id' => $company->id,
            'assigned_programmer_id' => null,
            'modul' => 'Document BC',
            'feature' => 'Button Submit',
            'laporan_testing' => 'Tombol submit tidak merespons.',
            'level' => 'Level 2',
            'priority' => 'Medium',
            'deadline' => now()->addWeek()->toDateString(),
        ])
        ->assertRedirect();

    $order = Order::firstOrFail();

    expect($order->no_order)->toBe('MIU-ORD-1')
        ->and($order->testing_id)->toBe($testing->id)
        ->and($order->status)->toBe(Order::STATUS_ONGOING)
        ->and($testing->fresh()->approval_status)->toBe(Testing::APPROVAL_APPROVED);
});

test('menolak temuan dari form lihat order mengembalikan PM ke daftar temuan', function () {
    $pm = User::factory()->pembimbing()->create();
    $siswa = User::factory()->create();
    $company = TestingCompany::factory()->create();
    $testing = buatTemuan($siswa, $company);

    // Daftar temuan tidak lagi menyediakan aksi approve / tolak langsung.
    $this->actingAs($pm)
        ->get(route('pembimbing.temuan.index'))
        ->assertOk()
        ->assertDontSee(route('pembimbing.temuan.reject', $testing), false);

    $this->actingAs($pm)
        ->from(route('pembimbing.orders.create', ['testing' => $testing->id]))
        ->post(route('pembimbing.temuan.reject', $testing))
        ->assertRedirect(route('pembimbing.temuan.index'));

    expect($testing->fresh()->approval_status)->toBe(Testing::APPROVAL_REJECTED)
        ->and(Order::count())->toBe(0);
});

test('tombol Lihat Order di halaman temuan membuka form order berisi data order', function () {
    $pm = User::factory()->pembimbing()->create();
    $siswa = User::factory()->create();
    $company = TestingCompany::factory()->create(['singkatan' => 'MIU']);
    $testing = buatTemuan($siswa, $company);

    $order = Order::factory()->create([
        'no_order' => 'MIU-ORD-1',
        'testing_id' => $testing->id,
        'testing_company_id' => $company->id,
        'created_by' => $pm->id,
        'modul' => 'Document BC',
        'feature' => 'Button Submit',
        'laporan_testing' => 'Tombol submit tidak merespons.',
    ]);

    // Tombol Lihat Order mengarah ke form order (bukan halaman detail).
    $this->actingAs($pm)
        ->get(route('pembimbing.temuan.index'))
        ->assertOk()
        ->assertSee(route('pembimbing.orders.create', ['testing' => $testing->id]), false);

    // Form order terbuka dan otomatis menarik data order yang sudah ada.
    $this->actingAs($pm)
        ->get(route('pembimbing.orders.create', ['testing' => $testing->id]))
        ->assertOk()
        ->assertSee('Lihat Order')
        ->assertSee('MIU-ORD-1')
        ->assertSee('Tombol submit tidak merespons.')
        // Form menyimpan perubahan ke order yang sama, bukan membuat order baru.
        ->assertSee(route('pembimbing.orders.update', $order), false);

    $this->actingAs($pm)
        ->from(route('pembimbing.temuan.index'))
        ->put(route('pembimbing.orders.update', $order), [
            'testing_company_id' => $company->id,
            'assigned_programmer_id' => null,
            'modul' => 'Document BC',
            'feature' => 'Button Submit',
            'laporan_testing' => 'Tombol submit sudah diperbaiki.',
            'level' => 'Level 3',
            'priority' => 'High',
            'deadline' => now()->addWeek()->toDateString(),
        ])
        ->assertRedirect(route('pembimbing.orders.show', $order));

    expect(Order::count())->toBe(1)
        ->and($order->fresh()->laporan_testing)->toBe('Tombol submit sudah diperbaiki.')
        ->and($order->fresh()->level)->toBe('Level 3');
});

test('tabel temuan tester menampilkan tombol lihat bukti', function () {
    $pm = User::factory()->pembimbing()->create();
    $siswa = User::factory()->create();
    $company = TestingCompany::factory()->create();

    $temuanDenganBukti = buatTemuan($siswa, $company);
    $temuanDenganBukti->update(['bukti' => 'bukti-testing/bukti.png']);

    // Temuan tanpa bukti tetap tampil, tanpa tombol preview.
    buatTemuan($siswa, $company);

    $this->actingAs($pm)
        ->get(route('pembimbing.temuan.index'))
        ->assertOk()
        ->assertSee('Bukti')
        ->assertSee('Lihat Bukti')
        ->assertSee(Evidence::url('bukti-testing/bukti.png'), false)
        ->assertSee('Tidak ada')
        ->assertSee('id="evidenceModal"', false);
});

test('form lihat order dari temuan menampilkan nama PM terkunci dan kolom bukti seperti form tester', function () {
    $pm = User::factory()->pembimbing()->create(['name' => 'PM Terkunci']);
    $siswa = User::factory()->create(['name' => 'Tester Terkunci']);
    $company = TestingCompany::factory()->create(['singkatan' => 'MIU']);

    $testing = buatTemuan($siswa, $company);
    $testing->update([
        'bukti' => 'bukti-testing/bukti.png',
        'date_found' => '2026-10-15',
    ]);

    Order::factory()->create([
        'no_order' => 'MIU-ORD-1',
        'testing_id' => $testing->id,
        'testing_company_id' => $company->id,
        'created_by' => $pm->id,
    ]);

    $this->actingAs($pm)
        ->get(route('pembimbing.orders.create', ['testing' => $testing->id]))
        ->assertOk()
        ->assertSee('Lihat Order')
        // Nama PM terkunci sesuai role pembuat order.
        ->assertSee('Nama PM')
        ->assertSee('PM Terkunci')
        ->assertDontSee('Nama Tester')
        ->assertSee('Date Found')
        ->assertSee('15/10/2026')
        ->assertSee('id="pm_name_display"', false)
        ->assertSee('id="date_found_display"', false)
        // Form order menyediakan input bukti seperti form tester.
        ->assertSee('name="bukti"', false)
        // Bukti temuan tetap hanya tampil di tabel temuan, bukan di form Lihat Order.
        ->assertDontSee('Lihat Bukti')
        ->assertDontSee('id="evidenceModal"', false)
        // Data PM hanya tampilan, tidak ikut disubmit.
        ->assertDontSee('name="tester_name"', false)
        ->assertDontSee('name="date_found"', false);
});

test('PM dapat mengunggah bukti tester saat membuat order lalu tampil di detail order', function () {
    $disk = Storage::fake('public');

    $pm = User::factory()->pembimbing()->create();
    $siswa = User::factory()->create();
    $company = TestingCompany::factory()->create(['singkatan' => 'MIU']);
    $testing = buatTemuan($siswa, $company);

    $this->actingAs($pm)
        ->post(route('pembimbing.orders.store'), [
            'testing_id' => $testing->id,
            'testing_company_id' => $company->id,
            'assigned_programmer_id' => null,
            'modul' => 'Document BC',
            'feature' => 'Button Submit',
            'laporan_testing' => 'Tombol submit tidak merespons.',
            'bukti' => UploadedFile::fake()->image('bukti-order.png', 120, 120),
            'level' => 'Level 2',
            'priority' => 'Medium',
            'deadline' => now()->addWeek()->toDateString(),
        ])
        ->assertRedirect();

    $order = Order::firstOrFail();

    // Order dari temuan: unggahan disimpan sebagai bukti tester, bukan bukti order baru.
    expect($order->bukti)->toBeNull()
        ->and($testing->fresh()->bukti)->toStartWith('bukti-testing/');

    $disk->assertExists($testing->fresh()->bukti);

    // Bukti tampil di halaman detail order (aksi Detail pada tabel Bug / Request PM).
    $this->actingAs($pm)
        ->get(route('pembimbing.orders.show', $order))
        ->assertOk()
        ->assertSee('Bukti Tester')
        ->assertSee(Evidence::url($testing->fresh()->bukti), false);

    // Unggah ulang menggantikan bukti tester lama, bukan menumpuk.
    $buktiTesterLama = $testing->fresh()->bukti;

    $this->actingAs($pm)
        ->put(route('pembimbing.orders.update', $order), [
            'testing_company_id' => $company->id,
            'assigned_programmer_id' => null,
            'modul' => 'Document BC',
            'feature' => 'Button Submit',
            'laporan_testing' => 'Tombol submit tidak merespons.',
            'bukti' => UploadedFile::fake()->create('bukti-tester-baru.mp4', 2048, 'video/mp4'),
            'level' => 'Level 2',
            'priority' => 'Medium',
            'deadline' => now()->addWeek()->toDateString(),
        ])
        ->assertRedirect(route('pembimbing.orders.show', $order));

    expect($order->fresh()->bukti)->toBeNull()
        ->and($testing->fresh()->bukti)->toStartWith('bukti-testing/')
        ->and($testing->fresh()->bukti)->not->toBe($buktiTesterLama);

    $disk->assertMissing($buktiTesterLama)
        ->assertExists($testing->fresh()->bukti);

    $this->actingAs($pm)
        ->get(route('pembimbing.orders.show', $order))
        ->assertOk()
        ->assertSee(Evidence::url($testing->fresh()->bukti), false);
});

test('PM mengedit bukti tester dari form edit order menggantikan foto tester', function () {
    $disk = Storage::fake('public');

    $pm = User::factory()->pembimbing()->create();
    $company = TestingCompany::factory()->create();
    $testing = buatTemuan(User::factory()->create(), $company);
    $testing->update(['bukti' => 'bukti-testing/bukti-lama.png']);

    $disk->put('bukti-testing/bukti-lama.png', 'isi');

    $order = Order::factory()->create([
        'testing_id' => $testing->id,
        'testing_company_id' => $company->id,
        'created_by' => $pm->id,
        'bukti' => null,
    ]);

    // Form edit menampilkan bukti milik tester, bukan bukti order.
    $this->actingAs($pm)
        ->get(route('pembimbing.orders.edit', $order))
        ->assertOk()
        ->assertSee('Bukti Tester')
        ->assertSee('Lihat Bukti')
        ->assertSee('data-evidence-url="'.Evidence::url('bukti-testing/bukti-lama.png').'"', false)
        ->assertSee('id="evidenceModal"', false)
        // Preview foto inline diganti tombol yang membuka pop-up.
        ->assertDontSee('alt="Bukti tester"', false);

    $this->actingAs($pm)
        ->put(route('pembimbing.orders.update', $order), [
            'testing_company_id' => $company->id,
            'assigned_programmer_id' => null,
            'modul' => $order->modul,
            'feature' => $order->feature,
            'laporan_testing' => $order->laporan_testing,
            'bukti' => UploadedFile::fake()->image('bukti-tester-baru.png'),
            'level' => $order->level,
            'priority' => $order->priority,
            'deadline' => $order->deadline?->toDateString(),
        ])
        ->assertRedirect(route('pembimbing.orders.show', $order));

    expect($testing->fresh()->bukti)->toStartWith('bukti-testing/')
        ->and($testing->fresh()->bukti)->not->toBe('bukti-testing/bukti-lama.png')
        ->and($order->fresh()->bukti)->toBeNull();

    $disk->assertMissing('bukti-testing/bukti-lama.png');
    $disk->assertExists($testing->fresh()->bukti);
});

test('bukti temuan dari tester tampil di detail order', function () {
    $pm = User::factory()->pembimbing()->create();
    $siswa = User::factory()->create();
    $company = TestingCompany::factory()->create(['singkatan' => 'MIU']);

    $testing = buatTemuan($siswa, $company);
    $testing->update(['bukti' => 'bukti-testing/bukti-temuan.png']);

    $order = Order::factory()->create([
        'testing_id' => $testing->id,
        'testing_company_id' => $company->id,
        'created_by' => $pm->id,
    ]);

    // Bukti dari temuan tester ikut tampil di detail order, terpisah dari bukti PM.
    $this->actingAs($pm)
        ->get(route('pembimbing.orders.show', $order))
        ->assertOk()
        ->assertSee('Bukti Tester')
        ->assertSee(Evidence::url('bukti-testing/bukti-temuan.png'), false);

    // Order manual tanpa temuan tidak menampilkan blok bukti tester.
    $orderManual = Order::factory()->create([
        'testing_id' => null,
        'testing_company_id' => $company->id,
        'created_by' => $pm->id,
    ]);

    $this->actingAs($pm)
        ->get(route('pembimbing.orders.show', $orderManual))
        ->assertOk()
        ->assertDontSee('Bukti Tester');
});

test('detail order menampilkan bukti lewat tombol lihat bukti dengan modal', function () {
    $pm = User::factory()->pembimbing()->create();
    $company = TestingCompany::factory()->create(['singkatan' => 'MIU']);

    $testing = buatTemuan(User::factory()->create(), $company);
    $testing->update(['bukti' => 'bukti-testing/bukti-temuan.png']);

    $order = Order::factory()->create([
        'testing_id' => $testing->id,
        'testing_company_id' => $company->id,
        'created_by' => $pm->id,
        'bukti' => 'order-bukti/bukti-order.png',
    ]);

    $this->actingAs($pm)
        ->get(route('pembimbing.orders.show', $order))
        ->assertOk()
        ->assertSee('Lihat Bukti')
        ->assertSee('data-evidence-url="'.Evidence::url('order-bukti/bukti-order.png').'"', false)
        ->assertSee('data-evidence-url="'.Evidence::url('bukti-testing/bukti-temuan.png').'"', false)
        ->assertSee('id="evidenceModal"', false)
        // Foto tidak lagi tampil langsung di halaman detail.
        ->assertDontSee('alt="Bukti order"', false)
        ->assertDontSee('alt="Bukti tester"', false);
});

test('modal bukti order menampilkan catatan dan komentar terkait', function () {
    $pm = User::factory()->pembimbing()->create();
    $programmer = User::factory()->programmer()->create();

    $order = Order::factory()->create([
        'created_by' => $pm->id,
        'assigned_programmer_id' => $programmer->id,
        'bukti' => 'order-bukti/bukti-order.png',
        'laporan_testing' => 'Penjelasan untuk bukti order.',
    ]);

    $order->comments()->create([
        'user_id' => $pm->id,
        'body' => 'Komentar forum untuk bukti order.',
    ]);

    $this->actingAs($pm)
        ->get(route('pembimbing.orders.show', $order))
        ->assertOk()
        ->assertSee('data-evidence-title="Bukti Order '.$order->no_order.'"', false)
        ->assertSee('data-evidence-notes=', false)
        ->assertSee('Penjelasan Order', false)
        ->assertSee('Komentar Forum', false)
        ->assertSee('id="evidenceNotesPanel"', false)
        ->assertSee('id="evidenceNotesList"', false);
});

test('PM dapat menghapus order dari tabel Bug / Request beserta lampirannya', function () {
    $disk = Storage::fake('public');

    $pm = User::factory()->pembimbing()->create();
    $company = TestingCompany::factory()->create();

    $order = Order::factory()->create([
        'testing_company_id' => $company->id,
        'created_by' => $pm->id,
        'bukti' => 'order-bukti/bukti.png',
    ]);

    $disk->put('order-bukti/bukti.png', 'isi');
    $disk->put('order-forum/lampiran.png', 'isi');
    $disk->put('order-progress/progres.png', 'isi');

    $order->comments()->create([
        'user_id' => $pm->id,
        'body' => 'Diskusi dengan lampiran.',
        'attachment' => 'order-forum/lampiran.png',
    ]);

    $order->progressLogs()->create([
        'user_id' => $pm->id,
        'status' => Order::STATUS_COMMIT,
        'catatan' => 'Sudah commit dan push.',
        'attachment' => 'order-progress/progres.png',
    ]);

    // Kolom aksi tabel Bug / Request menyediakan form hapus dengan konfirmasi.
    $this->actingAs($pm)
        ->get(route('pembimbing.orders.index'))
        ->assertOk()
        ->assertSee(route('pembimbing.orders.destroy', $order), false)
        ->assertSee('name="_method"', false);

    $this->actingAs($pm)
        ->delete(route('pembimbing.orders.destroy', $order))
        ->assertRedirect(route('pembimbing.orders.index'))
        ->assertSessionHas('success');

    expect(Order::count())->toBe(0)
        ->and(OrderComment::count())->toBe(0)
        ->and(OrderProgressLog::count())->toBe(0);

    $disk->assertMissing('order-bukti/bukti.png')
        ->assertMissing('order-forum/lampiran.png')
        ->assertMissing('order-progress/progres.png');

    // Baris order hilang dari tabel (form hapus ikut lenyap).
    $this->actingAs($pm)
        ->get(route('pembimbing.orders.index'))
        ->assertOk()
        ->assertDontSee(route('pembimbing.orders.destroy', $order), false);
});

test('form edit order dari menu bug request tampil sama seperti form lihat order', function () {
    $pm = User::factory()->pembimbing()->create(['name' => 'PM Edit']);
    $siswa = User::factory()->create(['name' => 'Tester Edit']);
    $company = TestingCompany::factory()->create(['singkatan' => 'MIU']);
    $modul = Modul::factory()->create(['nama' => 'Modul Edit']);

    $testing = buatTemuan($siswa, $company);
    $testing->update(['date_found' => '2026-10-15']);

    $order = Order::factory()->create([
        'no_order' => 'MIU-ORD-1',
        'testing_id' => $testing->id,
        'testing_company_id' => $company->id,
        'created_by' => $pm->id,
    ]);

    // Mirip form Lihat Order: lebar kartu, banner info, dropdown modul custom,
    // input bukti, dan nama PM terkunci di bagian bawah form.
    $this->actingAs($pm)
        ->get(route('pembimbing.orders.edit', $order))
        ->assertOk()
        ->assertSee('Edit Order')
        ->assertSee('max-w-3xl', false)
        ->assertSee('Menampilkan data order')
        ->assertSee('Tester Edit')
        ->assertSee('PM Edit')
        ->assertSee('id="modul-options"', false)
        ->assertSee('id="modul-search"', false)
        ->assertSee('Tambah Modul')
        ->assertSee('form-hapus-modul-'.$modul->id, false)
        ->assertSee('name="bukti"', false)
        ->assertSee('id="pm_name_display"', false)
        ->assertSee('id="date_found_display"', false)
        ->assertSee('15/10/2026')
        // Input text + datalist modul lama sudah diganti dropdown custom.
        ->assertDontSee('list="daftar-modul"', false)
        // Data PM hanya tampilan, tidak ikut disubmit.
        ->assertDontSee('name="tester_name"', false)
        ->assertDontSee('name="date_found"', false);

    // Order manual tanpa temuan tetap menampilkan nama PM terkunci.
    $orderManual = Order::factory()->create([
        'testing_id' => null,
        'testing_company_id' => $company->id,
        'created_by' => $pm->id,
    ]);

    $this->actingAs($pm)
        ->get(route('pembimbing.orders.edit', $orderManual))
        ->assertOk()
        ->assertSee('id="pm_name_display"', false)
        ->assertSee('PM Edit');
});

test('form buat order mengisi PT dari filter daftar order dan kosong saat Semua PT', function () {
    $pm = User::factory()->pembimbing()->create();
    $company = TestingCompany::factory()->create([
        'nama_pt' => 'PT Mitra Inovasi Unggul',
        'singkatan' => 'MIU',
    ]);
    $companyLain = TestingCompany::factory()->create(['nama_pt' => 'PT Lain Jaya']);

    // Saat filter PT = MIU, tombol Buat Order membawa PT tersebut.
    $this->actingAs($pm)
        ->get(route('pembimbing.orders.index', ['jenis' => 'bug', 'company' => $company->id]))
        ->assertOk()
        ->assertSee(route('pembimbing.orders.create', ['company' => $company->id]), false)
        ->assertSee('Semua PT')
        ->assertSee($company->nama_pt)
        ->assertSee($companyLain->nama_pt);

    // Form Buat Order otomatis memilih PT dari filter daftar.
    $this->actingAs($pm)
        ->get(route('pembimbing.orders.create', ['company' => $company->id]))
        ->assertOk()
        ->assertSee('id="pilih-testing_company_id-value" value="'.$company->id.'"', false);

    // Tanpa filter PT (Semua PT), Perusahaan harus dipilih manual.
    $this->actingAs($pm)
        ->get(route('pembimbing.orders.create'))
        ->assertOk()
        ->assertSee('id="pilih-testing_company_id-value" value=""', false);

    // Parameter company yang tidak valid tidak memilih PT apa pun.
    $this->actingAs($pm)
        ->get(route('pembimbing.orders.create', ['company' => 999999]))
        ->assertOk()
        ->assertSee('id="pilih-testing_company_id-value" value=""', false);
});

test('form buat order manual menampilkan nama PM terkunci dan kolom bukti', function () {
    $pm = User::factory()->pembimbing()->create(['name' => 'PM Manual']);

    $this->actingAs($pm)
        ->get(route('pembimbing.orders.create'))
        ->assertOk()
        ->assertSee('Buat Order')
        ->assertSee('Nama PM')
        ->assertSee('PM Manual')
        ->assertSee('Date Found')
        ->assertSee('name="bukti"', false)
        // Tidak ada field milik tester di form order.
        ->assertDontSee('Nama Tester')
        ->assertDontSee('name="tester_name"', false);
});

test('tabel bug request tester memakai modal bukti bersama', function () {
    $siswa = User::factory()->create();
    $company = TestingCompany::factory()->create();

    $testing = buatTemuan($siswa, $company);
    $testing->update(['bukti' => 'bukti-testing/bukti.png']);

    $this->actingAs($siswa)
        ->get(route('siswa.testing.index', ['jenis' => 'bug', 'company' => $company->id]))
        ->assertOk()
        ->assertSee('Lihat Bukti')
        ->assertSee('id="evidenceModal"', false)
        ->assertSee(Evidence::url('bukti-testing/bukti.png'), false);
});

test('tabel bug request tester menampilkan status persetujuan dari PM', function () {
    $siswa = User::factory()->create();
    $company = TestingCompany::factory()->create();

    buatTemuan($siswa, $company);

    $testingDisetujui = buatTemuan($siswa, $company);
    $testingDisetujui->update(['approval_status' => Testing::APPROVAL_APPROVED]);

    $testingDitolak = buatTemuan($siswa, $company);
    $testingDitolak->update(['approval_status' => Testing::APPROVAL_REJECTED]);

    $this->actingAs($siswa)
        ->get(route('siswa.testing.index', ['jenis' => 'bug', 'company' => $company->id]))
        ->assertOk()
        ->assertSee('Status')
        ->assertSee('Menunggu Persetujuan')
        ->assertSee('Disetujui')
        ->assertSee('Ditolak');
});

test('nomor order berurutan per PT dengan format SINGKATAN-ORD-n', function () {
    $company = TestingCompany::factory()->create(['singkatan' => 'TSI']);

    $buatOrder = fn (): Order => Order::create([
        'no_order' => Order::generateNoOrder($company->id, $company->singkatan),
        'testing_company_id' => $company->id,
        'modul' => 'Modul',
        'feature' => 'Fitur',
        'laporan_testing' => 'Penjelasan',
        'level' => 'Level 1',
        'priority' => 'Low',
        'status' => Order::STATUS_ONGOING,
        'weekly_meeting_status' => Order::WEEKLY_NOT_DISCUSSED,
    ]);

    expect($buatOrder()->no_order)->toBe('TSI-ORD-1')
        ->and($buatOrder()->no_order)->toBe('TSI-ORD-2');
});

test('programmer dapat update status order dan mengunggah bukti foto', function () {
    $disk = Storage::fake('public');

    $programmer = User::factory()->programmer()->create();
    $order = Order::factory()->create([
        'assigned_programmer_id' => $programmer->id,
    ]);

    $this->actingAs($programmer)
        ->post(route('programmer.orders.status', $order), [
            'status' => Order::STATUS_COMMIT,
            'catatan' => 'Sudah commit dan push.',
            'bukti' => UploadedFile::fake()->image('progress.png'),
        ])
        ->assertRedirect(route('programmer.orders.show', $order));

    $order->refresh();
    $progress = $order->progressLogs()->first();

    expect($order->status)->toBe(Order::STATUS_COMMIT)
        ->and($order->finished_at)->not->toBeNull()
        ->and($progress)->not->toBeNull()
        ->and($progress->attachment)->not->toBeNull()
        // Update progress tidak boleh bercampur dengan forum diskusi.
        ->and($order->comments()->count())->toBe(0);

    $disk->assertExists($progress->attachment);

    // Bukti progress tampil sebagai tombol yang membuka modal, bukan foto inline.
    $this->actingAs($programmer)
        ->get(route('programmer.orders.show', $order))
        ->assertOk()
        ->assertSee('Lihat Bukti')
        ->assertSee('data-evidence-url="'.Evidence::url($progress->attachment).'"', false)
        ->assertSee('id="evidenceModal"', false)
        ->assertDontSee('alt="Bukti progress"', false);
});

test('PM membuka kembali order lewat form buat order dan weekly meeting menjadi bug', function () {
    $pm = User::factory()->pembimbing()->create();
    $programmer = User::factory()->programmer()->create();

    $order = Order::factory()->create([
        'status' => Order::STATUS_LIVE,
        'finished_at' => now(),
        'assigned_programmer_id' => $programmer->id,
        'modul' => 'Modul Lama',
        'feature' => 'View List',
        'level' => 'Level 2',
        'priority' => 'Medium',
        'laporan_testing' => 'Penjelasan lama.',
    ]);

    $this->actingAs($pm)->post(route('pembimbing.weekly.store'), [
        'agenda_date' => '2026-10-19',
        'programmer_id' => $programmer->id,
    ]);

    $agenda = WeeklyMeeting::firstOrFail();

    // Detail order mengarahkan PM ke form buat order yang sudah terisi.
    $this->actingAs($pm)
        ->get(route('pembimbing.orders.show', $order))
        ->assertOk()
        ->assertSee(route('pembimbing.orders.reopen.edit', $order), false);

    $this->actingAs($pm)
        ->get(route('pembimbing.orders.reopen.edit', $order))
        ->assertOk()
        ->assertSee('Buka Kembali Order')
        ->assertSee('Modul Lama')
        ->assertSee('Penjelasan lama.')
        ->assertSee(route('pembimbing.orders.reopen', $order), false);

    $this->actingAs($pm)
        ->post(route('pembimbing.orders.reopen', $order), [
            'testing_company_id' => $order->testing_company_id,
            'assigned_programmer_id' => $programmer->id,
            'modul' => 'Modul Baru',
            'feature' => 'View List',
            'laporan_testing' => 'Penjelasan bug terbaru.',
            'level' => 'Level 3',
            'priority' => 'High',
            'deadline' => '2026-11-30',
        ])
        ->assertRedirect(route('pembimbing.orders.show', $order));

    $order->refresh();

    expect($order->status)->toBe(Order::STATUS_ONGOING)
        ->and($order->finished_at)->toBeNull()
        ->and($order->weekly_meeting_status)->toBe(Order::WEEKLY_BUG)
        ->and($order->modul)->toBe('Modul Baru')
        ->and($order->level)->toBe('Level 3')
        ->and($order->progressLogs()->count())->toBe(1)
        ->and($agenda->orders()->first()->pivot->status)->toBe(Order::WEEKLY_BUG);

    // Order yang dibuka kembali langsung tampil di menu Bug / Request programmer.
    $this->actingAs($programmer)
        ->get(route('programmer.orders.index'))
        ->assertOk()
        ->assertSee($order->no_order)
        ->assertSee('Modul Baru')
        ->assertSee(Order::weeklyStatusLabelFor(Order::WEEKLY_BUG));
});

test('PM dapat update progress order dari detail order weekly meeting', function () {
    $disk = Storage::fake('public');

    $pm = User::factory()->pembimbing()->create();
    $programmer = User::factory()->programmer()->create();
    $order = Order::factory()->create([
        'status' => Order::STATUS_ONGOING,
        'assigned_programmer_id' => $programmer->id,
    ]);

    $this->actingAs($pm)->post(route('pembimbing.weekly.store'), [
        'agenda_date' => '2026-10-19',
        'programmer_id' => $programmer->id,
    ]);

    // Detail order dari aksi Weekly Meeting menampilkan form update progress.
    $this->actingAs($pm)
        ->get(route('pembimbing.orders.show', $order))
        ->assertOk()
        ->assertSee('Update Progress')
        ->assertSee('Done – To Dev')
        ->assertSee('Done – To Live')
        ->assertSee('name="status"', false)
        // Status weekly hanya relevan setelah order keluar dari Ongoing.
        ->assertDontSee('Pilih status');

    $this->actingAs($pm)
        ->post(route('pembimbing.orders.status', $order), [
            'status' => Order::STATUS_DEV,
            'catatan' => 'Sudah masuk development.',
            'bukti' => UploadedFile::fake()->image('progress.png'),
        ])
        ->assertRedirect(route('pembimbing.orders.show', $order));

    $order->refresh();
    $progress = $order->progressLogs()->first();

    expect($order->status)->toBe(Order::STATUS_DEV)
        ->and($order->finished_at)->not->toBeNull()
        ->and($progress)->not->toBeNull()
        ->and($progress->user_id)->toBe($pm->id)
        ->and($progress->attachment)->not->toBeNull()
        ->and($order->comments()->count())->toBe(0);

    $disk->assertExists($progress->attachment);
});

test('PM menandai order selesai lewat Done QC dan weekly meeting menjadi Done', function () {
    $pm = User::factory()->pembimbing()->create();
    $programmer = User::factory()->programmer()->create();
    $order = Order::factory()->create([
        'status' => Order::STATUS_COMMIT,
        'assigned_programmer_id' => $programmer->id,
        'weekly_meeting_status' => Order::WEEKLY_ON_QC,
    ]);

    $agenda = WeeklyMeeting::create([
        'agenda_date' => '2026-10-19',
        'programmer_id' => $programmer->id,
        'created_by' => $pm->id,
    ]);

    $agenda->orders()->attach($order->id, ['status' => Order::WEEKLY_ON_QC]);

    $this->actingAs($pm)
        ->get(route('pembimbing.orders.show', $order))
        ->assertOk()
        ->assertSee('Done QC')
        ->assertSee('Pilih status');

    $this->actingAs($pm)
        ->post(route('pembimbing.orders.status', $order), [
            'status' => Order::STATUS_QC,
            'catatan' => 'Lolos pengecekan QC.',
        ])
        ->assertRedirect(route('pembimbing.orders.show', $order));

    $order->refresh();

    expect($order->status)->toBe(Order::STATUS_QC)
        ->and($order->statusLabel())->toBe('Done QC')
        ->and($order->finished_at)->not->toBeNull()
        ->and($order->weekly_meeting_status)->toBe(Order::WEEKLY_DONE)
        ->and($agenda->orders()->first()->pivot->status)->toBe(Order::WEEKLY_DONE)
        ->and($order->progressLogs()->first()->status)->toBe(Order::STATUS_QC);

    // Setelah Done QC, tombol Done – To Live tetap tersedia.
    $this->actingAs($pm)
        ->get(route('pembimbing.orders.show', $order))
        ->assertOk()
        ->assertSee('Done – To Live');

    $this->actingAs($pm)
        ->post(route('pembimbing.orders.status', $order), [
            'status' => Order::STATUS_LIVE,
        ])
        ->assertRedirect(route('pembimbing.orders.show', $order));

    expect($order->fresh()->weekly_meeting_status)->toBe(Order::WEEKLY_DONE);
});

test('status weekly meeting terkunci Done ketika order Done QC atau Done – To Live', function () {
    $pm = User::factory()->pembimbing()->create();
    $programmer = User::factory()->programmer()->create();
    $order = Order::factory()->create([
        'status' => Order::STATUS_ONGOING,
        'assigned_programmer_id' => $programmer->id,
        'weekly_meeting_status' => Order::WEEKLY_OVERDUE,
    ]);

    $agenda = WeeklyMeeting::create([
        'agenda_date' => '2026-10-19',
        'programmer_id' => $programmer->id,
        'created_by' => $pm->id,
    ]);

    $agenda->orders()->attach($order->id, ['status' => Order::WEEKLY_OVERDUE]);

    // Status manual yang dikirim bersamaan dengan Done QC tidak boleh menang.
    $this->actingAs($pm)
        ->post(route('pembimbing.orders.status', $order), [
            'status' => Order::STATUS_QC,
            'weekly_status' => Order::WEEKLY_OVERDUE,
        ])
        ->assertRedirect(route('pembimbing.orders.show', $order));

    expect($order->fresh()->weekly_meeting_status)->toBe(Order::WEEKLY_DONE)
        ->and($agenda->orders()->first()->pivot->status)->toBe(Order::WEEKLY_DONE);

    // Dropdown status weekly hilang, dan perubahan manual setelahnya diabaikan.
    $this->actingAs($pm)
        ->get(route('pembimbing.orders.show', $order))
        ->assertOk()
        ->assertSee('Weekly meeting otomatis Done')
        ->assertDontSee('Pilih status');

    $this->actingAs($pm)
        ->post(route('pembimbing.orders.status', $order), [
            'weekly_status' => Order::WEEKLY_ON_PROGRESS,
        ])
        ->assertRedirect(route('pembimbing.orders.show', $order));

    expect($order->fresh()->weekly_meeting_status)->toBe(Order::WEEKLY_DONE)
        ->and($agenda->orders()->first()->pivot->status)->toBe(Order::WEEKLY_DONE);

    // Done – To Live tetap terkunci Done.
    $this->actingAs($pm)
        ->post(route('pembimbing.orders.status', $order), [
            'status' => Order::STATUS_LIVE,
            'weekly_status' => Order::WEEKLY_ON_PROGRESS,
        ])
        ->assertRedirect(route('pembimbing.orders.show', $order));

    expect($order->fresh()->weekly_meeting_status)->toBe(Order::WEEKLY_DONE)
        ->and($agenda->orders()->first()->pivot->status)->toBe(Order::WEEKLY_DONE);

    // Agenda baru tidak menurunkan status ke Overdue / On Progress.
    $this->actingAs($pm)->post(route('pembimbing.weekly.store'), [
        'agenda_date' => '2026-10-26',
        'programmer_id' => $programmer->id,
    ]);

    expect($order->fresh()->weekly_meeting_status)->toBe(Order::WEEKLY_DONE);
});

test('PM dapat mengubah status weekly saja tanpa mengubah status order', function () {
    $pm = User::factory()->pembimbing()->create();
    $programmer = User::factory()->programmer()->create();
    $order = Order::factory()->create([
        'status' => Order::STATUS_COMMIT,
        'assigned_programmer_id' => $programmer->id,
        'weekly_meeting_status' => Order::WEEKLY_ON_QC,
    ]);

    $agenda = WeeklyMeeting::create([
        'agenda_date' => '2026-10-19',
        'programmer_id' => $programmer->id,
        'created_by' => $pm->id,
    ]);

    $agenda->orders()->attach($order->id, ['status' => Order::WEEKLY_ON_QC]);

    $this->actingAs($pm)
        ->post(route('pembimbing.orders.status', $order), [
            'weekly_status' => Order::WEEKLY_DONE,
        ])
        ->assertRedirect(route('pembimbing.orders.show', $order));

    $order->refresh();

    expect($order->status)->toBe(Order::STATUS_COMMIT)
        ->and($order->weekly_meeting_status)->toBe(Order::WEEKLY_DONE)
        ->and($agenda->orders()->first()->pivot->status)->toBe(Order::WEEKLY_DONE)
        ->and($order->progressLogs()->count())->toBe(0);
});

test('status weekly dari detail order disimpan manual tanpa mengikuti tanggal agenda', function () {
    $pm = User::factory()->pembimbing()->create();
    $programmer = User::factory()->programmer()->create();
    $order = Order::factory()->create([
        'status' => Order::STATUS_DEV,
        'assigned_programmer_id' => $programmer->id,
        'weekly_meeting_status' => Order::WEEKLY_OVERDUE,
    ]);

    $agenda = WeeklyMeeting::create([
        'agenda_date' => now()->toDateString(),
        'programmer_id' => $programmer->id,
        'created_by' => $pm->id,
    ]);

    // Target End sudah lewat: validasi tanggal agenda akan menghitungnya
    // Overdue, tetapi pilihan manual dari detail order harus tetap menang.
    $agenda->orders()->attach($order->id, [
        'status' => Order::WEEKLY_OVERDUE,
        'start_date' => now()->subWeeks(2)->toDateString(),
        'target_end' => now()->subWeek()->toDateString(),
    ]);

    $this->actingAs($pm)
        ->post(route('pembimbing.orders.status', $order), [
            'weekly_status' => Order::WEEKLY_ON_PROGRESS,
        ])
        ->assertRedirect(route('pembimbing.orders.show', $order));

    expect($order->fresh()->weekly_meeting_status)->toBe(Order::WEEKLY_ON_PROGRESS)
        ->and($agenda->orders()->first()->pivot->status)->toBe(Order::WEEKLY_ON_PROGRESS);

    // Halaman Weekly Meeting tetap memakai validasi tiga tanggal agenda.
    expect($agenda->orders()->first()->pivot->effectiveStatus($order->status))
        ->toBe(Order::WEEKLY_OVERDUE);

    $this->actingAs($pm)
        ->get(route('pembimbing.orders.show', $order))
        ->assertOk()
        ->assertSee('On Progress');
});

test('programmer tidak dapat mengubah order milik programmer lain', function () {
    $programmer = User::factory()->programmer()->create();
    $programmerLain = User::factory()->programmer()->create();
    $order = Order::factory()->create([
        'assigned_programmer_id' => $programmerLain->id,
    ]);

    $this->actingAs($programmer)
        ->post(route('programmer.orders.status', $order), [
            'status' => Order::STATUS_LIVE,
        ])
        ->assertForbidden();

    expect($order->fresh()->status)->toBe(Order::STATUS_ONGOING);
});

test('PM membuat agenda per tanggal dan programmer lalu order ongoing otomatis masuk', function () {
    $pm = User::factory()->pembimbing()->create();
    $programmer = User::factory()->programmer()->create();
    $programmerLain = User::factory()->programmer()->create();

    $orderOngoing = Order::factory()->create([
        'status' => Order::STATUS_ONGOING,
        'assigned_programmer_id' => $programmer->id,
    ]);

    $orderProgrammerLain = Order::factory()->create([
        'status' => Order::STATUS_ONGOING,
        'assigned_programmer_id' => $programmerLain->id,
    ]);

    $orderSelesai = Order::factory()->create([
        'status' => Order::STATUS_LIVE,
        'assigned_programmer_id' => $programmer->id,
    ]);

    $orderTanpaProgrammer = Order::factory()->create([
        'status' => Order::STATUS_ONGOING,
        'assigned_programmer_id' => null,
    ]);

    // Sebelum agenda dibuat, halaman utama mengarahkan PM ke tombol Buat Agenda Baru.
    $this->actingAs($pm)
        ->get(route('pembimbing.weekly.index'))
        ->assertOk()
        ->assertSee('Belum ada agenda meeting')
        ->assertSee('Buat Agenda Baru')
        ->assertSee('<span class="text-sm leading-none">+</span>', false);

    $this->actingAs($pm)
        ->get(route('pembimbing.weekly.create'))
        ->assertOk()
        ->assertSee('Buat Agenda Baru')
        ->assertSee('Simpan Agenda')
        ->assertSee($programmer->name);

    $this->actingAs($pm)
        ->post(route('pembimbing.weekly.store'), [
            'agenda_date' => '2026-10-19',
            'programmer_id' => $programmer->id,
        ])
        ->assertRedirect(route('pembimbing.weekly.index', [
            'tanggal' => '2026-10-19',
            'programmer' => $programmer->id,
        ]));

    $agenda = WeeklyMeeting::firstOrFail();

    expect($agenda->agenda_date->toDateString())->toBe('2026-10-19')
        ->and($agenda->programmer_id)->toBe($programmer->id)
        ->and($agenda->orders()->pluck('orders.id')->all())
        ->toContain($orderOngoing->id)
        ->not->toContain($orderProgrammerLain->id)
        ->not->toContain($orderSelesai->id)
        ->not->toContain($orderTanpaProgrammer->id)
        ->and($agenda->orders()->first()->pivot->status)->toBe(Order::WEEKLY_NOT_DISCUSSED);

    $this->actingAs($pm)
        ->get(route('pembimbing.weekly.index', ['tanggal' => '2026-10-19', 'programmer' => $programmer->id]))
        ->assertOk()
        ->assertSee($orderOngoing->no_order)
        ->assertSee('Belum Dibahas')
        ->assertSee('Pilih Status')
        ->assertSee('On Progress')
        ->assertSee('On Qc')
        ->assertDontSee('Progres pembahasan')
        ->assertSee('aria-label="Detail order"', false)
        ->assertDontSee('Catatan Progres')
        ->assertDontSee('name="catatan"', false)
        ->assertDontSee($orderProgrammerLain->no_order);
});

test('satu programmer tidak boleh punya dua agenda di tanggal yang sama', function () {
    $pm = User::factory()->pembimbing()->create();
    $programmer = User::factory()->programmer()->create();
    $programmerLain = User::factory()->programmer()->create();

    $this->actingAs($pm)
        ->post(route('pembimbing.weekly.store'), [
            'agenda_date' => '2026-10-19',
            'programmer_id' => $programmer->id,
        ])
        ->assertSessionHasNoErrors();

    $this->actingAs($pm)
        ->from(route('pembimbing.weekly.create'))
        ->post(route('pembimbing.weekly.store'), [
            'agenda_date' => '2026-10-19',
            'programmer_id' => $programmer->id,
        ])
        ->assertRedirect(route('pembimbing.weekly.create'))
        ->assertSessionHasErrors('agenda_date');

    // Programmer lain pada tanggal yang sama tetap boleh dibuatkan agenda.
    $this->actingAs($pm)
        ->post(route('pembimbing.weekly.store'), [
            'agenda_date' => '2026-10-19',
            'programmer_id' => $programmerLain->id,
        ])
        ->assertSessionHasNoErrors();

    expect(WeeklyMeeting::count())->toBe(2);
});

test('PM dapat mengubah status weekly meeting lewat dropdown', function () {
    $pm = User::factory()->pembimbing()->create();
    $programmer = User::factory()->programmer()->create();
    $order = Order::factory()->create([
        'status' => Order::STATUS_ONGOING,
        'assigned_programmer_id' => $programmer->id,
    ]);

    $this->actingAs($pm)->post(route('pembimbing.weekly.store'), [
        'agenda_date' => '2026-10-19',
        'programmer_id' => $programmer->id,
    ]);

    $agenda = WeeklyMeeting::firstOrFail();

    $this->actingAs($pm)
        ->post(route('pembimbing.weekly.update', [$agenda, $order]), ['status' => Order::WEEKLY_ON_PROGRESS])
        ->assertRedirect(route('pembimbing.weekly.index', [
            'tanggal' => '2026-10-19',
            'programmer' => $programmer->id,
        ]));

    expect($order->fresh()->weekly_meeting_status)->toBe(Order::WEEKLY_ON_PROGRESS)
        ->and($agenda->orders()->first()->pivot->status)->toBe(Order::WEEKLY_ON_PROGRESS);

    $this->actingAs($pm)
        ->get(route('pembimbing.weekly.index', ['tanggal' => '2026-10-19', 'programmer' => $programmer->id]))
        ->assertOk()
        ->assertSee('On Progress');
});

test('status weekly meeting tampil di kolom weekly meeting tabel bug request PM', function () {
    $pm = User::factory()->pembimbing()->create();
    $programmer = User::factory()->programmer()->create();
    $order = Order::factory()->create([
        'status' => Order::STATUS_ONGOING,
        'assigned_programmer_id' => $programmer->id,
    ]);

    $this->actingAs($pm)->post(route('pembimbing.weekly.store'), [
        'agenda_date' => '2026-10-19',
        'programmer_id' => $programmer->id,
    ]);

    $agenda = WeeklyMeeting::firstOrFail();

    $this->actingAs($pm)
        ->post(route('pembimbing.weekly.update', [$agenda, $order]), ['status' => Order::WEEKLY_QC_REJECT]);

    $this->actingAs($pm)
        ->get(route('pembimbing.orders.index', ['jenis' => 'bug']))
        ->assertOk()
        ->assertSee($order->no_order)
        ->assertSee('Weekly Meeting')
        ->assertSee('Qc Reject');
});

test('status weekly meeting di luar pilihan ditolak', function () {
    $pm = User::factory()->pembimbing()->create();
    $programmer = User::factory()->programmer()->create();
    $order = Order::factory()->create([
        'status' => Order::STATUS_ONGOING,
        'assigned_programmer_id' => $programmer->id,
    ]);

    $this->actingAs($pm)->post(route('pembimbing.weekly.store'), [
        'agenda_date' => '2026-10-19',
        'programmer_id' => $programmer->id,
    ]);

    $agenda = WeeklyMeeting::firstOrFail();

    $this->actingAs($pm)
        ->post(route('pembimbing.weekly.update', [$agenda, $order]), ['status' => 'status_ngawur'])
        ->assertSessionHasErrors('status');

    expect($order->fresh()->weekly_meeting_status)->toBe(Order::WEEKLY_NOT_DISCUSSED);
});

test('order berstatus meeting Done tidak dibawa ke agenda berikutnya', function () {
    $pm = User::factory()->pembimbing()->create();
    $programmer = User::factory()->programmer()->create();
    $order = Order::factory()->create([
        'status' => Order::STATUS_ONGOING,
        'assigned_programmer_id' => $programmer->id,
    ]);

    $this->actingAs($pm)->post(route('pembimbing.weekly.store'), [
        'agenda_date' => '2026-10-19',
        'programmer_id' => $programmer->id,
    ]);

    $agendaLama = WeeklyMeeting::firstOrFail();

    $this->actingAs($pm)
        ->post(route('pembimbing.weekly.update', [$agendaLama, $order]), [
            'status' => Order::WEEKLY_DONE,
            'start_date' => '2026-10-19',
            'target_end' => '2026-10-23',
            'actual_end' => '2026-10-22',
        ])
        ->assertSessionHasNoErrors();

    expect($order->fresh()->weekly_meeting_status)->toBe(Order::WEEKLY_DONE);

    $this->actingAs($pm)->post(route('pembimbing.weekly.store'), [
        'agenda_date' => '2026-10-26',
        'programmer_id' => $programmer->id,
    ]);

    $agendaBaru = WeeklyMeeting::query()
        ->whereDate('agenda_date', '2026-10-26')
        ->firstOrFail();

    expect($agendaBaru->id)->not->toBe($agendaLama->id)
        ->and($agendaBaru->orders()->count())->toBe(0)
        ->and($order->fresh()->weekly_meeting_status)->toBe(Order::WEEKLY_DONE);
});

test('tabel agenda memuat 5 order per halaman dan menyimpan filter di pagination', function () {
    $pm = User::factory()->pembimbing()->create();
    $programmer = User::factory()->programmer()->create();

    $orders = collect(range(1, 7))->map(fn () => Order::factory()->create([
        'status' => Order::STATUS_ONGOING,
        'assigned_programmer_id' => $programmer->id,
    ]));

    $this->actingAs($pm)->post(route('pembimbing.weekly.store'), [
        'agenda_date' => '2026-10-19',
        'programmer_id' => $programmer->id,
    ]);

    // Default show data adalah 5 order per halaman.
    $this->actingAs($pm)
        ->get(route('pembimbing.weekly.index', ['tanggal' => '2026-10-19', 'programmer' => $programmer->id]))
        ->assertOk()
        ->assertSee($orders->first()->no_order)
        ->assertDontSee($orders->last()->no_order)
        ->assertSee('<option value="5" selected', false)
        ->assertSee('Menampilkan')
        ->assertSee('dari')
        ->assertSee('page=2', false)
        ->assertSee('programmer='.$programmer->id, false);

    $this->actingAs($pm)
        ->get(route('pembimbing.weekly.index', [
            'tanggal' => '2026-10-19',
            'programmer' => $programmer->id,
            'page' => 2,
        ]))
        ->assertOk()
        ->assertSee($orders->last()->no_order)
        ->assertDontSee($orders->first()->no_order)
        ->assertSee('sampai', false);
});

test('dropdown show data dan pilih pt tampil di weekly meeting PM', function () {
    $pm = User::factory()->pembimbing()->create();
    $programmer = User::factory()->programmer()->create();

    Order::factory()->create([
        'status' => Order::STATUS_ONGOING,
        'assigned_programmer_id' => $programmer->id,
    ]);

    $this->actingAs($pm)->post(route('pembimbing.weekly.store'), [
        'agenda_date' => '2026-10-19',
        'programmer_id' => $programmer->id,
    ]);

    $this->actingAs($pm)
        ->get(route('pembimbing.weekly.index', ['tanggal' => '2026-10-19', 'programmer' => $programmer->id]))
        ->assertOk()
        ->assertSee('Show', false)
        ->assertSee('data', false)
        ->assertSee('name="show"', false)
        ->assertSee('<option value="5" ', false)
        ->assertSee('<option value="100" ', false)
        ->assertSee('Pilih PT', false)
        ->assertSee('name="pt"', false)
        ->assertSee('Semua PT', false)
        ->assertSee(
            TestingCompany::query()->first()->nama_pt,
        );
});

test('dropdown show data dan pilih pt tampil di weekly meeting programmer', function () {
    $pm = User::factory()->pembimbing()->create();
    $programmer = User::factory()->programmer()->create();

    Order::factory()->create([
        'status' => Order::STATUS_ONGOING,
        'assigned_programmer_id' => $programmer->id,
    ]);

    $this->actingAs($pm)->post(route('pembimbing.weekly.store'), [
        'agenda_date' => '2026-10-19',
        'programmer_id' => $programmer->id,
    ]);

    $this->actingAs($programmer)
        ->get(route('programmer.weekly.index', ['tanggal' => '2026-10-19']))
        ->assertOk()
        ->assertSee('name="show"', false)
        ->assertSee('Pilih PT', false)
        ->assertSee('name="pt"', false)
        ->assertSee('Semua PT', false);
});

test('filter pt menyaring order di tabel agenda sesuai perusahaan yang dipilih', function () {
    $pm = User::factory()->pembimbing()->create();
    $programmer = User::factory()->programmer()->create();

    $companyA = TestingCompany::factory()->create();
    $companyB = TestingCompany::factory()->create();

    $orderA = Order::factory()->create([
        'testing_company_id' => $companyA->id,
        'status' => Order::STATUS_ONGOING,
        'assigned_programmer_id' => $programmer->id,
    ]);

    $orderB = Order::factory()->create([
        'testing_company_id' => $companyB->id,
        'status' => Order::STATUS_ONGOING,
        'assigned_programmer_id' => $programmer->id,
    ]);

    $this->actingAs($pm)->post(route('pembimbing.weekly.store'), [
        'agenda_date' => '2026-10-19',
        'programmer_id' => $programmer->id,
    ]);

    // Tanpa filter PT, kedua order tampil.
    $this->actingAs($pm)
        ->get(route('pembimbing.weekly.index', ['tanggal' => '2026-10-19', 'programmer' => $programmer->id]))
        ->assertOk()
        ->assertSee($orderA->no_order)
        ->assertSee($orderB->no_order)
        ->assertSee('Total 2 order');

    // Pilih PT A: hanya order PT A yang tampil, filter tersimpan di URL pagination.
    $this->actingAs($pm)
        ->get(route('pembimbing.weekly.index', [
            'tanggal' => '2026-10-19',
            'programmer' => $programmer->id,
            'pt' => $companyA->id,
        ]))
        ->assertOk()
        ->assertSee($orderA->no_order)
        ->assertDontSee($orderB->no_order)
        ->assertSee('Total 1 order')
        ->assertSee('<option value="'.$companyA->id.'" selected', false);

    // Programmer yang login juga bisa menyaring berdasarkan PT.
    $this->actingAs($programmer)
        ->get(route('programmer.weekly.index', [
            'tanggal' => '2026-10-19',
            'pt' => $companyB->id,
        ]))
        ->assertOk()
        ->assertSee($orderB->no_order)
        ->assertDontSee($orderA->no_order)
        ->assertSee('Total 1 order');
});

test('query show mengatur jumlah order per halaman di tabel agenda', function () {
    $pm = User::factory()->pembimbing()->create();
    $programmer = User::factory()->programmer()->create();

    $orders = collect(range(1, 6))->map(fn () => Order::factory()->create([
        'status' => Order::STATUS_ONGOING,
        'assigned_programmer_id' => $programmer->id,
    ]));

    $this->actingAs($pm)->post(route('pembimbing.weekly.store'), [
        'agenda_date' => '2026-10-19',
        'programmer_id' => $programmer->id,
    ]);

    // show=5 menampilkan 5 order pertama dan menyisakan 1 di halaman berikutnya.
    $this->actingAs($pm)
        ->get(route('pembimbing.weekly.index', [
            'tanggal' => '2026-10-19',
            'programmer' => $programmer->id,
            'show' => 5,
        ]))
        ->assertOk()
        ->assertSee($orders->first()->no_order)
        ->assertDontSee($orders->last()->no_order)
        ->assertSee('<option value="5" selected', false)
        ->assertSee('page=2', false)
        ->assertSee('show=5', false);

    // Nilai show di luar daftar opsi jatuh kembali ke default 5.
    $this->actingAs($pm)
        ->get(route('pembimbing.weekly.index', [
            'tanggal' => '2026-10-19',
            'programmer' => $programmer->id,
            'show' => 7,
        ]))
        ->assertOk()
        ->assertSee($orders->first()->no_order)
        ->assertDontSee($orders->last()->no_order)
        ->assertSee('<option value="5" selected', false)
        ->assertSee('page=2', false);
});

test('programmer hanya melihat agenda miliknya tanpa tombol buat agenda', function () {
    $pm = User::factory()->pembimbing()->create();
    $programmer = User::factory()->programmer()->create();
    $programmerLain = User::factory()->programmer()->create();

    $order = Order::factory()->create([
        'status' => Order::STATUS_ONGOING,
        'assigned_programmer_id' => $programmer->id,
    ]);

    $orderLain = Order::factory()->create([
        'status' => Order::STATUS_ONGOING,
        'assigned_programmer_id' => $programmerLain->id,
    ]);

    foreach ([[$programmer, '2026-10-19'], [$programmerLain, '2026-10-26']] as [$pemilik, $tanggal]) {
        $this->actingAs($pm)->post(route('pembimbing.weekly.store'), [
            'agenda_date' => $tanggal,
            'programmer_id' => $pemilik->id,
        ]);
    }

    $this->actingAs($programmer)
        ->get(route('programmer.weekly.index'))
        ->assertOk()
        ->assertSee($order->no_order)
        ->assertDontSee($orderLain->no_order)
        ->assertDontSee('Buat Agenda Baru')
        ->assertDontSee('Pilih Status');

    // Tanggal agenda milik programmer lain tidak bisa dibuka.
    $this->actingAs($programmer)
        ->get(route('programmer.weekly.index', ['tanggal' => '2026-10-26']))
        ->assertOk()
        ->assertDontSee($orderLain->no_order);
});

test('filter tanggal agenda dikelompokkan per minggu dan minggu sebelumnya tetap dapat diakses', function () {
    $pm = User::factory()->pembimbing()->create();
    $programmer = User::factory()->programmer()->create();

    Order::factory()->create([
        'status' => Order::STATUS_ONGOING,
        'assigned_programmer_id' => $programmer->id,
    ]);

    foreach (['2026-11-09', '2026-11-18', '2026-11-20', '2026-11-25'] as $tanggal) {
        $this->actingAs($pm)->post(route('pembimbing.weekly.store'), [
            'agenda_date' => $tanggal,
            'programmer_id' => $programmer->id,
        ])->assertSessionHasNoErrors();
    }

    $response = $this->actingAs($pm)->get(route('pembimbing.weekly.index', [
        'minggu' => '2026-11-09',
        'programmer' => $programmer->id,
    ]));

    // Dropdown berisi rentang minggu, bukan seluruh tanggal agenda.
    $response->assertOk()
        ->assertSee('name="minggu"', false)
        ->assertSee('9–15 November 2026')
        ->assertSee('16–22 November 2026')
        ->assertSee('23–29 November 2026')
        ->assertDontSee('value="2026-11-18"', false)
        ->assertSee('Agenda 9–15 November 2026');

    // Dua agenda di minggu yang sama hanya menjadi satu pilihan minggu.
    expect(substr_count($response->getContent(), '16–22 November 2026'))->toBe(1)
        ->and(substr_count($response->getContent(), '23–29 November 2026'))->toBe(1);

    // Minggu sebelumnya tetap bisa dibuka dan menampilkan agenda terbarunya.
    $this->actingAs($pm)
        ->get(route('pembimbing.weekly.index', [
            'minggu' => '2026-11-16',
            'programmer' => $programmer->id,
        ]))
        ->assertOk()
        ->assertSee('Agenda 16–22 November 2026')
        ->assertSee('20 November 2026');
});

test('filter programmer dan pt tetap berfungsi saat memilih minggu agenda', function () {
    $pm = User::factory()->pembimbing()->create();
    $programmerA = User::factory()->programmer()->create();
    $programmerB = User::factory()->programmer()->create();

    $companyA = TestingCompany::factory()->create();
    $companyB = TestingCompany::factory()->create();

    $orderA = Order::factory()->create([
        'testing_company_id' => $companyA->id,
        'status' => Order::STATUS_ONGOING,
        'assigned_programmer_id' => $programmerA->id,
    ]);

    $orderB = Order::factory()->create([
        'testing_company_id' => $companyB->id,
        'status' => Order::STATUS_ONGOING,
        'assigned_programmer_id' => $programmerB->id,
    ]);

    // Dua programmer berbeda punya agenda di minggu yang sama.
    foreach ([[$programmerA, '2026-11-17'], [$programmerB, '2026-11-19']] as [$pemilik, $tanggal]) {
        $this->actingAs($pm)->post(route('pembimbing.weekly.store'), [
            'agenda_date' => $tanggal,
            'programmer_id' => $pemilik->id,
        ])->assertSessionHasNoErrors();
    }

    $this->actingAs($pm)
        ->get(route('pembimbing.weekly.index', [
            'minggu' => '2026-11-16',
            'programmer' => $programmerA->id,
            'pt' => $companyA->id,
        ]))
        ->assertOk()
        ->assertSee('Agenda 16–22 November 2026')
        ->assertSee($programmerA->name)
        ->assertSee($orderA->no_order)
        ->assertDontSee($orderB->no_order)
        ->assertSee('Total 1 order');

    $this->actingAs($pm)
        ->get(route('pembimbing.weekly.index', [
            'minggu' => '2026-11-16',
            'programmer' => $programmerB->id,
        ]))
        ->assertOk()
        ->assertSee('19 November 2026')
        ->assertSee($orderB->no_order)
        ->assertDontSee($orderA->no_order);
});

test('tanggal agenda hanya muncul untuk programmer yang dipilih PM', function () {
    $pm = User::factory()->pembimbing()->create();
    $pakVincent = User::factory()->programmer()->create(['name' => 'Pak Vincent']);
    $buVanka = User::factory()->programmer()->create(['name' => 'Bu Vanka']);

    Order::factory()->create([
        'status' => Order::STATUS_ONGOING,
        'assigned_programmer_id' => $pakVincent->id,
    ]);

    Order::factory()->create([
        'status' => Order::STATUS_ONGOING,
        'assigned_programmer_id' => $buVanka->id,
    ]);

    // Agenda Pak Vincent di minggu 16–22 November, agenda Bu Vanka di minggu berikutnya.
    foreach ([[$pakVincent, '2026-11-19'], [$buVanka, '2026-11-24']] as [$pemilik, $tanggal]) {
        $this->actingAs($pm)->post(route('pembimbing.weekly.store'), [
            'agenda_date' => $tanggal,
            'programmer_id' => $pemilik->id,
        ])->assertSessionHasNoErrors();
    }

    // Memilih Bu Vanka: minggu Pak Vincent tidak ikut di pilihan tanggal.
    $this->actingAs($pm)
        ->get(route('pembimbing.weekly.index', [
            'programmer' => $buVanka->id,
            'minggu' => '2026-11-16',
        ]))
        ->assertOk()
        ->assertDontSee('16–22 November 2026')
        ->assertSee('23–29 November 2026')
        ->assertSee('Agenda 23–29 November 2026');

    // Memilih Pak Vincent: minggunya tetap tampil.
    $this->actingAs($pm)
        ->get(route('pembimbing.weekly.index', [
            'programmer' => $pakVincent->id,
            'minggu' => '2026-11-16',
        ]))
        ->assertOk()
        ->assertSee('Agenda 16–22 November 2026');
});

test('programmer tanpa order tidak melihat tanggal agenda kosong', function () {
    $pm = User::factory()->pembimbing()->create();
    $pakVincent = User::factory()->programmer()->create(['name' => 'Pak Vincent']);
    $buVanka = User::factory()->programmer()->create(['name' => 'Bu Vanka']);

    Order::factory()->create([
        'status' => Order::STATUS_ONGOING,
        'assigned_programmer_id' => $pakVincent->id,
    ]);

    // Agenda Bu Vanka tetap dibuat, tetapi tidak ada order untuknya.
    foreach ([[$pakVincent, '2026-11-19'], [$buVanka, '2026-11-24']] as [$pemilik, $tanggal]) {
        $this->actingAs($pm)->post(route('pembimbing.weekly.store'), [
            'agenda_date' => $tanggal,
            'programmer_id' => $pemilik->id,
        ])->assertSessionHasNoErrors();
    }

    $this->actingAs($buVanka)
        ->get(route('programmer.weekly.index'))
        ->assertOk()
        ->assertDontSee('23–29 November 2026')
        ->assertSee('Belum ada agenda meeting');

    $this->actingAs($pakVincent)
        ->get(route('programmer.weekly.index'))
        ->assertOk()
        ->assertSee('16–22 November 2026');
});

test('programmer dapat memilih agenda per minggu', function () {
    $pm = User::factory()->pembimbing()->create();
    $programmer = User::factory()->programmer()->create();

    Order::factory()->create([
        'status' => Order::STATUS_ONGOING,
        'assigned_programmer_id' => $programmer->id,
    ]);

    foreach (['2026-11-09', '2026-11-16'] as $tanggal) {
        $this->actingAs($pm)->post(route('pembimbing.weekly.store'), [
            'agenda_date' => $tanggal,
            'programmer_id' => $programmer->id,
        ])->assertSessionHasNoErrors();
    }

    $this->actingAs($programmer)
        ->get(route('programmer.weekly.index', ['minggu' => '2026-11-09']))
        ->assertOk()
        ->assertSee('name="minggu"', false)
        ->assertSee('Agenda 9–15 November 2026')
        ->assertSee('9 November 2026');
});

test('assign programmer yang diubah memindahkan order ke agenda programmer baru tanpa duplikasi', function () {
    $pm = User::factory()->pembimbing()->create();
    $programmerLama = User::factory()->programmer()->create(['name' => 'Pak Vincent']);
    $programmerBaru = User::factory()->programmer()->create(['name' => 'Bu Vanka']);
    $company = TestingCompany::factory()->create();

    $order = Order::factory()->create([
        'testing_company_id' => $company->id,
        'status' => Order::STATUS_ONGOING,
        'assigned_programmer_id' => $programmerLama->id,
        'modul' => 'Modul A',
        'feature' => 'Fitur A',
        'laporan_testing' => 'Laporan A',
        'level' => 'Level 1',
        'priority' => 'Medium',
    ]);

    foreach ([[$programmerLama, '2026-11-16'], [$programmerBaru, '2026-11-23']] as [$pemilik, $tanggal]) {
        $this->actingAs($pm)->post(route('pembimbing.weekly.store'), [
            'agenda_date' => $tanggal,
            'programmer_id' => $pemilik->id,
        ])->assertSessionHasNoErrors();
    }

    $agendaLama = WeeklyMeeting::query()->where('programmer_id', $programmerLama->id)->firstOrFail();
    $agendaBaru = WeeklyMeeting::query()->where('programmer_id', $programmerBaru->id)->firstOrFail();

    $agendaLama->orders()->updateExistingPivot($order->id, [
        'status' => Order::WEEKLY_ON_PROGRESS,
        'start_date' => '2026-11-16',
        'target_end' => '2026-11-20',
    ]);

    expect($agendaLama->orders()->whereKey($order->id)->exists())->toBeTrue();

    // PM mengubah Assign Programmer dari Pak Vincent menjadi Bu Vanka.
    $this->actingAs($pm)
        ->put(route('pembimbing.orders.update', $order), [
            'testing_company_id' => $company->id,
            'assigned_programmer_id' => $programmerBaru->id,
            'modul' => 'Modul A',
            'feature' => 'Fitur A',
            'laporan_testing' => 'Laporan A',
            'level' => 'Level 1',
            'priority' => 'Medium',
        ])
        ->assertRedirect(route('pembimbing.orders.show', $order));

    $order->refresh();

    expect($order->assigned_programmer_id)->toBe($programmerBaru->id)
        ->and($agendaLama->orders()->whereKey($order->id)->exists())->toBeFalse()
        ->and($agendaBaru->orders()->whereKey($order->id)->count())->toBe(1)
        ->and($order->weeklyMeetings()->count())->toBe(1)
        // Status dan tanggal agenda lama ikut pindah, tidak ter-reset.
        ->and($agendaBaru->orders()->whereKey($order->id)->first()?->pivot->status)
        ->toBe(Order::WEEKLY_ON_PROGRESS);

    // Filter Programmer langsung mengikuti data yang tersimpan.
    $this->actingAs($pm)
        ->get(route('pembimbing.weekly.index', [
            'tanggal' => '2026-11-16',
            'programmer' => $programmerLama->id,
        ]))
        ->assertOk()
        ->assertDontSee($order->no_order);

    $this->actingAs($pm)
        ->get(route('pembimbing.weekly.index', [
            'tanggal' => '2026-11-23',
            'programmer' => $programmerBaru->id,
        ]))
        ->assertOk()
        ->assertSee($order->no_order)
        ->assertSee($programmerBaru->name);
});

test('semua halaman PM dapat dibuka tanpa error', function () {
    $pm = User::factory()->pembimbing()->create();
    $siswa = User::factory()->create();
    $company = TestingCompany::factory()->create();
    $testing = buatTemuan($siswa, $company);
    $order = Order::factory()->create([
        'testing_company_id' => $company->id,
        'testing_id' => $testing->id,
        'created_by' => $pm->id,
    ]);

    $this->actingAs($pm)->get(route('pembimbing.temuan.index'))->assertOk();
    $this->actingAs($pm)->get(route('pembimbing.orders.index'))->assertOk();
    $this->actingAs($pm)->get(route('pembimbing.orders.create'))->assertOk();
    $this->actingAs($pm)->get(route('pembimbing.orders.show', $order))->assertOk();
    $this->actingAs($pm)->get(route('pembimbing.orders.edit', $order))->assertOk();
    $this->actingAs($pm)->get(route('pembimbing.weekly.index'))->assertOk();
});

test('dashboard PM menampilkan jumlah order ongoing setiap programmer', function () {
    $pm = User::factory()->pembimbing()->create();
    $programmerSibuk = User::factory()->programmer()->create(['name' => 'Raka Programmer']);
    $programmerSenggang = User::factory()->programmer()->create(['name' => 'Dina Programmer']);

    $orderRaka = Order::factory()->create([
        'created_by' => $pm->id,
        'assigned_programmer_id' => $programmerSibuk->id,
        'status' => Order::STATUS_ONGOING,
    ]);

    $orderRakaLain = Order::factory()->create([
        'created_by' => $pm->id,
        'assigned_programmer_id' => $programmerSibuk->id,
        'status' => Order::STATUS_ONGOING,
    ]);

    Order::factory()->create([
        'created_by' => $pm->id,
        'assigned_programmer_id' => $programmerSibuk->id,
        'status' => Order::STATUS_LIVE,
    ]);

    $orderDina = Order::factory()->create([
        'created_by' => $pm->id,
        'assigned_programmer_id' => $programmerSenggang->id,
        'status' => Order::STATUS_ONGOING,
    ]);

    $this->actingAs($pm)
        ->get(route('pembimbing.dashboard'))
        ->assertOk()
        ->assertSee('Jumlah Total Order Programmer')
        ->assertSee('Total Order Ongoing')
        ->assertSeeInOrder([
            'Raka Programmer',
            '2 Order',
            'Dina Programmer',
            '1 Order',
        ])
        // Setiap order ongoing tampil sebagai pilihan yang menuju detail order.
        ->assertSee(e(route('pembimbing.orders.show', $orderRaka)), false)
        ->assertSee(e(route('pembimbing.orders.show', $orderRakaLain)), false)
        ->assertSee(e(route('pembimbing.orders.show', $orderDina)), false)
        ->assertDontSee(e(route('pembimbing.orders.index', [
            'programmer' => $programmerSibuk->id,
            'status' => Order::STATUS_ONGOING,
        ])), false);
});

test('PM dapat memfilter daftar order berdasarkan programmer', function () {
    $pm = User::factory()->pembimbing()->create();
    $programmerDipilih = User::factory()->programmer()->create(['name' => 'Programmer Pilihan']);
    $programmerLain = User::factory()->programmer()->create(['name' => 'Programmer Lain']);

    $orderDipilih = Order::factory()->create([
        'created_by' => $pm->id,
        'assigned_programmer_id' => $programmerDipilih->id,
    ]);

    $orderLain = Order::factory()->create([
        'created_by' => $pm->id,
        'assigned_programmer_id' => $programmerLain->id,
    ]);

    $this->actingAs($pm)
        ->get(route('pembimbing.orders.index', [
            'jenis' => 'bug',
            'programmer' => $programmerDipilih->id,
        ]))
        ->assertOk()
        ->assertSee('Semua Programmer')
        ->assertSee('Programmer Pilihan')
        ->assertSee($orderDipilih->no_order)
        ->assertDontSee($orderLain->no_order);
});

test('PM dapat memfilter daftar order berdasarkan status weekly meeting', function () {
    $pm = User::factory()->pembimbing()->create();

    $orderDone = Order::factory()->create([
        'created_by' => $pm->id,
        'weekly_meeting_status' => Order::WEEKLY_DONE,
    ]);

    $orderBug = Order::factory()->create([
        'created_by' => $pm->id,
        'weekly_meeting_status' => Order::WEEKLY_BUG,
    ]);

    $this->actingAs($pm)
        ->get(route('pembimbing.orders.index', [
            'jenis' => 'bug',
            'weekly' => Order::WEEKLY_DONE,
        ]))
        ->assertOk()
        ->assertSee('Semua Weekly Meeting')
        ->assertSee('<option value="'.Order::WEEKLY_DONE.'" selected', false)
        ->assertSee($orderDone->no_order)
        ->assertDontSee($orderBug->no_order);
});

test('programmer dapat memfilter order miliknya berdasarkan status weekly meeting', function () {
    $programmer = User::factory()->programmer()->create();

    $orderDone = Order::factory()->create([
        'assigned_programmer_id' => $programmer->id,
        'weekly_meeting_status' => Order::WEEKLY_DONE,
    ]);

    $orderBug = Order::factory()->create([
        'assigned_programmer_id' => $programmer->id,
        'weekly_meeting_status' => Order::WEEKLY_BUG,
    ]);

    $this->actingAs($programmer)
        ->get(route('programmer.orders.index', [
            'jenis' => 'bug',
            'weekly' => Order::WEEKLY_DONE,
        ]))
        ->assertOk()
        ->assertSee('Semua Weekly Meeting')
        ->assertSee('<option value="'.Order::WEEKLY_DONE.'" selected', false)
        ->assertSee($orderDone->no_order)
        ->assertDontSee($orderBug->no_order);
});

test('semua halaman PM memakai sidebar yang sama', function () {
    $pm = User::factory()->pembimbing()->create();
    $siswa = User::factory()->create();
    $company = TestingCompany::factory()->create();
    buatTemuan($siswa, $company);

    $kelasSidebar = 'hidden lg:flex w-60 bg-gradient-to-b from-[#0b1f3a] via-[#0d2547] to-[#0b1f3a]';
    $kelasTopbar = 'sticky top-0 z-30 bg-white/95 backdrop-blur border-b border-slate-200';

    foreach ([
        route('pembimbing.dashboard') => 'Dashboard PM',
        route('pembimbing.laporan.index') => 'Laporan Harian',
        route('pembimbing.testing.index') => 'Bug / Testing',
        route('pembimbing.temuan.index') => 'Temuan Tester',
        route('pembimbing.orders.index') => 'Bug / Request',
        route('pembimbing.weekly.index') => 'Weekly Meeting',
    ] as $url => $judul) {
        $html = $this->actingAs($pm)
            ->get($url)
            ->assertOk()
            ->assertSee('Bug / Request')
            ->assertSee($judul)
            ->getContent();

        expect(substr_count($html, '<aside'))->toBe(1)
            ->and(substr_count($html, $kelasSidebar))->toBe(1)
            ->and(substr_count($html, 'lg:ml-60'))->toBeGreaterThanOrEqual(1)
            ->and(substr_count($html, '<header'))->toBe(1)
            ->and(substr_count($html, $kelasTopbar))->toBe(1)
            ->and(substr_count($html, 'h-14 px-4 sm:px-6'))->toBe(1);
    }
});

test('sidebar programmer menampilkan ikon pada tombol keluar', function () {
    $programmer = User::factory()->programmer()->create();

    $this->actingAs($programmer)
        ->get(route('programmer.orders.index'))
        ->assertOk()
        ->assertSee('Keluar')
        ->assertSee('M10 17l5-5-5-5', false);
});

test('aksi cepat dashboard admin menyediakan role programmer', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('Aksi Cepat')
        ->assertSee('value="programmer"', false)
        ->assertSee('Programmer');
});

test('semua halaman admin memakai sidebar yang sama', function () {
    $admin = User::factory()->admin()->create();
    $user = User::factory()->create();

    $kelasSidebar = 'hidden lg:flex w-56 bg-gradient-to-b from-[#0b1f3a] via-[#0d2547] to-[#0b1f3a]';
    $kelasTopbar = 'sticky top-0 z-30 bg-white/95 backdrop-blur border-b border-slate-200';

    foreach ([
        route('admin.dashboard') => 'Dashboard Admin',
        route('admin.user.index') => 'Kelola User',
        route('admin.user.create') => 'Tambah User',
        route('admin.user.edit', $user) => 'Edit User',
    ] as $url => $judul) {
        $html = $this->actingAs($admin)
            ->get($url)
            ->assertOk()
            ->assertSee('Dashboard')
            ->assertSee('Kelola User')
            ->assertSee($judul)
            ->getContent();

        expect(substr_count($html, '<aside'))->toBe(1)
            ->and(substr_count($html, $kelasSidebar))->toBe(1)
            ->and(substr_count($html, 'lg:ml-56'))->toBeGreaterThanOrEqual(1)
            ->and(substr_count($html, 'lg:ml-72'))->toBe(0)
            ->and(substr_count($html, '<header'))->toBe(1)
            ->and(substr_count($html, $kelasTopbar))->toBe(1)
            ->and(substr_count($html, 'h-12 px-4 sm:px-5'))->toBe(1)
            ->and(substr_count($html, 'h-20 px-5 sm:px-8'))->toBe(0);
    }
});

test('halaman Bug / Request PM menggabungkan tab Bug dan Req/Saran', function () {
    $pm = User::factory()->pembimbing()->create();
    $siswa = User::factory()->create();

    $saran = SaranPerbaikan::create([
        'user_id' => $siswa->id,
        'pt' => 'PT Contoh Saran',
        'fitur' => 'Export PDF',
        'temuan' => 'Export gagal.',
        'saran' => 'Perbaiki format export.',
        'status' => 'menunggu_review',
    ]);

    $this->actingAs($pm)
        ->get(route('pembimbing.orders.index'))
        ->assertOk()
        ->assertSee('Jenis Laporan')
        ->assertSee('Daftar Order')
        ->assertDontSee('Saran Perbaikan')
        ->assertDontSee('Bug / Testing');

    $this->actingAs($pm)
        ->get(route('pembimbing.orders.index', ['jenis' => 'saran']))
        ->assertOk()
        ->assertSee('Daftar Req / Saran')
        ->assertSee($saran->pt)
        ->assertSee('Riwayat Catatan PM')
        ->assertSee('Ubah status')
        ->assertSee('name="catatan_baru"', false)
        // Review sekarang lewat aksi detail (ikon mata), tanpa tombol Kelola Review.
        ->assertDontSee('Kelola Review');
});

test('PM dapat memberi catatan saran dari halaman Bug / Request tanpa mengubah status', function () {
    $pm = User::factory()->pembimbing()->create();
    $siswa = User::factory()->create();

    $saran = SaranPerbaikan::create([
        'user_id' => $siswa->id,
        'pt' => 'PT Contoh Catatan',
        'fitur' => 'Export PDF',
        'temuan' => 'Export gagal.',
        'saran' => 'Perbaiki format export.',
        'status' => 'menunggu_review',
    ]);

    $this->actingAs($pm)
        ->from(route('pembimbing.orders.index', ['jenis' => 'saran']))
        ->put(route('pembimbing.saran.updateStatus', $saran), [
            'saran_id' => $saran->id,
            'status' => 'menunggu_review',
            'catatan_baru' => 'Mohon lengkapi langkah reproduksi.',
        ])
        ->assertRedirect(route('pembimbing.orders.index', ['jenis' => 'saran']))
        ->assertSessionHas('status', 'Catatan berhasil ditambahkan.');

    $catatan = $saran->catatanPembimbing()
        ->where('pembimbing_id', $pm->id)
        ->first();

    expect($saran->fresh()->status)->toBe('menunggu_review')
        ->and($catatan)->not->toBeNull()
        ->and($catatan->catatan)->toBe('Mohon lengkapi langkah reproduksi.');
});

test('PM dapat mengubah status saran dari detail dan catatan wajib saat Perlu Revisi', function () {
    $pm = User::factory()->pembimbing()->create();
    $siswa = User::factory()->create();

    $saran = SaranPerbaikan::create([
        'user_id' => $siswa->id,
        'pt' => 'PT Contoh Revisi',
        'fitur' => 'Notifikasi',
        'temuan' => 'Notifikasi tidak muncul.',
        'saran' => 'Tambahkan notifikasi.',
        'status' => 'menunggu_review',
    ]);

    // Belum punya catatan dan status Perlu Revisi -> catatan wajib
    $this->actingAs($pm)
        ->from(route('pembimbing.orders.index', ['jenis' => 'saran']))
        ->put(route('pembimbing.saran.updateStatus', $saran), [
            'saran_id' => $saran->id,
            'status' => 'perlu_revisi',
        ])
        ->assertSessionHasErrors('catatan_baru');

    expect($saran->fresh()->status)->toBe('menunggu_review');

    // Dengan catatan -> status berubah
    $this->actingAs($pm)
        ->from(route('pembimbing.orders.index', ['jenis' => 'saran']))
        ->put(route('pembimbing.saran.updateStatus', $saran), [
            'saran_id' => $saran->id,
            'status' => 'perlu_revisi',
            'catatan_baru' => 'Perbaiki lalu kirim ulang.',
        ])
        ->assertSessionHasNoErrors();

    expect($saran->fresh()->status)->toBe('perlu_revisi');
});

test('PM dapat mengedit dan menghapus catatannya dari detail saran di halaman Bug / Request', function () {
    $pm = User::factory()->pembimbing()->create();
    $siswa = User::factory()->create();

    $saran = SaranPerbaikan::create([
        'user_id' => $siswa->id,
        'pt' => 'PT Contoh Catatan Sendiri',
        'fitur' => 'Export Excel',
        'temuan' => 'Export kosong.',
        'saran' => 'Perbaiki export.',
        'status' => 'perlu_revisi',
    ]);

    $catatan = CatatanSaran::create([
        'saran_perbaikan_id' => $saran->id,
        'pembimbing_id' => $pm->id,
        'catatan' => 'Catatan lama.',
    ]);

    // Catatan milik sendiri tampil dengan tombol edit & hapus di dalam modal detail.
    $this->actingAs($pm)
        ->get(route('pembimbing.orders.index', ['jenis' => 'saran']))
        ->assertOk()
        ->assertSee('note-view-'.$catatan->id, false)
        ->assertSee('note-edit-'.$catatan->id, false)
        ->assertSee('name="catatan_edit"', false)
        ->assertSee('Hapus catatan');

    $this->actingAs($pm)
        ->from(route('pembimbing.orders.index', ['jenis' => 'saran']))
        ->put(route('pembimbing.saran.catatan.update', $saran), [
            'saran_id' => $saran->id,
            'catatan_edit' => 'Catatan baru.',
        ])
        ->assertSessionHasNoErrors();

    expect($catatan->fresh()->catatan)->toBe('Catatan baru.');

    $this->actingAs($pm)
        ->from(route('pembimbing.orders.index', ['jenis' => 'saran']))
        ->delete(route('pembimbing.saran.catatan.delete', $saran))
        ->assertSessionHasNoErrors();

    expect($saran->catatanPembimbing()->count())->toBe(0);
});

test('programmer punya kontrol update status, forum, dan upload di halaman order', function () {
    $programmer = User::factory()->programmer()->create();
    $order = Order::factory()->create([
        'assigned_programmer_id' => $programmer->id,
    ]);

    $response = $this->actingAs($programmer)
        ->get(route('programmer.orders.index'))
        ->assertOk()
        ->assertSee('Progres');

    $dom = new DOMDocument;

    libxml_use_internal_errors(true);
    $dom->loadHTML($response->getContent());
    libxml_clear_errors();

    $xpath = new DOMXPath($dom);

    // Tabel hanya menampilkan progres: tidak ada kolom / form update di dalam tabel.
    expect($xpath->query('//table//th[normalize-space()="Update"]')->length)->toBe(0)
        ->and($xpath->query('//table//form[contains(@action, "/status")]')->length)->toBe(0)
        ->and($xpath->query('//form[contains(@action, "/status")]')->length)->toBe(0);

    // Kolom Aksi hanya berisi tautan detail; ubah progres dilakukan di halaman detail.
    $cellAksi = $xpath->query('//td[contains(@class, "sp-aksi")][.//a]')->item(0);

    expect($cellAksi)->not->toBeNull()
        ->and($cellAksi->getElementsByTagName('button')->length)->toBe(0)
        ->and($cellAksi->getElementsByTagName('a')->length)->toBe(1)
        ->and($cellAksi->getElementsByTagName('a')->item(0)->getAttribute('href'))
        ->toBe(route('programmer.orders.show', $order));

    $this->actingAs($programmer)
        ->get(route('programmer.orders.show', $order))
        ->assertOk()
        ->assertSee('Done Commit &amp; Push', false)
        ->assertDontSee('Done – To Dev')
        ->assertDontSee('Done – To Live')
        ->assertDontSee('Simpan Progress')
        ->assertSee('Update Progress')
        ->assertSee('Terpisah dari forum diskusi')
        ->assertSee('Forum Diskusi Order')
        ->assertSee('name="bukti"', false)
        ->assertSee('name="attachment"', false);
});

test('programmer menandai selesai lewat Done Commit & Push dan tidak dapat membuka kembali order', function () {
    $programmer = User::factory()->programmer()->create();
    $order = Order::factory()->create([
        'status' => Order::STATUS_ONGOING,
        'assigned_programmer_id' => $programmer->id,
    ]);

    $this->actingAs($programmer)
        ->post(route('programmer.orders.status', $order), [
            'status' => Order::STATUS_COMMIT,
            'catatan' => 'Sudah commit dan push ke branch main.',
        ])
        ->assertRedirect(route('programmer.orders.show', $order));

    $order->refresh();

    expect($order->status)->toBe(Order::STATUS_COMMIT)
        ->and($order->statusLabel())->toBe('Done Commit & Push')
        ->and($order->finished_at)->not->toBeNull()
        ->and($order->progressLogs()->count())->toBe(1);

    // Setelah selesai, programmer tidak dapat membuka kembali order.
    $this->actingAs($programmer)
        ->get(route('programmer.orders.show', $order))
        ->assertOk()
        ->assertDontSee('Buka Kembali (Ongoing)')
        ->assertDontSee('name="status" value="ongoing"', false)
        ->assertDontSee('name="status" value="commit"', false)
        ->assertSee('Hanya PM yang dapat membuka kembali order');

    $this->actingAs($programmer)
        ->post(route('programmer.orders.status', $order), [
            'status' => Order::STATUS_ONGOING,
            'catatan' => 'Masih ada revisi.',
        ])
        ->assertRedirect(route('programmer.orders.show', $order))
        ->assertSessionHas('error');

    $order->refresh();

    expect($order->status)->toBe(Order::STATUS_COMMIT)
        ->and($order->progressLogs()->count())->toBe(1);

    // Programmer juga tidak dapat mengirim status Ongoing untuk order yang masih Ongoing.
    $orderOngoing = Order::factory()->create([
        'status' => Order::STATUS_ONGOING,
        'assigned_programmer_id' => $programmer->id,
    ]);

    $this->actingAs($programmer)
        ->post(route('programmer.orders.status', $orderOngoing), [
            'status' => Order::STATUS_ONGOING,
        ])
        ->assertSessionHasErrors('status');

    expect($orderOngoing->fresh()->status)->toBe(Order::STATUS_ONGOING)
        ->and($orderOngoing->progressLogs()->count())->toBe(0);
});

test('Done Commit & Push ikut memperbarui Bug / Request dan weekly meeting programmer', function () {
    $pm = User::factory()->pembimbing()->create();
    $programmer = User::factory()->programmer()->create();
    $order = Order::factory()->create([
        'status' => Order::STATUS_ONGOING,
        'assigned_programmer_id' => $programmer->id,
    ]);

    $this->actingAs($pm)->post(route('pembimbing.weekly.store'), [
        'agenda_date' => '2026-10-19',
        'programmer_id' => $programmer->id,
    ]);

    $agenda = WeeklyMeeting::firstOrFail();

    $this->actingAs($programmer)
        ->post(route('programmer.orders.status', $order), [
            'status' => Order::STATUS_COMMIT,
            'catatan' => 'Sudah commit dan push ke branch main.',
        ])
        ->assertRedirect(route('programmer.orders.show', $order));

    expect($order->fresh()->weekly_meeting_status)->toBe(Order::WEEKLY_ON_QC)
        ->and($agenda->orders()->first()->pivot->status)->toBe(Order::WEEKLY_ON_QC);

    // Bug / Request programmer menampilkan progres dan status weekly meeting terbaru.
    $this->actingAs($programmer)
        ->get(route('programmer.orders.index'))
        ->assertOk()
        ->assertSee($order->no_order)
        ->assertSee('Done Commit & Push')
        ->assertSee(Order::weeklyStatusLabelFor(Order::WEEKLY_ON_QC));

    // Halaman weekly meeting menyembunyikan order yang sudah selesai (bukan ongoing).
    $this->actingAs($programmer)
        ->get(route('programmer.weekly.index'))
        ->assertOk()
        ->assertDontSee($order->no_order);

    // Programmer tidak dapat membuka kembali order ke Ongoing.
    $this->actingAs($programmer)
        ->post(route('programmer.orders.status', $order), [
            'status' => Order::STATUS_ONGOING,
        ])
        ->assertRedirect(route('programmer.orders.show', $order))
        ->assertSessionHas('error');

    expect($order->fresh()->status)->toBe(Order::STATUS_COMMIT)
        ->and($order->fresh()->weekly_meeting_status)->toBe(Order::WEEKLY_ON_QC)
        ->and($agenda->orders()->first()->pivot->status)->toBe(Order::WEEKLY_ON_QC);

    // Order selesai tetap tidak tampil di agenda weekly programmer.
    $this->actingAs($programmer)
        ->get(route('programmer.weekly.index'))
        ->assertOk()
        ->assertDontSee($order->no_order);
});

test('menu weekly meeting hanya menampilkan order berstatus ongoing', function () {
    $pm = User::factory()->pembimbing()->create();
    $programmer = User::factory()->programmer()->create();

    $orderOngoing = Order::factory()->create([
        'status' => Order::STATUS_ONGOING,
        'assigned_programmer_id' => $programmer->id,
    ]);

    $orderSelesai = Order::factory()->create([
        'status' => Order::STATUS_ONGOING,
        'assigned_programmer_id' => $programmer->id,
    ]);

    $this->actingAs($pm)->post(route('pembimbing.weekly.store'), [
        'agenda_date' => '2026-10-19',
        'programmer_id' => $programmer->id,
    ]);

    // Kedua order masuk agenda selama masih ongoing, lalu satu selesai.
    $orderSelesai->update(['status' => Order::STATUS_DEV]);

    $this->actingAs($pm)
        ->get(route('pembimbing.weekly.index', ['tanggal' => '2026-10-19', 'programmer' => $programmer->id]))
        ->assertOk()
        ->assertSee($orderOngoing->no_order)
        ->assertDontSee($orderSelesai->no_order)
        ->assertSee('Total 1 order');

    $this->actingAs($programmer)
        ->get(route('programmer.weekly.index', ['tanggal' => '2026-10-19']))
        ->assertOk()
        ->assertSee($orderOngoing->no_order)
        ->assertDontSee($orderSelesai->no_order)
        ->assertSee('Total 1 order');
});

test('programmer tidak dapat menandai order Done – To Live', function () {
    $programmer = User::factory()->programmer()->create();
    $order = Order::factory()->create([
        'status' => Order::STATUS_ONGOING,
        'assigned_programmer_id' => $programmer->id,
    ]);

    $this->actingAs($programmer)
        ->post(route('programmer.orders.status', $order), [
            'status' => Order::STATUS_LIVE,
        ])
        ->assertSessionHasErrors('status');

    expect($order->fresh()->status)->toBe(Order::STATUS_ONGOING);
});

test('halaman Bug / Request programmer punya tab Req/Saran', function () {
    $programmer = User::factory()->programmer()->create();
    $siswa = User::factory()->create();

    $saran = SaranPerbaikan::create([
        'user_id' => $siswa->id,
        'pt' => 'PT Saran Programmer',
        'fitur' => 'Notifikasi',
        'temuan' => 'Notifikasi tidak muncul.',
        'saran' => 'Tambahkan notifikasi.',
        'status' => 'menunggu_review',
    ]);

    $this->actingAs($programmer)
        ->get(route('programmer.orders.index'))
        ->assertOk()
        ->assertSee('Jenis Laporan')
        ->assertSee('Order Saya');

    $this->actingAs($programmer)
        ->get(route('programmer.orders.index', ['jenis' => 'saran']))
        ->assertOk()
        ->assertSee('Daftar Req / Saran')
        ->assertSee($saran->pt);
});

test('list Bug / Request programmer diurutkan dari deadline terdekat', function () {
    $programmer = User::factory()->programmer()->create();

    $tanpaDeadline = Order::factory()->create([
        'assigned_programmer_id' => $programmer->id,
        'deadline' => null,
    ]);
    $deadlineJauh = Order::factory()->create([
        'assigned_programmer_id' => $programmer->id,
        'deadline' => now()->addDays(14)->toDateString(),
    ]);
    $deadlineDekat = Order::factory()->create([
        'assigned_programmer_id' => $programmer->id,
        'deadline' => now()->addDays(2)->toDateString(),
    ]);

    $this->actingAs($programmer)
        ->get(route('programmer.orders.index', ['jenis' => 'bug']))
        ->assertOk()
        ->assertViewHas('orders', fn ($orders) => $orders->pluck('id')->all() === [
            $deadlineDekat->id,
            $deadlineJauh->id,
            $tanpaDeadline->id,
        ]);
});

test('pagination Bug / Request programmer memakai gaya Laporan Harian', function () {
    $programmer = User::factory()->programmer()->create();

    Order::factory()->count(12)->create([
        'assigned_programmer_id' => $programmer->id,
    ]);

    $this->actingAs($programmer)
        ->get(route('programmer.orders.index'))
        ->assertOk()
        ->assertSee('lh-pager', false)
        ->assertSee('<span class="lh-pg num on">1</span>', false)
        ->assertSee('Menampilkan')
        ->assertSee(route('programmer.orders.index', ['page' => 2]), false);

    $this->actingAs($programmer)
        ->get(route('programmer.orders.index', ['page' => 2]))
        ->assertOk()
        ->assertSee('<span class="lh-pg num on">2</span>', false);
});

test('pagination Bug / Request programmer tetap tampil saat data hanya satu halaman', function () {
    $programmer = User::factory()->programmer()->create();

    Order::factory()->create([
        'assigned_programmer_id' => $programmer->id,
    ]);

    $this->actingAs($programmer)
        ->get(route('programmer.orders.index'))
        ->assertOk()
        ->assertSee('<span class="lh-pg num on">1</span>', false)
        ->assertSee('<span class="lh-pg off">Previous</span>', false)
        ->assertSee('<span class="lh-pg off">Next</span>', false);
});

test('programmer punya menu dan halaman Laporan Harian', function () {
    $programmer = User::factory()->programmer()->create();

    Laporan::create([
        'user_id' => $programmer->id,
        'tanggal' => now()->toDateString(),
        'judul' => 'Belajar testing modul',
        'kegiatan' => 'Menguji modul Document BC.',
    ]);

    $this->actingAs($programmer)
        ->get(route('programmer.laporan.index'))
        ->assertOk()
        ->assertSee('Laporan Harian')
        ->assertSee('Belajar testing modul')
        ->assertSee('Daftar Laporan')
        ->assertSee('Semua Bulan')
        ->assertSee('Januari')
        ->assertSee('Desember')
        ->assertDontSee('Semua Kelompok')
        ->assertSee('Menampilkan')
        ->assertSee('Search:');

    $this->actingAs($programmer)
        ->get(route('programmer.dashboard'))
        ->assertOk()
        ->assertSee('Laporan Harian');
});

test('halaman Laporan Harian PM memakai tabel dan pagination seperti tester', function () {
    $pm = User::factory()->pembimbing()->create();
    $siswa = User::factory()->create(['kelompok' => 'Kelompok 1']);

    foreach (range(1, 12) as $i) {
        Laporan::create([
            'user_id' => $siswa->id,
            'tanggal' => now()->subDays($i)->toDateString(),
            'judul' => "Laporan PM {$i}",
            'kegiatan' => "Kegiatan PM {$i}.",
        ]);
    }

    $this->actingAs($pm)
        ->get(route('pembimbing.laporan.index'))
        ->assertOk()
        ->assertSee('lh-table', false)
        ->assertSee('lh-pager', false)
        ->assertSee('<span class="lh-pg num on">1</span>', false)
        ->assertSee(route('pembimbing.laporan.index', ['page' => 2]), false)
        ->assertSee('Menampilkan')
        ->assertDontSee('data per halaman');

    $this->actingAs($pm)
        ->get(route('pembimbing.laporan.index', ['page' => 2]))
        ->assertOk()
        ->assertSee('<span class="lh-pg num on">2</span>', false);
});

test('Laporan Harian PM punya dropdown programmer dan data programmer tampil setelah dipilih', function () {
    $pm = User::factory()->pembimbing()->create();
    $siswa = User::factory()->create(['kelompok' => 'Kelompok 1']);
    $programmerA = User::factory()->programmer()->create(['name' => 'Programmer Alpha']);
    $programmerB = User::factory()->programmer()->create(['name' => 'Programmer Beta']);

    $laporanSiswa = Laporan::create([
        'user_id' => $siswa->id,
        'tanggal' => now()->toDateString(),
        'judul' => 'Laporan Tester',
        'kegiatan' => 'Menguji modul invoice.',
    ]);

    $laporanA = Laporan::create([
        'user_id' => $programmerA->id,
        'tanggal' => now()->toDateString(),
        'judul' => 'Laporan Programmer Alpha',
        'kegiatan' => 'Memperbaiki modul invoice.',
    ]);

    Laporan::create([
        'user_id' => $programmerB->id,
        'tanggal' => now()->toDateString(),
        'judul' => 'Laporan Programmer Beta',
        'kegiatan' => 'Menambahkan laporan export.',
    ]);

    // Default (tanpa memilih programmer): data programmer tidak tampil
    $this->actingAs($pm)
        ->get(route('pembimbing.laporan.index'))
        ->assertOk()
        ->assertSee('name="programmer"', false)
        ->assertSee('name="mode"', false)
        ->assertSee('<div id="kelompokWrap">', false)
        ->assertSee('<div id="programmerWrap">', false)
        ->assertSee('function syncFilterDropdowns()', false)
        ->assertSee('Semua Programmer')
        ->assertSee('Januari')
        ->assertSee('Desember')
        ->assertSee('Programmer Alpha')
        ->assertSee('Laporan Tester')
        ->assertSee('Laporan Harian Tester')
        ->assertSee('<title>Laporan Harian Tester | MIU Order App</title>', false)
        ->assertDontSee('Laporan Harian Programmer')
        ->assertSee('>Pembuat <span', false)
        ->assertDontSee('>Oleh <span', false)
        ->assertSee("document.getElementById('programmer').value=''", false)
        ->assertSee('<td>Kelompok 1</td>', false)
        ->assertDontSee('Laporan Programmer Alpha')
        ->assertDontSee('Laporan Programmer Beta');

    // Filter kelompok: dropdown programmer disembunyikan, data tester tampil
    $this->actingAs($pm)
        ->get(route('pembimbing.laporan.index', ['kelompok' => 'Kelompok 1']))
        ->assertOk()
        ->assertSee('<div id="kelompokWrap">', false)
        ->assertSee('<div id="programmerWrap" style="display:none">', false)
        ->assertSee('Laporan Tester')
        ->assertDontSee('Laporan Programmer Alpha');

    // Mode "Semua Kelompok" hasil pilihan kelompok: dropdown programmer tetap tersembunyi
    $this->actingAs($pm)
        ->get(route('pembimbing.laporan.index', ['mode' => 'kelompok']))
        ->assertOk()
        ->assertSee('<div id="kelompokWrap">', false)
        ->assertSee('<div id="programmerWrap" style="display:none">', false)
        ->assertSee('Laporan Tester')
        ->assertDontSee('Laporan Programmer Alpha');

    // "Semua Programmer": semua laporan programmer tampil, data tester tidak
    $this->actingAs($pm)
        ->get(route('pembimbing.laporan.index', ['mode' => 'programmer']))
        ->assertOk()
        ->assertSee('<div id="kelompokWrap" style="display:none">', false)
        ->assertSee('<div id="programmerWrap">', false)
        ->assertSee('Laporan Harian Programmer')
        ->assertSee('<title>Laporan Harian Programmer | MIU Order App</title>', false)
        ->assertDontSee('Laporan Harian Tester')
        ->assertSee('Laporan Programmer Alpha')
        ->assertSee('Laporan Programmer Beta')
        ->assertSee('<td>Programmer Alpha</td>', false)
        ->assertSee('<td>Programmer Beta</td>', false)
        ->assertDontSee('Laporan Tester');

    // Memilih dropdown programmer menampilkan laporan programmer tersebut
    $this->actingAs($pm)
        ->get(route('pembimbing.laporan.index', ['programmer' => $programmerA->id]))
        ->assertOk()
        ->assertSee('<div id="kelompokWrap" style="display:none">', false)
        ->assertSee('<div id="programmerWrap">', false)
        ->assertSee('Laporan Harian Programmer')
        ->assertSee('<title>Laporan Harian Programmer | MIU Order App</title>', false)
        ->assertDontSee('Laporan Harian Tester')
        ->assertSee('Laporan Programmer Alpha')
        ->assertSee('<td>Programmer Alpha</td>', false)
        ->assertDontSee('<td>Kelompok 1</td>', false)
        ->assertDontSee('Laporan Programmer Beta')
        ->assertDontSee('Laporan Tester');

    // Detail laporan programmer bisa dibuka oleh pembimbing
    $this->actingAs($pm)
        ->get(route('pembimbing.laporan.show', $laporanA))
        ->assertOk()
        ->assertSee('Laporan Programmer Alpha');

    // Laporan tester tetap bisa dibuka
    $this->actingAs($pm)
        ->get(route('pembimbing.laporan.show', $laporanSiswa))
        ->assertOk();
});

test('halaman detail Laporan Harian PM memakai tab seperti tester', function () {
    $pm = User::factory()->pembimbing()->create();
    $siswa = User::factory()->create(['kelompok' => 'Kelompok 1']);

    $laporan = Laporan::create([
        'user_id' => $siswa->id,
        'tanggal' => now()->toDateString(),
        'judul' => 'Cek modul invoice',
        'kegiatan' => 'Menguji modul invoice.',
    ]);

    $this->actingAs($pm)
        ->get(route('pembimbing.laporan.show', $laporan))
        ->assertOk()
        ->assertSee('id="tabInformasi"', false)
        ->assertSee('id="tabCatatan"', false)
        ->assertSee('id="panelInformasi"', false)
        ->assertSee('id="panelCatatan"', false)
        ->assertSee('tampilkanTab', false)
        ->assertSee('Cek modul invoice')
        ->assertSee('Belum ada catatan PM')
        ->assertDontSee('Belum ada catatan pembimbing');
});

test('halaman Laporan Harian programmer mendukung filter seperti siswa', function () {
    $programmer = User::factory()->programmer()->create();

    Laporan::create([
        'user_id' => $programmer->id,
        'tanggal' => '2026-10-10',
        'judul' => 'Laporan Oktober',
        'kegiatan' => 'Menguji modul invoice.',
    ]);

    Laporan::create([
        'user_id' => $programmer->id,
        'tanggal' => '2026-07-10',
        'judul' => 'Laporan Juli',
        'kegiatan' => 'Menginput data pelanggan.',
    ]);

    $this->actingAs($programmer)
        ->get(route('programmer.laporan.index', ['search' => 'Laporan Oktober']))
        ->assertOk()
        ->assertSee('Laporan Oktober')
        ->assertDontSee('Laporan Juli');

    $this->actingAs($programmer)
        ->get(route('programmer.laporan.index', ['bulan' => 7]))
        ->assertOk()
        ->assertSee('Laporan Juli')
        ->assertDontSee('Laporan Oktober');

    $this->actingAs($programmer)
        ->get(route('programmer.laporan.index', ['show' => 5]))
        ->assertOk()
        ->assertSee('Laporan Oktober')
        ->assertSee('Laporan Juli');

    $this->actingAs($programmer)
        ->get(route('programmer.laporan.index', ['search' => 'tidak-ada-data']))
        ->assertOk()
        ->assertSee('Belum ada laporan');
});

test('programmer dapat menambah laporan harian sendiri', function () {
    $programmer = User::factory()->programmer()->create();

    $this->actingAs($programmer)
        ->get(route('programmer.laporan.create'))
        ->assertOk()
        ->assertSee('Buat Laporan Harian');

    $this->actingAs($programmer)
        ->post(route('programmer.laporan.store'), [
            'tanggal' => '2026-10-27',
            'judul' => 'Perbaikan modul invoice',
            'kegiatan' => 'Memperbaiki validasi form invoice.',
        ])
        ->assertRedirect(route('programmer.laporan.index'))
        ->assertSessionHas('success', 'Laporan berhasil dibuat.');

    $laporan = Laporan::where('user_id', $programmer->id)->first();

    expect($laporan)->not->toBeNull()
        ->and($laporan->judul)->toBe('Perbaikan modul invoice')
        ->and($laporan->kegiatan)->toBe('Memperbaiki validasi form invoice.')
        ->and($laporan->tanggal->format('Y-m-d'))->toBe('2026-10-27');

    // Laporan yang baru disimpan langsung tampil di halaman Laporan Harian.
    $this->actingAs($programmer)
        ->get(route('programmer.laporan.index'))
        ->assertOk()
        ->assertSee('Perbaikan modul invoice')
        ->assertSee('Memperbaiki validasi form invoice.');

    $this->actingAs($programmer)
        ->post(route('programmer.laporan.store'), [])
        ->assertSessionHasErrors(['tanggal', 'judul', 'kegiatan']);
});

test('halaman Laporan Harian programmer menampilkan 5 data per halaman secara default', function () {
    $programmer = User::factory()->programmer()->create();

    foreach (range(1, 6) as $i) {
        Laporan::create([
            'user_id' => $programmer->id,
            'tanggal' => now()->subDays($i)->toDateString(),
            'judul' => "Laporan harian {$i}",
            'kegiatan' => "Kegiatan harian {$i}.",
        ]);
    }

    $this->actingAs($programmer)
        ->get(route('programmer.laporan.index'))
        ->assertOk()
        ->assertSee('<option value="5" selected>5', false)
        ->assertSee('Laporan harian 1')
        ->assertSee('Laporan harian 5')
        ->assertDontSee('Laporan harian 6')
        ->assertSee(route('programmer.laporan.index', ['page' => 2]), false);
});

test('tabel Laporan Harian programmer punya aksi lihat, edit, dan hapus', function () {
    $programmer = User::factory()->programmer()->create();
    $programmerLain = User::factory()->programmer()->create();
    $siswa = User::factory()->create(['kelompok' => 'Kelompok 1']);

    $laporanSiswa = Laporan::create([
        'user_id' => $siswa->id,
        'tanggal' => '2026-10-20',
        'judul' => 'Laporan milik tester',
        'kegiatan' => 'Menguji modul invoice.',
    ]);

    $laporanProgrammerLain = Laporan::create([
        'user_id' => $programmerLain->id,
        'tanggal' => '2026-10-22',
        'judul' => 'Laporan milik programmer lain',
        'kegiatan' => 'Pekerjaan programmer lain.',
    ]);

    $laporanProgrammer = Laporan::create([
        'user_id' => $programmer->id,
        'tanggal' => '2026-10-21',
        'judul' => 'Laporan milik programmer',
        'kegiatan' => 'Memperbaiki validasi form invoice.',
    ]);

    $this->actingAs($programmer)
        ->get(route('programmer.laporan.index'))
        ->assertOk()
        ->assertSee('Programmer')
        ->assertSee('colspan="3" class="lh-group">Action', false)
        ->assertSee('<th class="lh-sub">View</th>', false)
        ->assertSee('<th class="lh-sub">Edit</th>', false)
        ->assertSee('<th class="lh-sub">Delete</th>', false)
        ->assertSee(route('programmer.laporan.show', $laporanProgrammer), false)
        ->assertSee(route('programmer.laporan.edit', $laporanProgrammer), false)
        ->assertSee('Laporan milik programmer')
        ->assertDontSee('Laporan milik tester')
        ->assertDontSee('Laporan milik programmer lain')
        ->assertDontSee(route('programmer.laporan.show', $laporanSiswa), false)
        ->assertDontSee(route('programmer.laporan.show', $laporanProgrammerLain), false)
        ->assertDontSee('Catatan PM')
        ->assertDontSee('Kelompok')
        ->assertDontSee('Siswa <span class="lh-sort"', false);
});

test('programmer dapat melihat detail laporan harian', function () {
    $programmer = User::factory()->programmer()->create();
    $siswa = User::factory()->create(['kelompok' => 'Kelompok 1']);

    $laporan = Laporan::create([
        'user_id' => $siswa->id,
        'tanggal' => '2026-10-20',
        'judul' => 'Laporan milik tester',
        'kegiatan' => 'Menguji modul invoice.',
    ]);

    $this->actingAs($programmer)
        ->get(route('programmer.laporan.show', $laporan))
        ->assertOk()
        ->assertSee('Detail Laporan Harian')
        ->assertSee('id="tabInformasi"', false)
        ->assertSee('id="tabCatatan"', false)
        ->assertSee('id="panelInformasi"', false)
        ->assertSee('id="panelCatatan"', false)
        ->assertSee('tampilkanTab', false)
        ->assertSee('fa-solid fa-file-lines', false)
        ->assertSee('fa-solid fa-comments', false)
        ->assertSee('font-awesome/6.5.2/css/all.min.css', false)
        ->assertDontSee('Kelompok')
        ->assertSee('Belum Ada Catatan')
        ->assertSee('Laporan milik tester')
        ->assertSee('Menguji modul invoice.');
});

test('programmer hanya bisa mengubah dan menghapus laporan miliknya sendiri', function () {
    $programmer = User::factory()->programmer()->create();
    $programmerLain = User::factory()->programmer()->create();
    $siswa = User::factory()->create(['kelompok' => 'Kelompok 1']);

    $laporanSendiri = Laporan::create([
        'user_id' => $programmer->id,
        'tanggal' => '2026-10-21',
        'judul' => 'Laporan milik programmer',
        'kegiatan' => 'Memperbaiki validasi form invoice.',
    ]);

    $laporanSiswa = Laporan::create([
        'user_id' => $siswa->id,
        'tanggal' => '2026-10-20',
        'judul' => 'Laporan milik tester',
        'kegiatan' => 'Menguji modul invoice.',
    ]);

    // Halaman edit hanya bisa dibuka untuk laporan sendiri.
    $this->actingAs($programmer)
        ->get(route('programmer.laporan.edit', $laporanSendiri))
        ->assertOk()
        ->assertSee('Edit Laporan Harian')
        ->assertSee('Laporan milik programmer');

    $this->actingAs($programmer)
        ->get(route('programmer.laporan.edit', $laporanSiswa))
        ->assertForbidden();

    $this->actingAs($programmer)
        ->put(route('programmer.laporan.update', $laporanSiswa), [
            'tanggal' => '2026-10-22',
            'judul' => 'Diubah programmer',
            'kegiatan' => 'Tidak boleh tersimpan.',
        ])
        ->assertForbidden();

    $this->actingAs($programmer)
        ->delete(route('programmer.laporan.destroy', $laporanSiswa))
        ->assertForbidden();

    expect($laporanSiswa->fresh())->not->toBeNull()
        ->and($laporanSiswa->fresh()->judul)->toBe('Laporan milik tester');

    // Laporan sendiri bisa diperbarui.
    $this->actingAs($programmer)
        ->put(route('programmer.laporan.update', $laporanSendiri), [
            'tanggal' => '2026-10-22',
            'judul' => 'Perbaikan modul invoice',
            'kegiatan' => 'Memperbaiki validasi form invoice dan export PDF.',
        ])
        ->assertRedirect(route('programmer.laporan.index'))
        ->assertSessionHas('success', 'Laporan berhasil diperbarui.');

    $laporanSendiri->refresh();

    expect($laporanSendiri->judul)->toBe('Perbaikan modul invoice')
        ->and($laporanSendiri->tanggal->format('Y-m-d'))->toBe('2026-10-22');

    // Laporan programmer lain tidak bisa diubah.
    $laporanProgrammerLain = Laporan::create([
        'user_id' => $programmerLain->id,
        'tanggal' => '2026-10-19',
        'judul' => 'Laporan programmer lain',
        'kegiatan' => 'Pekerjaan programmer lain.',
    ]);

    $this->actingAs($programmer)
        ->get(route('programmer.laporan.show', $laporanProgrammerLain))
        ->assertForbidden();

    // Laporan sendiri bisa dihapus.
    $this->actingAs($programmer)
        ->delete(route('programmer.laporan.destroy', $laporanSendiri))
        ->assertRedirect(route('programmer.laporan.index'))
        ->assertSessionHas('success', 'Laporan berhasil dihapus.');

    expect(Laporan::find($laporanSendiri->id))->toBeNull();
});

test('semua halaman programmer dapat dibuka tanpa error', function () {
    $programmer = User::factory()->programmer()->create();
    $order = Order::factory()->create([
        'assigned_programmer_id' => $programmer->id,
    ]);

    $this->actingAs($programmer)->get(route('programmer.dashboard'))->assertOk();
    $this->actingAs($programmer)->get(route('programmer.orders.index'))->assertOk();
    $this->actingAs($programmer)->get(route('programmer.orders.show', $order))->assertOk();
    $this->actingAs($programmer)->get(route('programmer.weekly.index'))->assertOk();
});

test('dashboard tester punya aksi cepat untuk membuat saran', function () {
    $siswa = User::factory()->create(['kelompok' => 'Kelompok 1']);

    $this->actingAs($siswa)
        ->get(route('siswa.dashboard'))
        ->assertOk()
        ->assertSee('Laporan Terbaru')
        ->assertSee('Aksi Cepat')
        ->assertSee('Buat Saran')
        ->assertSee(route('siswa.saran.create'), false);
});

test('dashboard tester hanya menampilkan tiga laporan terbaru', function () {
    $siswa = User::factory()->create(['kelompok' => 'Kelompok 1']);

    foreach (range(1, 5) as $i) {
        Laporan::create([
            'user_id' => $siswa->id,
            'tanggal' => now()->subDays($i)->toDateString(),
            'judul' => "Laporan dashboard {$i}",
            'kegiatan' => "Kegiatan dashboard {$i}.",
        ]);
    }

    $this->actingAs($siswa)
        ->get(route('siswa.dashboard'))
        ->assertOk()
        ->assertSee('Laporan dashboard 1')
        ->assertSee('Laporan dashboard 3')
        ->assertDontSee('Laporan dashboard 4')
        ->assertDontSee('Laporan dashboard 5');
});

test('siswa tidak dapat mengakses menu programmer', function () {
    $siswa = User::factory()->create();

    $this->actingAs($siswa)
        ->get(route('programmer.dashboard'))
        ->assertForbidden();
});

test('halaman order programmer dan forum dapat menampilkan lampiran', function () {
    Storage::fake('public');

    $programmer = User::factory()->programmer()->create();
    $order = Order::factory()->create([
        'assigned_programmer_id' => $programmer->id,
    ]);

    $this->actingAs($programmer)
        ->post(route('programmer.orders.forum.store', $order), [
            'body' => 'Mohon cek pada environment dev.',
            'attachment' => UploadedFile::fake()->image('forum.png'),
        ])
        ->assertRedirect(route('programmer.orders.show', $order));

    expect($order->comments()->count())->toBe(1);

    $attachment = $order->comments()->first()->attachment;

    // Lampiran forum tampil sebagai tombol yang membuka modal, bukan foto inline.
    $this->actingAs($programmer)
        ->get(route('programmer.orders.show', $order))
        ->assertOk()
        ->assertSee('Mohon cek pada environment dev.')
        ->assertSee('data-evidence-url="'.Evidence::url($attachment).'"', false)
        ->assertSee('Lihat Bukti')
        ->assertDontSee('alt="Lampiran forum"', false);
});

test('filter jenis data memakai route milik role masing-masing', function () {
    $programmer = User::factory()->programmer()->create();
    $pm = User::factory()->pembimbing()->create();

    $this->actingAs($programmer)
        ->get(route('programmer.orders.index'))
        ->assertOk()
        ->assertSee('<option value="'.route('programmer.orders.index', ['jenis' => 'bug']).'"', false)
        ->assertSee('<option value="'.route('programmer.orders.index', ['jenis' => 'saran']).'"', false)
        ->assertDontSee('<option value="'.route('siswa.testing.index').'"', false)
        ->assertDontSee('<option value="'.route('siswa.saran.index').'"', false);

    $this->actingAs($pm)
        ->get(route('pembimbing.orders.index', ['jenis' => 'saran']))
        ->assertOk()
        ->assertSee('<option value="'.route('pembimbing.orders.index', ['jenis' => 'bug']).'"', false)
        ->assertSee('<option value="'.route('pembimbing.orders.index', ['jenis' => 'saran']).'"', false)
        ->assertDontSee('<option value="'.route('siswa.testing.index').'"', false)
        ->assertDontSee('<option value="'.route('siswa.saran.index').'"', false);
});

test('filter jenis data di halaman tester tetap memakai route tester', function () {
    $siswa = User::factory()->create();

    $this->actingAs($siswa)
        ->get(route('siswa.testing.index'))
        ->assertOk()
        ->assertSee('<option value="'.route('siswa.testing.index').'"', false)
        ->assertSee('<option value="'.route('siswa.saran.index').'"', false);
});

test('riwayat order merangkum milestone dari dibuat sampai pindah programmer', function () {
    $pm = User::factory()->pembimbing()->create();
    $programmerA = User::factory()->programmer()->create(['name' => 'Programmer Lama']);
    $programmerB = User::factory()->programmer()->create(['name' => 'Programmer Baru']);

    $this->travelTo('2026-10-01 09:00:00');

    $order = Order::factory()->create([
        'created_by' => $pm->id,
        'assigned_programmer_id' => $programmerA->id,
    ]);

    $order->assignments()->create([
        'programmer_id' => $programmerA->id,
        'assigned_by' => $pm->id,
    ]);

    $this->travelTo('2026-10-05 10:00:00');

    $agenda = WeeklyMeeting::create([
        'agenda_date' => '2026-10-05',
        'programmer_id' => $programmerA->id,
        'created_by' => $pm->id,
    ]);

    $agenda->orders()->attach($order->id, ['status' => Order::WEEKLY_DONE]);

    $this->travelTo('2026-10-08 11:00:00');

    OrderProgressLog::create([
        'order_id' => $order->id,
        'user_id' => $programmerA->id,
        'status' => Order::STATUS_COMMIT,
    ]);

    $this->travelTo('2026-10-09 10:00:00');

    OrderProgressLog::create([
        'order_id' => $order->id,
        'user_id' => $pm->id,
        'status' => Order::STATUS_QC,
    ]);

    $this->travelTo('2026-10-10 12:00:00');

    OrderProgressLog::create([
        'order_id' => $order->id,
        'user_id' => $pm->id,
        'status' => Order::STATUS_DEV,
    ]);

    $this->travelTo('2026-10-15 13:00:00');

    OrderProgressLog::create([
        'order_id' => $order->id,
        'user_id' => $pm->id,
        'status' => Order::STATUS_LIVE,
    ]);

    $this->travelTo('2026-10-18 14:00:00');

    OrderProgressLog::create([
        'order_id' => $order->id,
        'user_id' => $pm->id,
        'status' => Order::STATUS_ONGOING,
    ]);

    $this->travelTo('2026-10-20 15:00:00');

    $order->assignments()->create([
        'programmer_id' => $programmerB->id,
        'previous_programmer_id' => $programmerA->id,
        'assigned_by' => $pm->id,
    ]);

    $this->actingAs($pm)
        ->get(route('pembimbing.orders.show', $order))
        ->assertOk()
        ->assertSee('Riwayat Order')
        ->assertSee('Order Dibuat')
        ->assertSee('01/10/2026')
        ->assertSee('Dibahas di Weekly Meeting')
        ->assertSee('05/10/2026')
        ->assertSee('Selesai Order (Done QC)')
        ->assertSee('09/10/2026')
        ->assertSee('Naik Dev')
        ->assertSee('10/10/2026')
        ->assertSee('Selesai Test Dev')
        ->assertSee('Lolos QC / selesai dibahas di meeting')
        ->assertSee('Naik Live')
        ->assertSee('15/10/2026')
        ->assertSee('Ada Bug Lagi')
        ->assertSee('18/10/2026')
        ->assertSee('1 kali dibuka kembali')
        ->assertSee('Pindah Programmer')
        ->assertSee('20/10/2026')
        ->assertSee('Programmer Lama → Programmer Baru')
        ->assertSee('Update Progress (Done Commit & Push)')
        ->assertSee('08/10/2026');
});

test('pindah programmer lewat edit order tercatat di riwayat order', function () {
    $pm = User::factory()->pembimbing()->create();
    $programmerLama = User::factory()->programmer()->create(['name' => 'Programmer Lama']);
    $programmerBaru = User::factory()->programmer()->create(['name' => 'Programmer Baru']);

    $order = Order::factory()->create([
        'created_by' => $pm->id,
        'assigned_programmer_id' => $programmerLama->id,
    ]);

    $this->actingAs($pm)
        ->put(route('pembimbing.orders.update', $order), [
            'testing_company_id' => $order->testing_company_id,
            'assigned_programmer_id' => $programmerBaru->id,
            'modul' => $order->modul,
            'feature' => $order->feature,
            'laporan_testing' => $order->laporan_testing,
            'level' => $order->level,
            'priority' => $order->priority,
            'deadline' => $order->deadline?->toDateString(),
        ])
        ->assertRedirect(route('pembimbing.orders.show', $order));

    $assignment = $order->fresh()->assignments()->firstOrFail();

    expect($assignment->programmer_id)->toBe($programmerBaru->id)
        ->and($assignment->previous_programmer_id)->toBe($programmerLama->id)
        ->and($assignment->assigned_by)->toBe($pm->id);

    $this->actingAs($pm)
        ->get(route('pembimbing.orders.show', $order))
        ->assertOk()
        ->assertSee('Programmer Lama → Programmer Baru');
});

test('pindah PT lewat edit order tercatat di riwayat order', function () {
    $pm = User::factory()->pembimbing()->create();
    $ptLama = TestingCompany::factory()->create(['nama_pt' => 'PT Lama']);
    $ptBaru = TestingCompany::factory()->create(['nama_pt' => 'PT Baru']);

    $order = Order::factory()->create([
        'created_by' => $pm->id,
        'testing_company_id' => $ptLama->id,
    ]);

    $this->actingAs($pm)
        ->put(route('pembimbing.orders.update', $order), [
            'testing_company_id' => $ptBaru->id,
            'assigned_programmer_id' => $order->assigned_programmer_id,
            'modul' => $order->modul,
            'feature' => $order->feature,
            'laporan_testing' => $order->laporan_testing,
            'level' => $order->level,
            'priority' => $order->priority,
            'deadline' => $order->deadline?->toDateString(),
        ])
        ->assertRedirect(route('pembimbing.orders.show', $order));

    $history = $order->fresh()->histories()->where('type', 'company')->first();

    expect($history)->not->toBeNull()
        ->and($history->old_value)->toBe('PT Lama')
        ->and($history->new_value)->toBe('PT Baru')
        ->and($history->user_id)->toBe($pm->id)
        ->and($history->description)->toBe('PT order diubah menjadi PT Baru.');

    $this->actingAs($pm)
        ->get(route('pembimbing.orders.show', $order))
        ->assertOk()
        ->assertSee('Pindah PT')
        ->assertSee('PT Lama → PT Baru');
});

test('riwayat perubahan order mencatat status, deadline, dan pengguna yang mengubah', function () {
    $pm = User::factory()->pembimbing()->create(['name' => 'PM Riwayat']);
    $programmer = User::factory()->programmer()->create();

    $order = Order::factory()->create([
        'created_by' => $pm->id,
        'assigned_programmer_id' => $programmer->id,
        'deadline' => '2026-12-31',
    ]);

    $this->actingAs($pm)
        ->post(route('pembimbing.orders.status', $order), [
            'status' => Order::STATUS_DEV,
            'catatan' => 'Sudah naik dev',
        ])
        ->assertRedirect(route('pembimbing.orders.show', $order));

    $this->actingAs($pm)
        ->put(route('pembimbing.orders.update', $order), [
            'testing_company_id' => $order->testing_company_id,
            'assigned_programmer_id' => $programmer->id,
            'modul' => $order->modul,
            'feature' => $order->feature,
            'laporan_testing' => $order->laporan_testing,
            'level' => $order->level,
            'priority' => $order->priority,
            'deadline' => '2027-01-15',
        ])
        ->assertRedirect(route('pembimbing.orders.show', $order));

    $histories = $order->fresh()->histories;

    $statusHistory = $histories->firstWhere('type', 'status');
    $deadlineHistory = $histories->firstWhere('type', 'deadline');

    expect($statusHistory)->not->toBeNull()
        ->and($statusHistory->old_value)->toBe('Ongoing')
        ->and($statusHistory->new_value)->toBe('Done – To Dev')
        ->and($statusHistory->user_id)->toBe($pm->id)
        ->and($deadlineHistory)->not->toBeNull()
        ->and($deadlineHistory->old_value)->toBe('31/12/2026')
        ->and($deadlineHistory->new_value)->toBe('15/01/2027')
        ->and($deadlineHistory->user_id)->toBe($pm->id);

    $this->actingAs($pm)
        ->get(route('pembimbing.orders.show', $order))
        ->assertOk()
        ->assertSee('Weekly')
        ->assertSee('Perubahan Status')
        ->assertSee('Ongoing → Done')
        ->assertSee('Perubahan Deadline')
        ->assertSee('31/12/2026 → 15/01/2027')
        ->assertSee('PM Riwayat');
});

test('riwayat perubahan hanya memuat aktivitas order yang sedang dibuka', function () {
    $pm = User::factory()->pembimbing()->create();

    $orderA = Order::factory()->create(['created_by' => $pm->id]);
    $orderB = Order::factory()->create(['created_by' => $pm->id]);

    $this->actingAs($pm)
        ->post(route('pembimbing.orders.status', $orderA), [
            'status' => Order::STATUS_QC,
            'catatan' => 'QC order A',
        ]);

    $this->actingAs($pm)
        ->post(route('pembimbing.orders.status', $orderB), [
            'status' => Order::STATUS_LIVE,
            'catatan' => 'Live order B',
        ]);

    $this->actingAs($pm)
        ->put(route('pembimbing.orders.update', $orderB), [
            'testing_company_id' => $orderB->testing_company_id,
            'assigned_programmer_id' => $orderB->assigned_programmer_id,
            'modul' => $orderB->modul,
            'feature' => $orderB->feature,
            'laporan_testing' => $orderB->laporan_testing,
            'level' => $orderB->level,
            'priority' => $orderB->priority,
            'deadline' => '2027-02-20',
        ]);

    // Order A: dibuat, status, progress (catatan QC), status weekly.
    // Order B ditambah perubahan deadline.
    expect($orderA->fresh()->histories)->toHaveCount(4)
        ->and($orderB->fresh()->histories)->toHaveCount(5);

    $this->actingAs($pm)
        ->get(route('pembimbing.orders.show', $orderA))
        ->assertOk()
        ->assertSee('4 perubahan tercatat')
        ->assertDontSee('5 perubahan tercatat')
        ->assertDontSee('Deadline order diubah menjadi');
});

test('riwayat order mencatat progress tanpa baris komentar forum', function () {
    $pm = User::factory()->pembimbing()->create();
    $programmer = User::factory()->programmer()->create();

    $order = Order::factory()->create([
        'created_by' => $pm->id,
        'assigned_programmer_id' => $programmer->id,
    ]);

    $this->actingAs($programmer)
        ->post(route('programmer.orders.status', $order), [
            'status' => Order::STATUS_COMMIT,
            'catatan' => "Sudah push\nbranch feature/login",
        ])
        ->assertRedirect(route('programmer.orders.show', $order));

    $this->actingAs($pm)
        ->post(route('pembimbing.orders.forum.store', $order), [
            'body' => 'Tolong cek tampilan mobile.',
        ])
        ->assertRedirect();

    $histories = $order->fresh()->histories;

    $progressHistory = $histories->firstWhere('type', 'progress');

    expect($progressHistory)->not->toBeNull()
        ->and($progressHistory->new_value)->toBe('Done Commit & Push')
        ->and($progressHistory->user_id)->toBe($programmer->id)
        ->and($progressHistory->description)->toContain('Sudah push branch feature/login')
        ->and($histories->where('type', 'comment'))->toBeEmpty();

    // Baris komentar lama (hasil backfill) tidak ikut ditampilkan di tab riwayat.
    $order->histories()->create([
        'user_id' => $pm->id,
        'type' => 'comment',
        'description' => 'Komentar forum lama.',
    ]);

    $this->actingAs($pm)
        ->get(route('pembimbing.orders.show', $order))
        ->assertOk()
        ->assertSee('Update Progress')
        ->assertDontSee('Komentar forum lama.');
});

test('riwayat order bisa difilter berdasarkan jenis aktivitas dan tanggal', function () {
    $pm = User::factory()->pembimbing()->create();

    $order = Order::factory()->create([
        'created_by' => $pm->id,
        'deadline' => '2026-12-31',
    ]);

    $this->actingAs($pm)
        ->post(route('pembimbing.orders.status', $order), [
            'status' => Order::STATUS_DEV,
        ]);

    $this->actingAs($pm)
        ->put(route('pembimbing.orders.update', $order), [
            'testing_company_id' => $order->testing_company_id,
            'assigned_programmer_id' => $order->assigned_programmer_id,
            'modul' => 'Modul Riwayat Detail',
            'feature' => $order->feature,
            'laporan_testing' => $order->laporan_testing,
            'level' => $order->level,
            'priority' => $order->priority,
            'deadline' => '2027-01-15',
        ]);

    // Aktivitas tanpa pengguna (proses sistem) tidak ikut ditampilkan.
    $order->histories()->create([
        'user_id' => null,
        'type' => 'deadline',
        'field' => 'deadline',
        'new_value' => '01/01/2027',
        'description' => 'Deadline order saat ini 01/01/2027.',
    ]);

    $this->actingAs($pm)
        ->get(route('pembimbing.orders.show', ['order' => $order, 'jenis' => 'status']))
        ->assertOk()
        ->assertSee('1 perubahan tercatat dari')
        ->assertSee('Ongoing → Done – To Dev')
        ->assertDontSee('31/12/2026 → 15/01/2027')
        ->assertSee('Reset');

    // Jenis yang tidak ada di pilihan filter diabaikan, semua baris tetap tampil.
    $this->actingAs($pm)
        ->get(route('pembimbing.orders.show', ['order' => $order, 'jenis' => 'detail']))
        ->assertOk()
        ->assertSee('Perubahan Detail')
        ->assertSee('Modul Riwayat Detail')
        ->assertSee('31/12/2026 → 15/01/2027');

    $this->actingAs($pm)
        ->get(route('pembimbing.orders.show', ['order' => $order, 'dari' => '2099-01-01']))
        ->assertOk()
        ->assertSee('0 perubahan tercatat dari')
        ->assertSee('Tidak ada riwayat yang cocok dengan filter');

    // Pilihan filter mencakup semua jenis yang muncul di daftar riwayat.
    $this->actingAs($pm)
        ->get(route('pembimbing.orders.show', $order))
        ->assertOk()
        ->assertDontSee('Pindah Agenda Weekly</option>', false)
        ->assertSee('Perubahan Status</option>', false)
        ->assertSee('Perubahan Deadline</option>', false)
        ->assertDontSee('Perubahan Detail</option>', false)
        ->assertDontSee('Persetujuan Order</option>', false)
        ->assertDontSee('Perubahan Bukti</option>', false)
        ->assertDontSee('Pindah PT</option>', false)
        ->assertDontSee('Deadline order saat ini 01/01/2027.');
});

test('perpindahan agenda weekly meeting tidak lagi masuk riwayat order', function () {
    $pm = User::factory()->pembimbing()->create();
    $programmerA = User::factory()->programmer()->create();
    $programmerB = User::factory()->programmer()->create();

    $order = Order::factory()->create([
        'created_by' => $pm->id,
        'assigned_programmer_id' => $programmerA->id,
    ]);

    $agendaLama = WeeklyMeeting::factory()->create([
        'programmer_id' => $programmerA->id,
        'agenda_date' => '2026-12-01',
        'created_by' => $pm->id,
    ]);

    $agendaLama->orders()->attach($order->id);

    WeeklyMeeting::factory()->create([
        'programmer_id' => $programmerB->id,
        'agenda_date' => '2026-12-08',
        'created_by' => $pm->id,
    ]);

    $this->actingAs($pm)
        ->put(route('pembimbing.orders.update', $order), [
            'testing_company_id' => $order->testing_company_id,
            'assigned_programmer_id' => $programmerB->id,
            'modul' => $order->modul,
            'feature' => $order->feature,
            'laporan_testing' => $order->laporan_testing,
            'level' => $order->level,
            'priority' => $order->priority,
            'deadline' => $order->deadline?->format('Y-m-d'),
        ])
        ->assertRedirect();

    // Agenda tetap berpindah ke programmer baru, tetapi tidak dicatat sebagai
    // riwayat order lagi.
    expect($order->fresh()->weeklyMeetings()->pluck('agenda_date')->map->toDateString()->all())
        ->toBe(['2026-12-08'])
        ->and($order->fresh()->histories()->where('type', 'meeting')->count())->toBe(0);

    // Jenis ini juga tidak muncul di daftar maupun filter tab Weekly.
    $this->actingAs($pm)
        ->get(route('pembimbing.orders.show', $order))
        ->assertOk()
        ->assertDontSee('Pindah Agenda Weekly')
        ->assertDontSee('Order pindah ke agenda Weekly Meeting');
});

test('pindah programmer tidak memindah order mundur ke agenda lama', function () {
    $pm = User::factory()->pembimbing()->create();
    $programmerA = User::factory()->programmer()->create();
    $programmerB = User::factory()->programmer()->create();

    $order = Order::factory()->create([
        'created_by' => $pm->id,
        'assigned_programmer_id' => $programmerA->id,
    ]);

    $agendaLama = WeeklyMeeting::factory()->create([
        'programmer_id' => $programmerA->id,
        'agenda_date' => '2026-12-10',
        'created_by' => $pm->id,
    ]);

    $agendaLama->orders()->attach($order->id);

    $agendaTerbaruProgrammerB = WeeklyMeeting::factory()->create([
        'programmer_id' => $programmerB->id,
        'agenda_date' => '2026-12-04',
        'created_by' => $pm->id,
    ]);

    $this->actingAs($pm)
        ->put(route('pembimbing.orders.update', $order), [
            'testing_company_id' => $order->testing_company_id,
            'assigned_programmer_id' => $programmerB->id,
            'modul' => $order->modul,
            'feature' => $order->feature,
            'laporan_testing' => $order->laporan_testing,
            'level' => $order->level,
            'priority' => $order->priority,
            'deadline' => $order->deadline?->format('Y-m-d'),
        ])
        ->assertRedirect();

    // Order dilepas dari agenda lama dan tidak ditempel ke agenda minggu lalu.
    expect($order->fresh()->weeklyMeetings()->count())->toBe(0)
        ->and($agendaTerbaruProgrammerB->orders()->where('orders.id', $order->id)->exists())->toBeFalse()
        ->and($order->fresh()->histories()->where('type', 'meeting')->count())->toBe(0);
});

test('perubahan status weekly mencatat konteks tanggal agenda', function () {
    $pm = User::factory()->pembimbing()->create();
    $programmer = User::factory()->programmer()->create();
    $order = Order::factory()->create([
        'status' => Order::STATUS_COMMIT,
        'assigned_programmer_id' => $programmer->id,
        'weekly_meeting_status' => Order::WEEKLY_ON_QC,
    ]);

    $agenda = WeeklyMeeting::create([
        'agenda_date' => '2026-12-08',
        'programmer_id' => $programmer->id,
        'created_by' => $pm->id,
    ]);

    $agenda->orders()->attach($order->id, ['status' => Order::WEEKLY_ON_QC]);

    $this->actingAs($pm)
        ->post(route('pembimbing.orders.status', $order), [
            'weekly_status' => Order::WEEKLY_DONE,
        ])
        ->assertRedirect(route('pembimbing.orders.show', $order));

    $history = $order->fresh()->histories()->where('type', 'weekly_status')->first();

    expect($history)->not->toBeNull()
        ->and($history->description)->toContain('08/12/2026')
        ->and($history->description)->toContain('Done');

    $this->actingAs($pm)
        ->get(route('pembimbing.orders.show', $order))
        ->assertOk()
        ->assertSee('pada agenda 08/12/2026');
});

test('riwayat order dapat dicari berdasarkan kata kunci dan pengguna', function () {
    $pm = User::factory()->pembimbing()->create(['name' => 'PM Pencari']);
    $order = Order::factory()->create(['created_by' => $pm->id]);

    $order->histories()->create([
        'user_id' => $pm->id,
        'type' => 'progress',
        'description' => 'Komentar tentang halaman login.',
    ]);

    $order->histories()->create([
        'user_id' => $pm->id,
        'type' => 'detail',
        'field' => 'feature',
        'old_value' => 'Dashboard Lama',
        'new_value' => 'Dashboard Baru',
        'description' => 'Feature diperbarui.',
    ]);

    $this->actingAs($pm)
        ->get(route('pembimbing.orders.show', ['order' => $order, 'cari' => 'halaman login']))
        ->assertOk()
        ->assertSee('1 perubahan tercatat dari')
        ->assertSee('Komentar tentang halaman login')
        ->assertDontSee('Feature diperbarui.');

    $this->actingAs($pm)
        ->get(route('pembimbing.orders.show', ['order' => $order, 'cari' => 'Dashboard Baru']))
        ->assertOk()
        ->assertSee('Feature diperbarui.')
        ->assertDontSee('Komentar tentang halaman login');

    $this->actingAs($pm)
        ->get(route('pembimbing.orders.show', ['order' => $order, 'cari' => 'PM Pencari']))
        ->assertOk()
        ->assertSee('Komentar tentang halaman login')
        ->assertSee('Feature diperbarui.');
});

test('riwayat order dipaginasi dan dikelompokkan per tanggal', function () {
    $pm = User::factory()->pembimbing()->create();
    $order = Order::factory()->create(['created_by' => $pm->id]);

    $order->histories()->delete();

    $baris = [];

    foreach (range(1, 17) as $nomor) {
        $tanggal = $nomor <= 9 ? '2026-12-09' : '2026-12-10';

        $baris[] = [
            'order_id' => $order->id,
            'user_id' => $pm->id,
            'type' => 'detail',
            'description' => 'Aktivitas nomor '.$nomor.'.',
            'created_at' => $tanggal.' 0'.($nomor % 9).':00:00',
            'updated_at' => $tanggal.' 00:00:00',
        ];
    }

    DB::table('order_histories')->insert($baris);

    $this->actingAs($pm)
        ->get(route('pembimbing.orders.show', $order))
        ->assertOk()
        ->assertSee('17 perubahan tercatat')
        ->assertSee('9 Desember 2026')
        ->assertSee('10 Desember 2026')
        ->assertSee('Aktivitas nomor 17.')
        ->assertSee('Aktivitas nomor 3.')
        ->assertSee('lh-pager', false)
        ->assertSee('page=2#weekly', false)
        ->assertDontSee('Aktivitas nomor 1.');

    $this->actingAs($pm)
        ->get(route('pembimbing.orders.show', ['order' => $order, 'page' => 2]))
        ->assertOk()
        ->assertSee('Aktivitas nomor 9.')
        ->assertSee('Aktivitas nomor 1.')
        ->assertDontSee('Aktivitas nomor 17.');
});

test('filter riwayat mengabaikan nilai yang tidak valid', function () {
    $pm = User::factory()->pembimbing()->create();

    $order = Order::factory()->create(['created_by' => $pm->id]);

    $this->actingAs($pm)
        ->post(route('pembimbing.orders.status', $order), [
            'status' => Order::STATUS_DEV,
        ]);

    // Nilai filter yang salah diabaikan, daftar riwayat tetap tampil lengkap.
    $this->actingAs($pm)
        ->get(route('pembimbing.orders.show', [
            'order' => $order,
            'jenis' => 'jenis-tidak-ada',
            'dari' => 'bukan-tanggal',
            'sampai' => '2026-02-31',
            'cari' => ['array'],
        ]))
        ->assertOk()
        ->assertSee('Ongoing → Done – To Dev')
        ->assertDontSee('Tidak ada riwayat yang cocok')
        ->assertDontSee('1 filter');

    // Filter yang valid tetap menyaring daftar tanpa penanda di tab Weekly.
    $this->actingAs($pm)
        ->get(route('pembimbing.orders.show', ['order' => $order, 'jenis' => 'status']))
        ->assertOk()
        ->assertDontSee('1 filter')
        ->assertSee('1 perubahan tercatat dari 2 total');
});

test('riwayat tanpa detail tidak bisa diklik dan filter langsung berjalan saat dipilih', function () {
    $pm = User::factory()->pembimbing()->create();

    $order = Order::factory()->create(['created_by' => $pm->id]);

    $this->actingAs($pm)
        ->post(route('pembimbing.orders.status', $order), [
            'status' => Order::STATUS_DEV,
        ]);

    $halaman = $this->actingAs($pm)
        ->get(route('pembimbing.orders.show', $order))
        ->assertOk();

    // Dropdown jenis dan kolom tanggal langsung mengirim form saat berubah.
    expect(substr_count($halaman->getContent(), 'onchange="this.form.submit()"'))->toBe(3);

    // Baris "Order Dibuat" tidak punya isi detail, jadi tidak bisa diklik:
    // tampil tanpa class js-view-record dan tanpa atribut modal.
    $riwayatDibuat = $order->fresh()->histories()->where('type', 'created')->first();

    expect($riwayatDibuat->old_value)->toBeNull()
        ->and($riwayatDibuat->new_value)->toBeNull()
        ->and($halaman->getContent())->toContain('<tr class="align-top"');

    // Baris perubahan status tetap punya detail sebelum/sesudah.
    expect($halaman->getContent())->toContain('data-record-title="Perubahan Status"');
});
