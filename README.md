# rimba/media-library

Reusable image/video records, a Filament 4 media resource, a modal media picker for forms, and an image/video infolist viewer. Designed for Laravel 11/12, PHP 8.2+ and Filament 4, following Rimba's Filament `Schema` and `Plugin` conventions.

## Install (local path repository)

Place the package in `packages/rimba/media-library` in your application, then add this to the **host** application's `composer.json`:

```json
"repositories": [
  { "type": "path", "url": "packages/rimba/media-library", "options": { "symlink": true } }
]
```

Run:

```bash
composer require rimba/media-library:@dev
php artisan migrate
php artisan storage:link
```

Laravel package discovery loads the service provider (config, migrations, views, Livewire component). To register the resource in your `team` panel, add:

```php
use Rimba\MediaLibrary\MediaLibraryPlugin;

return $panel->plugin(MediaLibraryPlugin::make());
```

You may also add the plugin to other panels, if you update `config/rimba-media-library.php` (`panels` array). To configure disk, directory, upload limits or panels, copy `config/media-library.php` to your host application as `config/rimba-media-library.php`, then adjust its values.

## Filament usage

Save the media UUID in any host table, such as `lessons.media_id`:

```php
$table->foreignUuid('media_id')->nullable()->constrained('rimba_media')->nullOnDelete();
```

```php
use Rimba\MediaLibrary\Filament\Forms\MediaPicker;
use Rimba\MediaLibrary\Filament\Infolists\MediaEntry;

// In any Filament resource's form Schema::components(...):
MediaPicker::make('media_id')->label('Image or video');

// In its infolist Schema::components(...):
MediaEntry::make('media_id')->label('Image or video');
```

The field opens a modal containing a searchable media table. The caption column is searchable, users choose a row with **Select**, or use **Add new media** (upload + caption). The selected media UUID is bound to the Filament field state and persisted by the host resource. Infolists render a native `<img>` or `<video controls>` with the caption. No duplicate uploads when media is reused.

## Access control & operational notes

- Enforce your organization's permissions using a Laravel policy for `Rimba\MediaLibrary\Models\Media`, including `viewAny`, `view`, `create`, and `update`; both the resource and picker consult resource authorizations. Restrict panel registration to trusted panels. If your app is multi-tenant, override/extend the resource's query and model policies to ensure only authorized media appear. This basic package does **not** provide tenancy-aware isolation.
- The package uses a **public** disk (`RIMBA_MEDIA_DISK=public` by default). Uploaded images and videos are therefore accessible to anyone with their URL. For confidential media, implement private storage with signed/authenticated serving, and adapt the previews rather than using public URLs.
- Uploaded MIME types are checked against an allowlist, and path MIME/size metadata is recorded. Adjust `RIMBA_MEDIA_MAX_UPLOAD_KB` (default 51200 KB), PHP `upload_max_filesize` and `post_max_size` for larger video uploads.
- Media IDs are references: removing media files or rows may break existing displays. There is no automatic file deletion or media garbage collector; configure retention and backups in the host application.
- For safer production deployments, configure validation and database access policies; run the host's automated tests. PHP/Composer were not available in the authoring environment, so these source files have **not** been executed.
