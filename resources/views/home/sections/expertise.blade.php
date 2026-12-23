{{-- 03 Expertise: heading left, paragraph right, 3x2 image cards (350x470, gap 16) with a slow zoom on hover. --}}
@php $expertise = config('home.expertise'); @endphp
<section id="expertise" aria-labelledby="expertise-title" class="scroll-mt-4 bg-white px-5 pt-14 pb-20 sm:px-8 lg:pt-10 lg:pb-[115px]">
    <div class="mx-auto max-w-[1082px]">
        <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between md:gap-10">
            <x-heading data-reveal data-reveal-repeat
                id="expertise-title"
                class="font-archivo text-[clamp(2.75rem,4.72vw,4.25rem)] leading-[1.015] font-light tracking-[-2px] text-navy"
            ><span class="title-drop">End-to-end</span><br> <span class="title-drop" style="--drop-delay: 0.14s">digital <em>Expertise</em></span></x-heading>
            <p data-reveal data-reveal-repeat class="max-w-[560px] font-inter text-base leading-[1.2] text-muted md:mb-[-1px] md:pb-0.5">
                {{ $expertise['intro'] }}
            </p>
        </div>

        <ul data-reveal-stagger data-reveal-repeat class="mt-12 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:mt-[73px] lg:grid-cols-3" role="list">
            @foreach ($expertise['cards'] as $card)
                <li class="group relative aspect-[350/470] overflow-hidden rounded-[6px] bg-[#EEF0F7]">
                    <img
                        src="{{ Vite::asset('resources/images/'.$card['image']) }}"
                        alt=""
                        width="350" height="470"
                        loading="lazy" decoding="async"
                        class="absolute inset-0 size-full object-cover transition-transform duration-[1500ms] ease-out group-hover:scale-[1.09]"
                    >
                    <h3 class="relative px-[31px] pt-[28px] font-archivo text-[clamp(1.375rem,1.875vw,1.6875rem)] leading-[1.48] font-semibold tracking-[-0.32px] text-card-ink">
                        <span class="sr-only">{{ $card['title'] }}</span>
                        <span aria-hidden="true">{{ $card['lines'][0] }}<br>{{ $card['lines'][1] }}</span>
                    </h3>
                </li>
            @endforeach
        </ul>
    </div>
</section>
