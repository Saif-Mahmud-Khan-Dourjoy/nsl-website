@props([
    'avatars' => [],          // [['src' => url, 'alt' => text], ...]
    'more' => null,           // e.g. "9+", "5+"
    'size' => 48,             // px
    'overlap' => 0.3,         // fraction of size that overlaps
    'moreClass' => 'bg-navy text-white',
    'ringClass' => 'ring-2 ring-white',
])
@php
    $offset = -round($size * $overlap);
@endphp
<ul {{ $attributes->class(['flex items-center']) }} role="list">
    @foreach ($avatars as $i => $avatar)
        <li class="relative shrink-0" style="z-index: {{ $i + 1 }}; {{ $i > 0 ? "margin-inline-start: {$offset}px" : '' }}">
            <img
                src="{{ $avatar['src'] }}"
                alt="{{ $avatar['alt'] ?? '' }}"
                width="{{ $size }}" height="{{ $size }}"
                loading="lazy" decoding="async"
                class="rounded-full object-cover {{ $ringClass }}"
                style="width: {{ $size }}px; height: {{ $size }}px"
            >
        </li>
    @endforeach
    @if ($more)
        <li
            class="relative grid shrink-0 place-items-center rounded-full font-archivo {{ $moreClass }} {{ $ringClass }}"
            style="z-index: {{ count($avatars) + 1 }}; width: {{ $size }}px; height: {{ $size }}px; margin-inline-start: {{ $offset }}px; font-size: {{ max(12, round($size * 0.27)) }}px"
        >
            <span aria-hidden="true">{{ $more }}</span>
            <span class="sr-only">and {{ rtrim($more, '+') }} more</span>
        </li>
    @endif
</ul>
