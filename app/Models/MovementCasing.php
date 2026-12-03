<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['type', 'reason', 'amount', 'date', 'user_id', 'casing_id'])]
class MovementCasing extends Model
{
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
}
