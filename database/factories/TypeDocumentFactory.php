<?php

namespace Database\Factories;

use App\Enums\Status;
use App\Models\TypeDocument;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TypeDocument>
 */
class TypeDocumentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->bothify('Documento-####-????'),
            'status' => Status::Active,
        ];
    }
}
