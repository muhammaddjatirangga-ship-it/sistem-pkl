<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\WeeklyMeeting;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

/**
 * @extends Factory<WeeklyMeeting>
 */
class WeeklyMeetingFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $start = Carbon::now()->startOfWeek(Carbon::MONDAY);

        return [
            'week_start' => $start->toDateString(),
            'week_end' => $start->copy()->endOfWeek(Carbon::SUNDAY)->toDateString(),
            'created_by' => User::factory()->pembimbing(),
            'notes' => null,
        ];
    }
}
