<?php

namespace Database\Factories;

use App\Models\TestingCompany;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TestingCompany>
 */
class TestingCompanyFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama_pt' => fake()->unique()->company(),
            'singkatan' => strtoupper(fake()->unique()->lexify('???')),
        ];
    }
}
