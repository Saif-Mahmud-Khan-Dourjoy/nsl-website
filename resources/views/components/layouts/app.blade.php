@props([
    'title' => null,
    'description' => null,
    'ogImage' => null,
    'footerBackdrop' => 'bg-paper',
    'nav' => true,
    'footer' => true,
])
@php
    $siteName = config('site.name');
    $fullTitle = $title ? "{$title} | {$siteName}" : "{$siteName} | ".config('site.tagline');
    $description = $description ?? config('site.description');
    $ogImage = $ogImage ?? asset('og-image.png');
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $fullTitle }}</title>
    <meta name="description" content="{{ $description }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta name="theme-color" content="#0E1620">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:title" content="{{ $fullTitle }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="{{ $siteName }}: {{ config('site.tagline') }}">
    <meta property="og:locale" content="en_US">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $fullTitle }}">
    <meta name="twitter:description" content="{{ $description }}">
    <meta name="twitter:image" content="{{ $ogImage }}">

    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32.png') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('favicon-192.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">

    {{-- Above-the-fold fonts --}}
    @foreach (['archivo/archivo-latin-300-normal.woff2', 'inter/inter-latin-400-normal.woff2', 'instrument-serif/instrument-serif-latin-400-italic.woff2'] as $font)
        <link rel="preload" as="font" type="font/woff2" href="{{ Vite::asset('resources/fonts/'.$font) }}" crossorigin>
    @endforeach

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body {{ $attributes->class(['min-h-dvh']) }} id="top">
    <a href="#main" class="sr-only z-[60] rounded-full bg-navy px-5 py-3 text-white focus:not-sr-only focus:fixed focus:top-4 focus:left-4">Skip to content</a>

    <main id="main">
        {{ $slot }}
    </main>

    @if ($footer)
        <x-site-footer :backdrop="$footerBackdrop" />
    @endif

    @if ($nav)
        <x-floating-nav />
    @endif

    @if (str_starts_with(config('site.links.book_call'), 'https://calendly.com/'))
        <x-calendly-modal :url="config('site.links.book_call')" />
    @endif

    @stack('body')
</body>
</html>
