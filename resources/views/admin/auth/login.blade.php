<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Sign in | {{ config('site.name') }} Admin</title>
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32.png') }}">
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body class="min-h-dvh bg-page font-archivo text-navy">
    <div class="grid min-h-dvh lg:grid-cols-[minmax(0,1.05fr)_minmax(0,1fr)]">
        {{-- Brand panel (the hero's glows and outlines) --}}
        <div class="on-dark relative isolate hidden overflow-hidden bg-navy p-12 text-page lg:flex lg:flex-col">
            <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10">
                <div class="absolute -top-40 -left-32 h-[520px] w-[640px] rounded-full blur-[90px]" style="background: radial-gradient(closest-side, rgb(27 120 190 / .55), transparent)"></div>
                <div class="absolute -top-24 -right-40 h-[460px] w-[560px] rounded-full blur-[100px]" style="background: radial-gradient(closest-side, rgb(140 198 63 / .35), transparent)"></div>
                <div class="absolute top-1/2 left-1/2 h-[420px] w-[640px] -translate-x-1/2 -translate-y-1/2 rounded-full blur-[110px]" style="background: radial-gradient(closest-side, rgb(127 196 238 / .22), transparent)"></div>
                <div class="absolute top-1/2 left-1/2 h-[64%] w-[88%] -translate-x-1/2 -translate-y-1/2 rounded-[450px] border border-white/7"></div>
                <div class="absolute top-1/2 left-1/2 h-[46%] w-[64%] -translate-x-1/2 -translate-y-1/2 rounded-[335px] border border-white/5"></div>
            </div>

            <div class="flex items-center gap-3">
                <img src="{{ Vite::asset('resources/images/brand/neural-soft-mark-white.webp') }}" alt="" width="44" height="36" class="h-9 w-auto">
                <span class="text-lg font-semibold tracking-[-0.3px]">{{ config('site.name') }}</span>
            </div>

            <div class="mt-auto mb-auto">
                <p class="font-mono text-xs tracking-[0.25em] text-lime uppercase">Content studio</p>
                <h1 class="heading mt-5 font-inter text-[clamp(3rem,4.6vw,4.5rem)] leading-[1.08] font-normal tracking-[-0.045em] text-page">
                    Keep the site<br>telling the <em>right</em> story.
                </h1>
                <p class="mt-6 max-w-[420px] text-base text-page/60">Products, client logos, stories and FAQs: update them here and the home page follows.</p>
            </div>

            <p class="text-sm text-page/40">&copy; {{ now()->year }} {{ config('site.name') }} · {{ config('site.location') }}</p>
        </div>

        {{-- Form --}}
        <main class="flex items-center justify-center px-5 py-12 sm:px-10">
            <div class="w-full max-w-[400px]">
                <div class="mb-10 flex items-center gap-3 lg:hidden">
                    <span class="grid size-11 place-items-center rounded-2xl bg-navy">
                        <img src="{{ Vite::asset('resources/images/brand/neural-soft-mark-white.webp') }}" alt="" width="28" height="23" class="h-[23px] w-auto">
                    </span>
                    <span class="text-lg font-semibold">{{ config('site.name') }}</span>
                </div>

                <h2 class="heading text-[2.25rem] leading-tight font-light tracking-[-1px]">Welcome <em>back</em></h2>
                <p class="mt-2 text-[15px] text-muted">Sign in to manage the website content.</p>

                @if (session('status'))
                    <p role="status" class="mt-6 rounded-2xl border border-lime/40 bg-[#F2F9E8] px-4 py-3 text-sm">{{ session('status') }}</p>
                @endif

                <form method="POST" action="{{ route('admin.login.attempt') }}" class="mt-8 space-y-5" novalidate>
                    @csrf
                    <div>
                        <label for="email" class="field-label">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus
                               class="field-input" @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                        @error('email')<p id="email-error" class="field-error" role="alert">{{ $message }}</p>@enderror
                    </div>
                    <div x-data="{ show: false }">
                        <label for="password" class="field-label">Password</label>
                        <div class="relative">
                            <input id="password" name="password" :type="show ? 'text' : 'password'" type="password" autocomplete="current-password" required
                                   class="field-input pr-12" @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
                            <button type="button" @click="show = !show" class="icon-btn absolute top-1/2 right-1.5 -translate-y-1/2" :aria-pressed="show.toString()">
                                <x-icon name="eye" class="size-[18px]" /><span class="sr-only">Show password</span>
                            </button>
                        </div>
                        @error('password')<p id="password-error" class="field-error">{{ $message }}</p>@enderror
                    </div>
                    <label class="flex items-center gap-2.5 text-sm text-navy/80">
                        <input type="checkbox" name="remember" value="1" class="size-4 rounded accent-navy" @checked(old('remember'))>
                        Keep me signed in
                    </label>
                    <button type="submit" class="btn-primary h-12 w-full text-base">
                        Sign in <x-icon name="arrow-right" class="size-[18px]" />
                    </button>
                </form>

                <a href="{{ route('home') }}" class="mt-10 inline-flex items-center gap-2 text-sm text-muted transition hover:text-navy">
                    <x-icon name="arrow-left" class="size-4" /> Back to the website
                </a>
            </div>
        </main>
    </div>
</body>
</html>
