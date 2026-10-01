<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LaporanController extends Controller
{
    // =====================================================
    // DAFTAR LAPORAN
    // =====================================================

    public function index(Request $request)
    {
        $query = Laporan::whereHas('user', function ($q) {
            $q->where('kelompok', Auth::user()->kelompok);
        });

        // SEARCH
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', '%' . $search . '%')
                    ->orWhere('kegiatan', 'like', '%' . $search . '%');
            });
        }

        // FILTER STATUS
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // FILTER BULAN
        if ($request->filled('bulan')) {
            $query->whereMonth('tanggal', $request->bulan);
        }

        // JUMLAH DATA PER HALAMAN
        $perPage = $request->get('show', 10);

        // BATASI PILIHAN SHOW
        if (!in_array($perPage, [5, 10, 15, 25])) {
            $perPage = 10;
        }

        // PAGINATION
        $laporans = $query
            ->latest('tanggal')
            ->paginate($perPage)
            ->withQueryString();

        return view('siswa.laporan.index', compact('laporans', 'perPage'));
    }

    // =====================================================
    // FORM BUAT LAPORAN
    // =====================================================

    public function create()
    {
        return view('siswa.laporan.create');
    }

    // =====================================================
    // SIMPAN LAPORAN
    // =====================================================

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'judul' => ['required', 'string', 'max:255'],
            'kegiatan' => ['required', 'string'],
        ]);

        // Simpan siapa yang membuat laporan
        $validated['user_id'] = Auth::id();
        $validated['status'] = 'Menunggu';

        Laporan::create($validated);

        return redirect()
            ->route('siswa.laporan')
            ->with('success', 'Laporan berhasil dibuat.');
    }

    // =====================================================
    // FORM EDIT LAPORAN
    // =====================================================

    public function edit(Laporan $laporan)
    {
        // Pastikan laporan masih berada di kelompok siswa yang login
        if (
            !$laporan->user ||
            $laporan->user->kelompok !== Auth::user()->kelompok
        ) {
            abort(403);
        }

        return view('siswa.laporan.edit', compact('laporan'));
    }

    // =====================================================
    // UPDATE LAPORAN
    // =====================================================

    public function update(Request $request, Laporan $laporan)
    {
        // Pastikan laporan masih berada di kelompok siswa yang login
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

    // =====================================================
    // HAPUS LAPORAN
    // =====================================================

    public function destroy(Laporan $laporan)
    {
        // Pastikan laporan masih berada di kelompok siswa yang login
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