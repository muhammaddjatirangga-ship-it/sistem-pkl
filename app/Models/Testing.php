<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Testing extends Model
{
    protected $fillable = [
        'testing_company_id',
        'user_id',
        'perusahaan',
        'modul',
        'feature',
        'laporan_testing',
        'severity',
        'priority',
        'in_progress',
        'status',
        'bukti',
        'tester_name',
        'date_found',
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
}