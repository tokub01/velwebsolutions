{{--
    Opening of every sub page: breadcrumb, headline and introduction.

    Usage: <x-page-intro crumb="Leistungen"><x-slot:heading>...</x-slot:heading> <p class="lead">...</p></x-page-intro>
--}}
@props(['crumb', 'heading'])

<div class="wrap pt-3 pb-12 md:pb-20">
    <nav aria-label="Breadcrumb">
        <ol class="flex items-center gap-2 text-sm text-soft">
            <li><a href="/" class="inline-flex min-h-11 items-center gap-1.5 hover:text-ink"><x-icon name="home" class="size-4" /> Start</a></li>
            <li aria-hidden="true">/</li>
            <li aria-current="page" class="font-semibold text-ink">{{ $crumb }}</li>
        </ol>
    </nav>

    <h1 class="h-display mt-6 md:mt-10">{{ $heading }}</h1>

    <div class="mt-6 space-y-4">
        {{ $slot }}
    </div>
</div>
