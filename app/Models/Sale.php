<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['serie', 'number', 'date', 'discount', 'total', 'status', 'reason_discount', 'path', 'user_id', 'casing_id', 'customer_id', 'voucher_id'])]
class Sale extends Model
{
    public function voucher(): BelongsTo
    {
        return $this->belongsTo(Voucher::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function casing(): BelongsTo
    {
        return $this->belongsTo(Casing::class);
    }

    public function detailSales(): HasMany
    {
        return $this->hasMany(DetailSale::class);
    }

    public function detailPayments(): HasMany
    {
        return $this->hasMany(DetailPayment::class);
    }

    public function movementInventories(): HasMany
    {
        return $this->hasMany(MovementInventory::class);
    }
}
