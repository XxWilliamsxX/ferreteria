<?php

namespace Database\Factories;

use App\Enums\Status;
use App\Models\Address;
use App\Models\DocumentNumber;
use App\Models\Phone;
use App\Models\Provider;
use App\Models\TypeDocument;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Provider>
 */
class ProviderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->bothify('Proveedor-####-????'),
            'status' => Status::Active,
        ];
    }

    /**
     * Configure the model factory.
     */
    public function configure(): static
    {
        return $this->afterCreating(function (Provider $provider): void {
            Phone::factory()->for($provider, 'phoneable')->create();
            Address::factory()->for($provider, 'addressable')->create();

            $typeDocument = TypeDocument::firstOrCreate(
                ['name' => 'RUC'],
                ['status' => Status::Active],
            );

            DocumentNumber::factory()->for($provider, 'document_numberable')->create([
                'type_document_id' => $typeDocument->id,
            ]);
        });
    }
}
