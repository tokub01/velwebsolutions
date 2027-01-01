{{--
    Page shell for every page: head meta, header and footer.

    Usage: <x-layouts.guest title="..." description="..." robots="noindex, follow"> ... </x-layouts.guest>
    A page with its own enquiry form passes enquiry="#anfrage", so the buttons lead there. Pages that sell nothing
    pass :bar="false" to do without the bar on phones.
--}}
@props([
    'title' => 'Tobias Kubina - VelWebSolutions',
    'description' => null,
    'robots' => null,
    'enquiry' => '/kontakt',
    'bar' => true,
    'type' => 'website',
])

@php
    $description ??= 'Websites, Shops und Webanwendungen für '.config('company.audience').', dazu ERP, CRM und Apps. 100 % remote aus '
        .config('company.town').', '.\App\Pricing::euro(config('company.hourly_rate')).' netto pro Stunde.';

    $shareImage = \App\Seo::shareImage();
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
    @else
        {{-- Search results may show the large picture of the page. --}}
        <meta name="robots" content="max-image-preview:large">
        <link rel="canonical" href="{{ \App\Seo::currentUrl() }}">
    @endif
    <meta property="og:site_name" content="{{ config('company.name') }}">
    <meta property="og:locale" content="de_DE">
    <meta name="twitter:card" content="summary_large_image">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ \App\Seo::currentUrl() }}">
    <meta property="og:type" content="{{ $type }}">
    <meta property="og:image" content="{{ $shareImage['url'] }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="{{ $shareImage['alt'] }}">
    <link rel="icon" href="/favicon.ico" sizes="32x32">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">
    <link rel="manifest" href="/site.webmanifest">
    <link rel="preload" href="{{ Vite::asset('resources/fonts/schibsted-grotesk-latin.woff2') }}" as="font" type="font/woff2" crossorigin>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {{-- Parts that only work with JavaScript (the tape measure) stay away without it. --}}
    <noscript><style>.needs-js { display: none !important; } .cta-bar { visibility: visible !important; translate: none !important; }</style></noscript>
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

    <x-page-header :enquiry="$enquiry" :bar="$bar" />

    <main id="inhalt" class="grow">
        {{ $slot }}
    </main>

    <x-page-footer />

    @if ($bar)
        <x-cta-bar :href="$enquiry" />
    @endif
</body>
</html>
