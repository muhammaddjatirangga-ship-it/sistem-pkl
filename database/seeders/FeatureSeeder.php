<?php

namespace Database\Seeders;

use App\Models\Feature;
use Illuminate\Database\Seeder;

class FeatureSeeder extends Seeder
{
    /**
     * Feature umum untuk pilihan dropdown buat order.
     */
    public function run(): void
    {
        foreach (Feature::DEFAULT_NAMES as $index => $nama) {
            Feature::updateOrCreate(
                ['nama' => $nama],
                ['urutan' => $index + 1],
            );
        }
    }
}
