<?php

namespace App\Models;

use Database\Factories\OrderFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    /** @use HasFactory<OrderFactory> */
    use HasFactory;

    public const STATUS_ONGOING = 'ongoing';

    public const STATUS_DEV = 'dev';

    public const STATUS_LIVE = 'live';

    public const WEEKLY_NOT_DISCUSSED = 'belum_dibahas';

    public const WEEKLY_DISCUSSED = 'sudah_dibahas';

    public const WEEKLY_FOLLOW_UP = 'perlu_tindak_lanjut';

    protected $attributes = [
        'status' => self::STATUS_ONGOING,
        'weekly_meeting_status' => self::WEEKLY_NOT_DISCUSSED,
    ];

    protected $fillable = [
        'no_order',
        'testing_id',
        'testing_company_id',
        'created_by',
        'assigned_programmer_id',
        'modul',
        'feature',
        'laporan_testing',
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
     * Nomor order otomatis: SINGKATANPT PKL 1.
     */
    public static function generateNoOrder(int $testingCompanyId, string $singkatan): string
    {
        $prefix = strtoupper($singkatan).' PKL ';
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

    public function weeklyMeetings(): BelongsToMany
    {
        return $this->belongsToMany(WeeklyMeeting::class, 'weekly_meeting_order')
            ->withPivot('status')
            ->withTimestamps();
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_DEV => 'Done – To Dev',
            self::STATUS_LIVE => 'Done – To Live',
            default => 'Ongoing',
        };
    }

    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            self::STATUS_DEV => 'bg-blue-100 text-blue-700',
            self::STATUS_LIVE => 'bg-emerald-100 text-emerald-700',
            default => 'bg-amber-100 text-amber-700',
        };
    }

    /**
     * Status order sudah selesai (dev maupun live).
     */
    public function isFinished(): bool
    {
        return in_array($this->status, [self::STATUS_DEV, self::STATUS_LIVE], true);
    }

    public function weeklyStatusLabel(): string
    {
        return match ($this->weekly_meeting_status) {
            self::WEEKLY_DISCUSSED => 'Sudah Dibahas',
            self::WEEKLY_FOLLOW_UP => 'Perlu Tindak Lanjut',
            default => 'Belum Dibahas',
        };
    }

    public function weeklyStatusBadgeClass(): string
    {
        return match ($this->weekly_meeting_status) {
            self::WEEKLY_DISCUSSED => 'bg-teal-100 text-teal-700',
            self::WEEKLY_FOLLOW_UP => 'bg-amber-100 text-amber-700',
            default => 'bg-indigo-100 text-indigo-700',
        };
    }
}
