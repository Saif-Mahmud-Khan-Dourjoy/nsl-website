{{--
    04 Selected Products (dark, purple glow).
    One product at a time: the image on the left, its name and description on the right (stacked on phones).
    Scroll-driven: when the section reaches the top it pins; scrolling brings the next product in from the
    right while the current one moves off to the left, and the page moves on after the last one.
    No arrows or counter; dots under the image show the position and jump to a product. Layout changed from
    the Figma frame on the client's request.
--}}
@if ($products->isNotEmpty())
    @php $count = $products->count(); @endphp
    <section
        id="products"
        aria-labelledby="products-title"
        aria-roledescription="carousel"
        x-data="productsShowcase({{ $count }})"
        class="on-dark products-stage relative bg-[#14171D] text-white"
    >
        <div
            x-ref="panel"
            class="sticky flex min-h-svh flex-col justify-center overflow-hidden py-16 lg:py-[clamp(40px,7svh,96px)]"
            :style="{ top: stickyTop + 'px' }"
        >
            {{-- Purple glow --}}
            <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                 style="background: radial-gradient(circle at 66% 21%, rgb(162 75 255 / 0.30) 0, rgb(162 75 255 / 0.10) 17%, rgb(162 75 255 / 0) 36%), radial-gradient(ellipse at 100% 0%, rgb(162 75 255 / 0.16), rgb(162 75 255 / 0) 30%)"></div>

            <div class="relative flex flex-col gap-8 sm:flex-row sm:items-end sm:justify-between" style="padding-inline: calc(var(--start) + var(--head-l)) calc(var(--start) + var(--head-r))">
                <x-heading data-reveal data-reveal-repeat
                    id="products-title"
                    class="font-archivo text-[clamp(2.75rem,4.72vw,4.25rem)] leading-[1.02] font-light tracking-[-2px] text-white [--heading-em-tracking:-1px]"
                ><span class="title-drop">Our Selected</span><br><em class="title-drop text-[1.412em] leading-[1.04]" style="--drop-delay: 0.14s">Products</em></x-heading>

                <x-pill-button :href="config('site.links.all_products')" class="w-fit sm:mb-[27px]">See all Products</x-pill-button>
            </div>

            {{-- Slides: all share one grid cell; only the active one is shown --}}
            <div class="product-slides relative mt-10 lg:mt-[clamp(32px,6svh,88px)]" style="padding-inline: var(--start)">
                @foreach ($products as $i => $product)
                    <article
                        @class(['product-slide', 'is-active' => $i === 0])
                        :class="{ 'is-active': active === {{ $i }}, 'is-past': active > {{ $i }} }"
                        role="group"
                        aria-roledescription="slide"
                        aria-label="{{ $i + 1 }} of {{ $count }}: {{ $product->name }}"
                        @if ($i > 0) aria-hidden="true" @endif
                        :aria-hidden="(active !== {{ $i }}).toString()"
                    >
                        <div class="product-media">
                            <img
                                src="{{ $product->image_url }}"
                                alt="{{ $product->name }} product screens"
                                width="1000" height="565"
                                @if ($i > 0) loading="lazy" @endif
                                decoding="async"
                                class="size-full object-cover"
                            >
                        </div>

                        <div class="product-copy">
                            <h3 class="font-archivo text-[clamp(2.25rem,3.9vw,3.75rem)] leading-[1.06] font-light tracking-[-2px] text-white">
                                {{ $product->name }}
                            </h3>
                            <p class="mt-4 font-inter text-[clamp(1rem,1.25vw,1.125rem)] leading-[1.5] text-[#E0E0E0] lg:mt-6">{{ $product->short_description }}</p>

                            @if ($product->url)
                                <a href="{{ $product->url }}"
                                   class="mt-6 inline-flex items-center gap-2 font-inter text-base text-lime transition hover:gap-3 lg:mt-8"
                                   :tabindex="active === {{ $i }} ? 0 : -1"
                                   @if ($i > 0) tabindex="-1" @endif
                                >
                                    Explore {{ $product->name }}
                                    <x-icon name="arrow-right" class="size-[18px]" />
                                </a>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>

            @if ($count > 1)
                {{-- Position dots: the active product is a lime pill; a click scrolls to that product --}}
                <div class="relative mt-6 flex items-center gap-1 lg:mt-[clamp(20px,3.5svh,40px)]" style="padding-inline: var(--start)">
                    @foreach ($products as $i => $product)
                        <button
                            type="button"
                            class="group -mx-0.5 grid h-8 place-items-center px-1.5"
                            @click="go({{ $i }})"
                            :aria-current="active === {{ $i }}"
                            @if ($i === 0) aria-current="true" @endif
                        >
                            <span
                                @class(['block h-1.5 rounded-full transition-all duration-500 ease-out', 'w-8 bg-lime' => $i === 0, 'w-1.5 bg-white/25 group-hover:bg-white/60' => $i > 0])
                                :class="{ 'w-8 bg-lime': active === {{ $i }}, 'w-1.5 bg-white/25 group-hover:bg-white/60': active !== {{ $i }} }"
                            ></span>
                            <span class="sr-only">Show product {{ $i + 1 }}: {{ $product->name }}</span>
                        </button>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endif
