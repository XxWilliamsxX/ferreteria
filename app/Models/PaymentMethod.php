<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'status'])]
class PaymentMethod extends Model
{
    /**
     * @return HasMany<DetailPayment, $this>
     */
    public function detailPayments(): HasMany
    {
        return $this->hasMany(DetailPayment::class);
    }
}
