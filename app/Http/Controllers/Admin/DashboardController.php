<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        // ==========================================
        // STATISTIK USER
        // ==========================================

        $totalSiswa = User::where('role', 'siswa')->count();

        $totalPembimbing = User::where('role', 'pembimbing')->count();

        $totalProgrammer = User::where('role', 'programmer')->count();

        $totalGuru = User::where('role', 'guru')->count();

        // ==========================================
        // TOTAL SEMUA USER NON-ADMIN
        // ==========================================

        $totalUser = User::whereIn('role', [
            'siswa',
            'pembimbing',
            'programmer',
            'guru',
        ])->count();

        // ==========================================
        // USER TERBARU
        // ==========================================

        $userTerbaru = User::whereIn('role', [
            'siswa',
            'pembimbing',
            'programmer',
            'guru',
        ])
            ->latest()
            ->take(5)
            ->get();

        // ==========================================
        // RETURN DASHBOARD
        // ==========================================

        return view('dashboard.admin', compact(
            'totalUser',
            'totalSiswa',
            'totalPembimbing',
            'totalProgrammer',
            'totalGuru',
            'userTerbaru'
        ));
    }
}
