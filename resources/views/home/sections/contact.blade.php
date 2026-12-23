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
            {{-- Words come out of a blur one by one, then a lime highlighter is drawn under "Experts" (app.css) --}}
            <x-heading data-reveal data-reveal-repeat
                id="contact-title"
                class="words-blur font-archivo text-[clamp(2.375rem,3.6vw,3.25rem)] leading-[1.1] font-light tracking-[-1px] text-[#111]"
            ><span class="w" style="--wi: 0">Talk</span> <span class="w" style="--wi: 1">Directly</span> <span class="w" style="--wi: 2">with</span><br> <span class="w" style="--wi: 3">Our</span> <em class="w mark-sweep" style="--wi: 4">Experts</em></x-heading>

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

                {{-- Styled listbox over a hidden native select (js/components/select-menu.js). Without JS the native select shows. --}}
                @foreach ([
                    ['referral_source', 'How did you hear about us?', $c['referral_sources'], false, 'Select an option'],
                    ['service', 'Service Required', config('home.services'), true, 'Select a service'],
                ] as [$name, $text, $options, $required, $placeholder])
                    @php $invalid = $errors->has($name); @endphp
                    <div class="sm:col-span-2" x-data="selectMenu" @click.outside="hide(false)" @keydown.escape.prevent.stop="hide()">
                        <label for="{{ $name }}" id="{{ $name }}-label" @click.prevent="$refs.button.focus(); show()" class="{{ $label }}">{{ $text }} @if ($required)<span aria-hidden="true">*</span>@endif</label>
                        <div class="relative">
                            <select x-ref="select" @focus="$refs.button.focus()" id="{{ $name }}" name="{{ $name }}" @if ($required) required @endif class="{{ str_replace('text-navy ', '', $input) }} appearance-none pt-[9px] pr-8 {{ old($name) ? 'text-navy' : 'text-navy/60' }}" onchange="this.classList.replace('text-navy/60', 'text-navy')" @if ($invalid) aria-invalid="true" aria-describedby="{{ $name }}-error" @endif>
                                <option value="" disabled @selected(! old($name))>{{ $placeholder }}</option>
                                @foreach ($options as $option)
                                    <option value="{{ $option }}" class="text-navy" @selected(old($name) === $option)>{{ $option }}</option>
                                @endforeach
                            </select>
                            {{-- Chevron for the no-JS native select; removed once the styled button takes over --}}
                            <span x-init="$el.remove()"><x-icon name="chevron-down" class="pointer-events-none absolute right-2 bottom-3 size-4 text-navy" /></span>

                            <button
                                type="button"
                                x-ref="button"
                                x-cloak
                                @click="toggle()"
                                @keydown.down.prevent="move(1)"
                                @keydown.up.prevent="move(-1)"
                                @keydown.home.prevent="open && move('first')"
                                @keydown.end.prevent="open && move('last')"
                                @keydown.enter.prevent="open ? choose(active) : show()"
                                @keydown.space.prevent="open ? choose(active) : show()"
                                @keydown.tab="hide(false)"
                                @keydown="typeahead($event)"
                                aria-haspopup="listbox"
                                aria-controls="{{ $name }}-listbox"
                                aria-labelledby="{{ $name }}-label {{ $name }}-value"
                                :aria-expanded="open.toString()"
                                :aria-activedescendant="open && active > -1 ? '{{ $name }}-option-' + active : null"
                                @if ($invalid) aria-invalid="true" aria-describedby="{{ $name }}-error" @endif
                                @class([
                                    'mt-1 flex w-full items-center justify-between gap-3 border-0 border-b bg-transparent px-0 pt-[9px] pb-[6px] text-left font-dm text-[13px] transition-colors focus:outline-none focus-visible:border-navy',
                                    'border-red-500' => $invalid,
                                    'border-line' => ! $invalid,
                                ])
                                :class="open && 'border-navy'"
                            >
                                <span id="{{ $name }}-value" class="truncate" :class="value ? 'text-navy' : 'text-[12px] text-navy/60'" x-text="label || '{{ $placeholder }}'">{{ $placeholder }}</span>
                                <x-icon name="chevron-down" class="size-4 text-navy transition-transform duration-300" ::class="open && 'rotate-180'" />
                            </button>

                            <ul
                                x-ref="list"
                                x-show="open"
                                x-cloak
                                x-transition:enter="transition duration-200 ease-out"
                                x-transition:enter-start="opacity-0 -translate-y-1 scale-[0.98]"
                                x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                                x-transition:leave="transition duration-150 ease-in"
                                x-transition:leave-start="opacity-100"
                                x-transition:leave-end="opacity-0"
                                id="{{ $name }}-listbox"
                                role="listbox"
                                aria-labelledby="{{ $name }}-label"
                                class="absolute inset-x-0 top-[calc(100%+8px)] z-30 max-h-64 origin-top overflow-y-auto rounded-2xl border border-navy/8 bg-white p-1.5 shadow-[0_24px_48px_-20px_rgb(14_22_32/0.35)]"
                            >
                                <template x-for="(option, index) in options" :key="option.value">
                                    <li
                                        :id="'{{ $name }}-option-' + index"
                                        role="option"
                                        :aria-selected="(option.value === value).toString()"
                                        @click="choose(index)"
                                        @mousemove="active = index"
                                        class="flex cursor-pointer items-center justify-between gap-3 rounded-xl px-3.5 py-2.5 font-dm text-sm text-navy transition-colors"
                                        :class="{ 'bg-page': active === index, 'font-medium': option.value === value }"
                                    >
                                        <span x-text="option.label"></span>
                                        <span x-show="option.value === value" class="grid size-5 place-items-center rounded-full bg-lime-light text-navy" aria-hidden="true">
                                            <x-icon name="check" class="size-3" />
                                        </span>
                                    </li>
                                </template>
                            </ul>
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
                        <a href="{{ config('site.links.book_call') }}" class="font-semibold text-blue-link hover:underline">Schedule a Call Directly</a>
                    </p>
                </div>
            </form>
        </div>
    </div>
</section>
