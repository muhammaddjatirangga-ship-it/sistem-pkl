<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use App\Models\SaranPerbaikan;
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

        // Bug / Testing belum selesai
        $totalBug = 0;

        // Total aktivitas sementara:
        // Laporan + Saran + Bug
        $totalAktivitas = $totalLaporan + $totalSaran + $totalBug;

        // 5 laporan terbaru dari kelompok
        $laporanTerbaru = (clone $laporan)
            ->latest('tanggal')
            ->latest('id')
            ->take(5)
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