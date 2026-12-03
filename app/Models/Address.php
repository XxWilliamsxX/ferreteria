<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

#[Fillable(['name', 'number', 'city'])]
class Address extends Model
{
    /**
     * @return MorphTo<\Illuminate\Database\Eloquent\Model, $this>
     */
    public function addressable(): MorphTo
    {
        return $this->morphTo();
    }
}
