@php
    $company = config('company');

    $facts = [
        'Name' => $company['owner'],
        'Abschluss' => $company['degree'],
        'Position' => $company['role'],
        'Schwerpunkt' => 'Laravel für Web und Server, native Apps für iOS und Android',
        'Standort' => $company['town'],
        'Arbeitsweise' => "100\u{00A0}% remote, in ganz Deutschland",
        'Projektarbeit' => "bis zu {$company['project_hours_per_month']}\u{00A0}Stunden im Monat",
        'Rechtsform' => 'Einzelunternehmen',
    ];

    $experience = [
        ['title' => 'Geschäftskritische Systeme', 'text' => 'Entwicklung und Architektur hochverfügbarer Systeme im Enterprise-Umfeld.'],
        ['title' => 'Große Plattformen', 'text' => 'Mitarbeit an der Architektur von Plattformen mit großen Nutzerzahlen und an der Anbindung komplexer Payment-Systeme.'],
    ];

    $standards = [
        ['title' => 'Wartbarkeit', 'text' => 'Code muss auch in fünf Jahren noch verständlich sein. Ich setze konsequent auf Clean Code und dokumentierte Architekturen.'],
        ['title' => 'Performance', 'text' => 'Lange Ladezeiten kosten Geschäft. Meine Systeme sind auf Geschwindigkeit optimiert, von der Datenbankabfrage bis zur Oberfläche.'],
        ['title' => 'KI als Werkzeug', 'text' => 'Ich arbeite unter anderem mit Claude. Was ausgeliefert wird, verantworte ich selbst.'],
    ];
@endphp

<x-layouts.guest
    title="Tobias Kubina, Laravel-Entwickler | VelWebSolutions"
    :description="$company['owner'].', '.$company['degree'].' aus '.$company['town'].': Laravel und native Apps, 100 % remote. Bei mir sprechen Sie direkt mit dem Entwickler.'"
>
    <x-page-intro crumb="Über mich" heading="Über Tobias Kubina">
        <p class="lead">Ich übersetze komplexe Geschäftslogik in schnelle, wartbare und skalierbare Software: Web und Server ausschließlich mit Laravel, Apps nativ.</p>
        <p class="max-w-2xl">
            Als studierter Informatiker betrachte ich Software als Ökosystem. Ob für Plattformen mit vielen Nutzern oder
            komplexe ERP-Strukturen: Belastbarkeit und Wartbarkeit sind mein Standard. Neben meiner Tätigkeit im
            Enterprise-Umfeld konzipiere ich für den Mittelstand digitale Schaltzentralen.
        </p>
        <p class="max-w-2xl">
            Was ich für Betriebe baue: <a href="/website-erstellen-lassen" class="link">Websites</a> und Webanwendungen, dazu
            <a href="/erp-software" class="link">ERP-Software</a>, <a href="/crm-software" class="link">CRM-Software</a> und
            <a href="/app-entwickeln-lassen" class="link">Apps für iOS und Android</a>, die Schritt für Schritt wachsen.
        </p>

        <x-slot:aside>
            <x-portrait sizes="(min-width: 1024px) 420px, calc(100vw - 40px)" priority class="mx-auto block aspect-square w-full max-w-md mask-[linear-gradient(to_right,transparent,#000_12%)] object-cover mix-blend-lighten" />
        </x-slot:aside>
    </x-page-intro>

    <section class="wrap section grid gap-8 lg:grid-cols-[minmax(0,4fr)_minmax(0,7fr)] lg:gap-16">
        <h2 class="h-section">Auf einen Blick</h2>
        <dl class="border-t border-line">
            @foreach ($facts as $term => $value)
                <div class="grid gap-1 border-b border-line py-4 sm:grid-cols-[11rem_1fr] sm:gap-6">
                    <dt class="text-soft">{{ $term }}</dt>
                    <dd class="font-bold">{{ $value }}</dd>
                </div>
            @endforeach
        </dl>
    </section>

    <section class="border-y border-line bg-subtle">
        <div class="wrap section">
            <h2 class="h-section">Erfahrung in der Software&shy;entwicklung</h2>
            <div class="mt-10 grid gap-10 md:grid-cols-2 lg:gap-16">
                @foreach ($experience as $entry)
                    <div class="border-t-4 border-tape pt-5">
                        <h3 class="h-item">{{ $entry['title'] }}</h3>
                        <p class="mt-2 text-soft">{{ $entry['text'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="wrap section grid gap-8 lg:grid-cols-[minmax(0,4fr)_minmax(0,7fr)] lg:gap-16">
        <h2 class="h-section">Meine Standards beim Entwickeln</h2>
        <div>
            <dl class="border-t border-line">
                @foreach ($standards as $standard)
                    <div class="border-b border-line py-6">
                        <dt class="h-item font-bold">{{ $standard['title'] }}</dt>
                        <dd class="mt-2 max-w-2xl text-soft">{{ $standard['text'] }}</dd>
                    </div>
                @endforeach
            </dl>
            <figure class="mt-12">
                <blockquote class="max-w-2xl text-2xl leading-snug font-bold md:text-3xl">
                    <p>„Ich spreche Ihre Sprache, nicht die des Computers. Gemeinsam bauen wir Werkzeuge, die entlasten.“</p>
                </blockquote>
                <figcaption class="mt-4 text-soft">{{ $company['owner'] }}</figcaption>
            </figure>
        </div>
    </section>

    <x-mildcrowd />

    <x-cta />
</x-layouts.guest>
