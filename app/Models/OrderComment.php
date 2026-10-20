<?php

namespace App\Models;

use Database\Factories\OrderCommentFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderComment extends Model
{
    /** @use HasFactory<OrderCommentFactory> */
    use HasFactory;

    protected $fillable = [
        'order_id',
        'user_id',
        'body',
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
