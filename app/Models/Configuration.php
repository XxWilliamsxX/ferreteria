<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Database\Factories\ConfigurationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Support\Facades\Storage;

/**
 * @property int $id
 * @property string $name_store
 * @property string $color_primary
 * @property string $color_secondary
 * @property string $color_primary_dark
 * @property string $color_secondary_dark
 * @property Image|null $image
 * @property CarbonImmutable|null $created_at
 * @property CarbonImmutable|null $updated_at
 */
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

    /**
     * Resolve the public URL for the configured store logo.
     */
    public function logoUrl(): string
    {
        $path = $this->image?->path;

        if (! is_string($path) || $path === '') {
            return asset('assets/img/logo.png');
        }

        if (str_starts_with($path, 'assets/')) {
            return asset($path);
        }

        return Storage::disk('public')->url($path);
    }
}
