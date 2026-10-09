<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CatatanSaran extends Model
{
    protected $table = 'catatan_saran';

    protected $fillable = [
        'saran_perbaikan_id',
        'pembimbing_id',
        'catatan',
    ];

    /**
     * Saran perbaikan yang diberi catatan.
     */
    public function saran(): BelongsTo
    {
        return $this->belongsTo(SaranPerbaikan::class, 'saran_perbaikan_id');
    }

    /**
     * Pembimbing yang menulis catatan ini.
     */
    public function pembimbing(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pembimbing_id');
    }
}