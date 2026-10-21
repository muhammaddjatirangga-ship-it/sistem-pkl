<?php

namespace App\Models;

use Database\Factories\WeeklyMeetingFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class WeeklyMeeting extends Model
{
    /** @use HasFactory<WeeklyMeetingFactory> */
    use HasFactory;

    protected $fillable = [
        'agenda_date',
        'programmer_id',
        'created_by',
        'notes',
    ];

    protected $casts = [
        'agenda_date' => 'date:Y-m-d',
    ];

    public function orders(): BelongsToMany
    {
        return $this->belongsToMany(Order::class, 'weekly_meeting_order')
            ->withPivot('status')
            ->withTimestamps();
    }

    public function programmer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'programmer_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Agenda milik satu programmer pada satu tanggal.
     */
    public static function findFor(?int $programmerId, string $agendaDate): ?self
    {
        return static::query()
            ->whereDate('agenda_date', $agendaDate)
            ->where('programmer_id', $programmerId)
            ->first();
    }

    /**
     * Tarik otomatis order ongoing programmer agenda ini yang belum terdaftar.
     *
     * Order yang baru masuk agenda selalu mulai dari status
     * "Belum Dibahas", sehingga status ikut ter-reset di agenda baru.
     */
    public function syncOngoingOrders(): int
    {
        if ($this->programmer_id === null) {
            return 0;
        }

        $this->syncWeeklyStatuses();

        $orders = Order::query()
            ->where('status', Order::STATUS_ONGOING)
            ->where('assigned_programmer_id', $this->programmer_id)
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
     * Samakan status mingguan pada order dengan status pertemuan agenda ini.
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
     * Ubah status satu order pada agenda ini.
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
