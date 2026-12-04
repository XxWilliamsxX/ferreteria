<?php

namespace App\Models;

use Database\Factories\DocumentNumberFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

#[Fillable(['number', 'type_document_id'])]
class DocumentNumber extends Model
{
    /** @use HasFactory<DocumentNumberFactory> */
    use HasFactory;

    /**
     * @return MorphTo<Model, $this>
     */
    public function documentNumberable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * @return BelongsTo<TypeDocument, $this>
     */
    public function typeDocument(): BelongsTo
    {
        return $this->belongsTo(TypeDocument::class);
    }
}
