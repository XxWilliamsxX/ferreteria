<?php

namespace Database\Seeders;

use App\Models\Configuration;
use Illuminate\Database\Seeder;

class ConfigurationSeeder extends Seeder
{
    /**
     * Seed the store configuration and its logo.
     */
    public function run(): void
    {
        $configuration = Configuration::updateOrCreate(
            ['name_store' => 'Ferretería El Tornillo Feliz'],
            [
                'color_primary' => '#f97316',
                'color_secondary' => '#1e293b',
                'color_primary_dark' => '#fb923c',
                'color_secondary_dark' => '#e2e8f0',
            ],
        );

        $configuration->image()->updateOrCreate(
            ['path' => 'assets/img/logo.png'],
        );
    }
}
