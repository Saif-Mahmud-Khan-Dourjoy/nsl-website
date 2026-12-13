{{--
    04 Selected Products (dark, purple glow). 1440 x 1193.
    Scroll-driven: when the section reaches the top it pins; scrolling brings the products in from the
    right one by one, and the page moves on after the last one. The card scales with viewport height so the
    pinned panel fits (design size 1000x565 at x127 on tall screens); next card peeks at 47%; slide ~1.2s.
--}}
@if ($products->isNotEmpty())
    @php $count = $products->count(); @endphp
    <section
        id="products"
        aria-labelledby="products-title"
        aria-roledescription="carousel"
        x-data="productsShowcase({{ $count }})"
        class="on-dark products-stage relative bg-[#14171D] text-white"
        :style="{ '--active': active }"
        style="--active: 0"
    >
        <div
            x-ref="panel"
            class="sticky flex min-h-svh flex-col justify-center overflow-hidden pt-16 pb-24 lg:pt-[clamp(28px,4.5svh,88px)] lg:pb-[clamp(92px,10.5svh,118px)]"
            :style="{ top: stickyTop + 'px' }"
        >
            {{-- Purple glow --}}
            <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                 style="background: radial-gradient(circle at 66% 21%, rgb(162 75 255 / 0.30) 0, rgb(162 75 255 / 0.10) 17%, rgb(162 75 255 / 0) 36%), radial-gradient(ellipse at 100% 0%, rgb(162 75 255 / 0.16), rgb(162 75 255 / 0) 30%)"></div>

            <div class="relative flex flex-col gap-8 sm:flex-row sm:items-end sm:justify-between" style="padding-inline: calc(var(--start) + var(--head-l)) calc(var(--start) + var(--head-r))">
                <x-heading data-reveal
                    id="products-title"
                    class="font-archivo text-[clamp(2.75rem,4.72vw,4.25rem)] leading-[1.02] font-light tracking-[-2px] text-white [--heading-em-tracking:-1px]"
                ><span class="title-drop">Our Selected</span><br><em class="title-drop text-[1.412em] leading-[1.04]" style="--drop-delay: 0.14s">Products</em></x-heading>

                <x-pill-button :href="config('site.links.all_products')" class="w-fit sm:mb-[27px]">See all Products</x-pill-button>
            </div>

            {{-- Track --}}
            <div class="relative mt-10 lg:mt-[clamp(28px,4.5svh,92px)]">
                <div class="products-track">
                    @foreach ($products as $i => $product)
                        <div
                            @class(['product-card', 'is-active' => $i === 0])
                            :class="{ 'is-active': active === {{ $i }}, 'is-past': active > {{ $i }} }"
                            role="group"
                            aria-roledescription="slide"
                            aria-label="{{ $i + 1 }} of {{ $count }}: {{ $product->name }}"
                            :aria-hidden="(active !== {{ $i }}).toString()"
                            @click="active !== {{ $i }} && go({{ $i }})"
                        >
                            <img
                                src="{{ $product->image_url }}"
                                alt="{{ $product->name }} product screens"
                                width="1000" height="565"
                                loading="lazy" decoding="async"
                                class="size-full object-cover"
                            >
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Caption + controls --}}
            <div class="relative mt-8 flex flex-col gap-6 lg:mt-[35px] lg:flex-row lg:items-start lg:justify-between" style="padding-inline: var(--start)">
                <div class="grid max-w-[min(560px,100%)] lg:max-w-[760px]">
                    @foreach ($products as $i => $product)
                        <div
                            @class(['product-caption col-start-1 row-start-1', 'is-active' => $i === 0])
                            :class="{ 'is-active': active === {{ $i }} }"
                            :aria-hidden="(active !== {{ $i }}).toString()"
                        >
                            <h3 class="font-archivo text-[clamp(2.25rem,4.44vw,4rem)] leading-[1.06] font-light tracking-[-2px] text-white">
                                @if ($product->url)
                                    <a href="{{ $product->url }}" class="hover:text-lime" :tabindex="active === {{ $i }} ? 0 : -1">{{ $product->name }}</a>
                                @else
                                    {{ $product->name }}
                                @endif
                            </h3>
                            <p class="mt-4 font-inter text-[clamp(1rem,1.39vw,1.25rem)] leading-[1.2] text-[#E0E0E0]">{{ $product->short_description }}</p>
                        </div>
                    @endforeach
                </div>

                @if ($count > 1)
                    <div class="flex shrink-0 items-center gap-4 lg:mt-5">
                        <p class="font-mono text-sm tracking-[0.2em] whitespace-nowrap text-page/60" aria-live="polite">
                            <span x-text="pad(active + 1)">01</span> / {{ str_pad($count, 2, '0', STR_PAD_LEFT) }}
                        </p>
                        <button type="button" @click="go(active - 1)" :disabled="active === 0" disabled
                                class="grid size-11 place-items-center rounded-full border border-page/20 text-page transition hover:border-lime hover:text-lime disabled:pointer-events-none disabled:opacity-30">
                            <x-icon name="arrow-left" class="size-[18px]" /><span class="sr-only">Previous product</span>
                        </button>
                        <button type="button" @click="go(active + 1)" :disabled="active === count - 1"
                                class="grid size-11 place-items-center rounded-full border border-page/20 text-page transition hover:border-lime hover:text-lime disabled:pointer-events-none disabled:opacity-30">
                            <x-icon name="arrow-right" class="size-[18px]" /><span class="sr-only">Next product</span>
                        </button>
                    </div>
                @endif
            </div>
        </div>
    </section>
@endif
