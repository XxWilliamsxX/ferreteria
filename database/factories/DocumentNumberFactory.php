<?php

namespace Database\Factories;

use App\Models\DocumentNumber;
use App\Models\TypeDocument;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DocumentNumber>
 */
class DocumentNumberFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'number' => fake()->unique()->numerify('###########'),
            'type_document_id' => TypeDocument::factory(),
        ];
    }
}
