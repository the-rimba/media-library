<?php

declare(strict_types=1);

namespace Rimba\MediaLibrary;

use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;
use Rimba\MediaLibrary\Livewire\MediaPicker;

final class MediaLibraryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/media-library.php', 'rimba-media-library');
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'rimba-media-library');
        Livewire::component('rimba-media-picker', MediaPicker::class);
    }
}
