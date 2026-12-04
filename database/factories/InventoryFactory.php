<?php

namespace Database\Factories;

use App\Models\Inventory;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Inventory>
 */
class InventoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'stock' => fake()->numberBetween(0, 200),
            'stock_min' => 5,
            'stock_max' => 500,
            'location' => 'Estante '.fake()->numberBetween(1, 20),
            'product_id' => Product::factory(),
        ];
    }
}
