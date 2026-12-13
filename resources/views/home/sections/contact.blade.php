{{--
    09 Contact (#FAFAFA). Padding 128 / 104. Content 1083: left 410, form 442.
    Underline inputs (#CFCFCF). Two columns of 215 for the first four fields, then full width. Button 442x54 lime-light.
--}}
@php
    $c = config('home.contact');
    $label = 'block font-dm text-sm text-[#111]';
    $input = 'mt-1 block w-full border-0 border-b border-line bg-transparent px-0 pt-0.5 pb-[6px] font-dm text-[13px] text-navy placeholder:text-[12px] placeholder:text-navy/60 focus:border-navy focus:ring-0 focus:outline-none aria-[invalid=true]:border-red-500';
    $error = 'mt-1.5 font-dm text-xs text-red-600';
@endphp
<section id="contact" aria-labelledby="contact-title" class="defer-render scroll-mt-4 bg-paper px-5 pt-20 pb-20 sm:px-10 lg:pt-32 lg:pb-[104px]">
    <div class="mx-auto flex max-w-[1083px] flex-col gap-14 lg:flex-row lg:justify-between lg:gap-12">
        {{-- Left --}}
        <div class="flex flex-col lg:w-[410px]">
            <x-heading data-reveal
                id="contact-title"
                class="font-archivo text-[clamp(2.375rem,3.6vw,3.25rem)] leading-[1.1] font-light tracking-[-1px] text-[#111]"
            >Talk Directly with<br> Our <em>Experts</em></x-heading>

            <x-avatar-stack
                class="mt-8"
                :size="75"
                :overlap="0.33"
                :more="$c['more']"
                more-class="bg-blue-link text-white"
                ring-class="ring-1 ring-white"
                :avatars="array_map(fn ($a) => ['src' => Vite::asset('resources/images/'.$a), 'alt' => ''], $c['avatars'])"
            />

            <p class="mt-[35px] max-w-[400px] font-archivo text-base leading-[1.2] text-[#111]">{{ $c['intro'] }}</p>

            <div class="mt-12 lg:mt-auto">
                <h3 class="font-archivo text-xl text-[#111]">Or directly connect with us</h3>
                <ul class="mt-4 space-y-2 font-archivo text-base text-[#111]" role="list">
                    <li>
                        <a href="https://wa.me/{{ config('site.whatsapp') }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2.5 hover:text-blue-link">
                            <x-icon name="whatsapp" class="size-4" />
                            <span><span class="sr-only">WhatsApp or call </span>{{ config('site.phone') }}</span>
                        </a>
                    </li>
                    <li>
                        <a href="mailto:{{ config('site.email') }}" class="inline-flex items-center gap-2.5 hover:text-blue-link">
                            <x-icon name="mail" class="size-4" />
                            <span><span class="sr-only">Email </span>{{ config('site.email') }}</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        {{-- Form --}}
        <div class="lg:w-[442px]">
            @if (session('contact_success'))
                <div role="status" tabindex="-1" x-data x-init="$el.focus({ preventScroll: true })" class="mb-8 flex items-start gap-3 rounded-2xl border border-lime/40 bg-lime/10 px-5 py-4 font-dm text-sm text-navy">
                    <x-icon name="check" class="mt-px size-[18px] shrink-0 text-lime-deep" />
                    <span>{{ session('contact_success') }}</span>
                </div>
            @endif
            @if ($errors->any())
                <div role="alert" class="mb-8 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 font-dm text-sm text-red-700">
                    {{ $errors->first('form') ?: 'Please check the highlighted fields below.' }}
                </div>
            @endif

            <form data-reveal method="POST" action="{{ route('contact.store') }}" novalidate x-data="{ sending: false }" @submit="sending = true" class="grid grid-cols-1 gap-x-3 gap-y-[36px] sm:grid-cols-2">
                @csrf
                {{-- Honeypot: hidden from people, tempting to bots --}}
                <div class="absolute -left-[9999px]" aria-hidden="true">
                    <label for="website">Website</label>
                    <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                </div>

                <div>
                    <label for="full_name" class="{{ $label }}">Full Name</label>
                    <input id="full_name" name="full_name" type="text" autocomplete="name" placeholder="John Smith" value="{{ old('full_name') }}" class="{{ $input }}" @error('full_name') aria-invalid="true" aria-describedby="full_name-error" @enderror>
                    @error('full_name')<p id="full_name-error" class="{{ $error }}">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="phone" class="{{ $label }}">Phone Number <span aria-hidden="true">*</span></label>
                    <input id="phone" name="phone" type="tel" autocomplete="tel" required placeholder="Enter your phone number" value="{{ old('phone') }}" class="{{ $input }}" @error('phone') aria-invalid="true" aria-describedby="phone-error" @enderror>
                    @error('phone')<p id="phone-error" class="{{ $error }}">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="email" class="{{ $label }}">Company/Work Email <span aria-hidden="true">*</span></label>
                    <input id="email" name="email" type="email" autocomplete="email" required placeholder="yourname@email.com" value="{{ old('email') }}" class="{{ $input }}" @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                    @error('email')<p id="email-error" class="{{ $error }}">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="company_name" class="{{ $label }}">Company Name</label>
                    <input id="company_name" name="company_name" type="text" autocomplete="organization" placeholder="Company name" value="{{ old('company_name') }}" class="{{ $input }}" @error('company_name') aria-invalid="true" aria-describedby="company_name-error" @enderror>
                    @error('company_name')<p id="company_name-error" class="{{ $error }}">{{ $message }}</p>@enderror
                </div>

                @foreach ([
                    ['referral_source', 'How did you hear about us?', $c['referral_sources'], false],
                    ['service', 'Service Required', config('home.services'), true],
                ] as [$name, $text, $options, $required])
                    <div class="sm:col-span-2">
                        <label for="{{ $name }}" class="{{ $label }}">{{ $text }} @if ($required)<span aria-hidden="true">*</span>@endif</label>
                        <div class="relative">
                            <select id="{{ $name }}" name="{{ $name }}" @if ($required) required @endif class="{{ str_replace('text-navy ', '', $input) }} appearance-none pt-[9px] pr-8 {{ old($name) ? 'text-navy' : 'text-navy/60' }}" onchange="this.classList.replace('text-navy/60', 'text-navy')" @error($name) aria-invalid="true" aria-describedby="{{ $name }}-error" @enderror>
                                <option value="" disabled @selected(! old($name))></option>
                                @foreach ($options as $option)
                                    <option value="{{ $option }}" class="text-navy" @selected(old($name) === $option)>{{ $option }}</option>
                                @endforeach
                            </select>
                            <x-icon name="chevron-down" class="pointer-events-none absolute right-2 bottom-3 size-4 text-navy" />
                        </div>
                        @error($name)<p id="{{ $name }}-error" class="{{ $error }}">{{ $message }}</p>@enderror
                    </div>
                @endforeach

                <div class="sm:col-span-2">
                    <label for="project_details" class="{{ $label }}">Project Details <span aria-hidden="true">*</span></label>
                    <textarea id="project_details" name="project_details" rows="2" required placeholder="Tell us more about your project details" class="{{ $input }} min-h-[52px] resize-none field-sizing-content" @error('project_details') aria-invalid="true" aria-describedby="project_details-error" @enderror>{{ old('project_details') }}</textarea>
                    @error('project_details')<p id="project_details-error" class="{{ $error }}">{{ $message }}</p>@enderror
                </div>

                <div class="sm:col-span-2">
                    <p class="sr-only">Fields marked with an asterisk are required.</p>
                    <button type="submit" :disabled="sending" :aria-busy="sending" class="h-[54px] w-full rounded-full bg-lime-light font-archivo text-base font-semibold text-navy transition hover:brightness-105 hover:shadow-[0_10px_30px_-10px_rgb(152_217_66/0.8)] disabled:cursor-wait disabled:opacity-70">
                        <span x-show="!sending">Let&rsquo;s Get Started</span>
                        <span x-show="sending" x-cloak>Sending&hellip;</span>
                    </button>
                    <p class="mt-3 text-center font-dm text-sm text-[#111]">
                        Not Interested to submit the form?
                        <a href="{{ config('site.links.book_call') }}" class="font-semibold text-blue-link hover:underline">Book A Call Directly</a>
                    </p>
                </div>
            </form>
        </div>
    </div>
</section>
