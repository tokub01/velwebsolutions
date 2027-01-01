{{--
    Site header: the navigation in one row on large screens, with a panel of all solutions behind "Leistungen", and on
    small screens a bottom sheet. Both are built on the Popover API, which closes by itself on Escape or a tap outside.
--}}
@props(['enquiry' => '/kontakt', 'bar' => false])

@php
    use App\ServicePages;

    $links = [
        'preise' => 'Preise',
        'ratgeber' => 'Ratgeber',
        'ueber-mich' => 'Über mich',
        'faq' => 'FAQ',
    ];

    $solutions = [
        ...array_column(ServicePages::all(), 'label', 'path'),
        '/webdesign-krefeld' => 'Webdesign Krefeld',
    ];
    $inSolutions = request()->is('leistungen', ...array_map(fn (string $path) => ltrim($path, '/'), array_keys($solutions)));
@endphp

<header class="on-night site-header">
    <div class="wrap flex h-16 items-center justify-between gap-2 md:h-[4.5rem]">
        <a href="/" class="flex min-h-11 shrink-0 items-center gap-2 sm:gap-2.5">
            <x-logo class="size-6 text-tape sm:size-7" />
            <span class="text-lg font-extrabold tracking-tight sm:text-xl">VelWebSolutions</span>
        </a>

        <nav class="hidden items-center gap-8 lg:flex" aria-label="Hauptnavigation">
            <button type="button" popovertarget="solutions-menu" class="nav-link solutions-toggle" @if ($inSolutions) data-current @endif>
                Leistungen <x-icon name="chevron-down" class="size-4" />
            </button>
            @foreach ($links as $path => $label)
                <a href="/{{ $path }}" @if (request()->is($path, $path.'/*')) aria-current="page" @endif class="nav-link">{{ $label }}</a>
            @endforeach
        </nav>

        <div class="flex items-center gap-2">
            {{-- Too narrow for the words below 23.5rem, and no room at all below 22.5rem: the menu has the link too. --}}
            {{-- On phones the bar at the bottom of the screen does this job, where a page has one. --}}
            <a href="{{ $enquiry }}" @class(['btn btn-light btn-sm', 'max-md:hidden' => $bar, 'max-[22.49rem]:hidden' => ! $bar])>
                <x-icon name="send" class="size-4 min-[23.5rem]:hidden" />
                <span class="sr-only min-[23.5rem]:not-sr-only sm:hidden">Anfragen</span>
                <span class="hidden sm:inline">Erstgespräch anfragen</span>
            </a>

            <button type="button" popovertarget="mobile-menu" class="icon-btn lg:hidden" aria-label="Menü öffnen">
                <x-icon name="menu" class="size-6" />
            </button>
        </div>
    </div>
</header>

<x-solutions-menu />

<div id="mobile-menu" popover class="mobile-menu lg:hidden">
    {{-- Catches taps beside the sheet; keyboard and screen readers use Escape or the close button. --}}
    <button type="button" popovertarget="mobile-menu" popovertargetaction="hide" class="mobile-menu-backdrop" tabindex="-1" aria-hidden="true"></button>

    <nav aria-label="Mobile Navigation" class="mobile-menu-sheet">
        <div class="flex items-center justify-between gap-4">
            <p class="font-bold text-soft">Menü</p>
            <button type="button" popovertarget="mobile-menu" popovertargetaction="hide" class="icon-btn" aria-label="Menü schließen">
                <x-icon name="x" class="size-6" />
            </button>
        </div>

        <ul class="mt-2 grid grid-cols-2 gap-2">
            @foreach ($solutions as $path => $label)
                <li @class(['col-span-2' => $loop->last && $loop->count % 2 === 1])>
                    <a href="{{ $path }}" @if (request()->is(ltrim($path, '/'))) aria-current="page" @endif class="menu-tile">{{ $label }}</a>
                </li>
            @endforeach
        </ul>

        <ul class="mt-2">
            @foreach (['leistungen' => 'Alle Leistungen', ...$links, 'kontakt' => 'Kontakt'] as $path => $label)
                <li>
                    <a href="/{{ $path }}" @if (request()->is($path)) aria-current="page" @endif class="menu-link">
                        {{ $label }}
                        <x-icon name="arrow-right" class="size-5 text-soft" />
                    </a>
                </li>
            @endforeach
        </ul>

        <p class="py-4 text-sm text-soft">Antwort {{ config('company.response_time') }}.</p>

        <a href="/kontakt" class="btn btn-primary w-full">Erstgespräch anfragen</a>
    </nav>
</div>
