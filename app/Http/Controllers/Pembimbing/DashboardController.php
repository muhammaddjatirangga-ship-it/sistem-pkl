<?php

namespace App\Http\Controllers\Pembimbing;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use App\Models\Testing;
use App\Models\SaranPerbaikan;

class DashboardController extends Controller
{
    public function index()
    {
        $laporan = Laporan::whereHas('user', function ($query) {
            $query->where('role', 'siswa');
        });

        $testing = Testing::whereHas('user', function ($query) {
            $query->where('role', 'siswa');
        });

        $saran = SaranPerbaikan::whereHas('user', function ($query) {
            $query->where('role', 'siswa');
        });

        $totalLaporan = (clone $laporan)->count();
        $totalTesting = (clone $testing)->count();
        $totalSaran = (clone $saran)->count();

        $totalAktivitas = $totalLaporan + $totalTesting + $totalSaran;

        $laporanTerbaru = (clone $laporan)
            ->with('user')
            ->latest('tanggal')
            ->latest('id')
            ->take(5)
            ->get();

        return view('dashboard.pembimbing', compact(
            'totalLaporan',
            'totalTesting',
            'totalSaran',
            'totalAktivitas',
            'laporanTerbaru'
        ));
    }
}