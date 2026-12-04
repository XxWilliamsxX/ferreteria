<?php

namespace App\Models;

use App\Enums\BuyStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['n_document', 'date', 'total', 'status', 'provider_id', 'user_id'])]
class Buy extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date' => 'date',
            'status' => BuyStatus::class,
            'total' => 'decimal:2',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<Provider, $this>
     */
    public function provider(): BelongsTo
    {
        return $this->belongsTo(Provider::class);
    }

    /**
     * @return HasMany<DetailBuy, $this>
     */
    public function detailBuys(): HasMany
    {
        return $this->hasMany(DetailBuy::class);
    }

    /**
     * @return HasMany<MovementInventory, $this>
     */
    public function movementInventories(): HasMany
    {
        return $this->hasMany(MovementInventory::class);
    }
}
