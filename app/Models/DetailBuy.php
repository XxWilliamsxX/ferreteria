<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['quantity', 'unit_price', 'sub_total', 'product_id', 'buy_id'])]
class DetailBuy extends Model
{
    /**
     * @return BelongsTo<Product, $this>
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * @return BelongsTo<Buy, $this>
     */
    public function buy(): BelongsTo
    {
        return $this->belongsTo(Buy::class);
    }
}
