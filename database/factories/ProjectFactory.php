<?php

namespace Database\Factories;

use App\Models\Project;
use App\Models\TestingCompany;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'no_project' => Project::generateNoProject(),
            'nama_project' => fake()->words(3, true),
            'kategori_pt' => Project::KATEGORI_PT_LAMA,
            'testing_company_id' => TestingCompany::factory(),
            'tanggal_start' => now()->toDateString(),
            'deadline' => now()->addMonth()->toDateString(),
            'notes' => null,
            'status' => Project::STATUS_TERBUKA,
            'closed_at' => null,
            'created_by' => User::factory(),
        ];
    }

    public function klienBaru(): static
    {
        return $this->state(function (): array {
            $company = TestingCompany::factory()->create();

            return [
                'kategori_pt' => Project::KATEGORI_KLIEN_BARU,
                'testing_company_id' => $company->id,
                'notes' => $company->nama_pt,
            ];
        });
    }

    public function tertutup(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => Project::STATUS_TERTUTUP,
            'closed_at' => now(),
        ]);
    }
}
