<?php

namespace App\Models;

use Database\Factories\ConfigurationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphOne;

#[Fillable(['name_store', 'color_primary', 'color_secondary', 'color_primary_dark', 'color_secondary_dark'])]
class Configuration extends Model
{
    /** @use HasFactory<ConfigurationFactory> */
    use HasFactory;

    /**
     * @return MorphOne<Image, $this>
     */
    public function image(): MorphOne
    {
        return $this->morphOne(Image::class, 'imageable');
    }
}
