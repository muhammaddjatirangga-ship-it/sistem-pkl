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

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    /**
     * Cari PT berdasarkan nama, atau buat baru jika belum terdaftar.
     * Nama dibandingkan tanpa memedulikan huruf besar/kecil dan spasi berlebih.
     */
    public static function findOrCreateByNamaPt(string $namaPt): self
    {
        $namaPt = mb_substr(trim(preg_replace('/\s+/u', ' ', $namaPt) ?? ''), 0, 255);

        $existing = static::query()
            ->whereRaw('LOWER(TRIM(nama_pt)) = ?', [mb_strtolower($namaPt)])
            ->first();

        if ($existing) {
            return $existing;
        }

        return static::query()->create([
            'nama_pt' => $namaPt,
            'singkatan' => static::generateSingkatan($namaPt),
        ]);
    }

    /**
     * Buat singkatan unik dari nama PT.
     */
    public static function generateSingkatan(string $namaPt): string
    {
        $diabaikan = ['pt', 'cv', 'tbk', 'persero'];
        $kata = array_values(array_filter(
            preg_split('/\s+/u', trim($namaPt)) ?: [],
            fn (string $bagian): bool => $bagian !== '',
        ));

        $kataPenting = array_values(array_filter(
            $kata,
            fn (string $bagian): bool => ! in_array(mb_strtolower($bagian), $diabaikan, true),
        ));

        if ($kataPenting === []) {
            $kataPenting = $kata;
        }

        $kataPenting = array_map(
            fn (string $bagian): string => (string) preg_replace('/[^A-Za-z0-9]/', '', $bagian),
            $kataPenting,
        );
        $kataPenting = array_values(array_filter($kataPenting, fn (string $bagian): bool => $bagian !== ''));

        if (count($kataPenting) >= 2) {
            $dasar = implode('', array_map(
                fn (string $bagian): string => mb_strtoupper(mb_substr($bagian, 0, 1)),
                array_slice($kataPenting, 0, 4),
            ));
        } elseif (count($kataPenting) === 1) {
            $dasar = mb_strtoupper(mb_substr($kataPenting[0], 0, 4));
        } else {
            $dasar = 'KLIEN';
        }

        $dasar = mb_substr($dasar, 0, 20);
        $singkatan = $dasar;
        $urutan = 2;

        while (static::query()->where('singkatan', $singkatan)->exists()) {
            $suffix = (string) $urutan;
            $singkatan = mb_substr($dasar, 0, 20 - mb_strlen($suffix)).$suffix;
            $urutan++;
        }

        return $singkatan;
    }
}
