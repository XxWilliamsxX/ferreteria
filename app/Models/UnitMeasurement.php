<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'abbreviation', 'is_decimal'])]
class UnitMeasurement extends Model
{
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}
