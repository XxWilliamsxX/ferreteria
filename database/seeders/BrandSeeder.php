<?php

namespace Database\Seeders;

use App\Enums\Status;
use App\Models\Brand;
use Illuminate\Database\Seeder;

class BrandSeeder extends Seeder
{
    /**
     * Seed the base product brands.
     */
    public function run(): void
    {
        $brands = [
            'Bosch',
            'Makita',
            'Stanley',
            'Truper',
            'Sika',
            'Cemento Sol',
            'Pavco',
            'Indeco',
            '3M',
            'DeWalt',
            'Anypsa',
        ];

        foreach ($brands as $name) {
            Brand::updateOrCreate(
                ['name' => $name],
                ['status' => Status::Active],
            );
        }
    }
}
