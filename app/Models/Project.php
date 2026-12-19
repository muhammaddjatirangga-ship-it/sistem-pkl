<?php

namespace App\Models;

use Database\Factories\ProjectFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    /** @use HasFactory<ProjectFactory> */
    use HasFactory;

    public const KATEGORI_PT_LAMA = 'pt_lama';

    public const KATEGORI_KLIEN_BARU = 'klien_baru';

    public const STATUS_TERBUKA = 'terbuka';

    public const STATUS_TERTUTUP = 'tertutup';

    protected $attributes = [
        'kategori_pt' => self::KATEGORI_PT_LAMA,
        'status' => self::STATUS_TERBUKA,
    ];

    protected $fillable = [
        'no_project',
        'nama_project',
        'kategori_pt',
        'testing_company_id',
        'tanggal_start',
        'deadline',
        'notes',
        'status',
        'closed_at',
        'created_by',
    ];

    protected $casts = [
        'tanggal_start' => 'date',
        'deadline' => 'date',
        'closed_at' => 'datetime',
    ];

    /**
     * Nomor project otomatis: PRJ-001.
     */
    public static function generateNoProject(): string
    {
        $prefix = 'PRJ-';
        $urutan = static::query()
            ->where('no_project', 'like', $prefix.'%')
            ->count() + 1;

        do {
            $noProject = $prefix.str_pad((string) $urutan, 3, '0', STR_PAD_LEFT);
            $urutan++;
        } while (static::query()->where('no_project', $noProject)->exists());

        return $noProject;
    }

    public function testingCompany(): BelongsTo
    {
        return $this->belongsTo(TestingCompany::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function isClosed(): bool
    {
        return $this->status === self::STATUS_TERTUTUP;
    }

    public function isOpen(): bool
    {
        return ! $this->isClosed();
    }

    public function kategoriLabel(): string
    {
        return match ($this->kategori_pt) {
            self::KATEGORI_KLIEN_BARU => 'Klien Baru',
            default => 'Current PT',
        };
    }

    public function statusLabel(): string
    {
        return $this->isClosed() ? 'Tertutup' : 'Terbuka';
    }

    public function statusBadgeClass(): string
    {
        return $this->isClosed()
            ? 'bg-slate-100 text-slate-600'
            : 'bg-emerald-100 text-emerald-700';
    }

    /**
     * Label project di UI:
     * Current PT: PRJ-001 · Nama Project · PT ABC.
     * Klien Baru: PRJ-001 · Nama Project · Nama Calon Klien (Klien Baru).
     */
    public function displayLabel(): string
    {
        if ($this->kategori_pt === self::KATEGORI_KLIEN_BARU) {
            $calonKlien = trim((string) $this->notes);
            $sumber = $calonKlien !== ''
                ? $calonKlien.' (Klien Baru)'
                : 'Klien Baru';
        } else {
            $sumber = $this->testingCompany->nama_pt ?? 'PT belum dipilih';
        }

        return $this->no_project.' · '.$this->nama_project.' · '.$sumber;
    }

    /**
     * Jumlah order yang belum selesai (status selain Done – To Live).
     */
    public function unfinishedOrdersCount(): int
    {
        return $this->orders()->where('status', '!=', Order::STATUS_LIVE)->count();
    }

    /**
     * @return array<string, string>
     */
    public static function kategoriOptions(): array
    {
        return [
            self::KATEGORI_PT_LAMA => 'Current PT',
            self::KATEGORI_KLIEN_BARU => 'Klien Baru',
        ];
    }
}
