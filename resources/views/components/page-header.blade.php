{{--
    Site header: desktop navigation with the "Info" dropdown (Alpine.js) and, on small screens, a bottom sheet
    built on the Popover API, which closes by itself on Escape or a tap outside.
--}}
@php
    $mainLinks = [
        ['path' => 'leistungen', 'label' => 'Leistungen', 'icon' => 'code'],
        ['path' => 'ueber-mich', 'label' => 'Über mich', 'icon' => 'user'],
    ];
    $dropdownLinks = [
        ['path' => 'technologien', 'label' => 'Technologien', 'icon' => 'zap'],
        ['path' => 'faq', 'label' => 'FAQ', 'icon' => 'help-circle'],
    ];
    $inDropdown = request()->is('technologien', 'faq');
@endphp

<header class="site-header">
    <div class="wrap flex h-16 items-center justify-between gap-2">
        <a href="/" class="flex min-h-11 shrink-0 items-center gap-2.5">
            <span class="grid size-9 place-items-center rounded-lg border border-line bg-white text-brand">
                <x-logo class="size-5" />
            </span>
            <span class="leading-none">
                <span class="block text-lg font-extrabold font-stretch-[78%]">VelWeb<span class="text-signal-text">Solutions</span></span>
                <span class="mt-1 hidden text-xs text-soft min-[22.5rem]:block">Tobias Kubina</span>
            </span>
        </a>

        <nav class="hidden items-center gap-8 lg:flex" aria-label="Hauptnavigation">
            @foreach ($mainLinks as $link)
                <a href="/{{ $link['path'] }}" @if (request()->is($link['path'])) aria-current="page" @endif class="nav-link">{{ $link['label'] }}</a>
            @endforeach

            <div
                class="relative"
                x-data="{ open: false }"
                @mouseenter="open = true"
                @mouseleave="open = false"
                @click.outside="open = false"
                @focusout="if (! $el.contains($event.relatedTarget)) open = false"
                @keydown.escape="open = false; $refs.toggle.focus()"
            >
                <button
                    type="button"
                    x-ref="toggle"
                    @click="open = true"
                    x-bind:aria-expanded="open.toString()"
                    aria-expanded="false"
                    aria-controls="info-menu"
                    class="nav-link"
                    @if ($inDropdown) data-active @endif
                >
                    Info <x-icon name="chevron-down" class="size-4 transition-transform" x-bind:class="{ 'rotate-180': open }" />
                </button>
                <div id="info-menu" x-show="open" x-cloak x-transition.opacity.duration.150ms class="absolute top-full right-0 w-56 pt-2">
                    <ul class="sheet p-2 shadow-xl">
                        @foreach ($dropdownLinks as $link)
                            <li>
                                <a
                                    href="/{{ $link['path'] }}"
                                    @if (request()->is($link['path'])) aria-current="page" @endif
                                    class="flex min-h-11 items-center gap-3 rounded-lg px-3 font-semibold hover:bg-muted aria-[current=page]:text-signal-text"
                                >
                                    <x-icon :name="$link['icon']" class="size-4 text-soft" />
                                    {{ $link['label'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </nav>

        <div class="flex items-center gap-2">
            <a href="/kontakt" class="btn btn-primary btn-sm">
                <x-icon name="send" class="size-4" />
                <span class="sr-only min-[22.5rem]:not-sr-only">Anfragen</span>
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

    <div class="mobile-menu-sheet">
        <div class="flex items-center justify-between gap-4">
            <p class="font-bold text-soft">Navigation</p>
            <button type="button" popovertarget="mobile-menu" popovertargetaction="hide" class="icon-btn" aria-label="Menü schließen">
                <x-icon name="x" class="size-6" />
            </button>
        </div>

        <nav aria-label="Mobile Navigation">
            <ul>
                @foreach ([...$mainLinks, ...$dropdownLinks] as $link)
                    <li>
                        <a href="/{{ $link['path'] }}" @if (request()->is($link['path'])) aria-current="page" @endif class="menu-link">
                            <x-icon :name="$link['icon']" class="size-5 text-soft" />
                            {{ $link['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>

        <p class="flex items-center gap-3 py-5 text-sm">
            <span class="dot-ok"></span>
            <span><span class="text-soft">Verfügbarkeit:</span> <strong>Remote verfügbar</strong></span>
        </p>

        <a href="/kontakt" class="btn btn-primary w-full">Anfragen</a>
    </div>
</div>
