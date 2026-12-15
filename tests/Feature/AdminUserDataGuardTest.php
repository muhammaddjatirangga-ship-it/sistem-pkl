<?php

use App\Models\CatatanPembimbing;
use App\Models\Laporan;
use App\Models\User;

beforeEach(function () {
    $this->withoutVite();
});

/**
 * User tester yang sudah punya satu laporan harian.
 */
function userDenganData(): User
{
    $user = User::factory()->create([
        'role' => 'siswa',
        'kelompok' => 'Kelompok 1',
    ]);

    Laporan::create([
        'user_id' => $user->id,
        'tanggal' => '2026-01-05',
        'judul' => 'Laporan Awal',
        'kegiatan' => 'Kegiatan awal.',
    ]);

    return $user;
}

test('role tidak bisa diubah bila user sudah punya data', function () {
    $admin = User::factory()->admin()->create();
    $user = userDenganData();

    $this->actingAs($admin)
        ->from(route('admin.user.edit', $user))
        ->put(route('admin.user.update', $user), [
            'name' => $user->name,
            'username' => $user->username,
            'role' => 'programmer',
        ])
        ->assertRedirect(route('admin.user.edit', $user))
        ->assertSessionHasErrors('role')
        ->assertSessionMissing('success');

    expect($user->fresh()->role)->toBe('siswa');
});

test('role tetap bisa diubah bila user belum punya data', function () {
    $admin = User::factory()->admin()->create();
    $user = User::factory()->create([
        'role' => 'siswa',
        'kelompok' => 'Kelompok 1',
    ]);

    $this->actingAs($admin)
        ->put(route('admin.user.update', $user), [
            'name' => $user->name,
            'username' => $user->username,
            'role' => 'programmer',
        ])
        ->assertRedirect(route('admin.user.index'))
        ->assertSessionHas('success');

    expect($user->fresh()->role)->toBe('programmer');
});

test('hapus user ditolak bila masih punya data', function () {
    $admin = User::factory()->admin()->create();
    $user = userDenganData();

    $this->actingAs($admin)
        ->delete(route('admin.user.destroy', $user))
        ->assertRedirect(route('admin.user.index'))
        ->assertSessionHas('error');

    expect(User::find($user->id))->not->toBeNull()
        ->and(Laporan::where('user_id', $user->id)->count())->toBe(1);
});

test('hapus user berhasil bila belum punya data', function () {
    $admin = User::factory()->admin()->create();
    $user = User::factory()->create([
        'role' => 'siswa',
        'kelompok' => 'Kelompok 1',
    ]);

    $this->actingAs($admin)
        ->delete(route('admin.user.destroy', $user))
        ->assertRedirect(route('admin.user.index'))
        ->assertSessionHas('success');

    expect(User::find($user->id))->toBeNull();
});

test('form edit mengunci role user yang sudah punya data', function () {
    $admin = User::factory()->admin()->create();
    $user = userDenganData();

    $this->actingAs($admin)
        ->get(route('admin.user.edit', $user))
        ->assertOk()
        ->assertSee('Role terkunci')
        ->assertSee('1 laporan harian');
});

test('data tambahan seperti catatan pembimbing juga mengunci role dan hapus user', function () {
    $admin = User::factory()->admin()->create();
    $user = userDenganData();
    $laporan = Laporan::where('user_id', $user->id)->first();

    CatatanPembimbing::create([
        'laporan_id' => $laporan->id,
        'pembimbing_id' => $user->id,
        'catatan' => 'Catatan pembimbing.',
    ]);

    $this->actingAs($admin)
        ->get(route('admin.user.edit', $user))
        ->assertOk()
        ->assertSee('1 catatan pembimbing');

    $this->actingAs($admin)
        ->delete(route('admin.user.destroy', $user))
        ->assertRedirect(route('admin.user.index'))
        ->assertSessionHas('error');

    expect(User::find($user->id))->not->toBeNull();
});
