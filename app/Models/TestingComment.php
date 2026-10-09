<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TestingComment extends Model
{
    protected $fillable = [
        'testing_id',
        'user_id',
        'catatan',
    ];

    public function testing(): BelongsTo
    {
        return $this->belongsTo(Testing::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}