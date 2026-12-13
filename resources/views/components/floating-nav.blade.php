{{--
    Floating pill nav, fixed bottom-centre (570x60, radius 999, navy 86%, border 16%, blur 10).
    Section links resolve to the home page when used on another page.
    Phones (< 640px): CTA + a menu button that opens the links upward.
--}}
@php
    $onHome = request()->routeIs('home');
    $resolve = fn (string $href) => str_starts_with($href, '#') && ! $onHome ? route('home').$href : $href;
    $items = config('site.nav');
    $more = config('site.nav_more');
    $linkClass = 'rounded-full px-[18px] py-2.5 font-archivo text-[15px] leading-none text-page/90 transition-colors hover:bg-page/8 hover:text-white';
    $ctaClass = 'inline-flex items-center gap-1.5 rounded-full border border-page/50 px-[18px] py-2.5 font-archivo text-[15px] font-semibold leading-none text-white transition-colors hover:border-page hover:bg-page/8';
@endphp
<nav
    aria-label="Main"
    class="on-dark pointer-events-none fixed inset-x-0 bottom-4 z-50 flex justify-center px-3 transition-[translate,opacity] duration-500 ease-out-soft sm:bottom-[37px]"
    x-data="floatingNav"
    :class="tucked && 'translate-y-[150%] opacity-0'"
    @keydown.escape.window="close(true)"
>
    <div class="pointer-events-auto relative" :inert="tucked">
        {{-- Mobile menu panel --}}
        <div
            id="mobile-menu"
            x-cloak
            x-show="open"
            x-transition.opacity.scale.origin.bottom
            @click.outside="close()"
            class="absolute inset-x-0 bottom-[calc(100%+10px)] rounded-3xl border border-page/16 bg-navy/95 p-2 shadow-2xl backdrop-blur-[10px] sm:hidden"
        >
            <ul class="flex flex-col">
                @foreach (array_merge(array_filter($items, fn ($i) => empty($i['cta'])), $more) as $item)
                    <li><a href="{{ $resolve($item['href']) }}" @click="close()" class="{{ $linkClass }} block py-3.5">{{ $item['label'] }}</a></li>
                @endforeach
            </ul>
        </div>

        <div class="flex h-[60px] items-center gap-2 rounded-full border border-page/16 bg-navy/86 px-3 py-2.5 shadow-[0_10px_40px_-12px_rgb(0_0_0/0.5)] backdrop-blur-[10px]">
            {{-- Mobile: CTA + menu toggle --}}
            <a href="{{ $resolve('#contact') }}" class="{{ $ctaClass }} sm:hidden">Start a Project <span aria-hidden="true">&rarr;</span></a>
            <button
                type="button"
                x-ref="trigger"
                @click="toggle()"
                :aria-expanded="open.toString()"
                aria-expanded="false"
                aria-controls="mobile-menu"
                class="{{ $linkClass }} inline-flex items-center gap-2 sm:hidden"
            >
                <x-icon name="menu" class="size-[18px]" x-show="!open" />
                <x-icon name="close" class="size-[18px]" x-show="open" x-cloak />
                <span>Menu</span>
            </button>

            {{-- Tablet and up: full pill --}}
            <ul class="hidden items-center gap-2 sm:flex">
                @foreach ($items as $item)
                    <li>
                        @if (! empty($item['cta']))
                            <a href="{{ $resolve($item['href']) }}" class="{{ $ctaClass }}">{{ $item['label'] }} <span aria-hidden="true">&rarr;</span></a>
                        @else
                            <a href="{{ $resolve($item['href']) }}" class="{{ $linkClass }} block">{{ $item['label'] }}</a>
                        @endif
                    </li>
                @endforeach
                <li class="relative" x-data="disclosure()" @keydown.escape.stop="close(true)" @click.outside="close()">
                    <button
                        type="button"
                        x-ref="trigger"
                        @click="toggle()"
                        :aria-expanded="open.toString()"
                        aria-expanded="false"
                        aria-controls="nav-more"
                        class="{{ $linkClass }} inline-flex items-center gap-1"
                    >
                        More
                        <x-icon name="chevron-up" class="size-3.5 transition-transform duration-200" ::class="open ? '' : 'rotate-180'" />
                    </button>
                    <ul
                        id="nav-more"
                        x-cloak
                        x-show="open"
                        x-transition.opacity.scale.origin.bottom.right
                        class="absolute right-0 bottom-[calc(100%+18px)] min-w-48 rounded-2xl border border-page/16 bg-navy/95 p-1.5 shadow-2xl backdrop-blur-[10px]"
                    >
                        @foreach ($more as $item)
                            <li><a href="{{ $resolve($item['href']) }}" @click="close()" class="{{ $linkClass }} block rounded-xl py-3">{{ $item['label'] }}</a></li>
                        @endforeach
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>
