<?php

namespace App\Http\Controllers\Programmer;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LaporanController extends Controller
{
    /**
     * Laporan harian siswa (read-only untuk programmer).
     *
     * Filter meniru halaman Laporan Harian siswa: show, bulan, dan search.
     */
    public function index(Request $request): View
    {
        $query = Laporan::query()
            ->with(['user', 'catatanPembimbing.pembimbing'])
            ->whereHas('user', function ($userQuery) {
                $userQuery->where('role', 'siswa');
            });

        if ($request->filled('kelompok')) {
            $query->whereHas('user', function ($userQuery) use ($request) {
                $userQuery->where('role', 'siswa')
                    ->where('kelompok', $request->string('kelompok'));
            });
        }

        // Search: judul, kegiatan, atau nama siswa (sama seperti siswa).
        $search = (string) $request->input(
            'search',
            $request->input('cari', '')
        );

        if ($search !== '') {
            $query->where(function ($subQuery) use ($search) {
                $subQuery->where('judul', 'like', "%{$search}%")
                    ->orWhere('kegiatan', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        // Filter bulan (angka 1-12).
        if (is_numeric($request->bulan)) {
            $query->whereMonth('tanggal', (int) $request->bulan);
        }

        $perPage = (int) $request->get('show', 10);

        if (! in_array($perPage, [5, 10, 15, 25, 50, 100], true)) {
            $perPage = 10;
        }

        return view('programmer.laporan.index', [
            'laporans' => $query
                ->latest('tanggal')
                ->latest('id')
                ->paginate($perPage)
                ->withQueryString(),
            'perPage' => $perPage,
            'search' => $search,
            'bulanFilter' => $request->input('bulan', ''),
            'kelompokFilter' => $request->input('kelompok', ''),
        ]);
    }
}
