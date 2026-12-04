<?php

namespace Database\Seeders;

use App\Enums\Status;
use App\Models\TypeDocument;
use Illuminate\Database\Seeder;

class TypeDocumentSeeder extends Seeder
{
    /**
     * Seed the base document types.
     */
    public function run(): void
    {
        $documents = [
            'DNI',
            'RUC',
            'PASAPORTE',
            'CARNET DE EXTRANJERÍA',
        ];

        foreach ($documents as $name) {
            TypeDocument::updateOrCreate(
                ['name' => $name],
                ['status' => Status::Active],
            );
        }
    }
}
