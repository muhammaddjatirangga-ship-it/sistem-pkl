<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\OrderComment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<OrderComment>
 */
class OrderCommentFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'order_id' => Order::factory(),
            'user_id' => User::factory()->programmer(),
            'body' => fake()->sentence(),
            'attachment' => null,
        ];
    }
}
