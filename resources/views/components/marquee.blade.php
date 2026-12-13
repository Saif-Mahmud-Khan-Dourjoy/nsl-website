@props([
    'duration' => '30s',
    'reverse' => false,
    'gap' => '70px',
    'repeat' => 1,          // copies of the slot inside each half, to fill wide screens
    'label' => null,
])
{{--
    Infinite linear marquee (CSS keyframes). The track holds two identical halves and slides by -50%.
    The second half is inert and hidden from assistive tech. Pauses on hover/focus; stops under prefers-reduced-motion.
    Slot content should be <li> elements.
--}}
<div
    {{ $attributes->class(['marquee relative overflow-hidden scrollbar-none']) }}
    @if ($label) role="region" aria-label="{{ $label }}" @endif
>
    <div
        class="marquee-track flex w-max {{ $reverse ? 'animate-marquee-reverse' : 'animate-marquee' }}"
        style="--marquee-duration: {{ $duration }}"
    >
        @foreach ([false, true] as $isCopy)
            <ul
                class="flex shrink-0 items-center"
                style="gap: {{ $gap }}; padding-inline-end: {{ $gap }}"
                @if ($isCopy) aria-hidden="true" inert @endif
            >
                @for ($i = 0; $i < $repeat; $i++)
                    {{ $slot }}
                @endfor
            </ul>
        @endforeach
    </div>
</div>
