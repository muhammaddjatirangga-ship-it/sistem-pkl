<?php

namespace App\Http\Controllers\Pembimbing;

use App\Http\Controllers\Controller;
use App\Models\Feature;
use App\Models\Modul;
use App\Models\Order;
use App\Models\OrderComment;
use App\Models\OrderProgressLog;
use App\Models\SaranPerbaikan;
use App\Models\Testing;
use App\Models\TestingCompany;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderController extends Controller
{
    private const LEVELS = ['Level 1', 'Level 2', 'Level 3', 'Level 4', 'Level 5'];

    private const PRIORITIES = ['Low', 'Medium', 'High'];

    private const STATUSES = [
        Order::STATUS_ONGOING,
        Order::STATUS_DEV,
        Order::STATUS_LIVE,
    ];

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
        $programmerFilter = (string) $request->input('programmer');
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
                            ->orWhere('saran', 'like', "%{$cari}%")
                            ->orWhereHas('user', function ($userQuery) use ($cari) {
                                $userQuery->where('name', 'like', "%{$cari}%");
                            });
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
                ->with(['testingCompany', 'programmer', 'creator'])
                ->latest('id');

            if ($statusFilter !== '') {
                $query->where('status', $statusFilter);
            }

            if ($companyFilter !== '') {
                $query->where('testing_company_id', $companyFilter);
            }

            if ($programmerFilter !== '') {
                $query->where('assigned_programmer_id', $programmerFilter);
            }

            if ($weeklyFilter !== '') {
                $query->where('weekly_meeting_status', $weeklyFilter);
            }

            if ($cari !== '') {
                $query->where(function ($subQuery) use ($cari) {
                    $subQuery->where('no_order', 'like', "%{$cari}%")
                        ->orWhere('modul', 'like', "%{$cari}%")
                        ->orWhere('feature', 'like', "%{$cari}%")
                        ->orWhere('laporan_testing', 'like', "%{$cari}%");
                });
            }

            $orders = $query->paginate($perPage)->withQueryString();
        }

        $companies = TestingCompany::orderBy('nama_pt')->get();

        // PT yang sedang dipilih pada filter, sekaligus target tombol Edit / Hapus PT.
        $selectedCompany = $companies->first(
            fn (TestingCompany $company): bool => (string) $company->id === $companyFilter
        );

        return view('pembimbing.orders.index', [
            'jenis' => $jenis,
            'orders' => $orders,
            'saran' => $saran,
            'perPage' => $perPage,
            'companies' => $companies,
            'selectedCompany' => $selectedCompany,
            'statusFilter' => $statusFilter,
            'companyFilter' => $companyFilter,
            'programmerFilter' => $programmerFilter,
            'weeklyFilter' => $weeklyFilter,
            'programmers' => $this->programmers(),
            'cari' => $cari,
        ]);
    }

    /**
     * Form order. Jika diakses dari tombol approve temuan, data ikut terisi.
     * Jika temuan sudah memiliki order, form menarik data order tersebut
     * dan disimpan sebagai pembaruan, bukan order baru.
     */
    public function create(Request $request): View
    {
        $testing = null;
        $order = null;

        if ($request->filled('testing')) {
            $testing = Testing::query()
                ->with(['testingCompany', 'user'])
                ->findOrFail($request->integer('testing'));

            abort_unless(
                $testing->user !== null && $testing->user->role === 'siswa',
                404
            );

            $order = $testing->order;
        }

        return view('pembimbing.orders.create', [
            'testing' => $testing,
            'order' => $order,
            'companies' => TestingCompany::orderBy('nama_pt')->get(),
            'programmers' => $this->programmers(),
            'moduls' => Modul::orderBy('nama')->get(),
            'features' => Feature::namaOptions($order?->feature ?? $testing?->feature),
            'levels' => self::LEVELS,
            'priorities' => self::PRIORITIES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateOrder($request);

        if (! empty($validated['testing_id'])) {
            $existingOrder = Order::query()
                ->where('testing_id', $validated['testing_id'])
                ->first();

            if ($existingOrder) {
                return redirect()
                    ->route('pembimbing.orders.show', $existingOrder)
                    ->with('error', 'Temuan ini sudah memiliki order.');
            }
        }

        $order = DB::transaction(function () use ($validated, $request) {
            $company = TestingCompany::findOrFail($validated['testing_company_id']);

            $bukti = null;

            if ($request->hasFile('bukti')) {
                if (! empty($validated['testing_id'])) {
                    // Order dari temuan: bukti disimpan sebagai foto milik tester.
                    $this->simpanBuktiTester(
                        $request,
                        Testing::findOrFail($validated['testing_id'])
                    );
                } else {
                    $bukti = $this->simpanBukti($request);
                }
            }

            $order = Order::create([
                'no_order' => Order::generateNoOrder($company->id, $company->singkatan),
                'testing_id' => $validated['testing_id'] ?? null,
                'testing_company_id' => $company->id,
                'created_by' => Auth::id(),
                'assigned_programmer_id' => $validated['assigned_programmer_id'] ?? null,
                'modul' => $validated['modul'],
                'feature' => $validated['feature'],
                'laporan_testing' => $validated['laporan_testing'],
                'bukti' => $bukti,
                'level' => $validated['level'],
                'priority' => $validated['priority'],
                'status' => Order::STATUS_ONGOING,
                'weekly_meeting_status' => Order::WEEKLY_NOT_DISCUSSED,
                'deadline' => $validated['deadline'] ?? null,
                'approved_at' => now(),
            ]);

            if (! empty($validated['testing_id'])) {
                Testing::query()
                    ->whereKey($validated['testing_id'])
                    ->update([
                        'approval_status' => Testing::APPROVAL_APPROVED,
                        'approved_by' => Auth::id(),
                        'approved_at' => now(),
                    ]);
            }

            return $order;
        });

        return redirect()
            ->route('pembimbing.orders.show', $order)
            ->with('success', 'Order '.$order->no_order.' berhasil dibuat.');
    }

    public function show(Order $order): View
    {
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
            'backRoute' => route('pembimbing.orders.index'),
            'forumRoute' => route('pembimbing.orders.forum.store', $order),
            'statusRoute' => route('pembimbing.orders.status', $order),
            'editRoute' => route('pembimbing.orders.edit', $order),
            'canAttach' => true,
        ]);
    }

    public function edit(Order $order): View
    {
        $order->load('testing.testingCompany');

        return view('pembimbing.orders.edit', [
            'order' => $order,
            'testing' => $order->testing,
            'companies' => TestingCompany::orderBy('nama_pt')->get(),
            'programmers' => $this->programmers(),
            'moduls' => Modul::orderBy('nama')->get(),
            'features' => Feature::namaOptions($order->feature),
            'levels' => self::LEVELS,
            'priorities' => self::PRIORITIES,
        ]);
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $validated = $this->validateOrder($request);

        $order->loadMissing('testing');

        $bukti = $order->bukti;

        if ($request->hasFile('bukti')) {
            if ($order->testing) {
                // Order dari temuan: bukti yang diedit adalah foto milik tester.
                $this->simpanBuktiTester($request, $order->testing);
            } else {
                if ($order->bukti) {
                    Storage::disk('public')->delete($order->bukti);
                }

                $bukti = $this->simpanBukti($request);
            }
        }

        $order->fill([
            'testing_company_id' => $validated['testing_company_id'],
            'assigned_programmer_id' => $validated['assigned_programmer_id'] ?? null,
            'modul' => $validated['modul'],
            'feature' => $validated['feature'],
            'laporan_testing' => $validated['laporan_testing'],
            'level' => $validated['level'],
            'priority' => $validated['priority'],
            'deadline' => $validated['deadline'] ?? null,
        ]);

        $hasNewBukti = $request->hasFile('bukti');

        if (! $hasNewBukti && ! $order->isDirty()) {
            return back();
        }

        $order->bukti = $bukti;

        $previousProgrammerId = $order->getOriginal('assigned_programmer_id');

        DB::transaction(function () use ($order, $previousProgrammerId): void {
            $order->save();

            // Agenda mengikuti programmer yang bertanggung jawab sekarang.
            $order->reassignWeeklyMeetings($previousProgrammerId);
        });

        return redirect()
            ->route('pembimbing.orders.show', $order)
            ->with('success', 'Order berhasil diperbarui.');
    }

    /**
     * Hapus order beserta lampiran bukti, forum, dan riwayat progresnya.
     */
    public function destroy(Order $order): RedirectResponse
    {
        $lampiran = $order->comments()->pluck('attachment')
            ->concat($order->progressLogs()->pluck('attachment'))
            ->concat([$order->bukti])
            ->filter();

        $order->delete();

        Storage::disk('public')->delete($lampiran->all());

        return redirect()
            ->route('pembimbing.orders.index')
            ->with('success', 'Order '.$order->no_order.' berhasil dihapus.');
    }

    /**
     * Update progress order: Ongoing / Done – To Dev / Done – To Live.
     *
     * Dipakai PM dari halaman detail order (termasuk aksi Weekly Meeting),
     * sama seperti programmer memperbarui progres order miliknya. Status
     * Done – To Live ikut menandai weekly meeting order menjadi Done.
     */
    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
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

        OrderProgressLog::create([
            'order_id' => $order->id,
            'user_id' => Auth::id(),
            'status' => $validated['status'],
            'catatan' => trim((string) ($validated['catatan'] ?? '')) ?: null,
            'attachment' => $attachment,
        ]);

        $this->syncWeeklyMeeting($order, $validated['status']);

        return redirect()
            ->route('pembimbing.orders.show', $order)
            ->with('success', 'Status order berhasil diperbarui.');
    }

    /**
     * Sinkronkan status agenda weekly meeting order dari detail order.
     *
     * Hanya status Done – To Live yang otomatis menandai weekly meeting Done;
     * status lain dibiarkan apa adanya supaya status yang sudah diatur PM di
     * halaman Weekly Meeting tidak tertimpa.
     */
    private function syncWeeklyMeeting(Order $order, string $status): void
    {
        if ($status !== Order::STATUS_LIVE) {
            return;
        }

        $meeting = $order->weeklyMeetings()
            ->orderByDesc('agenda_date')
            ->orderByDesc('weekly_meetings.id')
            ->first();

        if ($meeting !== null) {
            $meeting->markOrder($order, Order::WEEKLY_DONE);

            return;
        }

        $order->update(['weekly_meeting_status' => Order::WEEKLY_DONE]);
    }

    /**
     * Kirim pesan forum (PM juga dapat melampirkan foto / video).
     */
    public function storeComment(Request $request, Order $order): RedirectResponse
    {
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
            ->route('pembimbing.orders.show', $order)
            ->with('success', 'Pesan forum berhasil dikirim.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateOrder(Request $request): array
    {
        return $request->validate([
            'testing_id' => ['nullable', 'integer', 'exists:testings,id'],
            'testing_company_id' => ['required', 'exists:testing_companies,id'],
            'assigned_programmer_id' => [
                'nullable',
                Rule::exists('users', 'id')->where('role', 'programmer'),
            ],
            'modul' => ['required', 'string', 'max:255'],
            'feature' => ['required', 'string', 'max:255'],
            'laporan_testing' => ['required', 'string'],
            'bukti' => [
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,webp,gif,mp4,webm,mov',
                'max:20480',
            ],
            'level' => ['required', Rule::in(self::LEVELS)],
            'priority' => ['required', Rule::in(self::PRIORITIES)],
            'deadline' => ['nullable', 'date'],
        ]);
    }

    /**
     * Ganti bukti temuan tester dengan file yang diunggah PM.
     */
    private function simpanBuktiTester(Request $request, Testing $testing): void
    {
        if ($testing->bukti) {
            Storage::disk('public')->delete($testing->bukti);
        }

        $testing->update([
            'bukti' => $request->file('bukti')->store('bukti-testing', 'public'),
        ]);
    }

    /**
     * Simpan lampiran bukti yang diunggah PM ke disk public.
     */
    private function simpanBukti(Request $request): ?string
    {
        if (! $request->hasFile('bukti')) {
            return null;
        }

        return $request->file('bukti')
            ->store('order-bukti', 'public');
    }

    private function programmers()
    {
        return User::query()
            ->where('role', 'programmer')
            ->orderBy('name')
            ->get();
    }
}
