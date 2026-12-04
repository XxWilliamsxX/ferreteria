<?php

namespace App\Models;

use App\Enums\MovementCasingReason;
use App\Enums\MovementType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['type', 'reason', 'amount', 'date', 'user_id', 'casing_id'])]
class MovementCasing extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'date' => 'date',
            'reason' => MovementCasingReason::class,
            'type' => MovementType::class,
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
     * @return BelongsTo<Casing, $this>
     */
    public function casing(): BelongsTo
    {
        return $this->belongsTo(Casing::class);
    }

    /**
     * @return HasOne<DetailPayment, $this>
     */
    public function detailPayment(): HasOne
    {
        return $this->hasOne(DetailPayment::class);
    }
}
