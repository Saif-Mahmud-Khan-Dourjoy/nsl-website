{{-- 01 Hero: 1440 x 806. Glows, two concentric outlines, stars orbiting along them (js/components/starfield.js). --}}
<section
    id="hero"
    aria-labelledby="hero-title"
    class="on-dark relative isolate overflow-hidden bg-navy text-page"
    x-data="starfield"
>
    {{-- Glows (decorative). Strength and the light-blue glow's spread are matched to the prototype recording. --}}
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10">
        <div class="absolute top-[-181px] left-[-12%] aspect-[864/620] w-[max(60%,460px)] rounded-full blur-[90px]"
             style="background: radial-gradient(closest-side, rgb(27 120 190 / 0.8), rgb(27 120 190 / 0) 100%)"></div>
        <div class="absolute top-[-121px] left-[58%] aspect-[749/560] w-[max(52%,380px)] rounded-full blur-[100px]"
             style="background: radial-gradient(closest-side, rgb(140 198 63 / 0.5), rgb(140 198 63 / 0) 100%)"></div>
        <div class="absolute top-[281px] left-[6%] aspect-[828/525] w-[max(72%,420px)] rounded-full blur-[110px]"
             style="background: radial-gradient(closest-side, rgb(127 196 238 / 0.5), rgb(127 196 238 / 0) 100%)"></div>

        {{-- Concentric outlines, centred on the section --}}
        <div class="absolute top-1/2 left-1/2 h-[clamp(300px,41vw,588px)] w-[min(1226px,92%)] -translate-x-1/2 -translate-y-1/2 rounded-[450px] border border-white/7" data-ring="outer"></div>
        <div class="absolute top-1/2 left-1/2 h-[clamp(220px,32vw,460px)] w-[min(892px,72%)] -translate-x-1/2 -translate-y-[calc(50%-4px)] rounded-[335px] border border-white/5" data-ring="inner"></div>

        {{-- Stars: drawn and sent round the outlines by js/components/starfield.js. Hidden until placed. --}}
        <div x-ref="stars" class="absolute inset-0 opacity-0 transition-opacity duration-700"></div>
    </div>

    <div class="mx-auto flex min-h-[max(100svh,640px)] max-w-[1440px] flex-col items-center px-5 pt-[clamp(56px,5.3vw,76px)] pb-32 text-center sm:min-h-[806px] sm:pb-[197px]">
        <img
            src="{{ Vite::asset('resources/images/brand/neural-soft-mark-white.webp') }}"
            alt="Neural Soft"
            width="87" height="71"
            fetchpriority="high"
            class="h-[clamp(56px,4.93vw,71px)] w-auto"
        >
        <p class="mt-[22px] font-archivo text-[clamp(1.0625rem,2.22vw,2rem)] leading-tight font-light tracking-[-0.28px] text-[#EBEDF0]/82">
            {{ config('site.tagline') }}
        </p>

        <div class="flex flex-1 flex-col items-center justify-center sm:block sm:flex-none">
            <x-heading
                as="h1"
                id="hero-title"
                class="mt-10 font-inter text-[clamp(2.625rem,7.36vw,6.625rem)] leading-[1.18] font-normal tracking-[-0.047em] text-page sm:mt-[56px] sm:leading-[1.226] [--heading-em-tracking:-0.03em]"
            >
                We <em>Build</em> Digital Products<br class="hidden sm:inline"> That Drive <em>Results</em>
            </x-heading>

            <x-pill-button :href="config('site.links.book_call')" class="mt-10 sm:mt-[33px]">Schedule a Call</x-pill-button>
        </div>
    </div>
</section>
