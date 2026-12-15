<?php

declare(strict_types=1);

namespace Rimba\MediaLibrary\Filament\Resources\MediaResource\Pages;

use Filament\Resources\Pages\CreateRecord;
use Rimba\MediaLibrary\Filament\Resources\MediaResource;
use Rimba\MediaLibrary\Support\MediaAttributes;

class CreateMedia extends CreateRecord
{
    protected static string $resource = MediaResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return MediaAttributes::forNewUpload($data);
    }
}
