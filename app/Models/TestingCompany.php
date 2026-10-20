<?php

namespace App\Models;

use Database\Factories\TestingCompanyFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TestingCompany extends Model
{
    /** @use HasFactory<TestingCompanyFactory> */
    use HasFactory;

    protected $fillable = [
        'nama_pt',
        'singkatan',
    ];

    public function testings(): HasMany
    {
        return $this->hasMany(Testing::class);
    }
}
