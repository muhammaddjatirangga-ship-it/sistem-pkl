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
    public function index()
    {
        $userList = User::whereIn('role', [
            'siswa',
            'pembimbing',
            'programmer',
            'guru',
        ])
            ->latest()
            ->paginate(5);

        return view('admin.user.index', compact('userList'));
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

            'role' => 'required|in:siswa,pembimbing,programmer,guru',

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

        // Pembimbing dan guru tidak memiliki kelompok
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

            'role' => 'required|in:siswa,pembimbing,programmer,guru',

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

        $user->name = $request->name;
        $user->username = $request->username;
        $user->role = $request->role;

        // Kelompok hanya untuk siswa
        $user->kelompok = $request->role === 'siswa'
            ? $request->kelompok
            : null;

        // Password hanya diubah jika diisi
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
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
