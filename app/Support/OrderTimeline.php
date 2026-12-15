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
     * @return list<array{label: string, date: ?CarbonInterface, detail: string, done: bool, info: list<array{label: string, value: string}>}>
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
                'info' => self::info([
                    'Waktu dibuat' => $order->created_at?->format('d/m/Y H:i'),
                    'Dibuat oleh' => $order->creator?->name,
                    'Status saat ini' => $order->statusLabel(),
                ]),
            ],
            [
                'label' => 'Dibahas di Weekly Meeting',
                'date' => $meetings->first()?->agenda_date,
                'detail' => $meetings->isEmpty()
                    ? 'Belum masuk agenda meeting'
                    : $meetings->count().' pertemuan',
                'done' => $meetings->isNotEmpty(),
                'info' => $meetings->isEmpty() ? [] : self::info([
                    'Jumlah pertemuan' => (string) $meetings->count(),
                    'Agenda' => $meetings
                        ->map(fn ($meeting) => $meeting->agenda_date?->format('d/m/Y'))
                        ->filter()
                        ->implode(', '),
                ]),
            ],
            [
                'label' => 'Naik Dev',
                'date' => $dev?->created_at,
                'detail' => self::logDetail($dev),
                'done' => $dev !== null,
                'info' => self::logInfo($dev),
            ],
            [
                'label' => 'Selesai Test Dev',
                'date' => $doneMeeting?->agenda_date,
                'detail' => $doneMeeting === null
                    ? 'Belum ada status Done di weekly meeting'
                    : 'Lolos QC / selesai dibahas di meeting',
                'done' => $doneMeeting !== null,
                'info' => $doneMeeting === null ? [] : self::info([
                    'Agenda' => $doneMeeting->agenda_date?->format('d/m/Y'),
                    'Status weekly' => Order::weeklyStatusLabelFor($doneMeeting->pivot->status),
                    'Programmer' => $doneMeeting->programmer?->name,
                ]),
            ],
            [
                'label' => 'Naik Live',
                'date' => $live?->created_at,
                'detail' => self::logDetail($live),
                'done' => $live !== null,
                'info' => self::logInfo($live),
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
                'info' => $reopened->isEmpty() && $bugMeeting === null ? [] : self::info([
                    'Dibuka kembali' => $reopened->isEmpty() ? null : $reopened->count().' kali',
                    'Waktu buka kembali terakhir' => $reopened->last()?->created_at?->format('d/m/Y H:i'),
                    'Status weekly' => $bugMeeting === null
                        ? null
                        : Order::weeklyStatusLabelFor($bugMeeting->pivot->status),
                    'Agenda bug' => $bugMeeting?->agenda_date?->format('d/m/Y'),
                ]),
            ],
            [
                'label' => 'Pindah Programmer',
                'date' => $firstMove?->created_at,
                'detail' => self::programmerDetail($firstMove, $moves->count(), $order),
                'done' => $firstMove !== null,
                'info' => $firstMove === null ? [] : self::info([
                    'Total perpindahan' => (string) $moves->count(),
                    'Perpindahan terakhir' => ($firstMove->previousProgrammer?->name ?? 'Tanpa programmer')
                        .' → '.($firstMove->programmer?->name ?? 'Tanpa programmer'),
                    'Waktu' => $firstMove->created_at?->format('d/m/Y H:i'),
                    'Programmer saat ini' => $order->programmer?->name,
                ]),
            ],
            [
                'label' => 'Update Progress (Done Commit & Push)',
                'date' => $commit?->created_at,
                'detail' => self::logDetail($commit),
                'done' => $commit !== null,
                'info' => self::logInfo($commit),
            ],
            [
                'label' => 'Selesai Order (Done QC)',
                'date' => $qc?->created_at,
                'detail' => self::logDetail($qc),
                'done' => $qc !== null,
                'info' => self::logInfo($qc),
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

    /**
     * Rincian satu progress log untuk modal detail riwayat.
     *
     * @return list<array{label: string, value: string}>
     */
    private static function logInfo(?OrderProgressLog $log): array
    {
        if ($log === null) {
            return [];
        }

        return self::info([
            'Waktu' => $log->created_at?->format('d/m/Y H:i'),
            'Oleh' => $log->user?->name,
            'Status' => Order::statusLabelFor($log->status),
            'Catatan' => $log->catatan,
            'Lampiran' => $log->attachment ? 'Ada lampiran bukti' : null,
        ]);
    }

    /**
     * Susun rincian label/nilai tanpa entri kosong.
     *
     * @param  array<string, ?string>  $pairs
     * @return list<array{label: string, value: string}>
     */
    private static function info(array $pairs): array
    {
        $rows = [];

        foreach ($pairs as $label => $value) {
            if ($value === null || $value === '') {
                continue;
            }

            $rows[] = ['label' => $label, 'value' => (string) $value];
        }

        return $rows;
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
