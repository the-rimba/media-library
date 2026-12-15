<?php

declare(strict_types=1);

return [
    // Use a disk that serves uploaded files to authorized consumers via public URLs.
    'disk' => env('RIMBA_MEDIA_DISK', 'public'),
    'directory' => env('RIMBA_MEDIA_DIRECTORY', 'rimba-media'),
    'max_upload_kb' => (int) env('RIMBA_MEDIA_MAX_UPLOAD_KB', 51200),
    'panels' => ['team'],
];
