<?php

declare(strict_types=1);

namespace Rimba\MediaLibrary\Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Orchestra\Testbench\TestCase;
use Rimba\MediaLibrary\MediaLibraryServiceProvider;
use Rimba\MediaLibrary\Models\Media;
use Rimba\MediaLibrary\Support\MediaAttributes;

class MediaModelTest extends TestCase
{
    protected function getPackageProviders($app): array
    {
        return [MediaLibraryServiceProvider::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('database.default', 'sqlite');
        $app['config']->set('database.connections.sqlite', [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
        ]);
    }

    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('rimba_media', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->text('caption');
            $table->string('disk');
            $table->string('path');
            $table->string('mime_type');
            $table->unsignedBigInteger('size')->nullable();
            $table->timestamps();
        });
    }

    public function test_uploaded_image_metadata_is_derived_from_disk(): void
    {
        Storage::fake('public');
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVQIHWP4z8DwHwAFgAI/ScL/nwAAAABJRU5ErkJggg==');
        Storage::disk('public')->put('rimba-media/demo.png', $png);

        $data = MediaAttributes::forNewUpload(['caption' => 'Tiny test', 'path' => 'rimba-media/demo.png']);
        $this->assertSame('public', $data['disk']);
        $this->assertSame('image/png', $data['mime_type']);
        $this->assertGreaterThan(0, $data['size']);
    }

    public function test_file_outside_configured_directory_is_rejected(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('elsewhere/image.png', 'bytes');

        $this->expectException(ValidationException::class);
        MediaAttributes::forNewUpload(['path' => 'elsewhere/image.png']);
    }

    public function test_media_is_reusable_and_classifies_images_and_videos(): void
    {
        $image = Media::query()->create(['caption' => 'Safety poster', 'disk' => 'public', 'path' => 'poster.png', 'mime_type' => 'image/png']);
        $video = Media::query()->create(['caption' => 'Training clip', 'disk' => 'public', 'path' => 'clip.mp4', 'mime_type' => 'video/mp4']);

        $this->assertNotEmpty($image->getKey());
        $this->assertSame('image', $image->kind);
        $this->assertSame('video', $video->kind);
        $this->assertSame('Safety poster', Media::query()->findOrFail($image->getKey())->caption);
    }
}
