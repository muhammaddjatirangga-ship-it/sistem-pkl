<?php

namespace App\Http\Controllers\Pembimbing;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\WeeklyMeeting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class WeeklyMeetingController extends Controller
{
    /**
     * Meeting minggu berjalan. Order ongoing ditarik otomatis.
     */
    public function index(): View
    {
        $meeting = WeeklyMeeting::currentWeek(Auth::id());
        $meeting->syncOngoingOrders();

        $meeting->load([
            'orders' => function ($query) {
                $query->with(['testingCompany', 'programmer', 'creator'])
                    ->orderBy('id');
            },
        ]);

        return view('weekly-meetings.index', [
            'meeting' => $meeting,
            'canMarkDiscussed' => true,
            'markRoute' => 'pembimbing.weekly.discuss',
            'followUpRoute' => 'pembimbing.weekly.follow-up',
            'refreshRoute' => route('pembimbing.weekly.refresh'),
            'history' => WeeklyMeeting::query()
                ->withCount('orders')
                ->latest('week_start')
                ->take(8)
                ->get(),
        ]);
    }

    /**
     * Tarik ulang order ongoing yang belum masuk meeting minggu ini.
     */
    public function refresh(): RedirectResponse
    {
        $meeting = WeeklyMeeting::currentWeek(Auth::id());
        $jumlah = $meeting->syncOngoingOrders();

        return redirect()
            ->route('pembimbing.weekly.index')
            ->with(
                'success',
                $jumlah > 0
                    ? "{$jumlah} order ongoing berhasil ditarik ke weekly meeting."
                    : 'Tidak ada order ongoing baru untuk ditarik.'
            );
    }

    /**
     * Tandai satu order sudah dibahas pada meeting minggu ini.
     */
    public function discuss(WeeklyMeeting $weeklyMeeting, Order $order): RedirectResponse
    {
        $terdaftar = $weeklyMeeting->orders()
            ->where('orders.id', $order->id)
            ->exists();

        abort_unless($terdaftar, 404);

        $weeklyMeeting->markOrder($order, Order::WEEKLY_DISCUSSED);

        return redirect()
            ->route('pembimbing.weekly.index')
            ->with('success', 'Order ditandai sudah dibahas.');
    }

    /**
     * Tandai order butuh keputusan lanjutan pada meeting minggu ini.
     */
    public function followUp(WeeklyMeeting $weeklyMeeting, Order $order): RedirectResponse
    {
        $terdaftar = $weeklyMeeting->orders()
            ->where('orders.id', $order->id)
            ->exists();

        abort_unless($terdaftar, 404);

        $weeklyMeeting->markOrder($order, Order::WEEKLY_FOLLOW_UP);

        return redirect()
            ->route('pembimbing.weekly.index')
            ->with('success', 'Order ditandai perlu tindak lanjut.');
    }
}
