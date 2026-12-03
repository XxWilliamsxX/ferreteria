<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['type', 'reason', 'quantity', 'cost_price', 'date', 'inventory_id', 'adjustment_inventory_id', 'buy_id', 'user_id', 'sale_id'])]
class MovementInventory extends Model
{
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }

    public function buy(): BelongsTo
    {
        return $this->belongsTo(Buy::class);
    }

    public function inventory(): BelongsTo
    {
        return $this->belongsTo(Inventory::class);
    }

    public function adjustmentInventory(): BelongsTo
    {
        return $this->belongsTo(AdjustmentInventory::class);
    }
}
