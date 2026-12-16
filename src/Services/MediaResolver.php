<?php

declare(strict_types=1);

namespace Rimba\MediaLibrary\Services;

use Illuminate\Support\Str;
use Rimba\MediaLibrary\Filament\Resources\MediaResource;
use Rimba\MediaLibrary\Models\Media;

final class MediaResolver
{
    /** @param list<string> $allowedKinds */
    public function resolve(mixed $id, array $allowedKinds = ['image', 'video']): ?Media
    {
        if (! is_string($id) || ! Str::isUuid($id)) {
            return null;
        }
        $media = MediaResource::getEloquentQuery()->find($id);

        return $media && in_array($media->kind, $allowedKinds, true) && MediaResource::canView($media)
            ? $media : null;
    }
}
