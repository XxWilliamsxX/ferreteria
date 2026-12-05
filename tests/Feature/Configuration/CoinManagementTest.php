<?php

use App\Enums\Status;
use App\Models\Coin;
use App\Models\Role;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

function makeCoinAdmin(): User
{
    $role = Role::query()->firstOrCreate(
        ['name' => Role::ADMIN],
        ['status' => Status::Active],
    );

    return User::factory()->create(['role_id' => $role->id]);
}

function makeCoinSeller(): User
{
    $role = Role::query()->firstOrCreate(
        ['name' => Role::SELLER],
        ['status' => Status::Active],
    );

    return User::factory()->create(['role_id' => $role->id]);
}

test('guests are redirected to the login page from coins', function () {
    $this->get(route('coins.index'))->assertRedirect(route('login'));
});

test('sellers cannot manage coins', function () {
    $seller = makeCoinSeller();

    $this->actingAs($seller)
        ->get(route('coins.index'))
        ->assertForbidden();

    $this->actingAs($seller)
        ->post(route('coins.store'), [
            'name' => 'Blocked',
            'code' => 'BLK',
            'symbol' => 'B',
        ])
        ->assertForbidden();
});

test('administrators can view the coins index', function () {
    $admin = makeCoinAdmin();
    $coin = Coin::factory()->create(['name' => 'Sol peruano']);

    $this->actingAs($admin)
        ->get(route('coins.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('coins/Index')
            ->has('coins.data', 1)
            ->where('coins.data.0.id', $coin->id)
            ->where('coins.data.0.name', 'Sol peruano'),
        );
});

test('administrators can create a coin', function () {
    $admin = makeCoinAdmin();

    $this->actingAs($admin)
        ->post(route('coins.store'), [
            'name' => 'Dólar',
            'code' => 'usd',
            'symbol' => '$',
        ])
        ->assertRedirect(route('coins.index'));

    $this->assertDatabaseHas('coins', [
        'name' => 'Dólar',
        'code' => 'USD',
        'symbol' => '$',
        'status' => Status::Active->value,
    ]);
});

test('the coin store validates unique and required fields', function () {
    $admin = makeCoinAdmin();
    $coin = Coin::factory()->create();

    $this->actingAs($admin)
        ->post(route('coins.store'), [
            'name' => $coin->name,
            'code' => $coin->code,
            'symbol' => $coin->symbol,
        ])
        ->assertSessionHasErrors(['name', 'code', 'symbol']);
});

test('administrators can update a coin with a partial payload', function () {
    $admin = makeCoinAdmin();
    $coin = Coin::factory()->create(['name' => 'Old name']);
    $originalCode = $coin->code;

    $this->actingAs($admin)
        ->patch(route('coins.update', $coin), [
            'name' => 'New name',
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('coins.index'));

    $coin->refresh();

    expect($coin->name)->toBe('New name')
        ->and($coin->code)->toBe($originalCode);
});

test('administrators can toggle a coin status', function () {
    $admin = makeCoinAdmin();
    $coin = Coin::factory()->create(['status' => Status::Active]);

    $this->actingAs($admin)
        ->from(route('coins.index'))
        ->patch(route('coins.status', $coin), [
            'status' => Status::Inactive->value,
        ])
        ->assertSessionHasNoErrors();

    expect($coin->refresh()->status)->toBe(Status::Inactive);
});

test('the coin status endpoint rejects invalid statuses', function () {
    $admin = makeCoinAdmin();
    $coin = Coin::factory()->create();

    $this->actingAs($admin)
        ->from(route('coins.index'))
        ->patch(route('coins.status', $coin), [
            'status' => 'unknown',
        ])
        ->assertSessionHasErrors('status');

    expect($coin->refresh()->status)->toBe(Status::Active);
});

test('administrators can delete a coin', function () {
    $admin = makeCoinAdmin();
    $coin = Coin::factory()->create();

    $this->actingAs($admin)
        ->delete(route('coins.destroy', $coin))
        ->assertRedirect(route('coins.index'));

    $this->assertDatabaseMissing('coins', ['id' => $coin->id]);
});
