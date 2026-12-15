<?php

namespace App\Http\Controllers\Pembimbing;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use App\Models\Order;
use App\Models\OrderProgressLog;
use App\Models\SaranPerbaikan;
use App\Models\Testing;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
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
            ->take(3)
            ->get();

        // Beban kerja programmer: jumlah order Ongoing per programmer,
        // diurutkan dari yang paling banyak agar mudah dibandingkan.
        $programmerWorkload = User::query()
            ->where('role', 'programmer')
            ->withCount([
                'ordersAssigned as ongoing_orders_count' => fn ($query) => $query
                    ->where('status', Order::STATUS_ONGOING),
                'ordersAssigned as total_orders_count',
            ])
            ->orderByDesc('ongoing_orders_count')
            ->orderBy('name')
            ->get();

        $totalOngoingOrders = (int) $programmerWorkload->sum('ongoing_orders_count');
        $maxOngoingOrders = (int) $programmerWorkload->max('ongoing_orders_count');

        // Rincian order Ongoing per programmer, dipakai modal di dashboard agar
        // PM bisa langsung memilih order yang ingin dibuka detailnya.
        $programmerOrders = Order::query()
            ->whereIn('assigned_programmer_id', $programmerWorkload->pluck('id'))
            ->where('status', Order::STATUS_ONGOING)
            ->latest('updated_at')
            ->get(['id', 'assigned_programmer_id', 'no_order', 'modul', 'feature', 'updated_at'])
            ->groupBy('assigned_programmer_id')
            ->map(fn ($orders) => $orders->map(fn (Order $order): array => [
                'id' => $order->id,
                'no_order' => $order->no_order,
                'modul' => $order->modul,
                'feature' => $order->feature,
                'diperbarui' => $order->updated_at?->translatedFormat('d M Y') ?? '-',
            ])->values()->all());

        // Ringkasan aktivitas push hari ini: satu order dihitung satu push
        // per programmer, detail lengkapnya ada di modul Aktivitas Push.
        // Pakai rentang tanggal, bukan whereDate, supaya index status +
        // created_at pada log progress tetap terpakai.
        $pushHariIni = OrderProgressLog::query()
            ->where('status', Order::STATUS_COMMIT)
            ->whereBetween('created_at', [today()->startOfDay(), today()->endOfDay()])
            ->whereHas('user', fn ($query) => $query->where('role', 'programmer'))
            ->get(['id', 'user_id', 'order_id'])
            ->unique(fn (OrderProgressLog $log): string => $log->user_id.'-'.$log->order_id);

        $totalPushHariIni = $pushHariIni->count();
        $programmerSudahPush = $pushHariIni->pluck('user_id')->unique()->count();
        $totalProgrammer = $programmerWorkload->count();
        $labelTanggalPush = today()->translatedFormat('d M Y');

        return view('dashboard.pembimbing', compact(
            'totalLaporan',
            'totalTesting',
            'totalSaran',
            'totalAktivitas',
            'laporanTerbaru',
            'programmerWorkload',
            'totalOngoingOrders',
            'maxOngoingOrders',
            'programmerOrders',
            'totalPushHariIni',
            'programmerSudahPush',
            'totalProgrammer',
            'labelTanggalPush'
        ));
    }
}
