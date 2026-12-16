<?php

declare(strict_types=1);

namespace Rimba\MediaLibrary\Filament\Infolists;

use Filament\Infolists\Components\Entry;

class MediaEntry extends Entry
{
    protected string $view = 'rimba-media-library::infolists.media-entry';

    /** @var list<string> */
    protected array $allowedKinds = ['image', 'video'];

    /** @param list<string> $kinds */
    public function kinds(array $kinds): static
    {
        $this->allowedKinds = $kinds;

        return $this;
    }

    /** @return list<string> */
    public function getAllowedKinds(): array
    {
        return $this->allowedKinds;
    }
}
