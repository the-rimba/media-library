@php
    $id = $getState();
    $media = is_string($id) ? \Rimba\MediaLibrary\Filament\Resources\MediaResource::getEloquentQuery()->find($id) : null;
    $media = ($media && \Rimba\MediaLibrary\Filament\Resources\MediaResource::canView($media)) ? $media : null;
@endphp
<x-dynamic-component :component="$getEntryWrapperView()" :entry="$entry">
    @if ($media?->kind === 'image')
        <figure>
            <img
                src="{{ $media->url }}"
                alt="{{ $media->caption }}"
                class="max-h-[36rem] max-w-full rounded-lg object-contain"
                loading="lazy"
            />
            <figcaption class="mt-2 text-sm">{{ $media->caption }}</figcaption>
        </figure>
    @elseif ($media?->kind === 'video')
        <figure>
            <video controls preload="metadata" class="max-h-[36rem] max-w-full rounded-lg">
                <source src="{{ $media->url }}" type="{{ $media->mime_type }}" />
                Your browser does not support this video.
            </video>
            <figcaption class="mt-2 text-sm">{{ $media->caption }}</figcaption>
        </figure>
    @else
        <span class="text-sm text-gray-500">No media selected or media unavailable.</span>
    @endif
</x-dynamic-component>
