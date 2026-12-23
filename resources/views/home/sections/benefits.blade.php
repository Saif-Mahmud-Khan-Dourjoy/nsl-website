{{--
    05 Benefits bento (light). Content 1360. Cards r22, p32, border navy 8%.
    Row 1: plans 554x400 | revisions 784x400 (same height). Row 2: lifetime 439x380 | skills + team 899x380.
--}}
@php
    $b = config('home.benefits');
    $img = fn ($path) => Vite::asset('resources/images/'.$path);
    $card = 'relative overflow-hidden rounded-[22px] border border-navy/8 p-6 sm:p-8';
    $title = 'font-archivo text-[clamp(1.375rem,1.8vw,1.625rem)] leading-tight font-semibold tracking-[-0.83px] text-navy';
    $text = 'font-archivo text-base leading-normal text-navy/62';
@endphp
<section id="benefits" aria-labelledby="benefits-title" class="defer-render bg-page px-5 pt-16 pb-20 sm:px-8 lg:px-10 lg:pt-[58px] lg:pb-[125px]">
    {{-- Typed out letter by letter with a travelling caret when it scrolls into view (js/components/type-heading.js) --}}
    <x-heading
        id="benefits-title"
        x-data="typeHeading"
        class="text-center font-archivo text-[clamp(2.75rem,5vw,4.5rem)] leading-[1.03] font-light tracking-[-3.02px] text-navy [--heading-em-tracking:-1.5px]"
    >Unmatched <em class="text-blue">benefits</em><br> for <em class="text-lime-deep">your</em> success</x-heading>

    <div class="mx-auto mt-12 flex max-w-[1361px] flex-col gap-[23px] lg:mt-[62px]">
        {{-- Row 1 --}}
        <div data-reveal-stagger class="grid gap-[23px] lg:grid-cols-[554fr_784fr]">
            {{-- Flexible engagement plans --}}
            <article
                class="{{ $card }} min-h-[400px] lg:h-[400px]"
                style="background: linear-gradient(160deg, #E7EFF7 0%, #DDE9F3 45%, #D3E4C6 100%)"
                x-data="planTabs('{{ array_key_first($b['plans']['tabs']) }}')"
            >
                <h3 class="{{ $title }}">{{ $b['plans']['title'] }}</h3>
                <p class="mt-1 {{ $text }}">{{ $b['plans']['subtitle'] }}</p>

                <div x-ref="tabs" class="relative z-10 mt-4 flex flex-wrap gap-2.5" role="tablist" aria-label="Billing period">
                    {{-- Sliding pill behind the selected tab --}}
                    <span aria-hidden="true" class="pointer-events-none absolute top-0 left-0 rounded-full bg-navy transition-all duration-[400ms] ease-[cubic-bezier(0.65,0,0.35,1)]" :style="pill"></span>
                    @foreach ($b['plans']['tabs'] as $key => $plan)
                        <button
                            type="button"
                            role="tab"
                            id="plan-tab-{{ $key }}"
                            aria-controls="plan-panel-{{ $key }}"
                            data-tab="{{ $key }}"
                            @click="select('{{ $key }}', $el)"
                            @keydown.right.prevent="$el.nextElementSibling?.click(); $el.nextElementSibling?.focus()"
                            @keydown.left.prevent="$el.previousElementSibling?.click(); $el.previousElementSibling?.focus()"
                            :aria-selected="(tab === '{{ $key }}').toString()"
                            :tabindex="tab === '{{ $key }}' ? 0 : -1"
                            @if ($loop->first) aria-selected="true" @else aria-selected="false" tabindex="-1" @endif
                            @class(['relative rounded-full border px-[18px] py-2.5 font-archivo text-[15px] leading-none transition-colors duration-[400ms]', 'border-navy bg-navy text-white' => $loop->first, 'border-navy/10 bg-white/80 text-navy hover:bg-white' => ! $loop->first])
                            :class="{ 'border-navy text-white': tab === '{{ $key }}', 'bg-navy': tab === '{{ $key }}' && !pill.width, 'border-navy/10 bg-white/80 text-navy hover:bg-white': tab !== '{{ $key }}' }"
                        >{{ $plan['label'] }}</button>
                    @endforeach
                </div>

                {{-- Panels share one grid cell so the old list can fade out while the new one comes in --}}
                <div class="relative z-10 mt-[22px] grid">
                    @foreach ($b['plans']['tabs'] as $key => $plan)
                        <div
                            id="plan-panel-{{ $key }}"
                            role="tabpanel"
                            aria-labelledby="plan-tab-{{ $key }}"
                            x-show="tab === '{{ $key }}'"
                            x-transition:enter="transition duration-500 ease-out delay-100"
                            x-transition:enter-start="opacity-0 translate-y-2"
                            x-transition:enter-end="opacity-100 translate-y-0"
                            x-transition:leave="transition duration-200 ease-in"
                            x-transition:leave-start="opacity-100 translate-y-0"
                            x-transition:leave-end="opacity-0 -translate-y-2"
                            @unless ($loop->first) x-cloak @endunless
                            class="col-start-1 row-start-1"
                        >
                            <ul class="space-y-[9px] font-archivo text-base text-navy/80" role="list">
                                @foreach ($plan['bullets'] as $bullet)
                                    {{-- Bullets rise in one by one each time the panel is shown (.plan-bullet in app.css) --}}
                                    <li class="plan-bullet flex items-center gap-3" style="--i: {{ $loop->index }}">
                                        <span aria-hidden="true" class="size-2 rounded-full {{ $loop->first ? 'bg-lime' : 'bg-blue' }}"></span>{{ $bullet }}
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach
                </div>

                {{-- Layered plan cards (CSS illustration; not exported from Figma) --}}
                <div aria-hidden="true" class="pointer-events-none absolute right-0 bottom-0 h-[250px] w-[400px] max-w-[85%] max-sm:opacity-70"
                     :class="changes && (changes % 2 ? 'plan-nudge-a' : 'plan-nudge-b')">
                    <div class="absolute right-[-60px] bottom-[30px] h-[195px] w-[330px] -rotate-[15deg] rounded-[22px] shadow-[0_20px_40px_-20px_rgb(14_22_32/0.3)]"
                         style="background: linear-gradient(135deg, #8CC63F 0%, #4FA26A 45%, #1B78BE 100%)"></div>
                    <div class="absolute bottom-[-46px] left-[18px] h-[205px] w-[318px] -rotate-[15deg] rounded-[22px] border border-white/70 bg-white/55 shadow-[0_30px_60px_-25px_rgb(14_22_32/0.35)] backdrop-blur-md">
                        <div class="absolute top-[78px] left-[26px] h-[30px] w-[42px] rounded-md bg-lime/55"></div>
                        <div class="absolute top-[48px] left-[100px] h-[22px] w-[30px] rounded bg-white/70 blur-[2px]"></div>
                        <div class="absolute bottom-[54px] left-[150px] font-mono text-[11px] tracking-[0.3em] text-navy/20 blur-[1.5px]">3456 7890 4528</div>
                    </div>
                </div>
            </article>

            {{-- Collaborative development --}}
            <article
                class="{{ $card }} flex min-h-[400px] flex-col !pr-0 lg:h-[400px]"
                style="background: linear-gradient(135deg, #E9F1F8 0%, #D6E7F5 100%)"
            >
                <h3 class="{{ $title }}">{{ $b['revisions']['title'] }}</h3>
                <p class="mt-[13px] max-w-[470px] pr-6 {{ $text }}">{{ $b['revisions']['text'] }}</p>

                {{-- Fixed-height window: the thread is clipped at the bottom rather than stretching the card --}}
                <div class="mt-5 min-h-0 flex-1 overflow-hidden rounded-l-[14px] border-b-[3px] border-blue bg-navy text-white shadow-[0_20px_50px_-20px_rgb(14_22_32/0.5)]">
                    <div class="flex items-center justify-between border-b border-white/8 py-4 pr-[14px] pl-[20px]">
                        <p class="flex items-center gap-2.5 font-archivo text-base font-semibold">
                            <span class="text-lime" aria-hidden="true">#</span>{{ $b['revisions']['channel'] }}
                        </p>
                        <span class="font-mono text-[11px] text-white/45">{{ $b['revisions']['replies'] }}</span>
                    </div>
                    {{-- Plays like a live chat: "typing…", then each message types out (js/components/chat-typing.js) --}}
                    <ul class="space-y-[7px] px-[20px] pt-[13px] pb-4 transition-opacity duration-500" role="list" x-data="chatTyping">
                        @foreach ($b['revisions']['messages'] as $m)
                            <li class="chat-message flex items-start gap-3" data-message>
                                <img src="{{ $img($m['avatar']) }}" alt="" width="34" height="34" loading="lazy" class="mt-0.5 size-[34px] rounded-full object-cover">
                                <div class="min-w-0">
                                    <p class="flex items-baseline gap-2">
                                        <span class="font-archivo text-[15px] font-semibold">{{ $m['name'] }}</span>
                                        <span class="font-mono text-[11px] text-white/45">{{ $m['time'] }}</span>
                                    </p>
                                    <p class="relative font-archivo text-[15px] leading-[1.3] text-white/85">
                                        <span data-text>{{ $m['text'] }}</span>
                                        <span class="chat-typing" aria-hidden="true"><i></i><i></i><i></i></span>
                                    </p>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </article>
        </div>

        {{-- Row 2 --}}
        <div class="relative z-10 grid gap-[23px] lg:grid-cols-[minmax(0,380px)_1fr] xl:grid-cols-[439fr_899fr]">
            {{-- Post launch support --}}
            <article class="{{ $card }} flex min-h-[380px] flex-col bg-lime !pr-0 !pb-0 xl:h-[380px]">
                <h3 class="{{ $title }}">{{ $b['lifetime']['title'] }}</h3>
                <p class="mt-[13px] max-w-[310px] font-archivo text-base leading-normal text-navy/80">{{ $b['lifetime']['text'] }}</p>

                <div class="relative mt-auto h-[165px] overflow-hidden rounded-tl-[14px] bg-navy">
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

            {{-- Multidisciplinary expertise + Dedicated project team --}}
            <article
                class="{{ $card }} grid items-start gap-8 xl:h-[380px] xl:grid-cols-[23fr_17fr] xl:gap-[29px]"
                style="background: linear-gradient(135deg, #EAF1F7 0%, #DCE9F4 100%)"
                aria-labelledby="skills-title"
            >
                <div class="rounded-[16px] bg-white p-5 shadow-[0_12px_32px_-12px_rgb(14_22_32/0.18)] sm:px-[21px] sm:pt-[20px] sm:pb-[18px]">
                    <h3 id="skills-title" class="font-archivo text-xl font-semibold tracking-[-0.5px] text-navy">{{ $b['skills']['title'] }}</h3>
                    <ul class="mt-4 space-y-3.5" role="list">
                        @foreach ($b['skills']['disciplines'] as $p)
                            {{-- Tags stay on the right; a long role wraps under the name instead of pushing the tags down --}}
                            <li class="flex items-center gap-3">
                                <span aria-hidden="true" class="grid size-[34px] shrink-0 place-items-center rounded-full bg-blue/10 text-blue"><x-icon :name="$p['icon']" class="size-4" /></span>
                                <div class="min-w-0 flex-1 leading-tight">
                                    <p class="font-archivo text-[14px] font-medium text-navy">{{ $p['name'] }}</p>
                                    <p class="font-archivo text-[13px] text-muted">{{ $p['role'] }}</p>
                                </div>
                                <ul class="hidden shrink-0 gap-1.5 sm:flex" role="list" aria-label="Skills">
                                    @foreach ($p['tags'] as $tag)
                                        <li class="rounded-[4px] bg-page px-1.5 py-1 font-archivo text-[11px] leading-none whitespace-nowrap text-navy/75">{{ $tag }}</li>
                                    @endforeach
                                </ul>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="pt-[2px]">
                    <h3 class="{{ $title }}">{{ $b['team']['title'] }}</h3>
                    <p class="mt-[13px] {{ $text }}">{{ $b['team']['text'] }}</p>
                    <ul class="mt-8 flex flex-wrap gap-2" role="list" aria-label="Team roles">
                        @foreach ($b['team']['roles'] as $role)
                            <li class="flex items-center gap-2 rounded-full border border-navy/10 bg-white/80 px-4 py-2 font-archivo text-[15px] leading-none text-navy">
                                <span aria-hidden="true" class="size-2 rounded-full {{ $loop->first ? 'bg-lime' : 'bg-blue' }}"></span>{{ $role }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            </article>
        </div>
    </div>
</section>
