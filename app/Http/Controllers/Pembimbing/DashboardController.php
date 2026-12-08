<?php

namespace App\Http\Controllers\Pembimbing;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use App\Models\Order;
use App\Models\OrderProgressLog;
use App\Models\SaranPerbaikan;
use App\Models\Testing;
use App\Models\User;
use Carbon\Carbon;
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

        // Aktivitas push: setiap programmer yang mengubah status order menjadi
        // Done Commit & Push meninggalkan satu baris OrderProgressLog. Satu
        // order dihitung satu push per tanggal, walau statusnya di-push lebih
        // dari sekali. Kartu dashboard memakai tanggal terpilih (default hari
        // ini).
        $tanggalPush = $this->resolveTanggalPush($request);

        $pushTanggal = OrderProgressLog::query()
            ->with('order:id,no_order,modul,feature')
            ->where('status', Order::STATUS_COMMIT)
            ->whereDate('created_at', $tanggalPush)
            ->whereHas('user', fn ($query) => $query->where('role', 'programmer'))
            ->latest('created_at')
            ->get()
            ->groupBy('user_id')
            ->map(fn ($logs) => $logs->unique('order_id')->values());

        $programmerPush = $programmerWorkload
            ->map(function (User $programmer) use ($pushTanggal): array {
                $logs = $pushTanggal->get($programmer->id, collect());

                return [
                    'nama' => $programmer->name,
                    'total' => $logs->count(),
                    'orders' => $logs->map(fn (OrderProgressLog $log): array => [
                        'id' => $log->order_id,
                        'no_order' => $log->order?->no_order ?? '-',
                        'modul' => $log->order?->modul ?? '-',
                        'feature' => $log->order?->feature ?? '-',
                        'waktu' => $log->created_at?->format('H:i') ?? '-',
                    ])->values()->all(),
                ];
            })
            ->sortByDesc('total')
            ->values();

        $totalPushHariIni = (int) $programmerPush->sum('total');
        $labelTanggalPush = $tanggalPush->translatedFormat('d M Y');
        $tanggalPushTerpilih = $tanggalPush->toDateString();
        $tanggalPushMaks = today()->toDateString();
        $pushHariIni = $tanggalPush->isToday();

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
            'programmerPush',
            'totalPushHariIni',
            'labelTanggalPush',
            'tanggalPushTerpilih',
            'tanggalPushMaks',
            'pushHariIni'
        ));
    }

    /**
     * Tanggal yang dipakai kartu aktivitas push (default hari ini).
     */
    private function resolveTanggalPush(Request $request): Carbon
    {
        $validated = $request->validate([
            'tanggal' => ['nullable', 'date_format:Y-m-d'],
        ]);

        if (empty($validated['tanggal'])) {
            return today();
        }

        return Carbon::createFromFormat('Y-m-d', $validated['tanggal'])->startOfDay();
    }
}
