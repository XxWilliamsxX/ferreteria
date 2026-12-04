<?php

namespace Database\Factories;

use App\Models\UnitMeasurement;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<UnitMeasurement>
 */
class UnitMeasurementFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->bothify('Unidad-####-????'),
            'abbreviation' => strtoupper(fake()->unique()->bothify('U###')),
            'is_decimal' => fake()->boolean(),
        ];
    }
}
