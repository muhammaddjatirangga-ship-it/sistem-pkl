<?php

namespace App\Http\Controllers\Pembimbing;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\TestingCompany;
use App\Models\User;
use App\Models\WeeklyMeeting;
use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class WeeklyMeetingController extends Controller
{
    /**
     * Agenda meeting untuk minggu dan programmer yang dipilih.
     */
    public function index(Request $request): View
    {
        $programmers = User::query()
            ->where('role', 'programmer')
            ->orderBy('name')
            ->get();

        $selectedProgrammerId = (int) $request->query('programmer');
        $selectedProgrammerId = $programmers->contains('id', $selectedProgrammerId)
            ? $selectedProgrammerId
            : null;

        // Tanpa pilihan programmer, ikuti programmer dari agenda terbaru
        // yang benar-benar memiliki order.
        if ($selectedProgrammerId === null) {
            $programmerAgendaTerbaru = WeeklyMeeting::query()
                ->whereNotNull('programmer_id')
                ->whereHas('orders')
                ->latest('agenda_date')
                ->latest('id')
                ->value('programmer_id');

            $selectedProgrammerId = $programmers->contains('id', (int) $programmerAgendaTerbaru)
                ? (int) $programmerAgendaTerbaru
                : null;
        }

        // Daftar tanggal mengikuti programmer yang dipilih supaya agenda
        // programmer lain tidak ikut muncul, dan agenda tanpa order
        // ditugaskan tidak masuk pilihan.
        $agendaDates = WeeklyMeeting::query()
            ->whereNotNull('programmer_id')
            ->when(
                $selectedProgrammerId !== null,
                fn ($query) => $query->where('programmer_id', $selectedProgrammerId)
            )
            ->whereHas('orders')
            ->orderByDesc('agenda_date')
            ->pluck('agenda_date')
            ->map(fn ($date) => $date->toDateString())
            ->unique()
            ->values();

        // Filter tanggal dikelompokkan per minggu supaya dropdown tidak
        // bertambah panjang mengikuti jumlah agenda yang tersimpan.
        $agendaWeeks = WeeklyMeeting::weeksFromDates($agendaDates);

        $selectedDate = $request->query('tanggal');
        $selectedDate = is_string($selectedDate) && $agendaDates->contains($selectedDate)
            ? $selectedDate
            : null;

        // Minggu terpilih: dari tanggal langsung, atau dari pilihan minggu.
        $selectedWeekStart = $selectedDate !== null
            ? WeeklyMeeting::weekStartFor($selectedDate)
            : null;

        $mingguDiminta = $request->query('minggu');

        if ($selectedWeekStart === null && is_string($mingguDiminta)) {
            $mingguDitemukan = $agendaWeeks->firstWhere('start', $mingguDiminta);
            $selectedWeekStart = $mingguDitemukan['start'] ?? null;
        }

        // Minggu dari programmer sebelumnya tidak ada di daftar ini: jatuh
        // ke agenda terbaru programmer yang sedang dipilih.
        if ($selectedWeekStart === null && $agendaWeeks->isNotEmpty()) {
            $selectedWeekStart = $agendaWeeks->first()['start'];
        }

        $testingCompanies = TestingCompany::query()
            ->orderBy('nama_pt')
            ->get();

        $selectedPtId = (int) $request->query('pt');
        $selectedPtId = $testingCompanies->contains('id', $selectedPtId)
            ? $selectedPtId
            : null;

        // Jumlah data per halaman (mengikuti halaman tester), default 5.
        $perPage = (int) $request->query('show', 5);

        if (! in_array($perPage, [5, 10, 15, 25, 50, 100], true)) {
            $perPage = 5;
        }

        $meeting = null;
        $orders = collect();
        $totalOrder = 0;

        if ($selectedProgrammerId !== null) {
            // Tanggal langsung tetap dipakai kalau ada; pilihan minggu
            // diarahkan ke agenda terbaru programmer pada minggu tersebut.
            $meeting = $selectedDate !== null
                ? WeeklyMeeting::findFor($selectedProgrammerId, $selectedDate)
                : ($selectedWeekStart !== null
                    ? WeeklyMeeting::findForWeek($selectedProgrammerId, $selectedWeekStart)
                    : null);

            $selectedDate = $meeting?->agenda_date?->toDateString() ?? $selectedDate;

            if ($meeting !== null) {
                $meeting->syncOngoingOrders();

                $filterPt = function ($query) use ($selectedPtId) {
                    if ($selectedPtId !== null) {
                        $query->where('orders.testing_company_id', $selectedPtId);
                    }
                };

                // Tabel agenda hanya menampilkan order yang masih ongoing.
                $totalOrder = $meeting->orders()
                    ->where('orders.status', Order::STATUS_ONGOING)
                    ->tap($filterPt)
                    ->count();

                $orders = $meeting->orders()
                    ->where('orders.status', Order::STATUS_ONGOING)
                    ->tap($filterPt)
                    ->with(['testingCompany', 'programmer', 'creator'])
                    ->orderBy('id')
                    ->paginate($perPage)
                    ->withQueryString();
            }
        }

        return view('weekly-meetings.index', [
            'meeting' => $meeting,
            'orders' => $orders,
            'totalOrder' => $totalOrder,
            'agendaDates' => $agendaDates,
            'agendaWeeks' => $agendaWeeks,
            'programmers' => $programmers,
            'selectedDate' => $selectedDate,
            'selectedWeekStart' => $selectedWeekStart,
            'selectedProgrammerId' => $selectedProgrammerId,
            'testingCompanies' => $testingCompanies,
            'selectedPtId' => $selectedPtId,
            'perPage' => $perPage,
            'createRoute' => 'pembimbing.weekly.create',
            'canUpdateStatus' => true,
            'statusRoute' => 'pembimbing.weekly.update',
        ]);
    }

    /**
     * Form buat agenda baru.
     */
    public function create(): View
    {
        return view('weekly-meetings.create', [
            'programmers' => User::query()
                ->where('role', 'programmer')
                ->orderBy('name')
                ->get(),
        ]);
    }

    /**
     * Simpan agenda baru untuk satu programmer pada satu tanggal.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'agenda_date' => [
                'required',
                'date',
                function (string $attribute, mixed $value, Closure $fail) use ($request) {
                    $sudahAda = WeeklyMeeting::query()
                        ->whereDate('agenda_date', $value)
                        ->where('programmer_id', $request->input('programmer_id'))
                        ->exists();

                    if ($sudahAda) {
                        $fail('Programmer ini sudah punya agenda pada tanggal tersebut.');
                    }
                },
            ],
            'programmer_id' => [
                'required',
                Rule::exists('users', 'id')->where('role', 'programmer'),
            ],
        ], [
            'programmer_id.exists' => 'Programmer yang dipilih tidak valid.',
        ]);

        $meeting = WeeklyMeeting::create([
            'agenda_date' => $validated['agenda_date'],
            'programmer_id' => $validated['programmer_id'],
            'created_by' => Auth::id(),
        ]);

        $meeting->syncOngoingOrders();

        return redirect()
            ->route('pembimbing.weekly.index', [
                'tanggal' => $meeting->agenda_date->toDateString(),
                'programmer' => $meeting->programmer_id,
            ])
            ->with('success', 'Agenda tanggal '.$meeting->agenda_date->format('d/m/Y').' berhasil dibuat.');
    }

    /**
     * Simpan status dan tanggal pengerjaan satu order pada agenda sekaligus,
     * supaya memilih status tidak menghapus tanggal yang belum disimpan.
     */
    public function updateOrder(Request $request, WeeklyMeeting $weeklyMeeting, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            // Status boleh kosong: selama masih "Belum Dibahas", PM cukup mengisi
            // tanggal dan Status Meeting dihitung otomatis dari tanggal tersebut.
            'status' => ['nullable', 'string', Rule::in(array_keys(Order::weeklyStatusOptions()))],
            'start_date' => ['nullable', 'date'],
            'target_end' => ['nullable', 'date'],
            'actual_end' => ['nullable', 'date'],
        ], [
            'status.in' => 'Status weekly meeting tidak valid.',
        ]);

        if (($validated['status'] ?? null) === null) {
            unset($validated['status']);
        }

        $orderAgenda = $weeklyMeeting->orders()
            ->where('orders.id', $order->id)
            ->first();

        abort_unless($orderAgenda, 404);

        $pivot = $orderAgenda->pivot;

        $status = array_key_exists('status', $validated)
            ? $validated['status']
            : $pivot->status;

        if ($order->weeklyStatusIsLocked()) {
            $status = Order::WEEKLY_DONE;
        }

        $startDate = array_key_exists('start_date', $validated)
            ? $validated['start_date']
            : $pivot->start_date?->toDateString();

        $targetEnd = array_key_exists('target_end', $validated)
            ? $validated['target_end']
            : $pivot->target_end?->toDateString();

        $actualEnd = array_key_exists('actual_end', $validated)
            ? $validated['actual_end']
            : $pivot->actual_end?->toDateString();

        $unchanged = (string) $pivot->status === (string) $status
            && (string) $pivot->start_date?->toDateString() === (string) $startDate
            && (string) $pivot->target_end?->toDateString() === (string) $targetEnd
            && (string) $pivot->actual_end?->toDateString() === (string) $actualEnd;

        $redirect = redirect()->route('pembimbing.weekly.index', [
            'tanggal' => $weeklyMeeting->agenda_date->toDateString(),
            'programmer' => $weeklyMeeting->programmer_id,
        ]);

        if ($unchanged) {
            return $redirect;
        }

        $weeklyMeeting->updateOrder($order, $validated);

        return $redirect
            ->with('success', 'Status dan tanggal pengerjaan order '.$order->no_order.' berhasil disimpan.');
    }
}
