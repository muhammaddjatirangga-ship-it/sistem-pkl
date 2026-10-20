<?php

namespace App\Models;

use Database\Factories\FeatureFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Feature extends Model
{
    /** @use HasFactory<FeatureFactory> */
    use HasFactory;

    /**
     * Feature bawaan saat tabel features masih kosong.
     *
     * @var array<int, string>
     */
    public const DEFAULT_NAMES = [
        'View List',
        'New Data',
        'Edit Data',
        'Print Data',
        'Page Feature',
        'ALL',
        'Other',
    ];

    protected $fillable = [
        'nama',
        'urutan',
    ];

    /**
     * Order yang memakai nama feature ini.
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'feature', 'nama');
    }
}
