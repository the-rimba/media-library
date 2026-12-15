<?php

declare(strict_types=1);

namespace Rimba\MediaLibrary\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Media extends Model
{
    use HasUuids;

    protected $table = 'rimba_media';

    protected $fillable = ['caption', 'disk', 'path', 'mime_type', 'size'];

    protected $casts = ['size' => 'integer'];

    public function getKindAttribute(): string
    {
        if (str_starts_with($this->mime_type, 'image/')) {
            return 'image';
        }

        if (str_starts_with($this->mime_type, 'video/')) {
            return 'video';
        }

        return 'other';
    }

    public function getUrlAttribute(): string
    {
        return Storage::disk($this->disk)->url($this->path);
    }
}
