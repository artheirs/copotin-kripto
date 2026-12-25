@props(['image' => null, 'alt' => '', 'eager' => false, 'sizes' => '(max-width: 760px) 50vw, 25vw'])
<div {{ $attributes->class(['frame', 'frame-empty' => ! $image]) }}>
    @if ($image)
        <img src="{{ $image->url() }}" alt="{{ $alt }}" width="{{ $image->width ?? 800 }}" height="{{ $image->height ?? 600 }}"
             @if ($eager) fetchpriority="high" @else loading="lazy" @endif decoding="async">
    @else
        <span>Belum ada foto</span>
    @endif
</div>
