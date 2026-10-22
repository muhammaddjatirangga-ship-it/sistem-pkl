<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Testing extends Model
{
    public const APPROVAL_PENDING = 'menunggu_persetujuan';

    public const APPROVAL_APPROVED = 'disetujui';

    public const APPROVAL_REJECTED = 'ditolak';

    protected $fillable = [
        'testing_company_id',
        'user_id',
        'modul',
        'feature',
        'laporan_testing',
        'level',
        'priority',
        'in_progress',
        'approval_status',
        'approved_by',
        'approved_at',
        'bukti',
        'tester_name',
        'date_found',
        'catatan',
    ];

    protected $casts = [
        'date_found' => 'date',
        'approved_at' => 'datetime',
    ];

    public function testingCompany(): BelongsTo
    {
        return $this->belongsTo(TestingCompany::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function order(): HasOne
    {
        return $this->hasOne(Order::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(TestingComment::class)
            ->latest();
    }

    /**
     * Lampiran bukti berupa gambar (diunggah tester saat membuat temuan).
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
     * Lampiran bukti berupa video (diunggah tester saat membuat temuan).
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

    public function approvalStatusLabel(): string
    {
        return match ($this->approval_status) {
            self::APPROVAL_APPROVED => 'Disetujui',
            self::APPROVAL_REJECTED => 'Ditolak',
            default => 'Menunggu Persetujuan',
        };
    }

    public function approvalStatusBadgeClass(): string
    {
        return match ($this->approval_status) {
            self::APPROVAL_APPROVED => 'bg-emerald-100 text-emerald-700',
            self::APPROVAL_REJECTED => 'bg-red-100 text-red-700',
            default => 'bg-amber-100 text-amber-700',
        };
    }
}
