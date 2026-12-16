<?php

declare(strict_types=1);

namespace Rimba\MediaLibrary\Filament\Resources;

use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Rimba\MediaLibrary\Filament\Infolists\MediaEntry;
use Rimba\MediaLibrary\Filament\Resources\MediaResource\Pages;
use Rimba\MediaLibrary\Filament\Tables\MediaColumns;
use Rimba\MediaLibrary\Models\Media;

class MediaResource extends Resource
{
    protected static ?string $model = Media::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-photo';

    public static function mediaFormFields(array $allowedKinds = ['image', 'video']): array
    {
        return [
            Textarea::make('caption')->required()->maxLength(1000)->columnSpanFull(),
            FileUpload::make('path')
                ->label('Image or video')
                ->required()
                ->disk(config('rimba-media-library.disk', 'public'))
                ->directory(config('rimba-media-library.directory', 'rimba-media'))
                ->visibility('public')
                ->acceptedFileTypes(array_values(array_filter(
                    ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'video/mp4', 'video/webm', 'video/quicktime', 'video/ogg'],
                    fn (string $mime): bool => in_array(strtok($mime, '/'), $allowedKinds, true),
                )))
                ->maxSize(config('rimba-media-library.max_upload_kb', 51200))
                ->preserveFilenames(false)
                ->columnSpanFull(),
        ];
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components(self::mediaFormFields());
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->components([
            MediaEntry::make('id')->label('Media'),
            TextEntry::make('caption'),
            TextEntry::make('mime_type')->label('MIME type'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns(MediaColumns::make())
            ->recordActions([EditAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMedia::route('/'),
            'create' => Pages\CreateMedia::route('/create'),
            'view' => Pages\ViewMedia::route('/{record}'),
            'edit' => Pages\EditMedia::route('/{record}/edit'),
        ];
    }
}
