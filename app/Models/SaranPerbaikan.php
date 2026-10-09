<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SaranPerbaikan extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'pt',
        'fitur',
        'temuan',
        'saran',
        'status',
        'catatan_revisi',
        'reviewed_by',
        'reviewed_at',
    ];

    protected $casts = [
        'reviewed_at' => 'datetime',
    ];

    /**
     * Siswa yang mencatat saran ini.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Pembimbing PT yang mereview saran ini.
     */
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    /**
     * Catatan dari para pembimbing (satu catatan per pembimbing).
     */
    public function catatanPembimbing(): HasMany
    {
        return $this->hasMany(CatatanSaran::class, 'saran_perbaikan_id');
    }

    /**
     * Label status yang mudah dibaca, untuk ditampilkan di view.
     */
    public function statusLabel(): string
    {
        return match ($this->status) {
            'disetujui' => 'Disetujui',
            'perlu_revisi' => 'Perlu Revisi',
            default => 'Menunggu Review',
        };
    }

    /**
     * Kelas warna badge Tailwind sesuai status, dipakai di view siswa & pembimbing.
     */
    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            'disetujui' => 'bg-emerald-500 text-white border-emerald-500 shadow-sm shadow-emerald-500/30',
            'perlu_revisi' => 'bg-amber-500 text-white border-amber-500 shadow-sm shadow-amber-500/30',
            default => 'bg-purple-500 text-white border-purple-500 shadow-sm shadow-purple-500/30',
        };
    }
}