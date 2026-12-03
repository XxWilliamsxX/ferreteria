<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['name', 'status'])]
class Role extends Model
{
    public function users(): HasOne
    {
        return $this->hasOne(User::class);
    }
}
