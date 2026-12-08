<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Relations\Pivot;

class WeeklyMeetingOrder extends Pivot
{
    /**
     * Status yang diisi manual PM dan tidak boleh ditimpa aturan tanggal.
     *
     * @var list<string>
     */
    public const MANUAL_STATUSES = [
        Order::WEEKLY_BUG,
        Order::WEEKLY_QC_REJECT,
        Order::WEEKLY_ON_QC,
    ];

    protected $table = 'weekly_meeting_order';

    protected $casts = [
        'start_date' => 'date:Y-m-d',
        'target_end' => 'date:Y-m-d',
        'actual_end' => 'date:Y-m-d',
    ];

    /**
     * Status meeting yang ditampilkan: order Done QC / Done – To Live selalu
     * Done, status manual dipertahankan, sisanya dihitung dari tanggal.
     */
    public function effectiveStatus(?string $orderStatus = null): string
    {
        if (in_array($orderStatus, [Order::STATUS_QC, Order::STATUS_LIVE], true)) {
            return Order::WEEKLY_DONE;
        }

        return self::resolveStatus(
            $this->status,
            $this->start_date,
            $this->target_end,
            $this->actual_end,
        ) ?? (string) $this->status;
    }

    /**
     * Hitung status meeting dari tanggal pengerjaan.
     *
     * Actual End terisi berarti Done. Target End sudah terlewati tanpa Actual
     * End berarti Overdue. Selama masih di rentang Start Date sampai Target End
     * berarti On Progress. Di luar tiga kondisi itu status tanggal tidak
     * menentukan apa pun, sehingga status yang tersimpan tetap dipakai.
     */
    public static function resolveStatus(
        ?string $manualStatus,
        ?CarbonInterface $startDate,
        ?CarbonInterface $targetEnd,
        ?CarbonInterface $actualEnd,
    ): ?string {
        if (in_array($manualStatus, self::MANUAL_STATUSES, true)) {
            return $manualStatus;
        }

        if ($actualEnd !== null) {
            return Order::WEEKLY_DONE;
        }

        if ($targetEnd === null) {
            return null;
        }

        $today = today();

        if ($targetEnd->lt($today)) {
            return Order::WEEKLY_OVERDUE;
        }

        if ($startDate !== null && $startDate->lte($today)) {
            return Order::WEEKLY_ON_PROGRESS;
        }

        return null;
    }
}
