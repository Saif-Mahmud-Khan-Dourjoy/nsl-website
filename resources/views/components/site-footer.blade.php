@props(['backdrop' => 'bg-paper'])
{{-- Dark footer with rounded top corners. The backdrop shows behind the corners (the previous section's colour). --}}
<div class="{{ $backdrop }}">
    <footer class="on-dark rounded-t-[28px] bg-navy px-5 pt-16 pb-10 text-page sm:rounded-t-[40px] sm:px-10 sm:pt-24">
        <div class="mx-auto flex max-w-[1360px] flex-col gap-14 lg:gap-[88px]">
            <div class="flex flex-col gap-8 md:flex-row md:items-end md:justify-between">
                {{-- Letters flip up in 3D one after another (data-split-chars, app.js + app.css) --}}
                <x-heading data-reveal data-reveal-repeat data-split-chars as="h2" class="split-flip font-archivo text-[clamp(3.25rem,8.4vw,7.5625rem)] leading-[0.88] font-normal tracking-[-0.04em] [--heading-em-tracking:-0.03em]">
                    Let&rsquo;s build the<br>
                    <em class="text-lime-light">next one.</em>
                </x-heading>
                <a
                    href="mailto:{{ config('site.email') }}"
                    class="inline-flex w-fit shrink-0 items-center rounded-full bg-lime-light px-8 py-5 font-archivo text-base leading-none font-medium text-on-lime transition hover:brightness-105 sm:text-lg md:mb-[2px]"
                >{{ config('site.email') }}</a>
            </div>

            <div id="footer-base" class="flex flex-col gap-5 border-t border-page/16 pt-6 font-archivo text-sm text-page/55 md:flex-row md:items-center md:justify-between">
                <p class="md:w-1/3">&copy; {{ now()->year }} {{ config('site.name') }}. All rights reserved.</p>
                <ul class="flex gap-[27px] md:w-1/3 md:justify-center">
                    <li><a href="{{ config('site.links.facebook') }}" class="transition-colors hover:text-page" rel="noopener">Facebook</a></li>
                    <li><a href="{{ config('site.links.linkedin') }}" class="transition-colors hover:text-page" rel="noopener">LinkedIn</a></li>
                    <li><a href="{{ config('site.links.careers') }}" class="transition-colors hover:text-page">Careers</a></li>
                </ul>
                <p class="md:w-1/3 md:text-right">{{ config('site.location') }}</p>
            </div>
        </div>
    </footer>
</div>
