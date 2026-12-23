{{--
    07 Client stories (light). Desktop cards 880x460 (r24, p40, gap 36) with optional portrait 320x380 (r16) and play button.
    Mobile: cards align with the heading and the next one peeks in; the photo becomes a short landscape
    banner above the quote, arrows sit beside the heading and dots show the position.
    Horizontal scroll-snap slider; video opens in a modal <dialog>.
--}}
@if ($testimonials->isNotEmpty())
    @php $many = $testimonials->count() > 1; @endphp
    <section
        id="stories"
        aria-labelledby="stories-title"
        class="defer-render bg-page pt-14 pb-12 sm:pt-16 sm:pb-20 lg:pt-[62px] lg:pb-[75px]"
        x-data="storySlider"
    >
        <div class="flex items-end justify-between gap-4 px-5 sm:px-10">
            {{-- Each line rises from behind a mask (.lines-rise in app.css) --}}
            <x-heading data-reveal data-reveal-repeat
                id="stories-title"
                class="lines-rise font-archivo text-[clamp(2.125rem,4.44vw,4rem)] leading-[0.94] font-normal tracking-normal text-navy [--heading-em-tracking:0px]"
            ><span class="line"><span class="line-in" style="--li: 0">Building with Neural Soft;</span></span><span class="line"><em class="line-in" style="--li: 1">Client Stories</em></span></x-heading>

            @if ($many)
                <div class="flex shrink-0 gap-2.5 sm:gap-3 sm:translate-y-[19px]">
                    @foreach ([['prev', 'atStart', 'arrow-long-left', 'Previous story'], ['next', 'atEnd', 'arrow-long-right', 'Next story']] as [$action, $flag, $icon, $label])
                        <button type="button" @click="{{ $action }}" :disabled="{{ $flag }}" @if ($action === 'prev') disabled @endif
                                class="grid size-11 place-items-center rounded-full bg-[#E1E7ED] text-navy transition hover:bg-[#D3DCE5] disabled:pointer-events-none disabled:bg-[#E6EBF0] disabled:text-navy/25 sm:size-[52px]">
                            <x-icon :name="$icon" stroke-width="1.4" class="size-[22px] sm:size-6" /><span class="sr-only">{{ $label }}</span>
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        <ul
            data-reveal
            x-ref="track"
            @scroll.passive="sync"
            class="scrollbar-none mt-8 flex items-start snap-x sm:items-stretch snap-mandatory scroll-px-5 gap-4 overflow-x-auto scroll-smooth px-5 pb-1 sm:mt-10 sm:scroll-px-10 sm:gap-6 sm:px-10 lg:mt-[66px]"
            role="list"
            aria-label="Client stories"
        >
            @foreach ($testimonials as $t)
                @php $embed = $t->video_embed_url; @endphp
                <li @class([
                    'flex shrink-0 snap-start flex-col rounded-[22px] bg-white p-5 sm:rounded-[24px] sm:p-10 md:min-h-[460px]',
                    $many ? 'w-[calc(100vw-56px)] sm:w-[min(880px,calc(100vw-80px))]' : 'w-full sm:w-[min(880px,calc(100vw-80px))]',
                    'md:flex-row md:gap-9' => $t->photo_url,
                    'md:max-w-[560px]' => ! $t->photo_url,
                ])>
                    @if ($t->photo_url)
                        {{-- Mobile: landscape banner first; desktop: portrait on the right (order) --}}
                        <div class="relative aspect-[16/10] w-full shrink-0 overflow-hidden rounded-[14px] bg-page sm:aspect-[16/9] md:order-2 md:aspect-[320/380] md:w-[320px] md:rounded-[16px]">
                            <img src="{{ $t->photo_url }}" alt="{{ $t->person_name }}" width="320" height="380" loading="lazy" decoding="async" class="size-full object-cover object-[50%_28%] md:object-center">
                            @if ($embed)
                                <button
                                    type="button"
                                    @click="play(@js($embed), @js($t->person_name))"
                                    class="group absolute inset-0 grid place-items-center"
                                >
                                    <span class="grid size-16 place-items-center rounded-full bg-navy/45 text-white backdrop-blur-[2px] transition duration-300 group-hover:scale-105 group-hover:bg-navy/55 md:size-[88px]">
                                        <x-icon name="play" class="ml-1 size-7 md:size-9" />
                                    </span>
                                    <span class="sr-only">Play video story from {{ $t->person_name }}</span>
                                </button>
                            @endif
                        </div>
                    @endif

                    <figure @class(['flex min-w-0 flex-1 flex-col', 'mt-5 md:mt-0' => $t->photo_url])>
                        <p class="font-archivo text-[13px] leading-[26px] font-bold tracking-[0.22em] text-blue uppercase sm:text-[17px] sm:pt-[5px]">{{ $t->company_label }}</p>
                        <blockquote class="mt-2.5 max-w-[440px] font-archivo text-[1.1875rem] leading-[1.4] tracking-[-0.3px] text-quote sm:mt-[27px] sm:text-[clamp(1.25rem,1.8vw,1.625rem)] sm:leading-[1.38] sm:tracking-[-0.52px]">
                            <p>&ldquo;{{ $t->quote }}&rdquo;</p>
                        </blockquote>
                        <figcaption class="mt-auto flex items-center gap-3 pt-6 sm:block sm:pt-10">
                            @unless ($t->photo_url)
                                <span aria-hidden="true" class="grid size-10 shrink-0 place-items-center rounded-full bg-navy font-archivo font-semibold text-lime sm:hidden">{{ mb_substr($t->person_name, 0, 1) }}</span>
                            @endunless
                            <span class="block">
                                <span class="block font-archivo text-base font-semibold text-navy sm:text-lg">{{ $t->person_name }}</span>
                                <span class="mt-0.5 block font-archivo text-[13px] leading-[1.25] text-muted sm:mt-1 sm:text-sm sm:leading-[1.15]">
                                    {{ $t->designation }}, {{ $t->company }}@if ($t->location)<span class="max-sm:before:content-['_·_'] sm:block">{{ $t->location }}</span>@endif
                                </span>
                            </span>
                        </figcaption>
                    </figure>
                </li>
            @endforeach
        </ul>

        @if ($many)
            {{-- Position dots (mobile) --}}
            <div class="mt-5 flex justify-center gap-2 sm:hidden" aria-hidden="true">
                @foreach ($testimonials as $t)
                    <span @class(['h-1.5 rounded-full transition-all duration-300', 'w-6 bg-blue' => $loop->first, 'w-1.5 bg-navy/20' => ! $loop->first])
                          :class="{ 'w-6 bg-blue': index === {{ $loop->index }}, 'w-1.5 bg-navy/20': index !== {{ $loop->index }} }"></span>
                @endforeach
            </div>
        @endif

        {{-- Video modal --}}
        <dialog
            x-ref="dialog"
            @close="stop"
            @click.self="$el.close()"
            class="m-auto w-[min(960px,calc(100vw-32px))] overflow-visible rounded-[20px] bg-transparent p-0 backdrop:bg-navy/80 backdrop:backdrop-blur-sm"
            aria-label="Video story"
        >
            <div class="relative aspect-video overflow-hidden rounded-[20px] bg-black">
                <template x-if="video">
                    <iframe :src="video" :title="videoTitle" class="size-full" allow="autoplay; encrypted-media; picture-in-picture; fullscreen" allowfullscreen></iframe>
                </template>
            </div>
            <button type="button" @click="$refs.dialog.close()" class="absolute -top-14 right-0 grid size-11 place-items-center rounded-full bg-white text-navy transition hover:bg-lime" autofocus>
                <x-icon name="close" /><span class="sr-only">Close video</span>
            </button>
        </dialog>
    </section>
@endif
