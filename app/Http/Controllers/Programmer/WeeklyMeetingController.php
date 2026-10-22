<?php

namespace App\Http\Controllers\Programmer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\WeeklyMeeting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class WeeklyMeetingController extends Controller
{
    /**
     * Agenda meeting milik programmer yang login (hanya baca).
     */
    public function index(Request $request): View
    {
        $agendaDates = WeeklyMeeting::query()
            ->where('programmer_id', Auth::id())
            ->orderByDesc('agenda_date')
            ->pluck('agenda_date')
            ->map(fn ($date) => $date->toDateString())
            ->unique()
            ->values();

        $selectedDate = $request->query('tanggal');
        $selectedDate = $agendaDates->contains($selectedDate) ? $selectedDate : $agendaDates->first();

        $meeting = $selectedDate !== null
            ? WeeklyMeeting::query()
                ->where('programmer_id', Auth::id())
                ->whereDate('agenda_date', $selectedDate)
                ->first()
            : null;

        // Tabel agenda hanya menampilkan order yang masih ongoing.
        $orders = $meeting !== null
            ? $meeting->orders()
                ->where('orders.status', Order::STATUS_ONGOING)
                ->with(['testingCompany', 'programmer', 'creator'])
                ->orderBy('id')
                ->paginate(10)
                ->withQueryString()
            : collect();

        $totalOrder = $meeting?->orders()
            ->where('orders.status', Order::STATUS_ONGOING)
            ->count() ?? 0;

        return view('weekly-meetings.index', [
            'meeting' => $meeting,
            'orders' => $orders,
            'totalOrder' => $totalOrder,
            'agendaDates' => $agendaDates,
            'programmers' => collect(),
            'selectedDate' => $selectedDate,
            'selectedProgrammerId' => Auth::id(),
            'createRoute' => null,
            'canUpdateStatus' => false,
            'statusRoute' => null,
        ]);
    }
}
