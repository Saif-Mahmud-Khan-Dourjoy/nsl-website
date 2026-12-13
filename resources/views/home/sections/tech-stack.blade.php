{{--
    06 Tech stack (deep black #0A0F16). Pill, heading, paragraph, two icon marquees in opposite directions,
    connector lines to four numbered cards (314x285, r30).
--}}
@php
    $t = config('home.tech');
    $icon = fn ($key) => Vite::asset("resources/images/tech/{$key}.svg");
@endphp
<section id="tech" aria-labelledby="tech-title" class="defer-render on-dark relative isolate overflow-hidden bg-ink pt-16 pb-20 text-[#F2F4F7] lg:pt-[82px] lg:pb-[97px]">
    {{-- Blue glow behind the icon rows --}}
    <div aria-hidden="true" class="pointer-events-none absolute top-[420px] left-1/2 -z-10 h-[420px] w-[min(1000px,120%)] -translate-x-1/2"
         style="background: radial-gradient(closest-side, rgb(27 120 190 / 0.32), rgb(27 120 190 / 0))"></div>

    <div class="px-5 text-center">
        <p class="mx-auto inline-flex items-center gap-[18px] rounded-full border border-tech-connector px-[30px] py-3 font-mono text-[13px] leading-none tracking-[0.2em] text-lime-tech uppercase sm:text-[17px] sm:tracking-[3.4px]">
            <span aria-hidden="true" class="size-2 rounded-full bg-lime-tech"></span>{{ $t['label'] }}
        </p>
        <x-heading data-reveal
            id="tech-title"
            class="mx-auto mt-3 max-w-[1000px] font-archivo text-[clamp(2.75rem,6.6vw,5.9375rem)] leading-[1.06] font-light tracking-[-0.045em] [--heading-em-tracking:-1.9px]"
        >We serve every tech<br class="hidden sm:inline"> stack, <em class="text-lime-tech">matched to the work</em></x-heading>
        <p data-reveal class="mx-auto mt-6 max-w-[812px] font-inter-tight tracking-[0.01em] text-[clamp(1.0625rem,1.6vw,1.4375rem)] leading-[1.65] text-tech-text lg:mt-[29px]">
            {{ $t['text'] }}
        </p>
    </div>

    {{-- Icon marquees --}}
    <div class="mt-12 space-y-5 lg:mt-[47px]">
        @foreach ($t['rows'] as $r => $row)
            <x-marquee :reverse="$r === 1" duration="40s" gap="22px" :repeat="2" :label="$r === 0 ? 'Languages and frameworks' : 'Data, cloud and infrastructure'">
                @foreach ($row as $key)
                    <li class="grid size-[88px] shrink-0 place-items-center rounded-[22px] border border-tech-border bg-tech-card sm:size-[112px]">
                        <img src="{{ $icon($key) }}" alt="{{ $t['names'][$key] ?? $key }}" width="42" height="42" loading="lazy" class="size-9 object-contain sm:size-[42px]">
                    </li>
                @endforeach
            </x-marquee>
        @endforeach
    </div>

    {{-- Connectors (desktop) + phase cards --}}
    <div class="relative mx-auto mt-12 max-w-[1354px] px-5 lg:mt-0 lg:px-0">
        <div aria-hidden="true" class="relative hidden h-[166px] lg:block">
            <span class="absolute top-0 left-1/2 h-[86px] w-[1.5px] -translate-x-1/2 bg-tech-connector"></span>
            <span class="absolute top-[86px] right-[12.5%] left-[12.5%] h-[1.5px] bg-tech-connector"></span>
            @foreach ([12.5, 37.5, 62.5, 87.5] as $x)
                <span class="absolute top-[86px] h-[80px] w-[1.5px] -translate-x-1/2 bg-tech-connector" style="left: {{ $x }}%"></span>
            @endforeach
        </div>

        <ol data-reveal-stagger class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4 lg:gap-[33px]" role="list">
            @foreach ($t['cards'] as $card)
                <li class="flex min-h-[285px] flex-col rounded-[30px] border border-tech-border bg-tech-card px-[30px] pt-[34px] pb-7">
                    <h3 class="flex items-baseline gap-3">
                        <span class="font-mono text-[17px] text-tech-num">{{ $card['number'] }}</span>
                        <span class="font-inter-tight text-[23px] leading-tight font-medium text-white">{{ $card['title'] }}</span>
                    </h3>
                    <ul class="mt-4 flex gap-2.5" role="list" aria-label="Tools">
                        @foreach ($card['tools'] as $tool)
                            <li class="grid size-11 place-items-center rounded-[11px] border border-[#283240] bg-tech-tile">
                                <img src="{{ $icon($tool) }}" alt="{{ $t['names'][$tool] ?? $tool }}" width="22" height="22" loading="lazy" class="size-[22px] object-contain">
                            </li>
                        @endforeach
                    </ul>
                    <p class="mt-[27px] font-mono text-[14px] tracking-[0.25em] text-tech-label uppercase">Produces</p>
                    <ul class="mt-5 flex flex-wrap gap-x-2 gap-y-[11px]" role="list">
                        @foreach ($card['produces'] as $item)
                            <li class="rounded-full border border-tech-tag px-2.5 py-[6px] font-inter text-[12px] leading-[1.25] text-tech-tag-text">{{ $item }}</li>
                        @endforeach
                    </ul>
                </li>
            @endforeach
        </ol>
    </div>
</section>
