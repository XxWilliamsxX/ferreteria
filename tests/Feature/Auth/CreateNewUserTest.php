<?php

use App\Actions\Fortify\CreateNewUser;
use App\Enums\Status;
use App\Models\Role;
use App\Models\User;
use Illuminate\Validation\ValidationException;

test('creates a user with the given role', function () {
    $role = Role::factory()->create(['name' => 'vendedor']);

    $user = (new CreateNewUser)->create([
        'username' => 'Vendedor Uno',
        'email' => 'vendedor@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
        'role_id' => $role->id,
    ]);

    expect($user)
        ->role_id->toBe($role->id)
        ->status->toBe(Status::Active);

    $this->assertDatabaseHas('users', [
        'email' => 'vendedor@example.com',
        'role_id' => $role->id,
        'status' => Status::Active->value,
    ]);
});

test('requires a valid role', function () {
    expect(fn () => (new CreateNewUser)->create([
        'username' => 'Sin Rol',
        'email' => 'sinrol@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]))->toThrow(ValidationException::class);

    expect(User::where('email', 'sinrol@example.com')->exists())->toBeFalse();
});
