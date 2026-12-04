<?php

namespace App\Models;

use App\Enums\Status;
use Database\Factories\TypeDocumentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'status'])]
class TypeDocument extends Model
{
    /** @use HasFactory<TypeDocumentFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => Status::class,
        ];
    }

    /**
     * @return HasMany<DocumentNumber, $this>
     */
    public function documentNumbers(): HasMany
    {
        return $this->hasMany(DocumentNumber::class);
    }
}
