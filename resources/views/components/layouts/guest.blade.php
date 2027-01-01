{{--
    Page shell for every page: head meta, header and footer.

    Usage: <x-layouts.guest title="..." description="..." robots="noindex, follow"> ... </x-layouts.guest>
--}}
@props([
    'title' => 'Tobias Kubina - VelWebSolutions',
    'description' => null,
    'robots' => null,
])

@php
    $description ??= 'Individuelle ERP- und CRM-Systeme, Websites und Portale für '.config('company.audience').'. '
        .config('company.owner').', '.config('company.town').'.';
@endphp

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>{{ $title }}</title>
    <meta name="description" content="{{ $description }}">
    <meta name="color-scheme" content="light dark">
    <meta name="theme-color" content="#111845" media="(prefers-color-scheme: light)">
    <meta name="theme-color" content="#10163f" media="(prefers-color-scheme: dark)">
    @if ($robots)
        <meta name="robots" content="{{ $robots }}">
    @endif
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:image" content="{{ asset('og-image.png') }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <link rel="icon" href="/favicon.ico" sizes="32x32">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">
    <link rel="manifest" href="/site.webmanifest">
    <link rel="preload" href="{{ Vite::asset('resources/fonts/schibsted-grotesk-latin.woff2') }}" as="font" type="font/woff2" crossorigin>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {{-- Parts that only work with JavaScript (the tape measure) stay away without it. --}}
    <noscript><style>.needs-js { display: none !important; }</style></noscript>
    @stack('head')
    {{-- Browsers that support it fetch the next page as soon as a visitor is about to open a link. --}}
    <script type="speculationrules">
        {"prefetch": [{"where": {"and": [{"href_matches": "/*"}, {"not": {"href_matches": "/kontakt"}}]}, "eagerness": "moderate"}]}
    </script>
</head>
<body class="flex min-h-svh flex-col font-sans antialiased">
    <a href="#inhalt" class="btn btn-primary btn-sm sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-50 focus:px-4">
        Zum Inhalt springen
    </a>

    <x-page-header />

    <main id="inhalt" class="grow">
        {{ $slot }}
    </main>

    <x-page-footer />
</body>
</html>
