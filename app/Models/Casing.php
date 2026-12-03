<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['opening_date', 'opening_amount', 'closing_date', 'closing_amount', 'status', 'user_id'])]
class Casing extends Model
{
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function movementCasings(): HasMany
    {
        return $this->hasMany(MovementCasing::class);
    }

    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }
}
