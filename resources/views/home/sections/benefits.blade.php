{{--
    05 Benefits bento (light). Content 1360. Cards r22, p32, border navy 8%.
    Row 1: plans 554x400 | revisions 784x466 (hangs 66px under row 2). Row 2: lifetime 439x380 | skills + team 899x380.
--}}
@php
    $b = config('home.benefits');
    $img = fn ($path) => Vite::asset('resources/images/'.$path);
    $card = 'relative overflow-hidden rounded-[22px] border border-navy/8 p-6 sm:p-8';
    $title = 'font-archivo text-[clamp(1.375rem,1.8vw,1.625rem)] leading-tight font-semibold tracking-[-0.83px] text-navy';
    $text = 'font-archivo text-base leading-normal text-navy/62';
@endphp
<section id="benefits" aria-labelledby="benefits-title" class="defer-render bg-page px-5 pt-16 pb-20 sm:px-8 lg:px-10 lg:pt-[58px] lg:pb-[125px]">
    <x-heading data-reveal
        id="benefits-title"
        class="text-center font-archivo text-[clamp(2.75rem,5vw,4.5rem)] leading-[1.03] font-light tracking-[-3.02px] text-navy [--heading-em-tracking:-1.5px]"
    >Unmatched <em class="text-blue">benefits</em><br> for <em class="text-lime-deep">your</em> success</x-heading>

    <div class="mx-auto mt-12 flex max-w-[1361px] flex-col gap-[23px] lg:mt-[62px]">
        {{-- Row 1 --}}
        <div data-reveal-stagger class="grid gap-[23px] lg:grid-cols-[554fr_784fr] lg:items-start">
            {{-- Flexible engagement plans --}}
            <article
                class="{{ $card }} min-h-[400px] lg:h-[400px]"
                style="background: linear-gradient(160deg, #E7EFF7 0%, #DDE9F3 45%, #D3E4C6 100%)"
                x-data="{ tab: 'monthly' }"
            >
                <h3 class="{{ $title }}">{{ $b['plans']['title'] }}</h3>
                <p class="mt-1 {{ $text }}">{{ $b['plans']['subtitle'] }}</p>

                <div class="relative z-10 mt-4 flex flex-wrap gap-2.5" role="tablist" aria-label="Billing period">
                    @foreach ($b['plans']['tabs'] as $key => $plan)
                        <button
                            type="button"
                            role="tab"
                            id="plan-tab-{{ $key }}"
                            aria-controls="plan-panel-{{ $key }}"
                            @click="tab = '{{ $key }}'"
                            @keydown.right.prevent="$el.nextElementSibling?.click(); $el.nextElementSibling?.focus()"
                            @keydown.left.prevent="$el.previousElementSibling?.click(); $el.previousElementSibling?.focus()"
                            :aria-selected="(tab === '{{ $key }}').toString()"
                            :tabindex="tab === '{{ $key }}' ? 0 : -1"
                            @if ($loop->first) aria-selected="true" @else aria-selected="false" tabindex="-1" @endif
                            class="rounded-full border px-[18px] py-2.5 font-archivo text-[15px] leading-none transition-colors"
                            :class="tab === '{{ $key }}' ? 'border-navy bg-navy text-white' : 'border-navy/10 bg-white/80 text-navy hover:bg-white'"
                        >{{ $plan['label'] }}</button>
                    @endforeach
                </div>

                @foreach ($b['plans']['tabs'] as $key => $plan)
                    <div
                        id="plan-panel-{{ $key }}"
                        role="tabpanel"
                        aria-labelledby="plan-tab-{{ $key }}"
                        x-show="tab === '{{ $key }}'"
                        @unless ($loop->first) x-cloak @endunless
                        class="relative z-10 mt-[22px]"
                    >
                    <ul class="space-y-[9px] font-archivo text-base text-navy/80" role="list">
                        @foreach ($plan['bullets'] as $bullet)
                            <li class="flex items-center gap-3">
                                <span aria-hidden="true" class="size-2 rounded-full {{ $loop->first ? 'bg-lime' : 'bg-blue' }}"></span>{{ $bullet }}
                            </li>
                        @endforeach
                    </ul>
                    </div>
                @endforeach

                {{-- Layered plan cards (CSS illustration; not exported from Figma) --}}
                <div aria-hidden="true" class="pointer-events-none absolute right-0 bottom-0 h-[250px] w-[400px] max-w-[85%] max-sm:opacity-70">
                    <div class="absolute right-[-60px] bottom-[30px] h-[195px] w-[330px] -rotate-[15deg] rounded-[22px] shadow-[0_20px_40px_-20px_rgb(14_22_32/0.3)]"
                         style="background: linear-gradient(135deg, #8CC63F 0%, #4FA26A 45%, #1B78BE 100%)"></div>
                    <div class="absolute bottom-[-46px] left-[18px] h-[205px] w-[318px] -rotate-[15deg] rounded-[22px] border border-white/70 bg-white/55 shadow-[0_30px_60px_-25px_rgb(14_22_32/0.35)] backdrop-blur-md">
                        <div class="absolute top-[78px] left-[26px] h-[30px] w-[42px] rounded-md bg-lime/55"></div>
                        <div class="absolute top-[48px] left-[100px] h-[22px] w-[30px] rounded bg-white/70 blur-[2px]"></div>
                        <div class="absolute bottom-[54px] left-[150px] font-mono text-[11px] tracking-[0.3em] text-navy/20 blur-[1.5px]">3456 7890 4528</div>
                    </div>
                </div>
            </article>

            {{-- Unlimited revisions --}}
            <article
                class="{{ $card }} flex flex-col !pr-0 !pb-0 lg:mb-[-66px] lg:h-[466px]"
                style="background: linear-gradient(135deg, #E9F1F8 0%, #D6E7F5 100%)"
            >
                <h3 class="{{ $title }}">{{ $b['revisions']['title'] }}</h3>
                <p class="mt-[13px] pr-6 {{ $text }}">{{ $b['revisions']['text'] }}</p>

                <div class="mt-[30px] flex-1 rounded-tl-[14px] bg-navy text-white shadow-[0_20px_50px_-20px_rgb(14_22_32/0.5)]">
                    <div class="flex items-center justify-between border-b border-white/8 py-[21px] pr-[14px] pl-[20px]">
                        <p class="flex items-center gap-2.5 font-archivo text-base font-semibold">
                            <span class="text-lime" aria-hidden="true">#</span>{{ $b['revisions']['channel'] }}
                        </p>
                        <span class="font-mono text-[11px] text-white/45">{{ $b['revisions']['replies'] }}</span>
                    </div>
                    <ul class="space-y-[7px] px-[20px] pt-[13px] pb-8" role="list">
                        @foreach ($b['revisions']['messages'] as $m)
                            <li class="flex items-start gap-3">
                                <img src="{{ $img($m['avatar']) }}" alt="" width="34" height="34" loading="lazy" class="mt-0.5 size-[34px] rounded-full object-cover">
                                <div class="min-w-0">
                                    <p class="flex items-baseline gap-2">
                                        <span class="font-archivo text-[15px] font-semibold">{{ $m['name'] }}</span>
                                        <span class="font-mono text-[11px] text-white/45">{{ $m['time'] }}</span>
                                    </p>
                                    <p class="font-archivo text-[15px] leading-[1.3] text-white/85">{{ $m['text'] }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </article>
        </div>

        {{-- Row 2 --}}
        <div class="relative z-10 grid gap-[23px] lg:grid-cols-[minmax(0,380px)_1fr] xl:grid-cols-[439fr_899fr]">
            {{-- Lifetime support --}}
            <article class="{{ $card }} flex min-h-[380px] flex-col bg-lime !pr-0 !pb-0 xl:h-[380px]">
                <h3 class="{{ $title }}">{{ $b['lifetime']['title'] }}</h3>
                <p class="mt-[13px] max-w-[310px] font-archivo text-base leading-normal text-navy/80">{{ $b['lifetime']['text'] }}</p>

                <div class="relative mt-auto h-[190px] overflow-hidden rounded-tl-[14px] bg-navy">
                    <div class="absolute inset-x-0 top-0 animate-scroll-up [--scroll-duration:9s]">
                        @foreach ([false, true] as $copy)
                            <ul class="space-y-[14px] px-[20px] pt-[14px] pb-0" @if ($copy) aria-hidden="true" @endif role="list">
                                @foreach (array_merge($b['lifetime']['checklist'], $b['lifetime']['checklist']) as $item)
                                    <li class="flex items-center gap-3.5 font-archivo text-base text-white">
                                        <span class="grid size-5 place-items-center rounded-full bg-lime/25 text-lime" aria-hidden="true"><x-icon name="check" class="size-3" /></span>
                                        {{ $item }}
                                    </li>
                                @endforeach
                            </ul>
                        @endforeach
                    </div>
                    <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 h-10 bg-gradient-to-t from-navy to-transparent"></div>
                </div>
            </article>

            {{-- Diverse skill set + Hand-picked team --}}
            <article
                class="{{ $card }} grid gap-8 xl:h-[380px] xl:grid-cols-[468fr_335fr] xl:gap-[29px]"
                style="background: linear-gradient(135deg, #EAF1F7 0%, #DCE9F4 100%)"
                aria-labelledby="skills-title"
            >
                <div class="rounded-[16px] bg-white p-5 shadow-[0_12px_32px_-12px_rgb(14_22_32/0.18)] sm:px-[21px] sm:pt-[22px] sm:pb-3">
                    <h3 id="skills-title" class="font-archivo text-2xl font-semibold tracking-[-0.6px] text-navy">{{ $b['skills']['title'] }}</h3>
                    <ul class="mt-5 space-y-[18px]" role="list">
                        @foreach ($b['skills']['people'] as $p)
                            <li class="flex items-center gap-4">
                                <img src="{{ $img($p['avatar']) }}" alt="" width="38" height="38" loading="lazy" class="size-[38px] shrink-0 rounded-full object-cover">
                                <div class="min-w-0 flex-1 leading-tight whitespace-nowrap">
                                    <p class="font-archivo text-[15px] font-medium text-navy">{{ $p['name'] }}</p>
                                    <p class="font-archivo text-[14px] text-muted">{{ $p['role'] }}</p>
                                </div>
                                <ul class="hidden flex-wrap justify-end gap-1.5 sm:flex" role="list" aria-label="Skills">
                                    @foreach ($p['tags'] as $tag)
                                        <li class="rounded-[4px] bg-page px-2 py-1 font-archivo text-[12px] leading-none whitespace-nowrap text-navy/75">{{ $tag }}</li>
                                    @endforeach
                                </ul>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="pt-[2px]">
                    <h3 class="{{ $title }}">{{ $b['team']['title'] }}</h3>
                    <p class="mt-[13px] {{ $text }}">{{ $b['team']['text'] }}</p>
                    <x-avatar-stack
                        class="mt-8"
                        :size="50"
                        :overlap="0.24"
                        :more="$b['team']['more']"
                        ring-class="ring-2 ring-[#E3EDF6]"
                        :avatars="array_map(fn ($a) => ['src' => $img($a), 'alt' => ''], $b['team']['avatars'])"
                    />
                </div>
            </article>
        </div>
    </div>
</section>
