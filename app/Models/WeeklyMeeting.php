<?php

namespace App\Models;

use Database\Factories\WeeklyMeetingFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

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
            ->using(WeeklyMeetingOrder::class)
            ->withPivot('status', 'start_date', 'target_end', 'actual_end')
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
     * Awal minggu (Senin) dari sebuah tanggal agenda.
     */
    public static function weekStartFor(string $agendaDate): string
    {
        return Carbon::parse($agendaDate)->startOfWeek(Carbon::MONDAY)->toDateString();
    }

    /**
     * Daftar minggu (Senin–Minggu) yang memiliki agenda, terbaru lebih dulu.
     *
     * @param  Collection<int, string>  $agendaDates
     * @return Collection<int, array{start: string, end: string, label: string}>
     */
    public static function weeksFromDates(Collection $agendaDates): Collection
    {
        return $agendaDates
            ->unique()
            ->groupBy(fn (string $agendaDate) => static::weekStartFor($agendaDate))
            ->map(function (Collection $dates, string $weekStart): array {
                $start = Carbon::parse($weekStart);
                $end = $start->copy()->endOfWeek(Carbon::SUNDAY);

                return [
                    'start' => $start->toDateString(),
                    'end' => $end->toDateString(),
                    'label' => static::formatWeekRange($start, $end),
                ];
            })
            ->sortByDesc('start')
            ->values();
    }

    /**
     * Agenda programmer pada minggu tertentu (Senin–Minggu).
     *
     * Kalau satu minggu punya lebih dari satu agenda, agenda terbaru yang dipakai.
     */
    public static function findForWeek(?int $programmerId, string $weekStart): ?self
    {
        $start = Carbon::parse($weekStart)->startOfWeek(Carbon::MONDAY);
        $end = $start->copy()->endOfWeek(Carbon::SUNDAY);

        return static::query()
            ->where('programmer_id', $programmerId)
            ->whereBetween('agenda_date', [$start->toDateString(), $end->toDateString()])
            ->latest('agenda_date')
            ->latest('id')
            ->first();
    }

    /**
     * Label rentang minggu, misalnya "23–29 November 2026".
     */
    protected static function formatWeekRange(Carbon $start, Carbon $end): string
    {
        $start->locale('id');
        $end->locale('id');

        if ($start->year !== $end->year) {
            return $start->translatedFormat('j F Y').' – '.$end->translatedFormat('j F Y');
        }

        if ($start->month !== $end->month) {
            return $start->translatedFormat('j F').' – '.$end->translatedFormat('j F Y');
        }

        return $start->translatedFormat('j').'–'.$end->translatedFormat('j F Y');
    }

    /**
     * Tarik otomatis order programmer yang belum terdaftar di agenda ini.
     *
     * Hanya agenda terbaru milik programmer yang ikut ditarik, sehingga order
     * yang baru dibuat masuk ke agenda yang sedang berjalan tanpa bocor ke
     * agenda-agenda sebelumnya.
     *
     * Order dengan Status Meeting di agenda sebelumnya selain Done dibawa ke
     * agenda ini beserta status dan tanggal pengerjaannya, sehingga status dan
     * data minggu lalu tidak ter-reset (riwayat agenda lama tidak diubah).
     * Status yang dibawa adalah hasil validasi tanggal agenda sebelumnya. Order
     * yang belum pernah masuk agenda hanya ikut kalau status ordernya ongoing,
     * dan mulai dari "Belum Dibahas".
     */
    public function syncOngoingOrders(): int
    {
        if ($this->programmer_id === null) {
            return 0;
        }

        if (! $this->isLatestAgenda()) {
            return 0;
        }

        // Status dan tanggal terakhir tiap order pada agenda-agenda sebelumnya.
        $previousMeetings = WeeklyMeetingOrder::query()
            ->join('weekly_meetings', 'weekly_meetings.id', '=', 'weekly_meeting_order.weekly_meeting_id')
            ->where('weekly_meetings.programmer_id', $this->programmer_id)
            ->whereDate('weekly_meetings.agenda_date', '<', $this->agenda_date)
            ->orderByDesc('weekly_meetings.agenda_date')
            ->orderByDesc('weekly_meetings.id')
            ->get()
            ->unique('order_id')
            ->keyBy(fn (WeeklyMeetingOrder $meetingOrder) => (int) $meetingOrder->order_id);

        $orders = Order::query()
            ->where('assigned_programmer_id', $this->programmer_id)
            ->whereDoesntHave('weeklyMeetings', function ($query) {
                $query->where('weekly_meetings.id', $this->id);
            })
            ->get();

        $carried = 0;

        foreach ($orders as $order) {
            $previous = $previousMeetings->get($order->id);

            // Order baru (belum pernah masuk agenda) hanya ikut kalau ongoing.
            if ($previous === null && $order->status !== Order::STATUS_ONGOING) {
                continue;
            }

            $previousStatus = $previous === null
                ? null
                : WeeklyMeetingOrder::resolveStatus(
                    $previous->status,
                    $previous->start_date,
                    $previous->target_end,
                    $previous->actual_end,
                );

            // Order Done QC / Done – To Live selalu berstatus meeting Done.
            $meetingStatus = $order->weeklyStatusIsLocked()
                ? Order::WEEKLY_DONE
                : ($previousStatus
                    ?? $previous?->status
                    ?? Order::WEEKLY_NOT_DISCUSSED);

            // Status meeting Done berarti order sudah selesai dibahas.
            if ($meetingStatus === Order::WEEKLY_DONE) {
                continue;
            }

            $this->orders()->attach($order->id, [
                'status' => $meetingStatus,
                'start_date' => $previous?->start_date?->toDateString(),
                'target_end' => $previous?->target_end?->toDateString(),
                'actual_end' => $previous?->actual_end?->toDateString(),
            ]);

            $order->update([
                'weekly_meeting_status' => $meetingStatus,
            ]);

            $carried++;
        }

        return $carried;
    }

    /**
     * Agenda ini adalah agenda terbaru milik programmernya.
     */
    public function isLatestAgenda(): bool
    {
        return ! static::query()
            ->where('programmer_id', $this->programmer_id)
            ->whereDate('agenda_date', '>', $this->agenda_date)
            ->exists();
    }

    /**
     * Ubah status satu order pada agenda ini.
     *
     * $manual dipakai halaman detail order: status yang dipilih PM disimpan
     * apa adanya tanpa dihitung ulang dari tanggal agenda, sehingga pilihan
     * On Progress tidak kembali menjadi Overdue. Halaman Weekly Meeting tetap
     * memakai validasi tanggal seperti biasa.
     */
    public function markOrder(Order $order, string $status, bool $manual = false): void
    {
        $this->updateOrder($order, ['status' => $status], $manual);
    }

    /**
     * Simpan status dan tanggal pengerjaan satu order pada agenda ini.
     *
     * @param  array{status?: string, start_date?: ?string, target_end?: ?string, actual_end?: ?string}  $attributes
     */
    public function updateOrder(Order $order, array $attributes, bool $manual = false): void
    {
        // Done QC / Done – To Live mengunci status meeting ke Done, sekalipun
        // PM mengirim status atau tanggal lain dari form agenda.
        if ($order->weeklyStatusIsLocked()) {
            $attributes['status'] = Order::WEEKLY_DONE;
        }

        $this->orders()->updateExistingPivot($order->id, $attributes);

        // Perubahan manual dari detail order tidak melewati validasi tanggal.
        if ($manual) {
            if (isset($attributes['status'])) {
                $order->update([
                    'weekly_meeting_status' => $attributes['status'],
                ]);
            }

            return;
        }

        // Status order mengikuti hasil validasi tanggal pada agenda ini supaya
        // tabel Bug / Request tidak berbeda dengan tabel agenda.
        $pivot = $this->orders()
            ->where('orders.id', $order->id)
            ->first()
            ?->pivot;

        if ($pivot !== null) {
            $order->update([
                'weekly_meeting_status' => $pivot->effectiveStatus($order->status),
            ]);
        }
    }
}
