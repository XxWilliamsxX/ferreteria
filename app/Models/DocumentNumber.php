<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

#[Fillable(['number', 'type_document_id'])]
class DocumentNumber extends Model
{
    public function documentNumberable(): MorphTo
    {
        return $this->morphTo();
    }

    public function TypeDocument(): BelongsTo
    {
        return $this->belongsTo(TypeDocument::class);
    }
}
