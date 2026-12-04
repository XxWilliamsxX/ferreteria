<?php

namespace Database\Factories;

use App\Models\PriceProduct;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PriceProduct>
 */
class PriceProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'label' => fake()->unique()->bothify('Precio-####-????'),
            'quantity_min' => fake()->numberBetween(1, 24),
            'price' => fake()->randomFloat(2, 1, 500),
            'product_id' => Product::factory(),
        ];
    }
}
