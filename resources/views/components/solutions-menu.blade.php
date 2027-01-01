{{--
    The panel below the header on large screens: every kind of software with one line each, the way large software
    companies present their range. It is a popover, so Escape and a click elsewhere close it without any script.
--}}
@php
    use App\ServicePages;

    $solutions = [
        ...array_values(ServicePages::all()),
        ['path' => '/webdesign-krefeld', 'label' => 'Webdesign Krefeld', 'icon' => 'map-pin', 'teaser' => 'Software und Websites aus Krefeld'],
    ];
@endphp

<div id="solutions-menu" popover class="solutions-menu">
    <nav aria-label="Leistungen" class="wrap py-6">
        <ul class="grid grid-cols-5 gap-2 xl:gap-4">
            @foreach ($solutions as $solution)
                <li>
                    <a href="{{ $solution['path'] }}" @if (request()->is(ltrim($solution['path'], '/'))) aria-current="page" @endif class="solution-link">
                        <x-icon :name="$solution['icon']" class="size-6 text-accent-text" />
                        <span class="mt-3 block font-bold">{{ $solution['label'] }}</span>
                        <span class="mt-1 block text-[0.9375rem] leading-snug text-soft">{{ $solution['teaser'] }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
        <div class="mt-5 flex flex-wrap items-center gap-x-8 border-t border-line pt-2">
            <a href="/leistungen" class="more-link">Alle Leistungen im Überblick</a>
            <a href="/leistungen#support" class="more-link">Wartung und Support</a>
            <p class="ml-auto text-[0.9375rem] text-soft">Das Erstgespräch ist kostenlos.</p>
        </div>
    </nav>
</div>
