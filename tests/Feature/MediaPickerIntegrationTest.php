<?php

declare(strict_types=1);

namespace Rimba\MediaLibrary\Tests\Feature;

use PHPUnit\Framework\TestCase;
use Rimba\MediaLibrary\Filament\Forms\MediaPicker;

class MediaPickerIntegrationTest extends TestCase
{
    public function test_picker_can_be_configured_for_images_only(): void
    {
        $picker = MediaPicker::make('image')->kinds(['image']);
        self::assertSame(['image'], $picker->getAllowedKinds());
    }
}
