{{--
    Opening of every sub page: breadcrumb, headline and introduction, on the dark blue of the header. The optional
    slot "aside" stands beside them on large screens.

    Usage: <x-page-intro crumb="Leistungen" heading="Leistungen"> <p class="lead">...</p> </x-page-intro>
--}}
@props(['crumb', 'heading', 'aside' => null])

<div class="on-night">
    {{-- With a picture beside the text, the picture stands on the lower edge of the band. --}}
    <div @class(['wrap pt-3', 'pb-12 md:pb-20' => ! $aside])>
        <nav aria-label="Breadcrumb">
            <ol class="flex items-center gap-2 text-sm text-soft">
                <li><a href="/" class="inline-flex min-h-11 items-center hover:text-ink">Start</a></li>
                <li aria-hidden="true">/</li>
                <li aria-current="page" class="font-bold text-ink">{{ $crumb }}</li>
            </ol>
        </nav>

        <div @class(['mt-5 md:mt-10', 'grid gap-6 lg:grid-cols-[minmax(0,7fr)_minmax(0,5fr)] lg:items-end lg:gap-16' => $aside])>
            <div @class(['lg:pb-20' => $aside])>
                <h1 class="h-page max-w-4xl">{{ $heading }}</h1>

                <div class="mt-5 space-y-6">
                    {{ $slot }}
                </div>
            </div>

            @if ($aside)
                <div>{{ $aside }}</div>
            @endif
        </div>
    </div>
</div>
