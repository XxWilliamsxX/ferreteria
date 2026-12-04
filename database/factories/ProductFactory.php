<?php

namespace Database\Factories;

use App\Enums\Status;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Image;
use App\Models\Inventory;
use App\Models\PriceProduct;
use App\Models\Product;
use App\Models\UnitMeasurement;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'code' => strtoupper(fake()->unique()->bothify('PRD-####-??')),
            'name' => fake()->unique()->words(3, true),
            'description' => fake()->sentence(),
            'measure' => fake()->randomElement(['1', '1/2', '3/4', '2', '2.5', '5', '10', '20']),
            'selling_price' => fake()->randomFloat(2, 1, 500),
            'status' => Status::Active,
            'category_id' => Category::factory(),
            'brand_id' => Brand::factory(),
            'unit_measurement_id' => UnitMeasurement::factory(),
        ];
    }

    /**
     * Configure the model factory.
     */
    public function configure(): static
    {
        return $this->afterCreating(function (Product $product): void {
            Inventory::factory()->for($product)->create();

            PriceProduct::factory()->for($product)->create([
                'label' => 'Mayorista',
                'quantity_min' => 6,
            ]);

            PriceProduct::factory()->for($product)->create([
                'label' => 'Docena',
                'quantity_min' => 12,
            ]);

            Image::factory()->for($product, 'imageable')->create([
                'path' => "assets/img/products/{$product->code}.png",
            ]);
        });
    }
}
