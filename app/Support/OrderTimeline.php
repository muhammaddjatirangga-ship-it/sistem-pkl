<?php

namespace App\Support;

use App\Models\Order;
use App\Models\OrderProgressLog;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

class OrderTimeline
{
    /**
     * Ringkasan riwayat order: dibuat, dibahas, selesai, naik dev/live,
     * bug kembali, dan perpindahan programmer.
     *
     * @return list<array{label: string, date: ?CarbonInterface, detail: string, done: bool}>
     */
    public static function for(Order $order): array
    {
        $order->loadMissing([
            'creator',
            'programmer',
            'progressLogs.user',
            'weeklyMeetings',
            'assignments.programmer',
            'assignments.previousProgrammer',
        ]);

        $logs = $order->progressLogs->sortBy('created_at')->values();
        $meetings = $order->weeklyMeetings
            ->sortBy(fn ($meeting) => $meeting->agenda_date?->timestamp ?? 0)
            ->values();
        $assignments = $order->assignments->sortBy('created_at')->values();

        $commit = $logs->firstWhere('status', Order::STATUS_COMMIT);
        $qc = $logs->firstWhere('status', Order::STATUS_QC);
        $dev = $logs->firstWhere('status', Order::STATUS_DEV);
        $live = $logs->firstWhere('status', Order::STATUS_LIVE);

        $reopened = self::reopenedLogs($logs);
        $bugMeeting = $meetings->first(fn ($meeting) => in_array(
            $meeting->pivot->status,
            [Order::WEEKLY_BUG, Order::WEEKLY_QC_REJECT],
            true
        ));
        $doneMeeting = $meetings->first(
            fn ($meeting) => $meeting->pivot->effectiveStatus($order->status) === Order::WEEKLY_DONE
        );

        $bugDate = collect([$reopened->first()?->created_at, $bugMeeting?->agenda_date])
            ->filter()
            ->sort()
            ->first();

        $moves = $assignments->filter(
            fn ($assignment) => $assignment->previous_programmer_id !== null
        );
        $firstMove = $moves->first();

        return [
            [
                'label' => 'Order Dibuat',
                'date' => $order->created_at,
                'detail' => $order->creator?->name
                    ? 'Dibuat oleh '.$order->creator->name
                    : 'Order masuk ke sistem',
                'done' => true,
            ],
            [
                'label' => 'Dibahas di Weekly Meeting',
                'date' => $meetings->first()?->agenda_date,
                'detail' => $meetings->isEmpty()
                    ? 'Belum masuk agenda meeting'
                    : $meetings->count().' pertemuan',
                'done' => $meetings->isNotEmpty(),
            ],
            [
                'label' => 'Naik Dev',
                'date' => $dev?->created_at,
                'detail' => self::logDetail($dev),
                'done' => $dev !== null,
            ],
            [
                'label' => 'Selesai Test Dev',
                'date' => $doneMeeting?->agenda_date,
                'detail' => $doneMeeting === null
                    ? 'Belum ada status Done di weekly meeting'
                    : 'Lolos QC / selesai dibahas di meeting',
                'done' => $doneMeeting !== null,
            ],
            [
                'label' => 'Naik Live',
                'date' => $live?->created_at,
                'detail' => self::logDetail($live),
                'done' => $live !== null,
            ],
            [
                'label' => 'Ada Bug Lagi',
                'date' => $bugDate,
                'detail' => $reopened->isEmpty() && $bugMeeting === null
                    ? 'Belum ada bug / buka kembali'
                    : collect([
                        $reopened->isNotEmpty() ? $reopened->count().' kali dibuka kembali' : null,
                        $bugMeeting !== null ? 'Status weekly: '.Order::weeklyStatusLabelFor($bugMeeting->pivot->status) : null,
                    ])->filter()->implode(' · '),
                'done' => $reopened->isNotEmpty() || $bugMeeting !== null,
            ],
            [
                'label' => 'Pindah Programmer',
                'date' => $firstMove?->created_at,
                'detail' => self::programmerDetail($firstMove, $moves->count(), $order),
                'done' => $firstMove !== null,
            ],
            [
                'label' => 'Update Progress (Done Commit & Push)',
                'date' => $commit?->created_at,
                'detail' => self::logDetail($commit),
                'done' => $commit !== null,
            ],
            [
                'label' => 'Selesai Order (Done QC)',
                'date' => $qc?->created_at,
                'detail' => self::logDetail($qc),
                'done' => $qc !== null,
            ],
        ];
    }

    /**
     * Log "ongoing" yang muncul setelah order pernah selesai dianggap bug / revisi.
     *
     * @param  Collection<int, OrderProgressLog>  $logs
     * @return Collection<int, OrderProgressLog>
     */
    private static function reopenedLogs(Collection $logs): Collection
    {
        $selesai = false;

        return $logs->filter(function (OrderProgressLog $log) use (&$selesai): bool {
            if (in_array($log->status, [
                Order::STATUS_COMMIT,
                Order::STATUS_DEV,
                Order::STATUS_QC,
                Order::STATUS_LIVE,
            ], true)) {
                $selesai = true;

                return false;
            }

            if ($log->status === Order::STATUS_ONGOING && $selesai) {
                $selesai = false;

                return true;
            }

            return false;
        })->values();
    }

    private static function logDetail(?OrderProgressLog $log): string
    {
        if ($log === null) {
            return 'Belum terjadi';
        }

        return $log->user?->name
            ? 'Oleh '.$log->user->name
            : 'Diperbarui';
    }

    private static function programmerDetail(?object $move, int $totalMove, Order $order): string
    {
        $sekarang = $order->programmer?->name;

        if ($move === null) {
            return $sekarang
                ? 'Belum pernah pindah · saat ini '.$sekarang
                : 'Belum ditugaskan ke programmer';
        }

        $detail = ($move->previousProgrammer?->name ?? 'Tanpa programmer')
            .' → '.($move->programmer?->name ?? 'Tanpa programmer');

        return $totalMove > 1 ? $detail.' · total '.$totalMove.' kali pindah' : $detail;
    }
}
