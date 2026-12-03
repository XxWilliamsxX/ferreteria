<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;

#[Fillable(['name', 'status'])]
class Provider extends Model
{
    /**
     * @return MorphMany<Phone, $this>
     */
    public function phones(): MorphMany
    {
        return $this->morphMany(Phone::class, 'phoneable');
    }

    /**
     * @return MorphMany<Address, $this>
     */
    public function addresses(): MorphMany
    {
        return $this->morphMany(Address::class, 'addressable');
    }

    /**
     * @return MorphOne<DocumentNumber, $this>
     */
    public function documentNumber(): MorphOne
    {
        return $this->morphOne(DocumentNumber::class, 'document_numberable');
    }

    /**
     * @return HasMany<Buy, $this>
     */
    public function buys(): HasMany
    {
        return $this->hasMany(Buy::class);
    }
}
