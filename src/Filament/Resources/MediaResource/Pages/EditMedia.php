<?php

declare(strict_types=1);

namespace Rimba\MediaLibrary\Filament\Resources\MediaResource\Pages;

use Filament\Resources\Pages\EditRecord;
use Rimba\MediaLibrary\Filament\Resources\MediaResource;
use Rimba\MediaLibrary\Support\MediaAttributes;

class EditMedia extends EditRecord
{
    protected static string $resource = MediaResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        if (isset($data['path']) && $data['path'] !== $this->record->path) {
            return MediaAttributes::forNewUpload($data);
        }

        unset($data['disk'], $data['mime_type'], $data['size']);

        return $data;
    }
}
