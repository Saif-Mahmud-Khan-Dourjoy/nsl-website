{{--
    06 Tech stack (deep black #0A0F16). Pill, heading, paragraph, two icon marquees in opposite directions,
    connector lines to the numbered phase cards (314x285, r30).
    Technologies and phase cards come from the admin ($technologies, $phases from HomeController).
    Each row and the cards hide themselves when empty.
--}}
@php
    $rows = collect([1 => 'Languages and frameworks', 2 => 'Data, cloud and infrastructure'])
        ->map(fn ($label, $row) => ['label' => $label, 'items' => $technologies->where('row', $row)->values()])
        ->filter(fn ($row) => $row['items']->isNotEmpty());
    // Up to four cards share a row on desktop; the connectors join the row's cards to the icons above.
    $cols = min(max($phases->count(), 1), 4);
@endphp
<section id="tech" aria-labelledby="tech-title" class="defer-render on-dark relative isolate overflow-hidden bg-ink pt-16 pb-20 text-[#F2F4F7] lg:pt-[82px] lg:pb-[97px]">
    {{-- Blue glow behind the icon rows --}}
    <div aria-hidden="true" class="pointer-events-none absolute top-[420px] left-1/2 -z-10 h-[420px] w-[min(1000px,120%)] -translate-x-1/2"
         style="background: radial-gradient(closest-side, rgb(27 120 190 / 0.32), rgb(27 120 190 / 0))"></div>

    <div class="px-5 text-center">
        <p class="mx-auto inline-flex items-center gap-[18px] rounded-full border border-tech-connector px-[30px] py-3 font-mono text-[13px] leading-none tracking-[0.2em] text-lime-tech uppercase sm:text-[17px] sm:tracking-[3.4px]">
            <span aria-hidden="true" class="size-2 rounded-full bg-lime-tech"></span>{{ $techCopy['label'] }}
        </p>
        {{-- "We serve every tech stack," wipes in word by word, then the lime part is typed (js/components/type-heading.js) --}}
        <x-heading
            id="tech-title"
            x-data="typeHeading({ part: 'em', after: 1100 })"
            class="mx-auto mt-3 max-w-[1000px] font-archivo text-[clamp(2.75rem,6.6vw,5.9375rem)] leading-[1.06] font-light tracking-[-0.045em] [--heading-em-tracking:-1.9px]"
        >We serve every tech<br class="hidden sm:inline"> stack, <em class="text-lime-tech">matched to the work</em></x-heading>
        <p data-reveal class="mx-auto mt-6 max-w-[812px] font-inter-tight tracking-[0.01em] text-[clamp(1.0625rem,1.6vw,1.4375rem)] leading-[1.65] text-tech-text lg:mt-[29px]">
            {{ $techCopy['text'] }}
        </p>
    </div>

    {{-- Icon marquees: each half repeats the row until it is about 16 icons long, so wide screens stay filled --}}
    @if ($rows->isNotEmpty())
        <div class="mt-12 space-y-5 lg:mt-[47px]">
            @foreach ($rows->values() as $r => $row)
                <x-marquee :reverse="$r === 1" duration="40s" gap="22px" :repeat="(int) ceil(16 / $row['items']->count())" :label="$row['label']">
                    @foreach ($row['items'] as $technology)
                        <li class="grid size-[88px] shrink-0 place-items-center rounded-[22px] border border-tech-border bg-tech-card sm:size-[112px]">
                            <img src="{{ $technology->icon_url }}" alt="{{ $technology->name }}" width="42" height="42" loading="lazy" class="size-9 object-contain sm:size-[42px]">
                        </li>
                    @endforeach
                </x-marquee>
            @endforeach
        </div>
    @endif

    {{-- Connectors (desktop) + phase cards. When the cards come into view the connectors draw, then each card flies in from its own side (.tech-flow in app.css) --}}
    @if ($phases->isNotEmpty())
    <div class="tech-flow relative mx-auto mt-12 max-w-[1354px] px-5 lg:mt-0 lg:px-0" style="--cols: {{ $cols }}">
        @php
            // Drop positions (% of the width), one above each card. A drop in the exact centre (odd count)
            // continues the trunk straight down; the others branch off it with rounded bends (.tech-tree in app.css).
            $edge = 50 / $cols;
            $drops = collect(range(0, $cols - 1))->map(fn ($i) => $edge * (2 * $i + 1));
            $sides = ['l' => $drops->filter(fn ($x) => $x < 50), 'r' => $drops->filter(fn ($x) => $x > 50)];
            $straight = $cols % 2 === 1;
        @endphp
        <div aria-hidden="true" class="tech-tree relative hidden h-[166px] lg:block">
            {{-- Trunk and its fork as one drawing: two paths over the same trunk, curving off left and right
                 (r 22, bar line centred at y 86.75), so the trunk is a single crisp line --}}
            <svg class="c-root" width="46" height="88" viewBox="0 0 46 88" fill="none">
                @if ($sides['l']->isNotEmpty())
                    <path d="M23 0V64.75A22 22 0 0 1 1 86.75" pathLength="1" />
                @endif
                @if ($sides['r']->isNotEmpty())
                    <path d="M23 0V64.75A22 22 0 0 0 45 86.75" pathLength="1" />
                @endif
                @if ($straight)
                    <path d="M23 0V88" pathLength="1" />
                @endif
            </svg>
            @if ($straight)
                <span class="c-drop" style="left: 50%"></span>
            @endif
            @foreach ($sides as $side => $xs)
                @if ($xs->isNotEmpty())
                    <span class="c-side c-side-{{ $side }}">
                        @foreach ($xs as $x)
                            <span class="c-branch" style="--x: {{ $x }}%"></span>
                        @endforeach
                    </span>
                @endif
            @endforeach
        </div>

        <ol @class(['grid gap-5 lg:grid-cols-[repeat(var(--cols),minmax(0,1fr))] lg:gap-[33px]', 'sm:grid-cols-2' => $phases->count() > 1]) role="list">
            @foreach ($phases as $card)
                <li data-reveal data-reveal-repeat class="tech-card flex min-h-[285px] flex-col rounded-[30px] border border-tech-border bg-tech-card px-[30px] pt-[34px] pb-7">
                    <h3 class="flex items-baseline gap-3">
                        <span class="font-mono text-[17px] text-tech-num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="font-inter-tight text-[23px] leading-tight font-medium text-white">{{ $card->title }}</span>
                    </h3>
                    @if ($card->technologies->isNotEmpty())
                        <ul class="mt-4 flex flex-wrap gap-2.5" role="list" aria-label="Tools">
                            @foreach ($card->technologies as $tool)
                                <li class="grid size-11 place-items-center rounded-[11px] border border-[#283240] bg-tech-tile">
                                    <img src="{{ $tool->icon_url }}" alt="{{ $tool->name }}" width="22" height="22" loading="lazy" class="size-[22px] object-contain">
                                </li>
                            @endforeach
                        </ul>
                    @endif
                    <p class="mt-[27px] font-mono text-[14px] tracking-[0.25em] text-tech-label uppercase">Produces</p>
                    <ul class="mt-5 flex flex-wrap gap-x-2 gap-y-[11px]" role="list">
                        @foreach ($card->produces as $item)
                            <li class="rounded-full border border-tech-tag px-2.5 py-[6px] font-inter text-[12px] leading-[1.25] text-tech-tag-text">{{ $item }}</li>
                        @endforeach
                    </ul>
                </li>
            @endforeach
        </ol>
    </div>
    @endif
</section>
