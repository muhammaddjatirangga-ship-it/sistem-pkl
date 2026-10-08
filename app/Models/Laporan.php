<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Laporan extends Model
{
    protected $fillable = [
        'user_id',
        'tanggal',
        'judul',
        'kegiatan',
        'catatan',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function catatanPembimbing(): HasMany
    {
        return $this->hasMany(
            CatatanPembimbing::class,
            'laporan_id'
        );
    }
}