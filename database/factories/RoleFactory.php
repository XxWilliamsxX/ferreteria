<?php

namespace Database\Factories;

use App\Enums\Status;
use App\Models\Role;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Role>
 */
class RoleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->bothify('rol-####-????'),
            'status' => Status::Active,
        ];
    }

    /**
     * Indicate that the role is the administrator role.
     */
    public function admin(): static
    {
        return $this->state(fn (array $attributes): array => [
            'name' => Role::ADMIN,
        ]);
    }

    /**
     * Indicate that the role is the seller role.
     */
    public function seller(): static
    {
        return $this->state(fn (array $attributes): array => [
            'name' => Role::SELLER,
        ]);
    }
}
