<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $query = Laporan::whereHas('user', function ($q) {
            $q->where('kelompok', Auth::user()->kelompok);
        });

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', '%' . $search . '%')
                    ->orWhere('kegiatan', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('bulan')) {
            $query->whereMonth('tanggal', $request->bulan);
        }

        $perPage = (int) $request->get('show', 5);

        if (!in_array($perPage, [5, 10, 15, 25, 50, 100])) {
            $perPage = 5;
        }

        $laporans = $query
            ->latest('tanggal')
            ->paginate($perPage)
            ->withQueryString();

        return view('siswa.laporan.index', compact('laporans', 'perPage'));
    }


    public function show(Laporan $laporan)
    {
        // Pastikan laporan memiliki siswa sebagai pemiliknya
        $laporan->load('user');

        if (
            !$laporan->user ||
            $laporan->user->role !== 'siswa' ||
            $laporan->user->kelompok !== Auth::user()->kelompok
        ) {
            abort(403);
        }

        // Ambil seluruh catatan pembimbing untuk laporan ini
        $laporan->load('catatanPembimbing.pembimbing');

        // Kirim seluruh catatan ke halaman detail
        $semuaCatatan = $laporan->catatanPembimbing
            ->sortByDesc('updated_at')
            ->values();

        return view('siswa.laporan.show', compact(
            'laporan',
            'semuaCatatan'
        ));
    }


    public function create()
    {
        return view('siswa.laporan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'judul' => ['required', 'string', 'max:255'],
            'kegiatan' => ['required', 'string'],
        ]);

        $validated['user_id'] = Auth::id();

        Laporan::create($validated);

        return redirect()
            ->route('siswa.laporan')
            ->with('success', 'Laporan berhasil dibuat.');
    }

    public function edit(Laporan $laporan)
    {
        if (
            !$laporan->user ||
            $laporan->user->kelompok !== Auth::user()->kelompok
        ) {
            abort(403);
        }

        return view('siswa.laporan.edit', compact('laporan'));
    }

    public function update(Request $request, Laporan $laporan)
    {
        if (
            !$laporan->user ||
            $laporan->user->kelompok !== Auth::user()->kelompok
        ) {
            abort(403);
        }

        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'judul' => ['required', 'string', 'max:255'],
            'kegiatan' => ['required', 'string'],
        ]);

        $laporan->update($validated);

        return redirect()
            ->route('siswa.laporan')
            ->with('success', 'Laporan berhasil diperbarui.');
    }

    public function destroy(Laporan $laporan)
    {
        if (
            !$laporan->user ||
            $laporan->user->kelompok !== Auth::user()->kelompok
        ) {
            abort(403);
        }

        $laporan->delete();

        return redirect()
            ->route('siswa.laporan')
            ->with('success', 'Laporan berhasil dihapus.');
    }
}