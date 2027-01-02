{{--
    Below the opening: four reasons to get in touch, in the place where large firms show customer logos. Only things
    that are true and written in the offer, no invented numbers or references.
--}}
@php
    $company = config('company');

    $points = [
        ['icon' => 'file-text', 'title' => 'Festpreis', 'text' => 'Paket, Preis und Zeitplan stehen vor dem Start fest.'],
        ['icon' => 'clock', 'title' => 'Zahlung in drei Schritten', 'text' => implode(', ', array_map(fn (array $part) => $part['percent']."\u{00A0}% ".$part['when'], $company['instalments'])).'.'],
        ['icon' => 'user', 'title' => 'Direkt mit dem Entwickler', 'text' => 'Ohne Agentur und ohne Weiterreichen.'],
        ['icon' => 'shield-check', 'title' => 'Nutzungsrechte bei Ihnen', 'text' => 'Nach vollständiger Bezahlung, ohne Lizenzgebühren für meine Software.'],
    ];
@endphp

<section aria-label="Worauf Sie sich verlassen können" class="border-b border-line">
    <ul class="wrap grid gap-x-8 py-4 sm:grid-cols-2 lg:grid-cols-4 lg:py-10">
        @foreach ($points as $point)
            <li class="flex gap-3.5 py-4 lg:py-0">
                <span class="grid size-11 shrink-0 place-items-center rounded-xl bg-accent-soft text-accent-text">
                    <x-icon :name="$point['icon']" class="size-5" />
                </span>
                <div>
                    <p class="font-bold leading-snug">{{ $point['title'] }}</p>
                    <p class="mt-1 text-[0.9375rem] leading-snug text-soft">{{ $point['text'] }}</p>
                </div>
            </li>
        @endforeach
    </ul>
</section>
