<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            UserSeeder::class,
            CoinSeeder::class,
            ConfigurationSeeder::class,
            UnitMeasurementSeeder::class,
            TypeDocumentSeeder::class,
            VoucherSeeder::class,
            PaymentMethodSeeder::class,
            CategorySeeder::class,
            BrandSeeder::class,
            ProviderSeeder::class,
            ProductSeeder::class,
        ]);
    }
}
