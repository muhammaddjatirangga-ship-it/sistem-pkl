<?php

namespace App\Http\Controllers\Programmer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\TestingCompany;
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
        // Agenda tanpa order yang ditugaskan tidak perlu muncul sebagai
        // pilihan tanggal di akun programmer.
        $agendaDates = WeeklyMeeting::query()
            ->where('programmer_id', Auth::id())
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
            : ($agendaWeeks->firstWhere('start', $request->query('minggu'))['start'] ?? null);

        // Default tetap agenda terbaru milik programmer yang login.
        if ($selectedWeekStart === null) {
            $selectedDate = $agendaDates->first();
            $selectedWeekStart = $selectedDate !== null
                ? WeeklyMeeting::weekStartFor($selectedDate)
                : null;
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

        $meeting = $selectedDate !== null
            ? WeeklyMeeting::query()
                ->where('programmer_id', Auth::id())
                ->whereDate('agenda_date', $selectedDate)
                ->first()
            : ($selectedWeekStart !== null
                ? WeeklyMeeting::findForWeek(Auth::id(), $selectedWeekStart)
                : null);

        $selectedDate = $meeting?->agenda_date?->toDateString() ?? $selectedDate;

        // Tabel agenda hanya menampilkan order yang masih ongoing.
        $ordersQuery = $meeting?->orders()
            ->where('orders.status', Order::STATUS_ONGOING)
            ->when($selectedPtId !== null, fn ($query) => $query->where('orders.testing_company_id', $selectedPtId));

        $orders = $ordersQuery?->with(['testingCompany', 'programmer', 'creator'])
            ->orderBy('id')
            ->paginate($perPage)
            ->withQueryString() ?? collect();

        $totalOrder = $ordersQuery?->count() ?? 0;

        return view('weekly-meetings.index', [
            'meeting' => $meeting,
            'orders' => $orders,
            'totalOrder' => $totalOrder,
            'agendaDates' => $agendaDates,
            'agendaWeeks' => $agendaWeeks,
            'programmers' => collect(),
            'selectedDate' => $selectedDate,
            'selectedWeekStart' => $selectedWeekStart,
            'selectedProgrammerId' => Auth::id(),
            'testingCompanies' => $testingCompanies,
            'selectedPtId' => $selectedPtId,
            'perPage' => $perPage,
            'createRoute' => null,
            'canUpdateStatus' => false,
            'statusRoute' => null,
        ]);
    }
}
