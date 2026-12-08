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
     * Agenda meeting untuk tanggal dan programmer yang dipilih.
     */
    public function index(Request $request): View
    {
        $agendaDates = WeeklyMeeting::query()
            ->whereNotNull('programmer_id')
            ->orderByDesc('agenda_date')
            ->pluck('agenda_date')
            ->map(fn ($date) => $date->toDateString())
            ->unique()
            ->values();

        $programmers = User::query()
            ->where('role', 'programmer')
            ->orderBy('name')
            ->get();

        $selectedDate = $request->query('tanggal');
        $selectedDate = $agendaDates->contains($selectedDate) ? $selectedDate : null;

        $selectedProgrammerId = (int) $request->query('programmer');
        $selectedProgrammerId = $programmers->contains('id', $selectedProgrammerId)
            ? $selectedProgrammerId
            : null;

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

        if ($selectedDate === null && $selectedProgrammerId === null) {
            $agendaTerbaru = WeeklyMeeting::query()
                ->whereNotNull('programmer_id')
                ->latest('agenda_date')
                ->latest('id')
                ->first();

            $selectedDate = $agendaTerbaru?->agenda_date?->toDateString() ?? $agendaDates->first();
            $selectedProgrammerId = $agendaTerbaru?->programmer_id;
        }

        $meeting = null;
        $orders = collect();
        $totalOrder = 0;

        if ($selectedDate !== null && $selectedProgrammerId !== null) {
            $meeting = WeeklyMeeting::findFor($selectedProgrammerId, $selectedDate);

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
            'programmers' => $programmers,
            'selectedDate' => $selectedDate,
            'selectedProgrammerId' => $selectedProgrammerId,
            'testingCompanies' => $testingCompanies,
            'selectedPtId' => $selectedPtId,
            'perPage' => $perPage,
            'createRoute' => 'pembimbing.weekly.create',
            'canUpdateStatus' => true,
            'statusRoute' => 'pembimbing.weekly.status',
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
     * Simpan status weekly meeting satu order pada agenda.
     */
    public function updateStatus(Request $request, WeeklyMeeting $weeklyMeeting, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(array_keys(Order::weeklyStatusOptions()))],
        ], [
            'status.in' => 'Status weekly meeting tidak valid.',
        ]);

        $terdaftar = $weeklyMeeting->orders()
            ->where('orders.id', $order->id)
            ->exists();

        abort_unless($terdaftar, 404);

        $weeklyMeeting->markOrder($order, $validated['status']);

        return redirect()
            ->route('pembimbing.weekly.index', [
                'tanggal' => $weeklyMeeting->agenda_date->toDateString(),
                'programmer' => $weeklyMeeting->programmer_id,
            ])
            ->with('success', 'Status weekly meeting diubah menjadi '.Order::weeklyStatusLabelFor($validated['status']).'.');
    }
}
