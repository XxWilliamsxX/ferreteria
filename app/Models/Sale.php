<?php

namespace App\Models;

use App\Enums\SaleStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['serie', 'number', 'date', 'discount', 'total', 'status', 'reason_discount', 'path', 'user_id', 'casing_id', 'customer_id', 'voucher_id'])]
class Sale extends Model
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
            'discount' => 'decimal:2',
            'status' => SaleStatus::class,
            'total' => 'decimal:2',
        ];
    }

    /**
     * @return BelongsTo<Voucher, $this>
     */
    public function voucher(): BelongsTo
    {
        return $this->belongsTo(Voucher::class);
    }

    /**
     * @return BelongsTo<Customer, $this>
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<Casing, $this>
     */
    public function casing(): BelongsTo
    {
        return $this->belongsTo(Casing::class);
    }

    /**
     * @return HasMany<DetailSale, $this>
     */
    public function detailSales(): HasMany
    {
        return $this->hasMany(DetailSale::class);
    }

    /**
     * @return HasMany<DetailPayment, $this>
     */
    public function detailPayments(): HasMany
    {
        return $this->hasMany(DetailPayment::class);
    }

    /**
     * @return HasMany<MovementInventory, $this>
     */
    public function movementInventories(): HasMany
    {
        return $this->hasMany(MovementInventory::class);
    }
}
