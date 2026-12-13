@props(['title' => 'Dashboard', 'heading' => null, 'subtitle' => null])
@php
    use App\Support\AdminResources;
    $nav = array_merge(
        [['route' => 'admin.dashboard', 'match' => 'admin.dashboard', 'label' => 'Dashboard', 'icon' => 'dashboard']],
        array_map(fn ($type, $meta) => ['route' => "admin.{$type}.index", 'match' => "admin.{$type}.*", 'label' => $meta['label'], 'icon' => $meta['icon']], array_keys(AdminResources::TYPES), AdminResources::TYPES),
    );
    $user = auth()->user();
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} | {{ config('site.name') }} Admin</title>
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32.png') }}">
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body class="min-h-dvh bg-page font-archivo text-navy" x-data="adminShell" @keydown.escape.window="nav = false">
    <a href="#admin-main" class="sr-only z-[60] rounded-full bg-navy px-5 py-3 text-white focus:not-sr-only focus:fixed focus:top-4 focus:left-4">Skip to content</a>

    {{-- Sidebar --}}
    <div x-cloak x-show="nav" x-transition.opacity class="fixed inset-0 z-40 bg-navy/50 backdrop-blur-sm lg:hidden" @click="nav = false"></div>
    <aside
        class="fixed inset-y-0 left-0 z-50 flex w-[272px] -translate-x-full flex-col overflow-hidden bg-navy text-page transition-transform duration-300 lg:translate-x-0"
        :class="nav && 'translate-x-0'"
        aria-label="Admin"
    >
        <div aria-hidden="true" class="pointer-events-none absolute -top-24 -left-24 size-72 rounded-full bg-blue/40 blur-[80px]"></div>
        <div aria-hidden="true" class="pointer-events-none absolute -right-28 bottom-10 size-64 rounded-full bg-lime/15 blur-[90px]"></div>

        <div class="relative flex items-center gap-3 px-6 pt-7 pb-8">
            <img src="{{ Vite::asset('resources/images/brand/neural-soft-mark-white.webp') }}" alt="" width="40" height="33" class="h-[33px] w-auto">
            <div class="leading-tight">
                <p class="font-archivo text-[17px] font-semibold tracking-[-0.3px] text-white">{{ config('site.name') }}</p>
                <p class="font-mono text-[11px] tracking-[0.2em] text-lime uppercase">Admin</p>
            </div>
            <button type="button" class="ml-auto grid size-9 place-items-center rounded-full text-page/70 hover:bg-white/10 lg:hidden" @click="nav = false">
                <x-icon name="close" class="size-5" /><span class="sr-only">Close menu</span>
            </button>
        </div>

        <nav class="relative flex-1 overflow-y-auto px-3">
            <p class="px-3 pb-2 font-mono text-[11px] tracking-[0.2em] text-page/35 uppercase">Content</p>
            <ul class="space-y-1">
                @foreach ($nav as $item)
                    @php $active = request()->routeIs($item['match']); @endphp
                    <li>
                        <a
                            href="{{ route($item['route']) }}"
                            @if ($active) aria-current="page" @endif
                            @class([
                                'group relative flex items-center gap-3 rounded-xl px-3 py-2.5 font-archivo text-[15px] transition',
                                'bg-white/10 text-white' => $active,
                                'text-page/65 hover:bg-white/5 hover:text-white' => ! $active,
                            ])
                        >
                            @if ($active)<span class="absolute top-2 bottom-2 left-0 w-[3px] rounded-full bg-lime"></span>@endif
                            <x-icon :name="$item['icon']" :class="$active ? 'size-[19px] text-lime' : 'size-[19px]'" />
                            {{ $item['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>

            <p class="mt-8 px-3 pb-2 font-mono text-[11px] tracking-[0.2em] text-page/35 uppercase">Website</p>
            <a href="{{ route('home') }}" target="_blank" rel="noopener" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-[15px] text-page/65 transition hover:bg-white/5 hover:text-white">
                <x-icon name="external" class="size-[19px]" /> View site
            </a>
        </nav>

        <div class="relative m-3 rounded-2xl border border-white/8 bg-white/5 p-3">
            <div class="flex items-center gap-3">
                <span class="grid size-10 shrink-0 place-items-center rounded-full bg-lime font-semibold text-on-lime">{{ str($user->name)->substr(0, 1)->upper() }}</span>
                <div class="min-w-0 leading-tight">
                    <p class="truncate text-sm font-medium text-white">{{ $user->name }}</p>
                    <p class="truncate text-xs text-page/50">{{ $user->email }}</p>
                </div>
                <form method="POST" action="{{ route('admin.logout') }}" class="ml-auto">
                    @csrf
                    <button type="submit" class="grid size-9 place-items-center rounded-full text-page/60 transition hover:bg-white/10 hover:text-white" title="Sign out">
                        <x-icon name="logout" class="size-[18px]" /><span class="sr-only">Sign out</span>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    {{-- Main --}}
    <div class="lg:pl-[272px]">
        <header class="sticky top-0 z-30 flex items-center gap-3 border-b border-navy/8 bg-page/85 px-5 py-3 backdrop-blur-md lg:hidden">
            <button type="button" class="icon-btn" @click="nav = true" :aria-expanded="nav.toString()" aria-expanded="false">
                <x-icon name="menu" /><span class="sr-only">Open menu</span>
            </button>
            <p class="font-semibold">{{ $title }}</p>
        </header>

        <main id="admin-main" class="mx-auto max-w-[1200px] px-5 py-8 sm:px-8 lg:px-10 lg:py-10">
            @if ($heading || isset($actions))
                <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
                    <div>
                        @isset($breadcrumb)
                            <div class="mb-2 font-archivo text-sm text-muted">{{ $breadcrumb }}</div>
                        @endisset
                        <h1 class="heading font-archivo text-[clamp(2rem,3.2vw,2.75rem)] leading-[1.05] font-light tracking-[-1.2px]">{{ $heading }}</h1>
                        @if ($subtitle)<p class="mt-2 max-w-[640px] text-[15px] text-muted">{{ $subtitle }}</p>@endif
                    </div>
                    @isset($actions)
                        <div class="flex flex-wrap items-center gap-3">{{ $actions }}</div>
                    @endisset
                </div>
            @endif

            @if (session('status'))
                <div x-data="flash" x-show="show" x-transition.opacity.duration.300ms role="status"
                     class="mb-6 flex items-center gap-3 rounded-2xl border border-lime/40 bg-[#F2F9E8] px-4 py-3 text-[15px] text-navy">
                    <span class="grid size-7 shrink-0 place-items-center rounded-full bg-lime text-on-lime"><x-icon name="check" class="size-4" /></span>
                    <p class="flex-1">{{ session('status') }}</p>
                    <button type="button" class="icon-btn size-8" @click="show = false"><x-icon name="close" class="size-4" /><span class="sr-only">Dismiss</span></button>
                </div>
            @endif

            @if ($errors->any())
                <div role="alert" class="mb-6 flex items-start gap-3 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-[15px] text-red-800">
                    <span class="mt-0.5 grid size-6 shrink-0 place-items-center rounded-full bg-red-600 font-bold text-white">!</span>
                    <p>Please fix the {{ $errors->count() === 1 ? 'highlighted field' : $errors->count().' highlighted fields' }} below.</p>
                </div>
            @endif

            {{ $slot }}
        </main>
    </div>

    {{-- Shared delete confirmation --}}
    <div x-data="confirmDelete" @confirm-delete.window="open($event.detail.action, $event.detail.name, $event.detail.hasImage)">
        <dialog x-ref="dialog" class="m-auto w-[min(440px,calc(100vw-32px))] rounded-[22px] bg-white p-0 text-navy shadow-2xl backdrop:bg-navy/60 backdrop:backdrop-blur-sm" aria-labelledby="confirm-title">
            <form method="POST" :action="action" class="p-6">
                @csrf
                @method('DELETE')
                <span class="grid size-12 place-items-center rounded-full bg-red-50 text-red-600"><x-icon name="trash" class="size-6" /></span>
                <h2 id="confirm-title" class="mt-4 text-xl font-semibold tracking-[-0.4px]">Delete this item?</h2>
                <p class="mt-2 text-[15px] text-muted">
                    “<span x-text="name" class="font-medium text-navy"></span>” will be removed from the site<span x-show="hasImage">, along with its image</span>. This cannot be undone.
                </p>
                <div class="mt-6 flex justify-end gap-3">
                    <button type="button" class="btn-ghost" @click="close()" autofocus>Cancel</button>
                    <button type="submit" class="btn-danger">Delete</button>
                </div>
            </form>
        </dialog>
    </div>
</body>
</html>
