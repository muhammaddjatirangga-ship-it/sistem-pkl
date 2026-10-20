<?php

namespace App\Models;

use Database\Factories\WeeklyMeetingFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Carbon;

class WeeklyMeeting extends Model
{
    /** @use HasFactory<WeeklyMeetingFactory> */
    use HasFactory;

    protected $fillable = [
        'week_start',
        'week_end',
        'created_by',
        'notes',
    ];

    protected $casts = [
        'week_start' => 'date',
        'week_end' => 'date',
    ];

    public function orders(): BelongsToMany
    {
        return $this->belongsToMany(Order::class, 'weekly_meeting_order')
            ->withPivot('status')
            ->withTimestamps();
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Ambil / buat meeting untuk minggu berjalan (Senin - Minggu).
     */
    public static function currentWeek(?int $createdBy = null): self
    {
        $start = Carbon::now()->startOfWeek(Carbon::MONDAY);

        return static::query()->firstOrCreate(
            ['week_start' => $start->toDateString()],
            [
                'week_end' => $start->copy()->endOfWeek(Carbon::SUNDAY)->toDateString(),
                'created_by' => $createdBy,
            ]
        );
    }

    /**
     * Tarik otomatis semua order yang masih ongoing ke meeting ini.
     *
     * Order yang baru masuk meeting selalu mulai dari status
     * "Belum Dibahas", sehingga status ikut ter-reset di minggu baru.
     */
    public function syncOngoingOrders(): int
    {
        $this->syncWeeklyStatuses();

        $orders = Order::query()
            ->where('status', Order::STATUS_ONGOING)
            ->whereDoesntHave('weeklyMeetings', function ($query) {
                $query->where('weekly_meetings.id', $this->id);
            })
            ->get();

        foreach ($orders as $order) {
            $this->orders()->attach($order->id, [
                'status' => Order::WEEKLY_NOT_DISCUSSED,
            ]);

            $order->update([
                'weekly_meeting_status' => Order::WEEKLY_NOT_DISCUSSED,
            ]);
        }

        return $orders->count();
    }

    /**
     * Samakan status mingguan pada order dengan status pertemuan minggu ini.
     */
    private function syncWeeklyStatuses(): void
    {
        $this->orders()->get()->each(function (Order $order) {
            $order->update([
                'weekly_meeting_status' => $order->pivot->status,
            ]);
        });
    }

    /**
     * Ubah status satu order pada meeting ini.
     */
    public function markOrder(Order $order, string $status): void
    {
        $this->orders()->updateExistingPivot($order->id, [
            'status' => $status,
        ]);

        $order->update([
            'weekly_meeting_status' => $status,
        ]);
    }
}
