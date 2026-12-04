<?php

namespace App\Models;

use App\Enums\MovementInventoryReason;
use App\Enums\MovementType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['type', 'reason', 'quantity', 'cost_price', 'date', 'inventory_id', 'adjustment_inventory_id', 'buy_id', 'user_id', 'sale_id'])]
class MovementInventory extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'cost_price' => 'decimal:2',
            'date' => 'date',
            'type' => MovementType::class,
            'reason' => MovementInventoryReason::class,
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
     * @return BelongsTo<Sale, $this>
     */
    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }

    /**
     * @return BelongsTo<Buy, $this>
     */
    public function buy(): BelongsTo
    {
        return $this->belongsTo(Buy::class);
    }

    /**
     * @return BelongsTo<Inventory, $this>
     */
    public function inventory(): BelongsTo
    {
        return $this->belongsTo(Inventory::class);
    }

    /**
     * @return BelongsTo<AdjustmentInventory, $this>
     */
    public function adjustmentInventory(): BelongsTo
    {
        return $this->belongsTo(AdjustmentInventory::class);
    }
}
