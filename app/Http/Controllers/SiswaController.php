<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Support\Facades\Auth;

class SiswaController extends Controller
{
    public function dashboard()
    {
        $userId = Auth::id();

        $laporan = Laporan::where('user_id', $userId);

        // Statistik
        $totalLaporan = (clone $laporan)->count();

        $disetujui = (clone $laporan)
            ->where('status', 'Disetujui')
            ->count();

        $perluRevisi = (clone $laporan)
            ->where('status', 'Revisi')
            ->count();

        $menungguReview = (clone $laporan)
            ->where('status', 'Menunggu')
            ->count();

        // 5 laporan terbaru
        $laporanTerbaru = (clone $laporan)
            ->latest('tanggal')
            ->latest('id')
            ->take(5)
            ->get();

        return view('dashboard.siswa', compact(
            'totalLaporan',
            'disetujui',
            'perluRevisi',
            'menungguReview',
            'laporanTerbaru'
        ));
    }
}