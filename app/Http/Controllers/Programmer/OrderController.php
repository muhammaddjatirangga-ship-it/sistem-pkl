<?php

namespace App\Http\Controllers\Programmer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderComment;
use App\Models\OrderProgressLog;
use App\Models\SaranPerbaikan;
use App\Models\TestingCompany;
use App\Models\WeeklyMeeting;
use App\Support\ListPagination;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Programmer hanya punya satu aksi selesai (Done Commit & Push).
     * Programmer tidak dapat membuka kembali order; itu wewenang PM.
     */
    private const STATUSES = [
        Order::STATUS_COMMIT,
    ];

    /**
     * Bug / Request programmer: tab Bug (order) dan tab Req / Saran.
     */
    public function index(Request $request): View
    {
        $jenis = $request->query('jenis', 'bug');

        if (! in_array($jenis, ['bug', 'saran'], true)) {
            $jenis = 'bug';
        }

        // Input form kosong dikirim sebagai null (ConvertEmptyStringsToNull),
        // jadi di-cast ke string agar filter kosong tidak ikut menyaring data.
        $cari = trim((string) $request->input('cari'));
        $statusFilter = (string) $request->input('status');
        $companyFilter = (string) $request->input('company');
        $weeklyFilter = (string) $request->input('weekly');

        $perPage = (int) $request->query('show', 5);

        if (! in_array($perPage, [5, 10, 15, 25, 50, 100], true)) {
            $perPage = 5;
        }

        $orders = null;
        $saran = null;

        if ($jenis === 'saran') {
            $saran = SaranPerbaikan::query()
                ->with(['user', 'reviewer', 'catatanPembimbing.pembimbing'])
                ->when($cari !== '', function ($query) use ($cari) {
                    $query->where(function ($subQuery) use ($cari) {
                        $subQuery->where('pt', 'like', "%{$cari}%")
                            ->orWhere('fitur', 'like', "%{$cari}%")
                            ->orWhere('temuan', 'like', "%{$cari}%")
                            ->orWhere('saran', 'like', "%{$cari}%");
                    });
                })
                ->when($statusFilter !== '', function ($query) use ($statusFilter) {
                    $query->where('status', $statusFilter);
                })
                ->latest()
                ->paginate($perPage)
                ->withQueryString();
        } else {
            $query = Order::query()
                ->with(['testingCompany', 'creator', 'programmer'])
                ->where('assigned_programmer_id', Auth::id())
                // Deadline terdekat di atas, order tanpa deadline di bawah.
                ->orderByRaw('deadline IS NULL')
                ->orderBy('deadline')
                ->orderBy('id');

            if ($statusFilter !== '') {
                $query->where('status', $statusFilter);
            }

            if ($companyFilter !== '') {
                $query->where('testing_company_id', $companyFilter);
            }

            if ($weeklyFilter !== '') {
                $query->where('weekly_meeting_status', $weeklyFilter);
            }

            if ($cari !== '') {
                $query->where(function ($subQuery) use ($cari) {
                    $subQuery->where('no_order', 'like', "%{$cari}%")
                        ->orWhere('modul', 'like', "%{$cari}%")
                        ->orWhere('feature', 'like', "%{$cari}%");
                });
            }

            $orders = $query->paginate($perPage)->withQueryString();
        }

        return view('programmer.orders.index', [
            'jenis' => $jenis,
            'orders' => $orders,
            'saran' => $saran,
            'perPage' => $perPage,
            'companies' => TestingCompany::orderBy('nama_pt')->get(),
            'statusFilter' => $statusFilter,
            'companyFilter' => $companyFilter,
            'weeklyFilter' => $weeklyFilter,
            'cari' => $cari,
        ]);
    }

    public function show(Order $order): View
    {
        $this->pastikanOrderSendiri($order);

        $order->load([
            'project',
            'testingCompany',
            'programmer',
            'creator',
            'testing.user',
            'testing.comments.user',
            'comments.user',
            'progressLogs.user',
            'weeklyMeetings',
            'histories.user',
        ]);

        return view('orders.show', [
            'order' => $order,
            'backRoute' => ListPagination::url('programmer.orders.index'),
            'forumRoute' => route('programmer.orders.forum.store', $order),
            'statusRoute' => route('programmer.orders.status', $order),
            'editRoute' => null,
            'canAttach' => true,
            'singleDoneAction' => true,
        ]);
    }

    /**
     * Update progress: Done Commit & Push.
     * Order yang sudah selesai hanya dapat dibuka kembali oleh PM.
     */
    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $this->pastikanOrderSendiri($order);

        if ($order->status !== Order::STATUS_ONGOING) {
            return redirect()
                ->route('programmer.orders.show', $order)
                ->with('error', 'Order sudah selesai. Hanya PM yang dapat membuka kembali order.');
        }

        $validated = $request->validate([
            'status' => ['required', Rule::in(self::STATUSES)],
            'catatan' => ['nullable', 'string', 'max:2000'],
            'bukti' => [
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,webp,gif,mp4,webm,mov',
                'max:20480',
            ],
        ]);

        $attachment = null;

        if ($request->hasFile('bukti')) {
            $attachment = $request->file('bukti')
                ->store('order-progress', 'public');
        }

        $order->update([
            'status' => $validated['status'],
            'finished_at' => in_array($validated['status'], [Order::STATUS_COMMIT, Order::STATUS_DEV, Order::STATUS_LIVE], true)
                ? now()
                : null,
        ]);

        // Riwayat progress disimpan terpisah dari forum diskusi.
        OrderProgressLog::create([
            'order_id' => $order->id,
            'user_id' => Auth::id(),
            'status' => $validated['status'],
            'catatan' => trim((string) ($validated['catatan'] ?? '')) ?: null,
            'attachment' => $attachment,
        ]);

        $this->syncWeeklyMeeting($order, $validated['status']);

        return redirect()
            ->route('programmer.orders.show', $order)
            ->with('success', 'Status order berhasil diperbarui.');
    }

    /**
     * Forum diskusi order, mendukung lampiran foto / video.
     */
    public function storeComment(Request $request, Order $order): RedirectResponse
    {
        $this->pastikanOrderSendiri($order);

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:2000'],
            'attachment' => [
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,webp,gif,mp4,webm,mov',
                'max:20480',
            ],
        ]);

        $attachment = null;

        if ($request->hasFile('attachment')) {
            $attachment = $request->file('attachment')
                ->store('order-forum', 'public');
        }

        OrderComment::create([
            'order_id' => $order->id,
            'user_id' => Auth::id(),
            'body' => $validated['body'],
            'attachment' => $attachment,
        ]);

        return redirect()
            ->route('programmer.orders.show', $order)
            ->with('success', 'Pesan forum berhasil dikirim.');
    }

    /**
     * Aksi Done Commit & Push ikut memperbarui agenda weekly meeting programmer:
     * order masuk ke agenda terbaru dan status meetingnya disesuaikan menjadi
     * On QC agar masih menunggu pengecekan, bukan langsung Done.
     */
    private function syncWeeklyMeeting(Order $order, string $status): void
    {
        $meeting = WeeklyMeeting::query()
            ->where('programmer_id', Auth::id())
            ->latest('agenda_date')
            ->latest('id')
            ->first();

        if ($meeting === null) {
            return;
        }

        if (! $meeting->orders()->where('orders.id', $order->id)->exists()) {
            $meeting->orders()->attach($order->id);
        }

        $meeting->markOrder($order, $status === Order::STATUS_COMMIT
            ? Order::WEEKLY_ON_QC
            : Order::WEEKLY_ON_PROGRESS);
    }

    private function pastikanOrderSendiri(Order $order): void
    {
        abort_unless(
            $order->assigned_programmer_id === Auth::id(),
            403,
            'Order ini tidak di-assign kepada kamu.'
        );
    }
}
