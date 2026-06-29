<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pdf extends Model
{
    protected $fillable = [
        'session_id',
        'original_name',
        'stored_name',
        'file_size',
        'mime_type',
        'page_count',
        'storage_path',
        'checksum',
    ];

    protected $casts = [
        'file_size' => 'integer',
        'page_count' => 'integer',
    ];

    public function session(): BelongsTo
    {
        return $this->belongsTo(PdfSession::class, 'session_id');
    }

    public function edit(): HasOne
    {
        return $this->hasOne(PdfEdit::class);
    }

    public function versions(): HasMany
    {
        return $this->hasMany(PdfVersion::class)->orderByDesc('version_number');
    }

    public function latestVersion(): HasOne
    {
        return $this->hasOne(PdfVersion::class)->latestOfMany('version_number');
    }

    public function getFileSizeHumanAttribute(): string
    {
        $bytes = $this->file_size;
        if ($bytes >= 1048576) {
            return round($bytes / 1048576, 2) . ' MB';
        }
        return round($bytes / 1024, 2) . ' KB';
    }
}
