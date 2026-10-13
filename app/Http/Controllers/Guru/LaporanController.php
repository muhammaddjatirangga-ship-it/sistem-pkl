<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $query = Laporan::with('user')
            ->whereHas('user', function ($q) {
                $q->where('role', 'siswa')
                    ->whereIn('kelompok', [
                        'Kelompok 1',
                        'Kelompok 2',
                    ]);
            });

        // Filter kelompok
        if (in_array($request->kelompok, [
            'Kelompok 1',
            'Kelompok 2',
        ])) {
            $kelompok = $request->kelompok;

            $query->whereHas('user', function ($q) use ($kelompok) {
                $q->where('role', 'siswa')
                    ->where('kelompok', $kelompok);
            });
        }

        // Pencarian nama siswa, judul, dan kegiatan
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('kegiatan', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }


        // Filter bulan Juli sampai Oktober
        if (
            is_numeric($request->bulan) &&
            in_array((int) $request->bulan, [7, 8, 9, 10])
        ) {
            $query->whereMonth('tanggal', (int) $request->bulan);
        }

        // Jumlah data per halaman
        $perPage = (int) $request->get('show', 10);

        if (!in_array($perPage, [5, 10, 15, 25])) {
            $perPage = 10;
        }

        $laporans = $query
            ->latest('tanggal')
            ->latest('id')
            ->paginate($perPage)
            ->withQueryString();

        return view('guru.laporan.index', compact(
            'laporans',
            'perPage'
        ));
    }

    public function show(Laporan $laporan)
    {
        $laporan->load('user');

        // Batasi detail laporan yang dapat dipantau Guru
        if (
            !$laporan->user ||
            $laporan->user->role !== 'siswa' ||
            !in_array($laporan->user->kelompok, [
                'Kelompok 1',
                'Kelompok 2',
            ])
        ) {
            abort(404);
        }

        return view('guru.laporan.show', compact('laporan'));
    }
}
