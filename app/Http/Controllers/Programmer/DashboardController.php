<?php

namespace App\Http\Controllers\Programmer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\WeeklyMeeting;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $orders = Order::query()
            ->where('assigned_programmer_id', Auth::id());

        $meeting = WeeklyMeeting::query()
            ->where('programmer_id', Auth::id())
            ->latest('agenda_date')
            ->latest('id')
            ->first();

        $meetingOrders = $meeting
            ? $meeting->orders()
                ->where('assigned_programmer_id', Auth::id())
                ->count()
            : 0;

        return view('programmer.dashboard', [
            'totalOrder' => (clone $orders)->count(),
            'totalOngoing' => (clone $orders)->where('status', Order::STATUS_ONGOING)->count(),
            'totalCommit' => (clone $orders)->where('status', Order::STATUS_COMMIT)->count(),
            'totalDev' => (clone $orders)->where('status', Order::STATUS_DEV)->count(),
            'totalLive' => (clone $orders)->where('status', Order::STATUS_LIVE)->count(),
            'meetingOrders' => $meetingOrders,
            'deadlineTerdekat' => (clone $orders)
                ->where('status', Order::STATUS_ONGOING)
                ->whereNotNull('deadline')
                ->orderBy('deadline')
                ->take(5)
                ->get(),
        ]);
    }
}
