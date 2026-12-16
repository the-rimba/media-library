<?php

declare(strict_types=1);

namespace Rimba\MediaLibrary\Filament\Forms;

use Closure;
use Filament\Forms\Components\Field;
use Rimba\MediaLibrary\Services\MediaResolver;

class MediaPicker extends Field
{
    protected string $view = 'rimba-media-library::forms.media-picker';

    /** @var list<string> */
    protected array $allowedKinds = ['image', 'video'];

    /** @param list<string> $kinds */
    public function kinds(array $kinds): static
    {
        if ($kinds === [] || array_diff($kinds, ['image', 'video']) !== []) {
            throw new \InvalidArgumentException('Allowed media kinds must be image and/or video.');
        }
        $this->allowedKinds = array_values(array_unique($kinds));

        return $this;
    }

    /** @return list<string> */
    public function getAllowedKinds(): array
    {
        return $this->allowedKinds;
    }

    protected function setUp(): void
    {
        parent::setUp();
        $this->rule(function (): Closure {
            return function (string $attribute, mixed $value, Closure $fail): void {
                if ($value === null || $value === '') {
                    return;
                }
                if (! app(MediaResolver::class)->resolve($value, $this->allowedKinds)) {
                    $fail('The selected media is invalid, inaccessible, or the wrong type.');
                }
            };
        });
    }
}
