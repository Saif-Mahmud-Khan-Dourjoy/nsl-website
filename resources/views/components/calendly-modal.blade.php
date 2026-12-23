{{--
    "Schedule a Call" booking modal. Rendered only when SITE_BOOK_CALL_URL is a Calendly link.
    resources/js/components/calendly.js opens it for any link to that URL, loads Calendly's inline
    widget on first use and moves the step tracker (data-step 1–3) with Calendly's own events.
    Without JS the link opens Calendly directly.
--}}
@php
    $steps = ['Pick a date & time', 'Share your details', 'You’re booked'];
@endphp
<dialog
    id="calendly-modal"
    data-url="{{ $url }}"
    data-step="1"
    class="calendly-dialog m-auto h-[min(740px,calc(100dvh-24px))] max-h-none w-[min(1120px,calc(100vw-24px))] max-w-none overflow-visible bg-transparent p-0 backdrop:bg-navy/70 backdrop:backdrop-blur-md"
    aria-labelledby="calendly-title"
>
    <div class="grid size-full overflow-hidden rounded-[24px] bg-white shadow-[0_40px_120px_-30px_rgb(0_0_0/0.6)] lg:grid-cols-[340px_1fr]">

        {{-- Brand panel (desktop) --}}
        <aside class="on-dark relative hidden flex-col overflow-hidden bg-navy p-9 text-page lg:flex">
            <div aria-hidden="true" class="pointer-events-none absolute -top-24 -left-24 size-72 rounded-full bg-lime/25 blur-3xl"></div>
            <div aria-hidden="true" class="pointer-events-none absolute -right-28 bottom-10 size-64 rounded-full bg-blue/30 blur-3xl"></div>
            <div aria-hidden="true" class="calendly-grid pointer-events-none absolute inset-0 opacity-[0.07]"></div>

            <div class="relative">
                <p class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/5 px-3 py-1 font-mono text-[11px] tracking-[0.14em] text-lime uppercase">
                    <span class="size-1.5 animate-pulse rounded-full bg-lime"></span> {{ config('site.name') }}
                </p>
                <x-heading id="calendly-title" class="mt-6 text-[34px] leading-[1.08] font-light tracking-[-0.02em] text-white">
                    Let&rsquo;s talk about <em class="text-lime">your</em> project
                </x-heading>
                <p class="mt-4 font-dm text-[15px] leading-relaxed text-page/70">
                    Pick a slot that suits you. The invite lands in your inbox straight away.
                </p>
                <p class="mt-5 inline-flex items-center gap-2 rounded-full bg-white/10 px-3.5 py-1.5 font-dm text-sm text-white">
                    <x-icon name="play" class="size-3.5 text-lime" /> {{ config('site.book_call_length') }} video call
                </p>
            </div>

            <ol class="relative mt-10 space-y-1" aria-label="Booking progress">
                @foreach ($steps as $i => $label)
                    <li class="calendly-step flex items-center gap-4 rounded-2xl px-3 py-3" data-step-item="{{ $i + 1 }}">
                        <span class="calendly-step-dot grid size-9 shrink-0 place-items-center rounded-full border font-mono text-sm">
                            <span class="calendly-step-num">{{ $i + 1 }}</span>
                            <x-icon name="check" class="calendly-step-check size-4" />
                        </span>
                        <span class="font-dm text-[15px]" data-step-text>{{ $label }}</span>
                    </li>
                @endforeach
            </ol>

            <div class="relative mt-auto space-y-3 border-t border-white/10 pt-6 font-dm text-sm text-page/70">
                <p class="flex items-center gap-3"><x-icon name="calendar" class="size-[18px] text-lime" /> Calendar invite sent to you and our team</p>
                <p class="flex items-center gap-3"><x-icon name="globe" class="size-[18px] text-lime" /> Times shown in your own time zone</p>
                <p class="flex items-center gap-3">
                    <x-icon name="mail" class="size-[18px] text-lime" />
                    <span>Prefer email? <a href="mailto:{{ config('site.email') }}" class="text-white underline-offset-4 hover:underline">{{ config('site.email') }}</a></span>
                </p>
            </div>
        </aside>

        {{-- Scheduler --}}
        <section class="flex min-h-0 min-w-0 flex-col">
            <header class="flex items-center gap-4 border-b border-navy/10 bg-white px-5 py-3.5 sm:px-6">
                <div class="min-w-0 flex-1">
                    <p class="font-mono text-[11px] tracking-[0.14em] text-muted uppercase">
                        Step <span data-step-current>1</span> of {{ count($steps) }}
                    </p>
                    <p class="truncate font-archivo text-lg font-medium text-navy" data-step-label aria-live="polite">{{ $steps[0] }}</p>
                    <div class="mt-2 h-1 w-full max-w-[220px] overflow-hidden rounded-full bg-navy/10" aria-hidden="true">
                        <div class="calendly-progress h-full rounded-full bg-lime"></div>
                    </div>
                </div>
                <button type="button" data-calendly-close class="grid size-11 shrink-0 place-items-center rounded-full bg-page text-navy transition duration-200 hover:rotate-90 hover:bg-lime" autofocus>
                    <x-icon name="close" /><span class="sr-only">Close scheduler</span>
                </button>
            </header>

            <div class="relative min-h-0 flex-1">
                <div data-calendly-status class="absolute inset-0 grid place-items-center p-8">
                    <div class="w-full max-w-[520px] animate-pulse" aria-hidden="true">
                        <div class="mx-auto h-5 w-44 rounded-full bg-navy/10"></div>
                        <div class="mt-8 grid grid-cols-7 gap-3">
                            @for ($d = 0; $d < 35; $d++)
                                <div class="aspect-square rounded-full {{ in_array($d, [9, 11, 16, 18, 23, 25]) ? 'bg-lime/25' : 'bg-navy/[0.06]' }}"></div>
                            @endfor
                        </div>
                    </div>
                    <p class="sr-only" role="status">Loading calendar</p>
                </div>
                <div data-calendly-embed class="relative size-full"></div>
            </div>
        </section>
    </div>
</dialog>
