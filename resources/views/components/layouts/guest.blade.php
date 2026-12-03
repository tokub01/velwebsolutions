{{--
    Page shell for every page: head meta, fixed header, footer and cookie banner.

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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <meta name="description" content="{{ $description }}">
    <meta name="theme-color" content="#dc2626">
    @if ($robots)
        <meta name="robots" content="{{ $robots }}">
    @endif
    @if ($ogTitle)
        <meta property="og:title" content="{{ $ogTitle }}">
    @endif
    @if ($ogDescription)
        <meta property="og:description" content="{{ $ogDescription }}">
    @endif
    <link rel="icon" type="image/png" href="/velweb-favicon-32x32.jpg">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body x-data x-effect="document.body.style.overflow = $store.consent.visible ? 'hidden' : ''">
    <div class="antialiased font-sans overflow-hidden">
        <div class="flex flex-col min-h-dvh">
            <x-page-header />

            <main class="grow">
                {{ $slot }}
            </main>

            <footer class="mt-auto">
                <x-page-footer />
            </footer>
        </div>
    </div>

    <x-cookie-banner />
</body>
</html>
