<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class PdfVersion extends Model
{
    protected $fillable = [
        'pdf_id',
        'version_number',
        'storage_path',
        'file_size',
        'download_token',
        'token_expires_at',
    ];

    protected $casts = [
        'file_size' => 'integer',
        'version_number' => 'integer',
        'token_expires_at' => 'datetime',
    ];

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (self $model) {
            if (empty($model->download_token)) {
                $model->download_token = Str::random(64);
                $model->token_expires_at = now()->addHours(24);
            }
        });
    }

    public function pdf(): BelongsTo
    {
        return $this->belongsTo(Pdf::class);
    }

    public function isTokenExpired(): bool
    {
        return $this->token_expires_at?->isPast() ?? true;
    }

    public function refreshToken(): void
    {
        $this->update([
            'download_token' => Str::random(64),
            'token_expires_at' => now()->addHours(24),
        ]);
    }
}
