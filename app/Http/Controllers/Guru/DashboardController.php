<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use App\Models\Testing;
use App\Models\SaranPerbaikan;

class DashboardController extends Controller
{
    public function index()
    {
        $totalLaporan = Laporan::count();
        $totalTesting = Testing::count();
        $totalSaran = SaranPerbaikan::count();

        $totalAktivitas = $totalLaporan
            + $totalTesting
            + $totalSaran;

        $laporanTerbaru = Laporan::latest()
            ->take(5)
            ->get();

        return view('dashboard.guru', compact(
            'totalLaporan',
            'totalTesting',
            'totalSaran',
            'totalAktivitas',
            'laporanTerbaru'
        ));
    }
}
