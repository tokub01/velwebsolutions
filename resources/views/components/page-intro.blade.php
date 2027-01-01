{{--
    Opening of every sub page: breadcrumb, headline and introduction.

    Usage: <x-page-intro crumb="Leistungen" heading="Leistungen"> <p class="lead">...</p> </x-page-intro>
--}}
@props(['crumb', 'heading'])

<div class="blueprint border-b border-line">
    <div class="wrap pt-3 pb-10 md:pb-16">
        <nav aria-label="Breadcrumb">
            <ol class="flex items-center gap-2 text-sm text-soft">
                <li><a href="/" class="inline-flex min-h-11 items-center hover:text-ink">Start</a></li>
                <li aria-hidden="true">/</li>
                <li aria-current="page" class="font-semibold text-ink">{{ $crumb }}</li>
            </ol>
        </nav>

        <h1 class="h-page mt-5 max-w-4xl md:mt-10">{{ $heading }}</h1>

        <div class="mt-5 space-y-5">
            {{ $slot }}
        </div>
    </div>
</div>
