<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'username' => fake()->unique()->userName(),
            'password' => static::$password ??= Hash::make('password'),
            'role' => 'siswa',
            'kelompok' => 'Kelompok 1',
            'remember_token' => Str::random(10),
        ];
    }

    public function admin(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'admin',
            'kelompok' => null,
        ]);
    }

    public function pembimbing(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'pembimbing',
            'kelompok' => null,
        ]);
    }

    public function programmer(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'programmer',
            'kelompok' => null,
        ]);
    }
}
