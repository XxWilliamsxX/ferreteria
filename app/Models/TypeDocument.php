<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'status'])]
class TypeDocument extends Model
{
    /**
     * @return HasMany<DocumentNumber, $this>
     */
    public function documentNumbers(): HasMany
    {
        return $this->hasMany(DocumentNumber::class);
    }
}
