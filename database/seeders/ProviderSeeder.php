<?php

namespace Database\Seeders;

use App\Enums\Status;
use App\Models\Provider;
use App\Models\TypeDocument;
use Illuminate\Database\Seeder;

class ProviderSeeder extends Seeder
{
    /**
     * Seed providers with their phone, address and RUC document.
     */
    public function run(): void
    {
        $ruc = TypeDocument::where('name', 'RUC')->firstOrFail();

        $providers = [
            [
                'name' => 'Distribuidora Ferretera Lima SAC',
                'phone' => '987654321',
                'address' => ['name' => 'Av. Argentina', 'number' => '1234', 'city' => 'Lima'],
                'document' => '20512345678',
            ],
            [
                'name' => 'Importaciones Andinas EIRL',
                'phone' => '912345678',
                'address' => ['name' => 'Jr. Puno', 'number' => '456', 'city' => 'Arequipa'],
                'document' => '20487654321',
            ],
            [
                'name' => 'Comercial El Constructor SAC',
                'phone' => '998877665',
                'address' => ['name' => 'Calle Los Olivos', 'number' => '789', 'city' => 'Trujillo'],
                'document' => '20611223344',
            ],
        ];

        foreach ($providers as $data) {
            $provider = Provider::updateOrCreate(
                ['name' => $data['name']],
                ['status' => Status::Active],
            );

            $provider->phones()->firstOrCreate(
                ['number' => $data['phone']],
                ['prefix' => '+51'],
            );

            $provider->addresses()->firstOrCreate(
                $data['address'],
            );

            $provider->documentNumber()->updateOrCreate(
                ['number' => $data['document']],
                ['type_document_id' => $ruc->id],
            );
        }
    }
}
