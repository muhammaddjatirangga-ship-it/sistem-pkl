<?php

namespace App\Http\Controllers\Pembimbing;

use App\Http\Controllers\Controller;
use App\Models\CatatanPembimbing;
use App\Models\Laporan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        // Daftar programmer untuk dropdown filter
        $programmers = User::where('role', 'programmer')
            ->orderBy('name')
            ->get();

        $query = Laporan::with('user');

        // Mode "Semua Programmer": semua laporan programmer, tanpa data tester
        $isProgrammerMode = $request->input('mode') === 'programmer';

        if ($request->filled('programmer')) {
            // Laporan programmer tertentu (dropdown dipilih nama)
            $query->where('user_id', (int) $request->programmer);
        } elseif ($isProgrammerMode) {
            // Laporan semua programmer (dropdown "Semua Programmer")
            $query->whereHas('user', function ($q) {
                $q->where('role', 'programmer');
            });
        } else {
            // Default: laporan tester (siswa) saja
            $query->whereHas('user', function ($q) {
                $q->where('role', 'siswa');
            });

            // Filter kelompok (berlaku untuk laporan tester)
            if ($request->filled('kelompok')) {
                $query->whereHas('user', function ($q) use ($request) {
                    $q->where('role', 'siswa')
                        ->where('kelompok', $request->kelompok);
                });
            }
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', '%'.$search.'%')
                    ->orWhere('kegiatan', 'like', '%'.$search.'%')
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', '%'.$search.'%');
                    });
            });
        }

        // Filter bulan
        if ($request->filled('bulan')) {
            $query->whereMonth('tanggal', $request->bulan);
        }

        // Jumlah data per halaman (mengikuti halaman tester)
        $perPage = (int) $request->get('show', 5);

        if (! in_array($perPage, [5, 10, 15, 25, 50, 100], true)) {
            $perPage = 5;
        }

        $laporans = $query
            ->latest('tanggal')
            ->latest('id')
            ->paginate($perPage)
            ->withQueryString();

        // Judul banner mengikuti mode filter yang sedang aktif
        $modeLaporan = ($request->filled('programmer') || $isProgrammerMode)
            ? 'Programmer'
            : 'Tester';

        // Visibility dropdown: kelompok dan programmer saling menyingkir,
        // keduanya hanya tampil bersamaan saat belum ada filter (reset)
        $programmerAktif = $request->filled('programmer') || $isProgrammerMode;
        $kelompokAktif = ! $programmerAktif
            && ($request->input('mode') === 'kelompok' || $request->filled('kelompok'));

        $tampilKelompok = ! $programmerAktif;
        $tampilProgrammer = $programmerAktif || ! $kelompokAktif;

        return view('pembimbing.laporan.index', compact(
            'laporans',
            'perPage',
            'programmers',
            'modeLaporan',
            'tampilKelompok',
            'tampilProgrammer'
        ));
    }

    /**
     * Menampilkan detail laporan
     */
    public function show(Laporan $laporan)
    {
        $laporan->load([
            'user',
            'catatanPembimbing.pembimbing',
        ]);

        // Pastikan laporan milik siswa atau programmer
        if (! $laporan->user || ! in_array($laporan->user->role, ['siswa', 'programmer'], true)) {
            abort(403);
        }

        // Ambil catatan milik pembimbing yang sedang login
        $catatanPembimbing = $laporan->catatanPembimbing
            ->firstWhere('pembimbing_id', Auth::id());

        // Ambil semua catatan, terbaru ditampilkan paling atas
        $semuaCatatan = $laporan->catatanPembimbing
            ->sortByDesc('updated_at')
            ->values();

        return view('pembimbing.laporan.show', compact(
            'laporan',
            'catatanPembimbing',
            'semuaCatatan'
        ));
    }

    /**
     * Menyimpan / memperbarui catatan pembimbing.
     * Pembimbing hanya dapat mengubah catatannya sendiri, sedangkan super
     * admin dapat menambah catatan baru atau mengubah catatan PM mana pun.
     */
    public function updateCatatan(Request $request, Laporan $laporan)
    {
        $laporan->load('user');

        // Pastikan laporan milik siswa atau programmer
        if (! $laporan->user || ! in_array($laporan->user->role, ['siswa', 'programmer'], true)) {
            abort(403);
        }

        $user = Auth::user();

        // Pastikan yang mengakses adalah pembimbing atau super admin
        if (! $user->isSuperAdmin() && $user->role !== 'pembimbing') {
            abort(403);
        }

        // Validasi catatan
        $validated = $request->validate([
            'catatan' => ['required', 'string'],
        ], [
            'catatan.required' => 'Catatan tidak boleh kosong.',
        ]);

        $catatan = trim($validated['catatan']);

        // Pastikan setelah trim tetap tidak kosong
        if ($catatan === '') {
            return back()
                ->withErrors([
                    'catatan' => 'Catatan tidak boleh kosong.',
                ])
                ->withInput();
        }

        // Super admin boleh memilih catatan PM mana pun lewat catatan_id.
        $catatanId = $user->isSuperAdmin() ? $request->integer('catatan_id') : 0;

        $query = CatatanPembimbing::where('laporan_id', $laporan->id);

        if ($catatanId > 0) {
            $query->whereKey($catatanId);
        } else {
            $query->where('pembimbing_id', $user->id);
        }

        $catatanLama = $query->first();

        if ($catatanId > 0 && ! $catatanLama) {
            abort(404);
        }

        if ($catatanLama && trim((string) $catatanLama->catatan) === $catatan) {
            return redirect()->route('pembimbing.laporan.show', $laporan);
        }

        // Simpan atau update, penulis catatan tetap pemilik catatan sebelumnya
        CatatanPembimbing::updateOrCreate(
            [
                'laporan_id' => $laporan->id,
                'pembimbing_id' => $catatanLama?->pembimbing_id ?? $user->id,
            ],
            [
                'catatan' => $catatan,
            ]
        );

        // Pesan sesuai kondisi
        $pesan = $catatanLama
            ? 'Catatan berhasil diperbarui.'
            : 'Catatan berhasil ditambahkan.';

        return redirect()
            ->route('pembimbing.laporan.show', $laporan)
            ->with('success', $pesan);
    }

    /**
     * Menghapus catatan pembimbing.
     * Super admin dapat menghapus catatan PM mana pun pada laporan ini.
     */
    public function deleteCatatan(Request $request, Laporan $laporan)
    {
        $user = Auth::user();
        $catatanId = $user->isSuperAdmin() ? $request->integer('catatan_id') : 0;

        $query = CatatanPembimbing::where('laporan_id', $laporan->id);

        if ($catatanId > 0) {
            $query->whereKey($catatanId);
        } else {
            $query->where('pembimbing_id', $user->id);
        }

        $catatan = $query->first();

        // Kalau catatan tidak ditemukan
        if (! $catatan) {
            return redirect()
                ->route('pembimbing.laporan.show', $laporan)
                ->with('error', 'Catatan tidak ditemukan.');
        }

        // Hapus catatan
        $catatan->delete();

        return redirect()
            ->route('pembimbing.laporan.show', $laporan)
            ->with('success', 'Catatan berhasil dihapus.');
    }
}
