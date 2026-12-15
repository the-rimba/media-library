<?php

declare(strict_types=1);

namespace Rimba\MediaLibrary\Filament\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ViewColumn;

final class MediaColumns
{
    public static function make(): array
    {
        return [
            ViewColumn::make('preview')->label('Preview')->view('rimba-media-library::tables.preview'),
            TextColumn::make('caption')->searchable()->wrap()->limit(100),
            TextColumn::make('kind')->label('Type')->badge(),
            TextColumn::make('created_at')->dateTime()->sortable(),
        ];
    }
}
