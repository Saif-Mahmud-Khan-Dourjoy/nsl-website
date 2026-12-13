@props([
    'href' => null,
    'as' => null,
    'variant' => 'lime',   // lime | lime-light
])
{{-- Lime pill with a white circular arrow ("Book a Call", "See all Products"). 56px tall, padding 26 / 10, gap 12, arrow circle 38. --}}
@php
    $tag = $as ?? ($href ? 'a' : 'button');
    $bg = $variant === 'lime-light' ? 'bg-lime-light' : 'bg-lime';
@endphp
<{{ $tag }}
    @if ($tag === 'a') href="{{ $href }}" @endif
    @if ($tag === 'button') type="{{ $attributes->get('type', 'button') }}" @endif
    {{ $attributes->except('type')->class([
        'group inline-flex h-14 shrink-0 items-center gap-3 rounded-full pr-2.5 pl-[26px]',
        'font-manrope text-lg font-semibold tracking-[-0.01em] text-on-lime sm:text-xl',
        'transition-[background-color,box-shadow] duration-300 hover:shadow-[0_8px_30px_-8px_rgb(140_198_63/0.65)] hover:brightness-105',
        $bg,
    ]) }}
>
    <span>{{ $slot }}</span>
    <span class="grid size-[38px] place-items-center rounded-full bg-white text-navy">
        <x-icon name="arrow-right" class="size-[18px] transition-transform duration-300 group-hover:translate-x-0.5" />
    </span>
</{{ $tag }}>
