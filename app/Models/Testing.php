<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Testing extends Model
{
    protected $fillable = [
        'testing_company_id',
        'user_id',
        'modul',
        'feature',
        'laporan_testing',
        'severity',
        'priority',
        'in_progress',
        'bukti',
        'tester_name',
        'date_found',
        'catatan',
    ];

    protected $casts = [
        'date_found' => 'date',
    ];

    public function testingCompany(): BelongsTo
    {
        return $this->belongsTo(TestingCompany::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(TestingComment::class)
            ->latest();
    }
}