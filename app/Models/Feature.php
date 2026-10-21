<?php

namespace App\Models;

use Database\Factories\FeatureFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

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
     * Pilihan nama feature untuk dropdown, sama dengan yang dipakai PM.
     * Jika tabel features kosong, pakai daftar bawaan agar dropdown tidak kosong.
     *
     * @return Collection<int, string>
     */
    public static function namaOptions(?string $current = null): Collection
    {
        $names = self::query()
            ->orderBy('urutan')
            ->orderBy('id')
            ->pluck('nama');

        if ($names->isEmpty()) {
            $names = collect(self::DEFAULT_NAMES);
        }

        if ($current !== null && $current !== '' && ! $names->contains($current)) {
            $names->push($current);
        }

        return $names;
    }

    /**
     * Order yang memakai nama feature ini.
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'feature', 'nama');
    }
}
