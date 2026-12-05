<?php

use App\Enums\AdjustmentReason;
use App\Enums\Status;
use App\Models\AdjustmentInventory;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Inertia\Testing\AssertableInertia as Assert;

function adminRole(): Role
{
    return Role::query()->firstOrCreate(
        ['name' => Role::ADMIN],
        ['status' => Status::Active],
    );
}

function sellerRole(): Role
{
    return Role::query()->firstOrCreate(
        ['name' => Role::SELLER],
        ['status' => Status::Active],
    );
}

function makeAdminUser(): User
{
    return User::factory()->create([
        'role_id' => adminRole()->id,
    ]);
}

function makeSellerUser(): User
{
    return User::factory()->create([
        'role_id' => sellerRole()->id,
    ]);
}

test('guests are redirected to the login page', function () {
    $this->get(route('users.index'))->assertRedirect(route('login'));
});

test('sellers cannot manage users', function () {
    $seller = makeSellerUser();

    $this->actingAs($seller)
        ->get(route('users.index'))
        ->assertForbidden();

    $this->actingAs($seller)
        ->get(route('users.create'))
        ->assertForbidden();

    $this->actingAs($seller)
        ->post(route('users.store'), [
            'username' => 'Blocked User',
            'email' => 'blocked@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role_id' => sellerRole()->id,
        ])
        ->assertForbidden();
});

