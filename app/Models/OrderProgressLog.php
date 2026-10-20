<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderProgressLog extends Model
{
    protected $fillable = [
        'order_id',
        'user_id',
        'status',
        'catatan',
        'attachment',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isImage(): bool
    {
        return $this->attachment !== null
            && in_array(
                strtolower(pathinfo($this->attachment, PATHINFO_EXTENSION)),
                ['jpg', 'jpeg', 'png', 'webp', 'gif'],
                true
            );
    }

    public function isVideo(): bool
    {
        return $this->attachment !== null
            && in_array(
                strtolower(pathinfo($this->attachment, PATHINFO_EXTENSION)),
                ['mp4', 'webm', 'mov'],
                true
            );
    }
}
