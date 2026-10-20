<?php

namespace App\Http\Controllers\Programmer;

use App\Http\Controllers\Controller;
use App\Models\WeeklyMeeting;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class WeeklyMeetingController extends Controller
{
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
            'canMarkDiscussed' => false,
            'markRoute' => null,
            'followUpRoute' => null,
            'refreshRoute' => null,
            'history' => collect(),
        ]);
    }
}
