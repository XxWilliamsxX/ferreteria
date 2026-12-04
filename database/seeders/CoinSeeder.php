<?php

namespace Database\Seeders;

use App\Enums\Status;
use App\Models\Coin;
use Illuminate\Database\Seeder;

class CoinSeeder extends Seeder
{
    /**
     * Seed the base currency.
     */
    public function run(): void
    {
        Coin::updateOrCreate(
            ['code' => 'PEN'],
            [
                'name' => 'Sol peruano',
                'symbol' => 'S/',
                'status' => Status::Active,
            ],
        );
    }
}
