<?php

declare(strict_types=1);

namespace Rimba\MediaLibrary\Support;

use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

final class MediaAttributes
{
    public static function forNewUpload(array $data): array
    {
        $path = $data['path'] ?? null;
        $disk = (string) config('rimba-media-library.disk', 'public');
        $directory = trim((string) config('rimba-media-library.directory', 'rimba-media'), '/');

        if (! is_string($path) || ! str_starts_with($path, $directory.'/') || ! Storage::disk($disk)->exists($path)) {
            throw ValidationException::withMessages(['path' => 'Upload a valid image or video.']);
        }

        $mime = Storage::disk($disk)->mimeType($path);
        $allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'video/mp4', 'video/webm', 'video/quicktime', 'video/ogg'];

        if (! in_array($mime, $allowed, true)) {
            throw ValidationException::withMessages(['path' => 'Unsupported image or video format.']);
        }

        $data['disk'] = $disk;
        $data['mime_type'] = $mime;
        $data['size'] = Storage::disk($disk)->size($path);

        return $data;
    }
}
