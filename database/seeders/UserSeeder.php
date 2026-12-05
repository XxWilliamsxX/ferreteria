<?php

namespace Database\Seeders;

use App\Enums\Status;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Seed the application's administrator user.
     */
    public function run(): void
    {
        $adminRole = Role::where('name', 'admin')->firstOrFail();

        User::updateOrCreate(
            ['email' => 'admin@ferreteria.com'],
            [
                'username' => 'Administrador',
                'password' => 'password',
                'status' => Status::Active,
                'role_id' => $adminRole->id,
                'must_change_password' => false,
                'email_verified_at' => now(),
            ],
        );
    }
}
