<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TestingCompany extends Model
{
    protected $fillable = [
        'nama_pt',
        'singkatan',
    ];

    public function testings(): HasMany
    {
        return $this->hasMany(Testing::class);
    }
}