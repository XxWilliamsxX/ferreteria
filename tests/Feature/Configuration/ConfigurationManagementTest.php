<?php

use App\Enums\Status;
use App\Models\Configuration;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

function makeConfigurationAdmin(): User
{
    $role = Role::query()->firstOrCreate(
        ['name' => Role::ADMIN],
        ['status' => Status::Active],
    );

    return User::factory()->create(['role_id' => $role->id]);
}

function makeConfigurationSeller(): User
{
    $role = Role::query()->firstOrCreate(
        ['name' => Role::SELLER],
        ['status' => Status::Active],
    );

    return User::factory()->create(['role_id' => $role->id]);
}

test('guests are redirected to the login page from the configuration', function () {
    $this->get(route('configuration.edit'))->assertRedirect(route('login'));
});

test('sellers cannot manage the configuration', function () {
    $seller = makeConfigurationSeller();

    $this->actingAs($seller)
        ->get(route('configuration.edit'))
        ->assertForbidden();

    $this->actingAs($seller)
        ->patch(route('configuration.update'), [
            'name_store' => 'Blocked',
            'color_primary' => '#ffffff',
            'color_secondary' => '#000000',
            'color_primary_dark' => '#ffffff',
            'color_secondary_dark' => '#000000',
        ])
        ->assertForbidden();
});

test('administrators can view the configuration and a default is created', function () {
    $admin = makeConfigurationAdmin();

    $this->actingAs($admin)
        ->get(route('configuration.edit'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('configuration/Edit')
            ->has('configuration.id')
            ->has('configuration.name_store')
            ->has('configuration.color_primary'),
        );

    expect(Configuration::query()->count())->toBe(1);
});

test('administrators can update the configuration', function () {
    $admin = makeConfigurationAdmin();
    $configuration = Configuration::factory()->create();

    $this->actingAs($admin)
        ->patch(route('configuration.update'), [
            'name_store' => 'Ferretería Central',
            'color_primary' => '#111111',
            'color_secondary' => '#222222',
            'color_primary_dark' => '#333333',
            'color_secondary_dark' => '#444444',
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('configuration.edit'));

    $configuration->refresh();

    expect($configuration->name_store)->toBe('Ferretería Central')
        ->and($configuration->color_primary)->toBe('#111111')
        ->and($configuration->color_secondary)->toBe('#222222');
});

test('the configuration validates hexadecimal colors', function () {
    $admin = makeConfigurationAdmin();

    $this->actingAs($admin)
        ->from(route('configuration.edit'))
        ->patch(route('configuration.update'), [
            'name_store' => 'Ferretería Central',
            'color_primary' => 'orange',
            'color_secondary' => '#222222',
            'color_primary_dark' => '#333333',
            'color_secondary_dark' => '#444444',
        ])
        ->assertSessionHasErrors('color_primary');
});

test('the configuration name must be unique', function () {
    $admin = makeConfigurationAdmin();
    $first = Configuration::factory()->create(['name_store' => 'Primera']);
    $second = Configuration::factory()->create(['name_store' => 'Segunda']);

    $this->actingAs($admin)
        ->from(route('configuration.edit'))
        ->patch(route('configuration.update'), [
            'name_store' => $second->name_store,
            'color_primary' => '#111111',
            'color_secondary' => '#222222',
            'color_primary_dark' => '#333333',
            'color_secondary_dark' => '#444444',
        ])
        ->assertSessionHasErrors('name_store');

    expect($first->refresh()->name_store)->toBe('Primera');
});

test('administrators can replace the store logo', function () {
    Storage::fake('public');

    $admin = makeConfigurationAdmin();
    $configuration = Configuration::factory()->create();
    $logo = UploadedFile::fake()->image('logo.png', 200, 200);

    $this->actingAs($admin)
        ->patch(route('configuration.update'), [
            'name_store' => $configuration->name_store,
            'color_primary' => '#111111',
            'color_secondary' => '#222222',
            'color_primary_dark' => '#333333',
            'color_secondary_dark' => '#444444',
            'logo' => $logo,
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('configuration.edit'));

    $configuration->refresh()->load('image');

    expect($configuration->image)->not->toBeNull()
        ->and($configuration->image?->path)->toStartWith('configuration/');

    Storage::disk('public')->assertExists($configuration->image?->path);
});

test('the logo must be a supported image', function () {
    Storage::fake('public');

    $admin = makeConfigurationAdmin();
    $configuration = Configuration::factory()->create();

    $this->actingAs($admin)
        ->from(route('configuration.edit'))
        ->patch(route('configuration.update'), [
            'name_store' => $configuration->name_store,
            'color_primary' => '#111111',
            'color_secondary' => '#222222',
            'color_primary_dark' => '#333333',
            'color_secondary_dark' => '#444444',
            'logo' => UploadedFile::fake()->create('document.pdf', 100, 'application/pdf'),
        ])
        ->assertSessionHasErrors('logo');
});

test('the store name, logo and colors are shared with every page', function () {
    $admin = makeConfigurationAdmin();
    $configuration = Configuration::factory()->create([
        'name_store' => 'Ferretería de la Base de Datos',
        'color_primary' => '#123456',
    ]);
    $configuration->image()->create(['path' => 'assets/img/logo.png']);

    $this->actingAs($admin)
        ->get(route('dashboard'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('name', 'Ferretería de la Base de Datos')
            ->where('configuration.logo_url', asset('assets/img/logo.png'))
            ->where('theme.light.--primary', '#123456'),
        );
});

test('the root layout injects the configured name and theme variables', function () {
    $admin = makeConfigurationAdmin();
    Configuration::factory()->create([
        'name_store' => 'Ferretería Visible',
        'color_primary' => '#123456',
    ]);

    $this->actingAs($admin)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Ferretería Visible', false)
        ->assertSee('--primary: #123456', false);
});

test('the public home page shares the configured store name', function () {
    Configuration::factory()->create([
        'name_store' => 'Ferretería Inicio',
    ]);

    $this->get(route('home'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Welcome')
            ->where('name', 'Ferretería Inicio'),
        );
});
