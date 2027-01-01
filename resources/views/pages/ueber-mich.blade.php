@php
    $company = config('company');

    $facts = [
        'Name' => $company['owner'],
        'Abschluss' => $company['degree'],
        'Position' => $company['role'],
        'Standort' => $company['town'].', remote in ganz Deutschland',
        'Rechtsform' => 'Einzelunternehmen',
    ];

    $experience = [
        ['title' => 'Geschäftskritische Systeme', 'text' => 'Entwicklung und Architektur hochverfügbarer Systeme im Enterprise-Umfeld.'],
        ['title' => 'Große Plattformen', 'text' => 'Mitarbeit an der Architektur von Plattformen mit großen Nutzerzahlen und an der Anbindung komplexer Payment-Systeme.'],
    ];

    $standards = [
        ['title' => 'Wartbarkeit', 'text' => 'Code muss auch in fünf Jahren noch verständlich sein. Ich setze konsequent auf Clean Code und dokumentierte Architekturen.'],
        ['title' => 'Performance', 'text' => 'Lange Ladezeiten kosten Geschäft. Meine Systeme sind auf Geschwindigkeit optimiert, von der Datenbankabfrage bis zur Oberfläche.'],
    ];
@endphp

<x-layouts.guest
    title="Über mich | VelWebSolutions"
    :description="$company['owner'].', '.$company['degree'].' und '.$company['role'].' aus '.$company['town'].'.'"
>
    <x-page-intro crumb="Über mich" heading="Über mich">
        <p class="lead">Ich übersetze komplexe Geschäftslogik in schnelle, wartbare und skalierbare Software.</p>
    </x-page-intro>

    <section class="wrap section register">
        <div>
            <h2 class="h-section">Profil</h2>
        </div>
        <div class="grid gap-8 md:grid-cols-[minmax(0,20rem)_1fr] md:items-start md:gap-10">
            <x-portrait sizes="(min-width: 768px) 320px, calc(100vw - 40px)" priority class="aspect-square w-full rounded-xl object-cover" />
            <div>
                <p class="text-lg">
                    Als studierter Informatiker betrachte ich Software als Ökosystem. Ob für Plattformen mit vielen Nutzern
                    oder komplexe ERP-Strukturen: Belastbarkeit und Wartbarkeit sind mein Standard. Neben meiner Tätigkeit
                    im Enterprise-Umfeld konzipiere ich für den Mittelstand digitale Schaltzentralen.
                </p>
                <dl class="mt-6 border-t border-line">
                    @foreach ($facts as $term => $value)
                        <div class="grid grid-cols-[7.5rem_1fr] gap-4 border-b border-line py-3">
                            <dt class="text-soft">{{ $term }}</dt>
                            <dd class="font-semibold">{{ $value }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>
        </div>
    </section>

    <section class="border-y border-line bg-subtle">
        <div class="wrap section register">
            <div>
                <h2 class="h-section">Erfahrung</h2>
            </div>
            <ul class="grid gap-4 md:grid-cols-2 lg:gap-5">
                @foreach ($experience as $entry)
                    <li class="tile">
                        <h3 class="h-item">{{ $entry['title'] }}</h3>
                        <p class="mt-2 text-soft">{{ $entry['text'] }}</p>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    <section class="wrap section register">
        <div>
            <h2 class="h-section">Standards</h2>
        </div>
        <div>
            <ul class="rows">
                @foreach ($standards as $standard)
                    <li>
                        <h3 class="h-item">{{ $standard['title'] }}</h3>
                        <p class="mt-2 max-w-2xl text-soft">{{ $standard['text'] }}</p>
                    </li>
                @endforeach
            </ul>
            <figure class="mt-10 border-l-2 border-l-accent pl-5">
                <blockquote class="max-w-2xl text-xl leading-normal">
                    <p>„Ich spreche Ihre Sprache, nicht die des Computers. Gemeinsam bauen wir Werkzeuge, die entlasten.“</p>
                </blockquote>
                <figcaption class="mt-3 text-soft">{{ $company['owner'] }}</figcaption>
            </figure>
        </div>
    </section>

    <div class="border-t border-line">
        <x-cta />
    </div>
</x-layouts.guest>
