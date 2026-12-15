<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderHistory extends Model
{
    /**
     * Label tampilan tiap jenis aktivitas order.
     *
     * @var array<string, string>
     */
    public const TYPE_LABELS = [
        'created' => 'Order Dibuat',
        'status' => 'Perubahan Status',
        'weekly_status' => 'Perubahan Status Weekly',
        'programmer' => 'Pindah Programmer',
        'company' => 'Pindah PT',
        'deadline' => 'Perubahan Deadline',
        'approval' => 'Persetujuan Order',
        'bukti' => 'Perubahan Bukti',
        'detail' => 'Perubahan Detail',
        'progress' => 'Update Progress',
        'meeting' => 'Pindah Agenda Weekly',
    ];

    protected $fillable = [
        'order_id',
        'user_id',
        'type',
        'field',
        'old_value',
        'new_value',
        'description',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Judul singkat jenis perubahan untuk ditampilkan pada daftar riwayat.
     */
    public function typeLabel(): string
    {
        return self::TYPE_LABELS[$this->type] ?? 'Perubahan Detail Order';
    }

    /**
     * Jenis aktivitas yang tidak ditampilkan pada tab riwayat order.
     *
     * Komentar forum disembunyikan karena sudah tampil di panel Forum.
     * Perpindahan agenda Weekly Meeting tidak dipakai lagi, jadi baris lama
     * jenis ini juga tidak ikut ditampilkan.
     *
     * @var array<int, string>
     */
    public const HIDDEN_TYPES = ['comment', 'meeting'];

    /**
     * Jenis aktivitas yang ditawarkan pada pilihan filter riwayat.
     *
     * Jenis yang jarang dicari (pindah PT, perubahan detail, bukti, dan
     * persetujuan order) tetap tampil di daftar, tetapi tidak bisa dipilih
     * pada filter supaya pilihannya tetap ringkas.
     *
     * @var array<int, string>
     */
    public const FILTER_TYPES = [
        'created',
        'status',
        'weekly_status',
        'programmer',
        'deadline',
        'progress',
    ];

    /**
     * Daftar jenis aktivitas untuk pilihan filter.
     *
     * @return array<string, string>
     */
    public static function typeLabels(): array
    {
        return array_intersect_key(self::TYPE_LABELS, array_flip(self::FILTER_TYPES));
    }

    /**
     * Kelas chip warna untuk jenis perubahan.
     */
    public function typeBadgeClass(): string
    {
        return match ($this->type) {
            'created' => 'bg-emerald-100 text-emerald-700',
            'status' => 'bg-blue-100 text-blue-700',
            'weekly_status' => 'bg-sky-100 text-sky-700',
            'programmer' => 'bg-indigo-100 text-indigo-700',
            'company' => 'bg-purple-100 text-purple-700',
            'deadline' => 'bg-amber-100 text-amber-700',
            'approval' => 'bg-teal-100 text-teal-700',
            'bukti' => 'bg-fuchsia-100 text-fuchsia-700',
            'detail' => 'bg-slate-100 text-slate-700',
            'progress' => 'bg-violet-100 text-violet-700',
            'meeting' => 'bg-cyan-100 text-cyan-700',
            default => 'bg-slate-100 text-slate-700',
        };
    }

    /**
     * Apakah baris ini ditampilkan pada tab riwayat order.
     */
    public function isVisibleInHistory(): bool
    {
        return $this->user_id !== null
            && ! in_array($this->type, self::HIDDEN_TYPES, true);
    }

    public function actorLabel(): string
    {
        return $this->user?->name ?? 'Sistem';
    }

    /**
     * Ringkasan nilai sebelum dan sesudah perubahan.
     */
    public function changeLabel(): ?string
    {
        $old = $this->old_value;
        $new = $this->new_value;

        if ($old === null && $new === null) {
            return null;
        }

        return ($old ?? '—').' → '.($new ?? '—');
    }
}
