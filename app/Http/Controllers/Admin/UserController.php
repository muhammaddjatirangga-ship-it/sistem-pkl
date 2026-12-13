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

        return view('admin.user.edit', compact('user'));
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

        $user->delete();

        return redirect()
            ->route('admin.user.index')
            ->with('success', 'User berhasil dihapus!');
    }
}
