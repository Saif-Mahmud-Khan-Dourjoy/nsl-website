<x-layouts.admin title="Dashboard" :heading="null">
    @php
        $hour = now()->hour;
        $greeting = $hour < 12 ? 'Good morning' : ($hour < 18 ? 'Good afternoon' : 'Good evening');
        $firstName = str(auth()->user()->name)->before(' ');
    @endphp

    {{-- Welcome banner --}}
    <section class="on-dark relative isolate overflow-hidden rounded-[28px] bg-navy px-6 py-9 text-page sm:px-10 sm:py-12">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10">
            <div class="absolute -top-32 -left-20 h-[360px] w-[520px] rounded-full blur-[80px]" style="background: radial-gradient(closest-side, rgb(27 120 190 / .55), transparent)"></div>
            <div class="absolute -top-24 right-[-120px] h-[320px] w-[460px] rounded-full blur-[90px]" style="background: radial-gradient(closest-side, rgb(140 198 63 / .32), transparent)"></div>
            <div class="absolute top-1/2 right-[-8%] h-[150%] w-[60%] -translate-y-1/2 rounded-[450px] border border-white/7"></div>
        </div>
        <p class="font-mono text-xs tracking-[0.25em] text-lime uppercase">{{ now()->format('l, j F') }}</p>
        <h1 class="heading mt-3 text-[clamp(2.25rem,4vw,3.25rem)] leading-[1.05] font-light tracking-[-1.5px]">{{ $greeting }}, <em>{{ $firstName }}</em></h1>
        <p class="mt-3 max-w-[540px] text-[15px] text-page/65">Everything on the home page that changes lives here. Hidden items stay saved but don&rsquo;t appear on the site.</p>
        <div class="mt-7 flex flex-wrap gap-3">
            <a href="{{ route('admin.products.create') }}" class="btn-primary"><x-icon name="plus" class="size-[18px]" /> Add product</a>
            <a href="{{ route('home') }}" target="_blank" rel="noopener" class="btn border border-white/20 text-white hover:bg-white/10"><x-icon name="external" class="size-[18px]" /> View site</a>
        </div>
    </section>

    {{-- Counts --}}
    <h2 class="mt-10 mb-4 font-mono text-xs tracking-[0.2em] text-muted uppercase">Content</h2>
    <ul class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4" role="list">
        @foreach ($stats as $stat)
            <li>
                <a href="{{ route("admin.{$stat['type']}.index") }}" class="admin-card group flex h-full flex-col p-6 transition hover:-translate-y-0.5 hover:border-navy/15">
                    <div class="flex items-center justify-between">
                        <span class="grid size-11 place-items-center rounded-2xl bg-page text-navy transition group-hover:bg-lime group-hover:text-on-lime">
                            <x-icon :name="$stat['icon']" class="size-[22px]" />
                        </span>
                        <x-icon name="arrow-up-right" class="size-5 text-navy/30 transition group-hover:text-navy" />
                    </div>
                    <p class="mt-6 text-[2.75rem] leading-none font-light tracking-[-1.5px]">{{ $stat['total'] }}</p>
                    <p class="mt-1 text-[15px] font-medium">{{ $stat['label'] }}</p>
                    <p class="mt-3 flex items-center gap-2 text-sm text-muted">
                        <span class="size-1.5 rounded-full bg-lime"></span>{{ $stat['active'] }} visible
                        @if ($stat['total'] - $stat['active'] > 0)
                            <span class="size-1.5 rounded-full bg-navy/25"></span>{{ $stat['total'] - $stat['active'] }} hidden
                        @endif
                    </p>
                </a>
            </li>
        @endforeach
    </ul>

    <div class="mt-4 grid gap-4 lg:grid-cols-2">
        {{-- Enquiries --}}
        <section class="admin-card p-6">
            <h2 class="text-lg font-semibold tracking-[-0.3px]">Contact enquiries</h2>
            <p class="mt-1 text-sm text-muted">Each enquiry is stored and emailed to {{ config('site.email') }}.</p>
            <div class="mt-6 flex gap-10">
                <div>
                    <p class="text-[2.25rem] leading-none font-light tracking-[-1px]">{{ $submissionsThisWeek }}</p>
                    <p class="mt-1 text-sm text-muted">last 7 days</p>
                </div>
                <div>
                    <p class="text-[2.25rem] leading-none font-light tracking-[-1px]">{{ $submissionsTotal }}</p>
                    <p class="mt-1 text-sm text-muted">all time</p>
                </div>
            </div>
        </section>

        {{-- Reminders --}}
        <section class="admin-card p-6">
            <h2 class="text-lg font-semibold tracking-[-0.3px]">Before launch</h2>
            <ul class="mt-4 space-y-3 text-[15px]" role="list">
                @if ($placeholderTestimonials > 0)
                    <li class="flex gap-3">
                        <span class="mt-1 size-2 shrink-0 rounded-full bg-amber-500"></span>
                        <span>{{ $placeholderTestimonials }} {{ str('testimonial')->plural($placeholderTestimonials) }} still use sample content.
                            <a href="{{ route('admin.testimonials.index') }}" class="font-medium text-blue-link hover:underline">Review</a></span>
                    </li>
                @endif
                @if (str_ends_with(config('site.links.book_call'), '#contact'))
                    <li class="flex gap-3"><span class="mt-1 size-2 shrink-0 rounded-full bg-amber-500"></span><span>“Book a Call” still points to the contact form. Set <code class="rounded bg-page px-1.5 py-0.5 text-[13px]">SITE_BOOK_CALL_URL</code> in .env.</span></li>
                @endif
                @if (config('site.links.facebook') === '#' || config('site.links.linkedin') === '#')
                    <li class="flex gap-3"><span class="mt-1 size-2 shrink-0 rounded-full bg-amber-500"></span><span>Social links are not set yet (<code class="rounded bg-page px-1.5 py-0.5 text-[13px]">SITE_FACEBOOK_URL</code>, <code class="rounded bg-page px-1.5 py-0.5 text-[13px]">SITE_LINKEDIN_URL</code>).</span></li>
                @endif
                <li class="flex gap-3"><span class="mt-1 size-2 shrink-0 rounded-full bg-lime"></span><span>Images are converted to WebP and resized on upload.</span></li>
            </ul>
        </section>
    </div>
</x-layouts.admin>
