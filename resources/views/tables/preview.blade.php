@php($media = $getRecord())
@if ($media->kind === 'image')
    <img src="{{ $media->url }}" alt="{{ $media->caption }}" class="h-14 w-20 rounded object-cover" loading="lazy" />
@elseif ($media->kind === 'video')
    <video class="h-14 w-20 rounded object-cover" preload="metadata" muted aria-label="{{ $media->caption }}">
        <source src="{{ $media->url }}" type="{{ $media->mime_type }}" />
    </video>
@else
    <span>Unsupported</span>
@endif
