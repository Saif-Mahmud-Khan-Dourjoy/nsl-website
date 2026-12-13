{{-- 02 Client logo marquee: white strip, 134px tall, logos in a 53px row, gap 70, linear loop. --}}
@if ($clients->isNotEmpty())
    @php $repeat = $clients->count() < 6 ? 3 : 2; @endphp
    <section id="clients" aria-label="Our clients" class="bg-white py-10 sm:py-[40.5px]">
        <h2 class="sr-only">Companies we work with</h2>
        <x-marquee :duration="($clients->count() * $repeat * 1.25).'s'" gap="70px" :repeat="$repeat" class="h-[53px]">
            @foreach ($clients as $client)
                @php [$w, $h] = \App\Support\ImageSize::display($client->logo) ?? [140, 40]; @endphp
                <li class="flex h-[53px] shrink-0 items-center">
                    @if ($client->website_url)
                        <a href="{{ $client->website_url }}" target="_blank" rel="noopener" class="block opacity-90 transition-opacity hover:opacity-100">
                    @endif
                    <img
                        src="{{ $client->logo_url }}"
                        alt="{{ $client->name }}"
                        width="{{ $w }}" height="{{ $h }}"
                        style="width: {{ $w }}px; height: {{ min($h, 53) }}px"
                        class="max-w-none object-contain"
                        loading="lazy" decoding="async"
                    >
                    @if ($client->website_url)
                        </a>
                    @endif
                </li>
            @endforeach
        </x-marquee>
    </section>
@endif
