<?php

namespace App\Http\Controllers\Pembimbing;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $query = Laporan::with('user')
            ->whereHas('user', function ($q) {
                $q->where('role', 'siswa');
            });

        // Filter kelompok
        if ($request->filled('kelompok')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('role', 'siswa')
                    ->where('kelompok', $request->kelompok);
            });
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', '%' . $search . '%')
                    ->orWhere('kegiatan', 'like', '%' . $search . '%')
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', '%' . $search . '%');
                    });
            });
        }

        // Filter bulan
        if ($request->filled('bulan')) {
            $query->whereMonth('tanggal', $request->bulan);
        }

        // Jumlah data per halaman
        $perPage = $request->get('show', 10);

        if (!in_array($perPage, [5, 10, 15, 25])) {
            $perPage = 10;
        }

        $laporans = $query
            ->latest('tanggal')
            ->latest('id')
            ->paginate($perPage)
            ->withQueryString();

        return view('pembimbing.laporan.index', compact(
            'laporans',
            'perPage'
        ));
    }

    /**
     * Menampilkan detail laporan
     */
    public function show(Laporan $laporan)
    {
        $laporan->load('user');

        // Pastikan laporan milik siswa
        if (!$laporan->user || $laporan->user->role !== 'siswa') {
            abort(403);
        }

        return view('pembimbing.laporan.show', compact('laporan'));
    }

    /**
     * Menyimpan / memperbarui catatan pembimbing
     */
    public function updateCatatan(Request $request, Laporan $laporan)
    {
        $laporan->load('user');

        // Pastikan laporan milik siswa
        if (!$laporan->user || $laporan->user->role !== 'siswa') {
            abort(403);
        }

        $validated = $request->validate([
            'catatan' => ['nullable', 'string'],
        ]);

        $laporan->update([
            'catatan' => $validated['catatan'] ?? null,
        ]);

        return redirect()
            ->route('pembimbing.laporan.show', $laporan)
            ->with('success', 'Catatan berhasil disimpan.');
    }
}