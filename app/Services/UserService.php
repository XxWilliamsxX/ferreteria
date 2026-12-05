<?php

namespace App\Services;

use App\Enums\Status;
use App\Http\Resources\UserResource;
use App\Models\AdjustmentInventory;
use App\Models\Buy;
use App\Models\Casing;
use App\Models\MovementCasing;
use App\Models\MovementInventory;
use App\Models\Role;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class UserService
{
    /**
     * Paginate users with optional filters.
     *
     * @param  array<string, mixed>  $filters
     * @return LengthAwarePaginator<int, array<string, mixed>>
     */
    public function paginate(array $filters = []): LengthAwarePaginator
    {
        $search = Str::lower(trim((string) ($filters['search'] ?? '')));

        $paginator = User::query()
            ->with('role')
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->whereRaw('LOWER(username) LIKE ?', ["%{$search}%"])
                        ->orWhereRaw('LOWER(email) LIKE ?', ["%{$search}%"]);
                });
            })
            ->when($filters['role_id'] ?? null, fn (Builder $query, $roleId) => $query->where('role_id', $roleId))
            ->when($filters['status'] ?? null, fn (Builder $query, $status) => $query->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $referencedIds = $this->referencedUserIds($paginator->getCollection()->pluck('id'));
        $adminCount = $this->adminCount();
        $activeAdminCount = $this->activeAdminCount();

        return $paginator->through(
            fn (User $user): array => $this->toArrayWithFlags($user, $adminCount, $activeAdminCount, $referencedIds)
        );
    }

    /**
     * Get the available roles for select inputs.
     *
     * @return Collection<int, Role>
     */
    public function roleOptions(): Collection
    {
        return Role::query()->orderBy('name')->get(['id', 'name']);
    }

    /**
     * Create a new user.
     *
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): User
    {
        return DB::transaction(function () use ($data): User {
            $user = User::create([
                'username' => $data['username'],
                'email' => $data['email'],
                'password' => $data['password'],
                'role_id' => $data['role_id'],
                'status' => Status::Active,
                'must_change_password' => $data['must_change_password'] ?? true,
            ]);

            $user->forceFill(['email_verified_at' => now()])->save();

            return $user;
        });
    }

    /**
     * Update an existing user.
     *
     * @param  array<string, mixed>  $data
     */
    public function update(User $user, array $data): User
    {
        return DB::transaction(function () use ($user, $data): User {
            $attributes = [];

            foreach (['username', 'email', 'role_id'] as $attribute) {
                if (array_key_exists($attribute, $data)) {
                    $attributes[$attribute] = $data[$attribute];
                }
            }

            if ($attributes !== []) {
                $user->fill($attributes);
            }

            if (! empty($data['password'])) {
                $user->password = $data['password'];
                $user->must_change_password = $data['must_change_password'] ?? true;
            } elseif (array_key_exists('must_change_password', $data)) {
                $user->must_change_password = (bool) $data['must_change_password'];
            }

            if ($user->isDirty('email')) {
                $user->email_verified_at = now();
            }

            $user->save();

            return $user;
        });
    }

    /**
     * Update only the status of a user.
     */
    public function updateStatus(User $user, Status $status): User
    {
        if (
            $status === Status::Inactive
            && $user->status !== Status::Inactive
            && $user->isAdmin()
            && $this->activeAdminCount() <= 1
        ) {
            throw ValidationException::withMessages([
                'status' => __('The last active administrator cannot be deactivated.'),
            ]);
        }

        $user->forceFill(['status' => $status])->save();

        return $user;
    }

    /**
     * Delete a user when it is not protected or referenced by other records.
     */
    public function delete(User $user): void
    {
        if ($user->isAdmin() && $this->adminCount() <= 1) {
            throw ValidationException::withMessages([
                'user' => __('The last administrator cannot be deleted.'),
            ]);
        }

        if ($this->referencedUserIds(collect([$user->id]))->isNotEmpty()) {
            throw ValidationException::withMessages([
                'user' => __('This user has related records and cannot be deleted.'),
            ]);
        }

        DB::transaction(fn () => $user->delete());
    }

    /**
     * Change a user's password and clear the first-login flag.
     */
    public function changePassword(User $user, string $password): void
    {
        $user->forceFill([
            'password' => $password,
            'must_change_password' => false,
        ])->save();
    }

    /**
     * Serialize a user for the listing, including the action guard flags.
     *
     * @param  Collection<int, int>  $referencedIds
     * @return array<string, mixed>
     */
    protected function toArrayWithFlags(User $user, int $adminCount, int $activeAdminCount, Collection $referencedIds): array
    {
        return [
            ...(new UserResource($user))->toArray(request()),
            'can_be_deleted' => ! $this->isProtectedFromDeletion($user, $adminCount, $referencedIds),
            'can_toggle_status' => $this->canToggleStatus($user, $activeAdminCount),
        ];
    }

    /**
     * Get the ids of the users referenced by records that restrict deletion.
     *
     * @param  Collection<int, int>  $userIds
     * @return Collection<int, int>
     */
    protected function referencedUserIds(Collection $userIds): Collection
    {
        if ($userIds->isEmpty()) {
            return collect();
        }

        return AdjustmentInventory::query()->whereIn('user_id', $userIds)->pluck('user_id')
            ->merge(Buy::query()->whereIn('user_id', $userIds)->pluck('user_id'))
            ->merge(Casing::query()->whereIn('user_id', $userIds)->pluck('user_id'))
            ->merge(MovementCasing::query()->whereIn('user_id', $userIds)->pluck('user_id'))
            ->merge(MovementInventory::query()->whereIn('user_id', $userIds)->pluck('user_id'))
            ->merge(Sale::query()->whereIn('user_id', $userIds)->pluck('user_id'))
            ->unique()
            ->values();
    }

    /**
     * Count the users with the administrator role.
     */
    protected function adminCount(): int
    {
        return User::query()
            ->whereHas('role', fn (Builder $query) => $query->where('name', Role::ADMIN))
            ->count();
    }

    /**
     * Count the active users with the administrator role.
     */
    protected function activeAdminCount(): int
    {
        return User::query()
            ->where('status', Status::Active)
            ->whereHas('role', fn (Builder $query) => $query->where('name', Role::ADMIN))
            ->count();
    }

    /**
     * Determine if a user cannot be deleted.
     *
     * @param  Collection<int, int>  $referencedIds
     */
    protected function isProtectedFromDeletion(User $user, int $adminCount, Collection $referencedIds): bool
    {
        return ($user->isAdmin() && $adminCount <= 1)
            || $referencedIds->contains($user->id);
    }

    /**
     * Determine if a user's status can be toggled from the listing.
     */
    protected function canToggleStatus(User $user, int $activeAdminCount): bool
    {
        return ! (
            $user->isAdmin()
            && $user->status === Status::Active
            && $activeAdminCount <= 1
        );
    }
}