test('administrators can view the users index', function () {
    $admin = makeAdminUser();
    User::factory()->count(3)->create(['role_id' => sellerRole()->id]);

    $this->actingAs($admin)
        ->get(route('users.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('users/Index')
            ->has('users.data', 4)
            ->has('users.data.0.status')
            ->has('users.data.0.role.name')
            ->has('users.data.0.can_be_deleted')
            ->has('users.data.0.can_toggle_status')
            ->has('roles', 2)
            ->where('users.total', 4),
        );
});

test('the users index is paginated by fifteen', function () {
    $admin = makeAdminUser();
    User::factory()->count(15)->create(['role_id' => sellerRole()->id]);

    $this->actingAs($admin)
        ->get(route('users.index'))
        ->assertInertia(fn (Assert $page) => $page
            ->has('users.data', 15)
            ->where('users.total', 16)
            ->where('users.per_page', 15),
        );
});

test('administrators can create a user that must change the password', function () {
    $admin = makeAdminUser();

    $response = $this->actingAs($admin)->post(route('users.store'), [
        'username' => 'New Seller',
        'email' => 'new-seller@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
        'role_id' => sellerRole()->id,
    ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('users.index'));

    $user = User::query()->where('email', 'new-seller@example.com')->firstOrFail();

    expect($user->username)->toBe('New Seller');
    expect($user->role_id)->toBe(sellerRole()->id);
    expect($user->status)->toBe(Status::Active);
    expect($user->must_change_password)->toBeTrue();
    expect($user->email_verified_at)->not->toBeNull();
    expect(Hash::check('password', $user->password))->toBeTrue();
});

test('administrators can create a user without forcing a password change', function () {
    $admin = makeAdminUser();

    $this->actingAs($admin)->post(route('users.store'), [
        'username' => 'Trusted Seller',
        'email' => 'trusted@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
        'role_id' => sellerRole()->id,
        'must_change_password' => '0',
    ])->assertSessionHasNoErrors();

    $user = User::query()->where('email', 'trusted@example.com')->firstOrFail();

    expect($user->must_change_password)->toBeFalse();
    expect($user->status)->toBe(Status::Active);
});

test('administrators can update a user with a partial patch request', function () {
    $admin = makeAdminUser();
    $user = makeSellerUser();

    $originalEmail = $user->email;
    $originalRoleId = $user->role_id;

    $response = $this->actingAs($admin)->patch(route('users.update', $user), [
        'username' => 'Updated Seller',
    ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('users.index'));

    $user->refresh();

    expect($user->username)->toBe('Updated Seller');
    expect($user->email)->toBe($originalEmail);
    expect($user->role_id)->toBe($originalRoleId);
    expect($user->status)->toBe(Status::Active);
});

test('the update endpoint does not change the status', function () {
    $admin = makeAdminUser();
    $user = makeSellerUser();

    $this->actingAs($admin)->patch(route('users.update', $user), [
        'username' => $user->username,
        'status' => Status::Inactive->value,
    ])->assertSessionHasNoErrors();

    $user->refresh();

    expect($user->status)->toBe(Status::Active);
});

test('administrators can reset a user password', function () {
    $admin = makeAdminUser();
    $user = makeSellerUser();

    $this->actingAs($admin)->patch(route('users.update', $user), [
        'password' => 'brand-new-password',
        'password_confirmation' => 'brand-new-password',
        'must_change_password' => '0',
    ])->assertSessionHasNoErrors();

    $user->refresh();

    expect(Hash::check('brand-new-password', $user->password))->toBeTrue();
    expect($user->must_change_password)->toBeFalse();
});

test('administrators can toggle a user status with a patch request', function () {
    $admin = makeAdminUser();
    $user = makeSellerUser();

    $this->actingAs($admin)
        ->from(route('users.index'))
        ->patch(route('users.status', $user), [
            'status' => Status::Inactive->value,
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('users.index'));

    $user->refresh();

    expect($user->status)->toBe(Status::Inactive);

    $this->actingAs($admin)
        ->from(route('users.index'))
        ->patch(route('users.status', $user), [
            'status' => Status::Active->value,
        ])
        ->assertSessionHasNoErrors();

    $user->refresh();

    expect($user->status)->toBe(Status::Active);
});

test('the status endpoint rejects invalid statuses', function () {
    $admin = makeAdminUser();
    $user = makeSellerUser();

    $this->actingAs($admin)
        ->from(route('users.index'))
        ->patch(route('users.status', $user), [
            'status' => 'unknown',
        ])
        ->assertSessionHasErrors('status');

    $user->refresh();

    expect($user->status)->toBe(Status::Active);
});

test('the last active administrator cannot be deactivated', function () {
    $admin = makeAdminUser();

    $this->actingAs($admin)
        ->from(route('users.index'))
        ->patch(route('users.status', $admin), [
            'status' => Status::Inactive->value,
        ])
        ->assertSessionHasErrors('status');

    $admin->refresh();

    expect($admin->status)->toBe(Status::Active);
});

test('an administrator can be deactivated when another active administrator exists', function () {
    $admin = makeAdminUser();
    makeAdminUser();

    $this->actingAs($admin)
        ->from(route('users.index'))
        ->patch(route('users.status', $admin), [
            'status' => Status::Inactive->value,
        ])
        ->assertSessionHasNoErrors();

    $admin->refresh();

    expect($admin->status)->toBe(Status::Inactive);
});

test('the users index disables status changes for the last active administrator', function () {
    $admin = makeAdminUser();

    $this->actingAs($admin)
        ->get(route('users.index'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('users.data', fn ($data): bool => collect($data)->contains(
                fn (array $user): bool => $user['id'] === $admin->id
                    && $user['can_toggle_status'] === false
            )),
        );
});

test('administrators receive validation errors for invalid user data', function () {
    $admin = makeAdminUser();

    $this->actingAs($admin)->post(route('users.store'), [
        'username' => '',
        'email' => 'not-an-email',
        'password' => 'password',
        'password_confirmation' => 'different',
        'role_id' => 999,
    ])->assertSessionHasErrors(['username', 'email', 'password', 'role_id']);
});

test('administrators can delete another user', function () {
    $admin = makeAdminUser();
    $user = makeSellerUser();

    $this->actingAs($admin)
        ->delete(route('users.destroy', $user))
        ->assertRedirect(route('users.index'));

    $this->assertDatabaseMissing('users', ['id' => $user->id]);
});

test('the last administrator cannot be deleted by themselves', function () {
    $admin = makeAdminUser();

    $this->actingAs($admin)
        ->delete(route('users.destroy', $admin))
        ->assertSessionHasErrors('user');

    $this->assertDatabaseHas('users', ['id' => $admin->id]);
});

test('an administrator can delete themselves when another administrator exists', function () {
    $admin = makeAdminUser();
    makeAdminUser();

    $this->actingAs($admin)
        ->delete(route('users.destroy', $admin))
        ->assertRedirect(route('login'));

    $this->assertGuest();
    $this->assertDatabaseMissing('users', ['id' => $admin->id]);
});

test('a user referenced by other records cannot be deleted', function () {
    $admin = makeAdminUser();
    $seller = makeSellerUser();

    AdjustmentInventory::query()->create([
        'date' => now(),
        'reason' => AdjustmentReason::InitialInventory,
        'user_id' => $seller->id,
    ]);

    $this->actingAs($admin)
        ->delete(route('users.destroy', $seller))
        ->assertSessionHasErrors('user');

    $this->assertDatabaseHas('users', ['id' => $seller->id]);
});

test('the users index marks referenced users as not deletable', function () {
    $admin = makeAdminUser();
    $seller = makeSellerUser();

    AdjustmentInventory::query()->create([
        'date' => now(),
        'reason' => AdjustmentReason::InitialInventory,
        'user_id' => $seller->id,
    ]);

    $this->actingAs($admin)
        ->get(route('users.index'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('users.data', fn ($data): bool => collect($data)->contains(
                fn (array $user): bool => $user['id'] === $seller->id
                    && $user['can_be_deleted'] === false
            )),
        );
});

test('a user email must be unique', function () {
    $admin = makeAdminUser();
    $existing = makeSellerUser();

    $this->actingAs($admin)->post(route('users.store'), [
        'username' => 'Duplicated Email',
        'email' => $existing->email,
        'password' => 'password',
        'password_confirmation' => 'password',
        'role_id' => sellerRole()->id,
    ])->assertSessionHasErrors('email');
});
