<?php

namespace App\Services;

use App\Enums\Status;
use App\Http\Resources\CoinResource;
use App\Models\Coin;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CoinService
{
    /**
     * Paginate coins with optional filters.
     *
     * @param  array<string, mixed>  $filters
     * @return LengthAwarePaginator<int, array<string, mixed>>
     */
    public function paginate(array $filters = []): LengthAwarePaginator
    {
        $search = Str::lower(trim((string) ($filters['search'] ?? '')));

        return Coin::query()
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->whereRaw('LOWER(name) LIKE ?', ["%{$search}%"])
                        ->orWhereRaw('LOWER(code) LIKE ?', ["%{$search}%"]);
                });
            })
            ->when($filters['status'] ?? null, fn (Builder $query, $status) => $query->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString()
            ->through(fn (Coin $coin): array => (new CoinResource($coin))->toArray(request()));
    }

    /**
     * Create a new coin.
     *
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): Coin
    {
        return Coin::create([
            'name' => $data['name'],
            'code' => $data['code'],
            'symbol' => $data['symbol'],
            'status' => Status::Active,
        ]);
    }

    /**
     * Update an existing coin.
     *
     * @param  array<string, mixed>  $data
     */
    public function update(Coin $coin, array $data): Coin
    {
        $attributes = [];

        foreach (['name', 'code', 'symbol'] as $attribute) {
            if (array_key_exists($attribute, $data)) {
                $attributes[$attribute] = $data[$attribute];
            }
        }

        if ($attributes !== []) {
            $coin->fill($attributes);
        }

        $coin->save();

        return $coin;
    }

    /**
     * Update only the status of a coin.
     */
    public function updateStatus(Coin $coin, Status $status): Coin
    {
        $coin->forceFill(['status' => $status])->save();

        return $coin;
    }

    /**
     * Delete a coin.
     */
    public function delete(Coin $coin): void
    {
        DB::transaction(fn () => $coin->delete());
    }
}
