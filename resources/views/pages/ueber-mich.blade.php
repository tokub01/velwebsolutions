@php
    $tags = ['Laravel Expert', 'Vue Architect', 'SOLID Design', 'Enterprise Architecture'];

    $standards = [
        ['title' => 'Wartbarkeit', 'desc' => 'Code muss auch in 5 Jahren noch verständlich sein. Ich setze konsequent auf Clean Code und dokumentierte Architekturen.'],
        ['title' => 'Performance', 'desc' => 'Ladezeiten sind Business-Killer. Meine Systeme sind auf Geschwindigkeit optimiert – vom Datenbank-Query bis zum Frontend.'],
    ];

    $experience = [
        ['label' => 'Enterprise', 'title' => 'Senior IT Developer', 'desc' => 'Entwicklung und Architektur geschäftskritischer Systeme im hochverfügbaren Umfeld (Enterprise Level).'],
        ['label' => 'History', 'title' => 'Scale & Performance', 'desc' => 'Mitarbeit an der Architektur von Plattformen mit großen Nutzerzahlen und Anbindung komplexer Payment-Systeme.'],
    ];
@endphp

<x-layouts.guest title="Über mich | Tobias Kubina">
    <x-page-intro crumb="Über mich">
        <x-slot:heading>Technik <br>mit Tiefe.</x-slot:heading>
        <p class="lead">
            Ich baue keine "Webseiten". Ich entwickle <strong>hochperformante Architekturen</strong>, die komplexe
            Business-Logik in skalierbare Lösungen übersetzen.
        </p>
        <p class="font-semibold">Informatiker B.Sc., Senior Software Engineer</p>
    </x-page-intro>

    <section class="border-y border-line bg-surface">
        <div class="wrap section">
            <h2 class="h-section">Profil.</h2>

            <div class="mt-8 grid gap-8 md:mt-12 md:grid-cols-[minmax(0,22rem)_1fr] md:items-start md:gap-14">
                <figure class="overflow-hidden rounded-2xl bg-band text-band-ink">
                    <x-portrait sizes="(min-width: 768px) 352px, calc(100vw - 40px)" class="aspect-square w-full object-cover" />
                    <figcaption class="flex flex-wrap items-baseline justify-between gap-2 border-t border-band-line p-5">
                        <span class="text-band-soft">Status</span>
                        <span class="text-xl font-extrabold font-stretch-[78%]">Senior IT Developer</span>
                    </figcaption>
                </figure>

                <div>
                    <p class="text-[clamp(1.625rem,6.5vw,2.5rem)] leading-tight font-extrabold font-stretch-[78%]">
                        Als studierter Informatiker betrachte ich Software als Ecosystem.
                    </p>
                    <p class="lead mt-6">
                        Ob für Plattformen mit vielen Nutzern oder komplexe ERP-Strukturen – Belastbarkeit und
                        Wartbarkeit sind mein Standard. Neben meiner Enterprise-Tätigkeit konzipiere ich für den
                        Mittelstand digitale Schaltzentralen.
                    </p>
                    <ul class="mt-6 flex flex-wrap gap-2">
                        @foreach ($tags as $tag)
                            <li class="tag">{{ $tag }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section class="wrap section">
        <h2 class="h-section">Clean Standards.</h2>

        <div class="mt-8 grid gap-8 md:mt-12 md:grid-cols-2 md:gap-14">
            @foreach ($standards as $item)
                <div class="border-t-2 border-ink dark:border-ink/40 pt-5">
                    <h3 class="h-item">{{ $item['title'] }}</h3>
                    <p class="mt-3 text-soft">{{ $item['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <section class="border-t border-line bg-surface">
        <div class="wrap section grid gap-10 lg:grid-cols-2 lg:gap-16">
            <div>
                <h2 class="h-section">Track Record.</h2>
                <p class="lead mt-5">
                    Softwareentwicklung ist digitales Handwerk. Meine Systeme folgen klaren Mustern und sind für
                    langlebigen Erfolg ausgelegt.
                </p>
            </div>
            <ul class="border-t border-line">
                @foreach ($experience as $entry)
                    <li class="border-b border-line py-6">
                        <p class="font-semibold text-signal-text">{{ $entry['label'] }}</p>
                        <h3 class="h-item mt-1">{{ $entry['title'] }}</h3>
                        <p class="mt-2 text-soft">{{ $entry['desc'] }}</p>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    <x-cta heading="Projekt starten." button="Beratung anfordern" />
</x-layouts.guest>
