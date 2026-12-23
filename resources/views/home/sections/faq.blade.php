{{-- 08 FAQ: heading left (390), accordion right (891), gap 60. Rows 80px, dividers navy 14%, +/- in blue. First open. --}}
@if ($faqs->isNotEmpty())
    <section id="faq" aria-labelledby="faq-title" class="defer-render bg-page px-5 pt-10 pb-16 sm:px-10 sm:pt-14 sm:pb-20 lg:pt-4 lg:pb-[84px]">
        <div class="mx-auto grid max-w-[1341px] gap-10 lg:grid-cols-[390px_1fr] lg:gap-[60px]">
            {{-- "Questions," rises from behind a mask, then "answered" draws its letters together out of a blur (app.css) --}}
            <x-heading data-reveal data-reveal-repeat
                id="faq-title"
                class="lines-rise font-archivo text-[clamp(2.75rem,4.3vw,3.875rem)] leading-[1] font-light tracking-[-2px] text-navy lg:pt-[13px] [--heading-em-tracking:-1px]"
            ><span class="line"><span class="line-in" style="--li: 0">Questions,</span></span><em class="track-in inline-block text-[1.55em] leading-[0.92]">answered</em></x-heading>

            <div x-data="{ open: 0 }" data-reveal-stagger class="border-t border-navy/14">
                @foreach ($faqs as $i => $faq)
                    <div class="border-b border-navy/14">
                        <h3>
                            <button
                                type="button"
                                id="faq-q-{{ $i }}"
                                aria-controls="faq-a-{{ $i }}"
                                @click="open = open === {{ $i }} ? null : {{ $i }}"
                                :aria-expanded="(open === {{ $i }}).toString()"
                                aria-expanded="{{ $i === 0 ? 'true' : 'false' }}"
                                class="flex min-h-20 w-full items-center justify-between gap-6 py-4 pl-1 text-left font-archivo text-[clamp(1.1875rem,1.8vw,1.625rem)] leading-tight font-medium tracking-[-0.5px] text-navy transition-colors hover:text-blue"
                            >
                                <span>{{ $faq->question }}</span>
                                <span class="relative size-4 shrink-0 text-blue" aria-hidden="true">
                                    <span class="absolute top-1/2 left-0 h-[2px] w-4 -translate-y-1/2 rounded bg-current"></span>
                                    <span @class(['absolute top-0 left-1/2 h-4 w-[2px] -translate-x-1/2 rounded bg-current transition-transform duration-300', 'scale-y-0' => $i === 0])
                                          :class="{ 'scale-y-0': open === {{ $i }} }"></span>
                                </span>
                            </button>
                        </h3>
                        <div
                            id="faq-a-{{ $i }}"
                            role="region"
                            aria-labelledby="faq-q-{{ $i }}"
                            @class(['grid transition-[grid-template-rows] duration-500 ease-out-soft', 'grid-rows-[1fr]' => $i === 0, 'grid-rows-[0fr]' => $i !== 0])
                            :class="{ 'grid-rows-[1fr]': open === {{ $i }}, 'grid-rows-[0fr]': open !== {{ $i }} }"
                        >
                            <div class="overflow-hidden" :inert="open !== {{ $i }}" @if ($i !== 0) inert @endif>
                                <p class="max-w-[830px] pr-8 pb-[25px] pl-1 font-archivo text-[16.5px] leading-[1.58] text-navy/64">{{ $faq->answer }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif
