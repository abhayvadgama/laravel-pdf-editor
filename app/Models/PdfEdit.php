<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PdfEdit extends Model
{
    protected $fillable = [
        'pdf_id',
        'editor_json',
        'autosaved_at',
    ];

    protected $casts = [
        'editor_json' => 'array',
        'autosaved_at' => 'datetime',
    ];

    public function pdf(): BelongsTo
    {
        return $this->belongsTo(Pdf::class);
    }
}
