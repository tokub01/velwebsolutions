{{--
    Page shell for every page: head meta, header and footer.

    Usage: <x-layouts.guest title="..." description="..." robots="noindex, follow"> ... </x-layouts.guest>
--}}
@props([
    'title' => 'Tobias Kubina - VelWebSolutions',
    'description' => 'Ihre Webentwicklung Agentur.',
    'robots' => null,
    'ogTitle' => null,
    'ogDescription' => null,
])

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>{{ $title }}</title>
    <meta name="description" content="{{ $description }}">
    <meta name="color-scheme" content="light dark">
    <meta name="theme-color" content="#eef1f4" media="(prefers-color-scheme: light)">
    <meta name="theme-color" content="#0d1218" media="(prefers-color-scheme: dark)">
    @if ($robots)
        <meta name="robots" content="{{ $robots }}">
    @endif
    @if ($ogTitle)
        <meta property="og:title" content="{{ $ogTitle }}">
    @endif
    @if ($ogDescription)
        <meta property="og:description" content="{{ $ogDescription }}">
    @endif
    <meta property="og:type" content="website">
    <meta property="og:image" content="{{ asset('og-image.png') }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <link rel="icon" href="/favicon.ico" sizes="32x32">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">
    <link rel="manifest" href="/site.webmanifest">
    <link rel="preload" href="{{ Vite::asset('resources/fonts/archivo-latin.woff2') }}" as="font" type="font/woff2" crossorigin>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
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
