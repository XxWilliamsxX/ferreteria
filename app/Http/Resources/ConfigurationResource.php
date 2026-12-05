<?php

namespace App\Http\Resources;

use App\Models\Configuration;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Configuration
 */
class ConfigurationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name_store' => $this->name_store,
            'color_primary' => $this->color_primary,
            'color_secondary' => $this->color_secondary,
            'color_primary_dark' => $this->color_primary_dark,
            'color_secondary_dark' => $this->color_secondary_dark,
            'logo_url' => $this->logoUrl(),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
