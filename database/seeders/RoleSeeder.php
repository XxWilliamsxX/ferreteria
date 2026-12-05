<?php

namespace Database\Seeders;

use App\Enums\Status;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Seed the application's roles.
     */
    public function run(): void
    {
        foreach ([Role::ADMIN, Role::SELLER] as $name) {
            Role::updateOrCreate(
                ['name' => $name],
                ['status' => Status::Active],
            );
        }
    }
}
