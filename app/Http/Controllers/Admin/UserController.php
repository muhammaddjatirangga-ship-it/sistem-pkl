<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Menampilkan daftar user.
     */
    public function index(Request $request)
    {
        $perPage = (int) $request->query('show', 10);

        if (! in_array($perPage, [5, 10, 15, 25, 50, 100], true)) {
            $perPage = 10;
        }

        $search = trim((string) $request->query('search'));

        $userList = User::whereIn('role', [
            'siswa',
            'pembimbing',
            'programmer',
        ])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('username', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        return view('admin.user.index', compact('userList', 'perPage', 'search'));
    }

    /**
     * Menampilkan form tambah user.
     */
    public function create()
    {
        return view('admin.user.create');
    }

    /**
     * Menyimpan user baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',

            'username' => [
                'required',
                'string',
                'max:255',
                'unique:users,username',
            ],

            'password' => 'required|string|min:8',

            'role' => 'required|in:siswa,pembimbing,programmer',

            'kelompok' => 'nullable|in:Kelompok 1,Kelompok 2',
        ]);

        // Kelompok wajib dipilih untuk siswa
        if ($request->role === 'siswa' && ! $request->kelompok) {
            return back()
                ->withErrors([
                    'kelompok' => 'Kelompok wajib dipilih untuk akun siswa.',
                ])
                ->withInput();
        }

        // Pembimbing tidak memiliki kelompok
        $kelompok = $request->role === 'siswa'
            ? $request->kelompok
            : null;

        User::create([
            'name' => $request->name,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'kelompok' => $kelompok,
        ]);

        return redirect()
            ->route('admin.user.index')
            ->with('success', 'Akun user berhasil ditambahkan!');
    }

    /**
     * Menampilkan form edit user.
     */
    public function edit(User $user)
    {
        // Admin tidak bisa diedit dari halaman ini
        if ($user->role === 'admin') {
            abort(403);
        }

        $rincianData = $this->rincianDataTerkait($user);

        return view('admin.user.edit', compact('user', 'rincianData'));
    }

    /**
     * Memperbarui data user.
     */
    public function update(Request $request, User $user)
    {
        // Admin tidak bisa diedit dari halaman ini
        if ($user->role === 'admin') {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:255',

            'username' => [
                'required',
                'string',
                'max:255',
                Rule::unique('users', 'username')
                    ->ignore($user->id),
            ],

            // Password boleh kosong ketika edit
            'password' => 'nullable|string|min:8',

            'role' => 'required|in:siswa,pembimbing,programmer',

            'kelompok' => 'nullable|in:Kelompok 1,Kelompok 2',
        ]);

        // Kelompok wajib untuk siswa
        if ($request->role === 'siswa' && ! $request->kelompok) {
            return back()
                ->withErrors([
                    'kelompok' => 'Kelompok wajib dipilih untuk akun siswa.',
                ])
                ->withInput();
        }

        // Role yang sudah punya data tidak boleh diganti, karena data tersebut
        // hanya tampil pada menu role aslinya.
        if ($request->role !== $user->role && ($rincian = $this->rincianDataTerkait($user))) {
            return back()
                ->withErrors([
                    'role' => "Role tidak bisa diubah karena akun ini sudah memiliki data: {$rincian}.",
                ])
                ->withInput();
        }

        $user->fill([
            'name' => $request->name,
            'username' => $request->username,
            'role' => $request->role,
            'kelompok' => $request->role === 'siswa'
                ? $request->kelompok
                : null,
        ]);

        // Password hanya diubah jika diisi dan memang berbeda.
        if ($request->filled('password') && ! Hash::check($request->password, $user->password)) {
            $user->password = Hash::make($request->password);
        }

        if (! $user->isDirty()) {
            return back();
        }

        $user->save();

        return redirect()
            ->route('admin.user.index')
            ->with('success', 'Data user berhasil diperbarui!');
    }

    /**
     * Menghapus user.
     */
    public function destroy(User $user)
    {
        // Admin tidak bisa dihapus dari halaman ini
        if ($user->role === 'admin') {
            abort(403);
        }

        // Relasi user tidak memakai cascade, jadi hapus akun yang masih punya
        // data akan gagal di database. Tolak lebih awal dengan pesan jelas.
        if ($rincian = $this->rincianDataTerkait($user)) {
            return redirect()
                ->route('admin.user.index')
                ->with('error', "User tidak bisa dihapus karena masih memiliki data: {$rincian}. Hapus data tersebut terlebih dahulu.");
        }

        $user->delete();

        return redirect()
            ->route('admin.user.index')
            ->with('success', 'User berhasil dihapus!');
    }

    /**
     * Ringkasan data milik user, null bila akun belum punya data apa pun.
     */
    private function rincianDataTerkait(User $user): ?string
    {
        $data = $user->relatedDataCounts();

        if ($data === []) {
            return null;
        }

        return collect($data)
            ->map(fn (int $jumlah, string $jenis): string => "{$jumlah} {$jenis}")
            ->implode(', ');
    }
}
