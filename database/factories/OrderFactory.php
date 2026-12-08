<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\TestingCompany;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $company = TestingCompany::factory()->create();

        return ['no_order' => strtoupper($company->singkatan).'-ORD-'.fake()->unique()->numberBetween(1, 9999),
            'testing_id' => null,
            'testing_company_id' => $company->id,
            'created_by' => User::factory()->pembimbing(),
            'assigned_programmer_id' => User::factory()->programmer(),
            'modul' => fake()->words(2, true),
            'feature' => fake()->words(2, true),
            'laporan_testing' => fake()->paragraph(),
            'level' => 'Level 2',
            'priority' => 'Medium',
            'status' => Order::STATUS_ONGOING,
            'weekly_meeting_status' => Order::WEEKLY_NOT_DISCUSSED,
            'deadline' => now()->addWeek()->toDateString(),
            'approved_at' => now(),
        ];
    }
}
