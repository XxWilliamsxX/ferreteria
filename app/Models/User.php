<?php

namespace App\Models;

use App\Enums\Status;
use Carbon\CarbonImmutable;
use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\Contracts\PasskeyUser;
use Laravel\Fortify\PasskeyAuthenticatable;
use Laravel\Fortify\TwoFactorAuthenticatable;

/**
 * @property int $id
 * @property string $username
 * @property string $email
 * @property CarbonImmutable|null $email_verified_at
 * @property string $password
 * @property Status $status
 * @property int $role_id
 * @property bool $must_change_password
 * @property Role|null $role
 * @property string|null $two_factor_secret
 * @property string|null $two_factor_recovery_codes
 * @property CarbonImmutable|null $two_factor_confirmed_at
 * @property string|null $remember_token
 * @property CarbonImmutable|null $created_at
 * @property CarbonImmutable|null $updated_at
 */
#[Fillable(['username', 'email', 'password', 'status', 'role_id', 'must_change_password'])]
#[Hidden(['password', 'two_factor_secret', 'two_factor_recovery_codes', 'remember_token'])]
class User extends Authenticatable implements MustVerifyEmail, PasskeyUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, PasskeyAuthenticatable, TwoFactorAuthenticatable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'must_change_password' => 'boolean',
            'password' => 'hashed',
            'status' => Status::class,
            'two_factor_confirmed_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<Role, $this>
     */
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * Determine if the user has the administrator role.
     */
    public function isAdmin(): bool
    {
        return $this->role?->name === Role::ADMIN;
    }

    /**
     * Determine if the user has the seller role.
     */
    public function isSeller(): bool
    {
        return $this->role?->name === Role::SELLER;
    }

    /**
     * @return HasMany<Buy, $this>
     */
    public function buys(): HasMany
    {
        return $this->hasMany(Buy::class);
    }

    /**
     * @return HasMany<Casing, $this>
     */
    public function casings(): HasMany
    {
        return $this->hasMany(Casing::class);
    }

    /**
     * @return HasMany<MovementCasing, $this>
     */
    public function movementCasings(): HasMany
    {
        return $this->hasMany(MovementCasing::class);
    }

    /**
     * @return HasMany<AdjustmentInventory, $this>
     */
    public function adjustmentInventories(): HasMany
    {
        return $this->hasMany(AdjustmentInventory::class);
    }

    /**
     * @return HasMany<Sale, $this>
     */
    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }

    /**
     * @return HasMany<MovementInventory, $this>
     */
    public function movementInventories(): HasMany
    {
        return $this->hasMany(MovementInventory::class);
    }
}
