<?php

namespace App\Http\Controllers\Pembimbing;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderProgressLog;
use App\Models\TestingCompany;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\View\View;

class PushController extends Controller
{
    /**
     * Jumlah baris log push per halaman.
     */
    private const PER_PAGE = 15;

    /**
     * Pilihan jumlah baris log push per halaman.
     */
    private const PER_PAGE_OPTIONS = [5, 10, 15, 25, 50, 100];

    /**
     * Jumlah baris ringkasan programmer per halaman.
     */
    private const PER_PAGE_RINGKASAN = 10;

    public function index(Request $request): View
    {
        $validated = $request->validate([
            'tanggal' => ['nullable', 'date_format:Y-m-d'],
            'ltanggal' => ['nullable', 'date_format:Y-m-d'],
            'programmer' => ['nullable', 'integer'],
            'pt' => ['nullable', 'integer'],
            'cari' => ['nullable', 'string', 'max:100'],
            'rprogrammer' => ['nullable', 'integer'],
            'show' => ['nullable', 'integer'],
        ]);

        $perPage = (int) ($validated['show'] ?? self::PER_PAGE);
        $perPage = in_array($perPage, self::PER_PAGE_OPTIONS, true) ? $perPage : self::PER_PAGE;

        // Tanggal terpisah per tabel: tab Ringkasan memakai `tanggal`, tab Log
        // Push memakai `ltanggal`. Keduanya default hari ini.
        $tanggalRingkasan = isset($validated['tanggal'])
            ? Carbon::createFromFormat('Y-m-d', $validated['tanggal'])->startOfDay()
            : today()->startOfDay();

        $tanggalLog = isset($validated['ltanggal'])
            ? Carbon::createFromFormat('Y-m-d', $validated['ltanggal'])->startOfDay()
            : today()->startOfDay();

        $programmerId = isset($validated['programmer']) ? (int) $validated['programmer'] : null;
        $companyId = isset($validated['pt']) ? (int) $validated['pt'] : null;
        $cari = trim($validated['cari'] ?? '');

        // Daftar programmer untuk dropdown selalu lengkap, supaya filter bisa
        // diganti tanpa harus reset dulu.
        $programmers = User::query()
            ->where('role', 'programmer')
            ->orderBy('name')
            ->get(['id', 'name']);

        // Filter programmer pada tab Ringkasan terpisah dari filter Log Push.
        $programmerRingkasanId = isset($validated['rprogrammer']) ? (int) $validated['rprogrammer'] : null;

        // Ringkasan hanya menyorot programmer yang sedang difilter.
        $programmerRingkasan = $programmerRingkasanId
            ? $programmers->where('id', $programmerRingkasanId)->values()
            : $programmers;

        // Satu order dihitung satu push per programmer per tanggal, walau
        // programmer menekan Done Commit & Push lebih dari sekali. Baris yang
        // dipakai adalah log terakhir pada tanggal tersebut.
        $ambilPush = function (Carbon $tanggal) use ($programmerId, $companyId, $cari) {
            $pushIds = OrderProgressLog::query()
                ->where('status', Order::STATUS_COMMIT)
                ->whereBetween('created_at', [$tanggal, $tanggal->copy()->endOfDay()])
                ->whereHas('user', fn ($query) => $query->where('role', 'programmer'))
                ->when($programmerId, fn ($query) => $query->where('user_id', $programmerId))
                ->when($companyId, fn ($query) => $query->whereHas('order', fn ($orderQuery) => $orderQuery
                    ->where('testing_company_id', $companyId)))
                ->when($cari !== '', fn ($query) => $query->whereHas('order', fn ($orderQuery) => $orderQuery
                    ->where('no_order', 'like', '%'.$cari.'%')
                    ->orWhere('modul', 'like', '%'.$cari.'%')
                    ->orWhere('feature', 'like', '%'.$cari.'%')))
                ->selectRaw('MAX(id) as id')
                ->groupByRaw('user_id, order_id, DATE(created_at)')
                ->pluck('id');

            return OrderProgressLog::query()
                ->with(['user:id,name', 'order:id,no_order,modul,feature,status'])
                ->whereIn('id', $pushIds)
                ->latest('created_at')
                ->latest('id')
                ->get();
        };

        $pushes = $ambilPush($tanggalLog);

        // Kalau kedua tab memakai tanggal yang sama (kondisi default hari ini),
        // hasil query dipakai ulang supaya tidak mengambil data dua kali.
        $pushesPerProgrammer = $tanggalRingkasan->isSameDay($tanggalLog)
            ? $pushes->groupBy('user_id')
            : $ambilPush($tanggalRingkasan)->groupBy('user_id');

        $ringkasanData = $programmerRingkasan
            ->map(function (User $programmer) use ($pushesPerProgrammer): array {
                $programmerPushes = $pushesPerProgrammer->get($programmer->id, collect());

                return [
                    'id' => $programmer->id,
                    'nama' => $programmer->name,
                    'total' => $programmerPushes->count(),
                    'orders' => $programmerPushes
                        ->map(fn (OrderProgressLog $push): array => [
                            'id' => $push->order_id,
                            'no_order' => $push->order?->no_order ?? '-',
                            'modul' => $push->order?->modul ?? '-',
                            'feature' => $push->order?->feature ?? '-',
                            'status' => $push->order?->statusLabel() ?? '-',
                            'status_kelas' => $push->order?->statusBadgeClass() ?? 'bg-slate-100 text-slate-600',
                            'tanggal' => $push->created_at?->translatedFormat('d M Y') ?? '-',
                            'waktu' => $push->created_at?->format('H:i') ?? '-',
                        ])
                        ->values()
                        ->all(),
                ];
            })
            ->sortByDesc('total')
            ->values();

        $halamanRingkasan = Paginator::resolveCurrentPage('rpage');

        $ringkasan = (new LengthAwarePaginator(
            $ringkasanData->forPage($halamanRingkasan, self::PER_PAGE_RINGKASAN)->values(),
            $ringkasanData->count(),
            self::PER_PAGE_RINGKASAN,
            $halamanRingkasan,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        ))->setPageName('rpage');

        $page = Paginator::resolveCurrentPage();

        $logPush = new LengthAwarePaginator(
            $pushes->forPage($page, $perPage)->values(),
            $pushes->count(),
            $perPage,
            $page,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        // Statistik mengikuti tab masing-masing: tab Log Push memakai tanggal &
        // filter log, tab Ringkasan memakai tanggal & filter ringkasan.
        $totalPush = $pushes->count();
        $programmerAktif = $pushes->pluck('user_id')->unique()->count();

        $totalPushRingkasan = (int) $ringkasanData->sum('total');
        $programmerAktifRingkasan = $ringkasanData->where('total', '>', 0)->count();
        $totalProgrammerRingkasan = $ringkasanData->count();

        // Nama programmer yang belum push pada tanggal tab Ringkasan, supaya PM
        // bisa langsung tahu siapa yang perlu ditanyai. Programmer tanpa order
        // aktif tidak dihitung, karena memang tidak ada yang perlu di-push.
        $programmerDenganOrderAktif = Order::query()
            ->whereNotNull('assigned_programmer_id')
            ->where('status', Order::STATUS_ONGOING)
            ->distinct()
            ->pluck('assigned_programmer_id')
            ->all();

        $belumPush = $ringkasanData
            ->where('total', 0)
            ->filter(fn (array $baris): bool => in_array($baris['id'], $programmerDenganOrderAktif, true))
            ->pluck('nama')
            ->values()
            ->all();

        return view('pembimbing.push.index', [
            'ringkasan' => $ringkasan,
            'logPush' => $logPush,
            'programmers' => $programmers,
            'companies' => TestingCompany::query()->orderBy('nama_pt')->get(['id', 'nama_pt', 'singkatan']),
            'totalPush' => $totalPush,
            'programmerAktif' => $programmerAktif,
            'totalPushRingkasan' => $totalPushRingkasan,
            'programmerAktifRingkasan' => $programmerAktifRingkasan,
            'totalProgrammerRingkasan' => $totalProgrammerRingkasan,
            'belumPush' => $belumPush,
            'totalProgrammer' => $programmers->count(),
            'tanggalMaks' => today()->toDateString(),
            'tanggalHariIni' => today()->toDateString(),
            'labelTanggal' => $tanggalLog->translatedFormat('d M Y'),
            'filterTerpilih' => $programmerId,
            'ptTerpilih' => $companyId,
            'kataKunci' => $cari,
            'tanggalTerpilih' => $tanggalLog->toDateString(),
            'tanggalRingkasanTerpilih' => $tanggalRingkasan->toDateString(),
            'labelTanggalRingkasan' => $tanggalRingkasan->translatedFormat('d M Y'),
            'programmerRingkasanTerpilih' => $programmerRingkasanId,
            'perPage' => $perPage,
            'opsiPerPage' => self::PER_PAGE_OPTIONS,
        ]);
    }
}
