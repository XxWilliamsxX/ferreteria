<?php

namespace Database\Factories;

use App\Enums\Status;
use App\Models\Coin;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Coin>
 */
class CoinFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->bothify('Moneda-####'),
            'code' => strtoupper(fake()->unique()->bothify('C##')),
            'symbol' => fake()->randomElement(['$', '€', 'S/', '¥']),
            'status' => Status::Active,
        ];
    }
}
