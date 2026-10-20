<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use App\Models\SaranPerbaikan;
use App\Models\Testing;
use Illuminate\Support\Facades\Auth;

class SiswaController extends Controller
{
    public function dashboard()
    {
        $kelompok = Auth::user()->kelompok;

        // Ambil semua laporan dari kelompok siswa yang login
        $laporan = Laporan::whereHas('user', function ($q) use ($kelompok) {
            $q->where('kelompok', $kelompok);
        });

        // Total laporan
        $totalLaporan = (clone $laporan)->count();

        // Ambil semua saran perbaikan dari kelompok siswa yang login
        $saran = SaranPerbaikan::whereHas('user', function ($q) use ($kelompok) {
            $q->where('kelompok', $kelompok);
        });

        // Total saran perbaikan
        $totalSaran = (clone $saran)->count();

        // Ambil semua Bug / Testing dari kelompok siswa yang login
        $testing = Testing::whereHas('user', function ($q) use ($kelompok) {
            $q->where('kelompok', $kelompok);
        });

        // Total Bug / Testing
        $totalBug = (clone $testing)->count();

        // Total aktivitas:
        // Laporan + Saran + Bug / Testing
        $totalAktivitas = $totalLaporan + $totalSaran + $totalBug;

        // 3 laporan terbaru dari kelompok (ringkas, sisanya lewat "Lihat Semua")
        $laporanTerbaru = (clone $laporan)
            ->latest('tanggal')
            ->latest('id')
            ->take(3)
            ->get();

        return view('dashboard.siswa', compact(
            'totalLaporan',
            'totalSaran',
            'totalBug',
            'totalAktivitas',
            'laporanTerbaru'
        ));
    }
}
