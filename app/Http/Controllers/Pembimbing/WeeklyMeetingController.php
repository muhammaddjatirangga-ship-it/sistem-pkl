<?php

namespace App\Http\Controllers\Pembimbing;

use App\Http\Controllers\Controller;
use App\Models\Order;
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

                $totalOrder = $meeting->orders()->count();

                $orders = $meeting->orders()
                    ->with(['testingCompany', 'programmer', 'creator'])
                    ->orderBy('id')
                    ->paginate(10)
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
            'createRoute' => 'pembimbing.weekly.create',
            'canMarkDiscussed' => true,
            'markRoute' => 'pembimbing.weekly.discuss',
            'followUpRoute' => 'pembimbing.weekly.follow-up',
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
     * Tandai satu order sudah dibahas pada agenda ini.
     */
    public function discuss(WeeklyMeeting $weeklyMeeting, Order $order): RedirectResponse
    {
        return $this->markOrder($weeklyMeeting, $order, Order::WEEKLY_DISCUSSED, 'Order ditandai sudah dibahas.');
    }

    /**
     * Tandai order butuh keputusan lanjutan pada agenda ini.
     */
    public function followUp(WeeklyMeeting $weeklyMeeting, Order $order): RedirectResponse
    {
        return $this->markOrder($weeklyMeeting, $order, Order::WEEKLY_FOLLOW_UP, 'Order ditandai perlu tindak lanjut.');
    }

    /**
     * Simpan status meeting satu order pada agenda.
     */
    private function markOrder(
        WeeklyMeeting $weeklyMeeting,
        Order $order,
        string $status,
        string $message
    ): RedirectResponse {
        $terdaftar = $weeklyMeeting->orders()
            ->where('orders.id', $order->id)
            ->exists();

        abort_unless($terdaftar, 404);

        $weeklyMeeting->markOrder($order, $status);

        return redirect()
            ->route('pembimbing.weekly.index', [
                'tanggal' => $weeklyMeeting->agenda_date->toDateString(),
                'programmer' => $weeklyMeeting->programmer_id,
            ])
            ->with('success', $message);
    }
}
