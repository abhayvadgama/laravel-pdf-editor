<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class PdfSession extends Model
{
    protected $fillable = [
        'session_uuid',
        'ip_address',
        'user_agent',
        'expires_at',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
    ];

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (self $model) {
            if (empty($model->session_uuid)) {
                $model->session_uuid = Str::uuid()->toString();
            }
        });
    }

    public function pdfs(): HasMany
    {
        return $this->hasMany(Pdf::class, 'session_id');
    }

    public function isExpired(): bool
    {
        return $this->expires_at->isPast();
    }

    public function scopeExpired($query)
    {
        return $query->where('expires_at', '<=', now());
    }

    public function scopeActive($query)
    {
        return $query->where('expires_at', '>', now());
    }
}
