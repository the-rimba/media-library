@php
    $pickerKey = hash('sha256', $getLivewire()->getId().':'.$getStatePath());
    $modalId = 'rimba-media-picker-'.$pickerKey;
    $selected = \Rimba\MediaLibrary\Filament\Resources\MediaResource::getEloquentQuery()->find($getState());
    $selected = ($selected && \Rimba\MediaLibrary\Filament\Resources\MediaResource::canView($selected)) ? $selected : null;
@endphp
<x-dynamic-component :component="$getFieldWrapperView()" :field="$field">
    <div
        x-data="{
            selectedId: $wire.$entangle(@js($getStatePath())),
            media: @js($selected ? ['id' => $selected->id, 'kind' => $selected->kind, 'url' => $selected->url, 'caption' => $selected->caption, 'mimeType' => $selected->mime_type] : null),
        }"
        x-on:rimba-media-picked.window="
            if ($event.detail.pickerKey !== @js($pickerKey)) return;
            media = $event.detail;
            selectedId = media.id;
            $dispatch('close-modal', { id: @js($modalId) });
        "
        class="space-y-3"
    >
        <x-filament::modal :id="$modalId" width="7xl" :close-by-clicking-away="false">
            <x-slot name="trigger">
                <x-filament::button type="button" icon="heroicon-o-photo">Choose media</x-filament::button>
            </x-slot>
            <x-slot name="heading">Media library</x-slot>
            <x-slot name="description">Search captions, select existing media, or add a new image/video.</x-slot>
            @livewire('rimba-media-picker', ['pickerKey' => $pickerKey], key('rimba-media-picker-'.$pickerKey))
        </x-filament::modal>
        <div x-show="selectedId" x-cloak class="rounded-lg border p-2 text-sm">
            <template x-if="media && media.id === selectedId && media.kind === 'image'">
                <img :src="media.url" :alt="media.caption" class="max-h-48 rounded object-contain" />
            </template>
            <template x-if="media && media.id === selectedId && media.kind === 'video'">
                <video controls preload="metadata" class="max-h-48 rounded">
                    <source :src="media.url" :type="media.mimeType" />
                </video>
            </template>
            <p x-show="media && media.id === selectedId" x-text="media?.caption"></p>
            <p x-show="! media || media.id !== selectedId">Selected media ID: <span x-text="selectedId"></span></p>
        </div>
        <x-filament::button
            type="button"
            color="gray"
            x-show="selectedId"
            x-cloak
            x-on:click="
                selectedId = null;
                media = null;
            "
        >
            Clear selection
        </x-filament::button>
    </div>
</x-dynamic-component>
