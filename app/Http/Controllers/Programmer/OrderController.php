<?php

namespace App\Http\Controllers\Programmer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderComment;
use App\Models\OrderProgressLog;
use App\Models\SaranPerbaikan;
use App\Models\TestingCompany;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderController extends Controller
{
    private const STATUSES = [
        Order::STATUS_ONGOING,
        Order::STATUS_DEV,
        Order::STATUS_LIVE,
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

        $cari = $request->input('cari', '');
        $statusFilter = $request->input('status', '');
        $companyFilter = $request->input('company', '');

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
                ->paginate(10)
                ->withQueryString();
        } else {
            $query = Order::query()
                ->with(['testingCompany', 'creator', 'programmer'])
                ->where('assigned_programmer_id', Auth::id())
                ->latest('id');

            if ($statusFilter !== '') {
                $query->where('status', $statusFilter);
            }

            if ($companyFilter !== '') {
                $query->where('testing_company_id', $companyFilter);
            }

            if ($cari !== '') {
                $query->where(function ($subQuery) use ($cari) {
                    $subQuery->where('no_order', 'like', "%{$cari}%")
                        ->orWhere('modul', 'like', "%{$cari}%")
                        ->orWhere('feature', 'like', "%{$cari}%");
                });
            }

            $orders = $query->paginate(10)->withQueryString();
        }

        return view('programmer.orders.index', [
            'jenis' => $jenis,
            'orders' => $orders,
            'saran' => $saran,
            'companies' => TestingCompany::orderBy('nama_pt')->get(),
            'statusFilter' => $statusFilter,
            'companyFilter' => $companyFilter,
            'cari' => $cari,
        ]);
    }

    public function show(Order $order): View
    {
        $this->pastikanOrderSendiri($order);

        $order->load([
            'testingCompany',
            'programmer',
            'creator',
            'testing.user',
            'comments.user',
            'progressLogs.user',
            'weeklyMeetings',
        ]);

        return view('orders.show', [
            'order' => $order,
            'backRoute' => route('programmer.orders.index'),
            'forumRoute' => route('programmer.orders.forum.store', $order),
            'statusRoute' => route('programmer.orders.status', $order),
            'editRoute' => null,
            'canAttach' => true,
        ]);
    }

    /**
     * Update progress: Ongoing / Done – To Dev / Done – To Live.
     */
    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $this->pastikanOrderSendiri($order);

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
            'finished_at' => in_array($validated['status'], [Order::STATUS_DEV, Order::STATUS_LIVE], true)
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

    private function pastikanOrderSendiri(Order $order): void
    {
        abort_unless(
            $order->assigned_programmer_id === Auth::id(),
            403,
            'Order ini tidak di-assign kepada kamu.'
        );
    }
}
