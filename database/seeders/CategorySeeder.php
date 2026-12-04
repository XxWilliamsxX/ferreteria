<?php

namespace Database\Seeders;

use App\Enums\Status;
use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Seed the base product categories.
     */
    public function run(): void
    {
        $categories = [
            'Herramientas',
            'Materiales de Construcción',
            'Plomería',
            'Electricidad',
            'Pinturas',
            'Tornillería',
            'Seguridad Industrial',
            'Jardinería',
        ];

        foreach ($categories as $name) {
            Category::updateOrCreate(
                ['name' => $name],
                ['status' => Status::Active],
            );
        }
    }
}
