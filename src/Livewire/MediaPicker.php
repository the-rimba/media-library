<?php

declare(strict_types=1);

namespace Rimba\MediaLibrary\Livewire;

use Filament\Actions\Action;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Rimba\MediaLibrary\Filament\Resources\MediaResource;
use Rimba\MediaLibrary\Filament\Tables\MediaColumns;
use Rimba\MediaLibrary\Models\Media;
use Rimba\MediaLibrary\Services\MediaResolver;
use Rimba\MediaLibrary\Support\MediaAttributes;

class MediaPicker extends Component implements HasActions, HasSchemas, HasTable
{
    use InteractsWithActions;
    use InteractsWithSchemas;
    use InteractsWithTable;

    public string $pickerKey;

    /** @var list<string> */
    #[Locked]
    public array $allowedKinds = ['image', 'video'];

    public function mount(string $pickerKey, array $allowedKinds = ['image', 'video']): void
    {
        abort_unless(MediaResource::canViewAny(), 403);
        $this->pickerKey = $pickerKey;
        abort_unless($allowedKinds !== [] && array_diff($allowedKinds, ['image', 'video']) === [], 422);
        $this->allowedKinds = array_values(array_unique($allowedKinds));
    }

    public function select(string $id): void
    {
        abort_unless(MediaResource::canViewAny(), 403);

        $record = MediaResource::getEloquentQuery()->findOrFail($id);
        abort_unless(app(MediaResolver::class)->resolve($id, $this->allowedKinds) !== null, 403);

        $this->dispatch('rimba-media-picked',
            pickerKey: $this->pickerKey,
            id: (string) $record->getKey(),
            kind: $record->kind,
            url: $record->url,
            caption: $record->caption,
            mimeType: $record->mime_type,
        );
    }

    public function table(Table $table): Table
    {
        // The same column definitions are used by the standalone media resource.
        return $table
            ->query(MediaResource::getEloquentQuery()->where(function ($query): void {
                $query->whereRaw('1 = 0');
                foreach ($this->allowedKinds as $kind) {
                    $query->orWhere('mime_type', 'like', $kind.'/%');
                }
            }))
            ->columns(MediaColumns::make())
            ->defaultSort('created_at', 'desc')
            ->recordActions([
                Action::make('select')
                    ->label('Select')
                    ->authorize(fn (Media $record): bool => MediaResource::canView($record))
                    ->action(fn (Media $record) => $this->select((string) $record->getKey())),
            ])
            ->headerActions([
                Action::make('addMedia')
                    ->label('Add new media')
                    ->visible(fn (): bool => MediaResource::canCreate())
                    ->schema(MediaResource::mediaFormFields($this->allowedKinds))
                    ->action(function (array $data): void {
                        abort_unless(MediaResource::canCreate(), 403);
                        $attributes = MediaAttributes::forNewUpload($data);
                        abort_unless(in_array(strtok($attributes['mime_type'], '/'), $this->allowedKinds, true), 422);
                        $record = Media::query()->create($attributes);
                        $this->select((string) $record->getKey());
                    }),
            ]);
    }

    public function render(): View
    {
        // Recheck access on each Livewire request rather than trusting mount state.
        abort_unless(MediaResource::canViewAny(), 403);

        return view('rimba-media-library::livewire.media-picker');
    }
}
