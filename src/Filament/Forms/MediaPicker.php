<?php

declare(strict_types=1);

namespace Rimba\MediaLibrary\Filament\Forms;

use Closure;
use Filament\Forms\Components\Field;
use Rimba\MediaLibrary\Filament\Resources\MediaResource;

class MediaPicker extends Field
{
    protected string $view = 'rimba-media-library::forms.media-picker';

    protected function setUp(): void
    {
        parent::setUp();

        $this->rule(function (): Closure {
            return function (string $attribute, mixed $value, Closure $fail): void {
                if ($value === null || $value === '') {
                    return;
                }

                if (! is_string($value)) {
                    $fail('The selected media is invalid.');

                    return;
                }

                $record = MediaResource::getEloquentQuery()->find($value);

                if (! $record || ! MediaResource::canView($record)) {
                    $fail('The selected media is unavailable.');
                }
            };
        });
    }
}
