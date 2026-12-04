<?php

namespace Database\Seeders;

use App\Models\UnitMeasurement;
use Illuminate\Database\Seeder;

class UnitMeasurementSeeder extends Seeder
{
    /**
     * Seed the base unit measurements.
     */
    public function run(): void
    {
        $units = [
            ['name' => 'Unidad', 'abbreviation' => 'und', 'is_decimal' => false],
            ['name' => 'Kilogramo', 'abbreviation' => 'kg', 'is_decimal' => true],
            ['name' => 'Metro', 'abbreviation' => 'm', 'is_decimal' => true],
            ['name' => 'Litro', 'abbreviation' => 'l', 'is_decimal' => true],
            ['name' => 'Caja', 'abbreviation' => 'cja', 'is_decimal' => false],
            ['name' => 'Bolsa', 'abbreviation' => 'bls', 'is_decimal' => false],
            ['name' => 'Galón', 'abbreviation' => 'gal', 'is_decimal' => true],
            ['name' => 'Pulgada', 'abbreviation' => 'pulg', 'is_decimal' => true],
            ['name' => 'Docena', 'abbreviation' => 'doc', 'is_decimal' => false],
        ];

        foreach ($units as $unit) {
            UnitMeasurement::updateOrCreate(
                ['abbreviation' => $unit['abbreviation']],
                $unit,
            );
        }
    }
}
