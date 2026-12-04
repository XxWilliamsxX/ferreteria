<?php

namespace Database\Factories;

use App\Models\Configuration;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Configuration>
 */
class ConfigurationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name_store' => fake()->unique()->bothify('Tienda-####-????'),
            'color_primary' => '#f97316',
            'color_secondary' => '#0f172a',
            'color_primary_dark' => '#fb923c',
            'color_secondary_dark' => '#e2e8f0',
        ];
    }
}
