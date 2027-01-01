{{--
    Site header: the navigation in one row on large screens and, on small screens, a bottom sheet built on the
    Popover API, which closes by itself on Escape or a tap outside.
--}}
@php
    $links = [
        'leistungen' => 'Leistungen',
        'ablauf' => 'Ablauf und Preise',
        'ueber-mich' => 'Über mich',
        'faq' => 'FAQ',
    ];
@endphp

<header class="site-header">
    <div class="wrap flex h-16 items-center justify-between gap-2">
        <a href="/" class="flex min-h-11 shrink-0 items-center gap-2 sm:gap-2.5">
            <span class="grid size-8 place-items-center rounded-md bg-brand text-white sm:size-9">
                <x-logo class="size-4 sm:size-5" />
            </span>
            <span class="text-[1.0625rem] font-bold tracking-tight font-stretch-[90%] sm:text-lg">VelWebSolutions</span>
        </a>

        <nav class="hidden items-center gap-7 lg:flex" aria-label="Hauptnavigation">
            @foreach ($links as $path => $label)
                <a href="/{{ $path }}" @if (request()->is($path)) aria-current="page" @endif class="nav-link">{{ $label }}</a>
            @endforeach
        </nav>

        <div class="flex items-center gap-2">
            {{-- Too narrow for the words below 23.5rem, and no room at all below 22.5rem: the menu has the link too. --}}
            <a href="/kontakt" class="btn btn-primary btn-sm max-[22.49rem]:hidden">
                <x-icon name="send" class="size-4 min-[23.5rem]:hidden" />
                <span class="sr-only min-[23.5rem]:not-sr-only sm:hidden">Anfragen</span>
                <span class="hidden sm:inline">Projekt anfragen</span>
            </a>

            <button type="button" popovertarget="mobile-menu" class="icon-btn lg:hidden" aria-label="Menü öffnen">
                <x-icon name="menu" class="size-6" />
            </button>
        </div>
    </div>
</header>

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

        <ul class="mt-2">
            @foreach ([...$links, 'kontakt' => 'Kontakt'] as $path => $label)
                <li>
                    <a href="/{{ $path }}" @if (request()->is($path)) aria-current="page" @endif class="menu-link">
                        {{ $label }}
                        <x-icon name="arrow-right" class="size-5 text-soft" />
                    </a>
                </li>
            @endforeach
        </ul>

        <p class="py-4 text-sm text-soft">Antwort {{ config('company.response_time') }}.</p>

        <a href="/kontakt" class="btn btn-primary w-full">Projekt anfragen</a>
    </nav>
</div>
