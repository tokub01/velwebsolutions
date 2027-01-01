{{--
    Opening of every sub page: breadcrumb, headline and introduction, on the dark blue of the header. The optional
    slot "aside" stands beside them on large screens.

    Usage: <x-page-intro crumb="Leistungen" heading="Leistungen"> <p class="lead">...</p> </x-page-intro>
    Pages below another one name it in "parent": :parent="['Ratgeber' => '/ratgeber']". With "showcase" the aside is a
    large product picture of equal width.
--}}
@props(['crumb', 'heading', 'aside' => null, 'parent' => [], 'showcase' => false])

<x-structured-data :data="[\App\Seo::breadcrumbs(['Start' => '/', ...$parent, $crumb => '/'.request()->path()])]" />

<div class="on-night">
    {{-- With a picture beside the text, the picture stands on the lower edge of the band. --}}
    <div @class(['wrap pt-3', 'pb-12 md:pb-20' => ! $aside])>
        <nav aria-label="Breadcrumb">
            <ol class="flex items-center gap-2 text-sm text-soft">
                @foreach (['Start' => '/', ...$parent] as $label => $path)
                    <li><a href="{{ $path }}" class="inline-flex min-h-11 items-center hover:text-ink">{{ $label }}</a></li>
                    <li aria-hidden="true">/</li>
                @endforeach
                <li aria-current="page" class="font-bold text-ink">{{ $crumb }}</li>
            </ol>
        </nav>

        <div @class([
            'mt-5 md:mt-10',
            'grid gap-6 lg:grid-cols-[minmax(0,7fr)_minmax(0,5fr)] lg:items-end lg:gap-16' => $aside && ! $showcase,
            'grid grid-cols-1 gap-10 pb-14 md:pb-20 lg:grid-cols-2 lg:items-center lg:gap-14' => $aside && $showcase,
        ])>
            <div @class(['lg:pb-20' => $aside && ! $showcase])>
                <h1 @class(['h-page max-w-4xl', 'h-page-showcase' => $showcase])>{{ $heading }}</h1>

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
