<?php

declare(strict_types=1);

namespace Rimba\MediaLibrary;

use Filament\Contracts\Plugin;
use Filament\Panel;
use Rimba\MediaLibrary\Filament\Resources\MediaResource;

final class MediaLibraryPlugin implements Plugin
{
    public static function make(): static
    {
        return app(self::class);
    }

    public function getId(): string
    {
        return 'rimba-media-library';
    }

    public function register(Panel $panel): void
    {
        if (in_array($panel->getId(), config('rimba-media-library.panels', ['team']), true)) {
            $panel->resources([MediaResource::class]);
        }
    }

    public function boot(Panel $panel): void {}
}
