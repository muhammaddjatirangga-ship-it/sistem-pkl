<?php

namespace App\Models;

use App\Support\OrderHistoryLogger;
use Database\Factories\OrderFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Order extends Model
{
    /** @use HasFactory<OrderFactory> */
    use HasFactory;

    public const STATUS_ONGOING = 'ongoing';

    public const STATUS_COMMIT = 'commit';

    public const STATUS_DEV = 'dev';

    public const STATUS_QC = 'qc';

    public const STATUS_LIVE = 'live';

    public const WEEKLY_NOT_DISCUSSED = 'belum_dibahas';

    public const WEEKLY_ON_PROGRESS = 'on_progress';

    public const WEEKLY_DONE = 'done';

    public const WEEKLY_BUG = 'bug';

    public const WEEKLY_OVERDUE = 'overdue';

    public const WEEKLY_QC_REJECT = 'qc_reject';

    public const WEEKLY_ON_QC = 'on_qc';

    protected $attributes = [
        'status' => self::STATUS_ONGOING,
        'weekly_meeting_status' => self::WEEKLY_NOT_DISCUSSED,
    ];

    protected $fillable = [
        'no_order',
        'project_id',
        'testing_id',
        'testing_company_id',
        'created_by',
        'assigned_programmer_id',
        'modul',
        'feature',
        'laporan_testing',
        'bukti',
        'level',
        'priority',
        'status',
        'weekly_meeting_status',
        'deadline',
        'approved_at',
        'finished_at',
    ];

    protected $casts = [
        'deadline' => 'date',
        'approved_at' => 'datetime',
        'finished_at' => 'datetime',
    ];

    /**
     * Nomor order otomatis: SINGKATANPT-ORD-1.
     */
    public static function generateNoOrder(int $testingCompanyId, string $singkatan): string
    {
        $prefix = strtoupper($singkatan).'-ORD-';
        $urutan = static::query()
            ->where('testing_company_id', $testingCompanyId)
            ->where('no_order', 'like', $prefix.'%')
            ->count() + 1;

        do {
            $noOrder = $prefix.$urutan;
            $urutan++;
        } while (static::query()->where('no_order', $noOrder)->exists());

        return $noOrder;
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function testingCompany(): BelongsTo
    {
        return $this->belongsTo(TestingCompany::class);
    }

    public function testing(): BelongsTo
    {
        return $this->belongsTo(Testing::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function programmer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_programmer_id');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(OrderComment::class)->latest();
    }

    public function progressLogs(): HasMany
    {
        return $this->hasMany(OrderProgressLog::class)->latest();
    }

    /**
     * Riwayat perubahan order, terbaru di atas.
     */
    public function histories(): HasMany
    {
        return $this->hasMany(OrderHistory::class)
            ->orderByDesc('created_at')
            ->orderByDesc('id');
    }

    protected static function booted(): void
    {
        static::created(function (Order $order): void {
            OrderHistoryLogger::created($order);
        });

        static::updated(function (Order $order): void {
            OrderHistoryLogger::updated($order);
        });
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(OrderAssignment::class)
            ->orderBy('created_at')
            ->orderBy('id');
    }

    public function weeklyMeetings(): BelongsToMany
    {
        return $this->belongsToMany(WeeklyMeeting::class, 'weekly_meeting_order')
            ->using(WeeklyMeetingOrder::class)
            ->withPivot('status', 'start_date', 'target_end', 'actual_end')
            ->withTimestamps();
    }

    /**
     * Pindahkan keterkaitan agenda ketika programmer order berubah.
     *
     * Order dilepas dari agenda lama supaya tidak muncul lagi pada filter
     * programmer sebelumnya, lalu status dan tanggal terakhirnya dibawa ke
     * agenda terbaru programmer baru. Agenda baru tetap dibuat lewat menu
     * Weekly Meeting; kalau programmer baru belum punya agenda, order akan
     * ikut saat agenda pertamanya dibuat.
     *
     * Agenda programmer baru yang tanggalnya lebih lama dari agenda terakhir
     * order tidak dipakai, supaya order tidak mundur ke agenda minggu lalu.
     * Order hanya dilepas, lalu ikut agenda berikutnya saat agenda baru dibuat.
     */
    public function reassignWeeklyMeetings(?int $previousProgrammerId): void
    {
        $previousProgrammerId = $previousProgrammerId === null ? null : (int) $previousProgrammerId;
        $currentProgrammerId = $this->assigned_programmer_id === null
            ? null
            : (int) $this->assigned_programmer_id;

        if ($previousProgrammerId === $currentProgrammerId) {
            return;
        }

        $attachments = $this->weeklyMeetings()
            ->orderByDesc('weekly_meetings.agenda_date')
            ->orderByDesc('weekly_meetings.id')
            ->get();

        if ($attachments->isEmpty()) {
            $this->attachToLatestWeeklyMeeting();

            return;
        }

        $latest = $attachments->first();

        $pivot = [
            'status' => $latest->pivot->status ?? self::WEEKLY_NOT_DISCUSSED,
            'start_date' => $latest->pivot->start_date?->toDateString(),
            'target_end' => $latest->pivot->target_end?->toDateString(),
            'actual_end' => $latest->pivot->actual_end?->toDateString(),
        ];

        $target = WeeklyMeeting::query()
            ->where('programmer_id', $this->assigned_programmer_id)
            ->latest('agenda_date')
            ->latest('id')
            ->first();

        // Agenda programmer baru yang lebih lama dari agenda terakhir order
        // tidak dipakai, supaya order tidak mundur ke agenda minggu lalu.
        if ($target !== null && $target->agenda_date->lt($latest->agenda_date)) {
            $target = null;
        }

        DB::transaction(function () use ($attachments, $pivot, $target): void {
            $this->weeklyMeetings()->detach($attachments->modelKeys());

            if ($target !== null) {
                $target->orders()->attach($this->id, $pivot);
            }
        });
    }

    /**
     * Masukkan order ke agenda terbaru programmer yang ditugaskan.
     *
     * Dipakai saat order baru dibuat atau programmer baru di-assign sebelum
     * order pernah masuk agenda, supaya order ongoing langsung terlihat di
     * Weekly Meeting tanpa menunggu halaman agenda dibuka.
     */
    public function attachToLatestWeeklyMeeting(): void
    {
        if ($this->assigned_programmer_id === null) {
            return;
        }

        $meeting = WeeklyMeeting::query()
            ->where('programmer_id', $this->assigned_programmer_id)
            ->latest('agenda_date')
            ->latest('id')
            ->first();

        $meeting?->syncOngoingOrders();
    }

    public static function statusLabelFor(?string $status): string
    {
        return match ($status) {
            self::STATUS_COMMIT => 'Done Commit & Push',
            self::STATUS_DEV => 'Done – To Dev',
            self::STATUS_QC => 'Done QC',
            self::STATUS_LIVE => 'Done – To Live',
            default => 'Ongoing',
        };
    }

    public function statusLabel(): string
    {
        return self::statusLabelFor($this->status);
    }

    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            self::STATUS_COMMIT => 'bg-indigo-100 text-indigo-700',
            self::STATUS_DEV => 'bg-blue-100 text-blue-700',
            self::STATUS_QC => 'bg-teal-100 text-teal-700',
            self::STATUS_LIVE => 'bg-emerald-100 text-emerald-700',
            default => 'bg-amber-100 text-amber-700',
        };
    }

    /**
     * Lampiran bukti berupa gambar (diunggah PM saat membuat order).
     */
    public function buktiIsImage(): bool
    {
        return $this->bukti !== null
            && in_array(
                strtolower(pathinfo($this->bukti, PATHINFO_EXTENSION)),
                ['jpg', 'jpeg', 'png', 'webp', 'gif'],
                true
            );
    }

    /**
     * Lampiran bukti berupa video (diunggah PM saat membuat order).
     */
    public function buktiIsVideo(): bool
    {
        return $this->bukti !== null
            && in_array(
                strtolower(pathinfo($this->bukti, PATHINFO_EXTENSION)),
                ['mp4', 'webm', 'mov'],
                true
            );
    }

    /**
     * Status order sudah selesai (commit, dev, QC, maupun live).
     */
    public function isFinished(): bool
    {
        return in_array($this->status, [
            self::STATUS_COMMIT,
            self::STATUS_DEV,
            self::STATUS_QC,
            self::STATUS_LIVE,
        ], true);
    }

    /**
     * Order selesai penuh hanya jika sudah Done – To Live (tahap akhir).
     */
    public function isCompleted(): bool
    {
        return $this->status === self::STATUS_LIVE;
    }

    /**
     * Status weekly meeting terkunci Done ketika order sudah Done QC atau
     * Done – To Live, supaya tanggal agenda tidak menurunkannya kembali ke
     * Overdue / On Progress dan PM tidak dapat mengubahnya manual.
     */
    public function weeklyStatusIsLocked(): bool
    {
        return in_array($this->status, [self::STATUS_QC, self::STATUS_LIVE], true);
    }

    /**
     * Status weekly meeting yang dapat dipilih PM pada agenda.
     *
     * @return array<string, string>
     */
    public static function weeklyStatusOptions(): array
    {
        return [
            self::WEEKLY_ON_PROGRESS => 'On Progress',
            self::WEEKLY_DONE => 'Done',
            self::WEEKLY_BUG => 'Bug',
            self::WEEKLY_OVERDUE => 'Overdue',
            self::WEEKLY_QC_REJECT => 'Qc Reject',
            self::WEEKLY_ON_QC => 'On Qc',
        ];
    }

    public static function weeklyStatusLabelFor(?string $status): string
    {
        return self::weeklyStatusOptions()[$status ?? ''] ?? 'Belum Dibahas';
    }

    public static function weeklyStatusBadgeClassFor(?string $status): string
    {
        return match ($status) {
            self::WEEKLY_ON_PROGRESS => 'bg-sky-100 text-sky-700',
            self::WEEKLY_DONE => 'bg-emerald-100 text-emerald-700',
            self::WEEKLY_BUG => 'bg-rose-100 text-rose-700',
            self::WEEKLY_OVERDUE => 'bg-red-100 text-red-700',
            self::WEEKLY_QC_REJECT => 'bg-orange-100 text-orange-700',
            self::WEEKLY_ON_QC => 'bg-violet-100 text-violet-700',
            default => 'bg-indigo-100 text-indigo-700',
        };
    }

    /**
     * Kelas chip status weekly meeting untuk tabel bergaya sp-*.
     */
    public static function weeklyStatusCssClassFor(?string $status): string
    {
        return match ($status) {
            self::WEEKLY_ON_PROGRESS => 'sp-s-on-progress',
            self::WEEKLY_DONE => 'sp-s-done',
            self::WEEKLY_BUG => 'sp-s-bug',
            self::WEEKLY_OVERDUE => 'sp-s-overdue',
            self::WEEKLY_QC_REJECT => 'sp-s-qc-reject',
            self::WEEKLY_ON_QC => 'sp-s-on-qc',
            default => 'sp-s-belum',
        };
    }

    public function weeklyStatusLabel(): string
    {
        return self::weeklyStatusLabelFor($this->weekly_meeting_status);
    }

    public function weeklyStatusBadgeClass(): string
    {
        return self::weeklyStatusBadgeClassFor($this->weekly_meeting_status);
    }

    public function weeklyStatusCssClass(): string
    {
        return self::weeklyStatusCssClassFor($this->weekly_meeting_status);
    }
}
