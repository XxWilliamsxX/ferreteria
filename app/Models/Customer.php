<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

#[Fillable(['type_customer', 'name', 'last_name', 'business_name', 'tax_address'])]
class Customer extends Model
{
    public function phones(): MorphMany
    {
        return $this->morphMany(Phone::class, 'phoneable');
    }

    public function addresses(): MorphMany
    {
        return $this->morphMany(Address::class, 'addressable');
    }

    public function documentNumbers(): MorphMany
    {
        return $this->morphMany(DocumentNumber::class, 'document_numberable');
    }

    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }
}
