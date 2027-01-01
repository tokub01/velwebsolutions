@php
    $systeme = [
        [
            'category' => 'Enterprise Resource Planning',
            'title' => 'Mission Control',
            'description' => 'Konzeption und Umsetzung zentraler Betriebssysteme. Ich überführe Ihre gewachsenen analogen Prozesse in eine digitale Architektur, die mitwächst.',
            'points' => [
                'Komplexe Business-Logik (Automatisierte Workflows)',
                'Schnittstellen-Architektur (API-First Design)',
                'Performante Datenhaltung für Großmengen',
                'Rollen- & Rechtemanagement auf Enterprise-Level',
            ],
        ],
        [
            'category' => 'Custom CRM Architecture',
            'title' => 'Value Engineering',
            'description' => 'Keine "Kundendatenbank", sondern ein strategisches Instrument zur Umsatzsteigerung. Vollautomatisierte Pipelines und tiefe Integrationen.',
            'points' => [
                'Lead-Gen Automatisierung & Tracking',
                'Integration von Payment & Billing (z.B. Stripe)',
                'Automatisierte Dokumentenerstellung (DocuSign/PDF)',
                'Predictive Analytics & Reporting',
            ],
        ],
    ];

    $philosophy = [
        ['title' => 'Architektur First', 'desc' => 'Ich schreibe keinen Code auf gut Glück. Jedes System wird nach SOLID-Prinzipien und Domain-Driven Design entworfen, um langfristig wartbar zu bleiben.'],
        ['title' => 'Daten-Souveränität', 'desc' => 'Keine Vendor-Lock-ins. Die Software gehört Ihnen, die Daten liegen auf Ihrer Infrastruktur. Volle Kontrolle über Sicherheit und Compliance.'],
        ['title' => 'Skalierbarkeit', 'desc' => 'Engineering bedeutet, für morgen zu bauen. Meine Architekturen halten Lastspitzen stand und lassen sich modular erweitern, ohne das Fundament zu sprengen.'],
    ];

    $benefits = [
        ['title' => 'Full Stack Expertise', 'desc' => 'Backend-Infrastruktur mit PHP/Laravel kombiniert mit hochperformanten Vue.js Frontends.'],
        ['title' => 'Praxiserfahrung', 'desc' => 'Mitarbeit an Projekten mit großen Nutzerzahlen in produktiven Umgebungen mit hoher Last.'],
        ['title' => 'Inhouse-Qualität', 'desc' => 'Direkte Zusammenarbeit. Kein Outsourcing. Software "Made in Krefeld" nach höchsten Engineering-Standards.'],
    ];
@endphp

<x-layouts.guest title="Software Engineering & ERP Systeme | Tobias Kubina">
    <x-page-intro crumb="Leistungen">
        <x-slot:heading>Software <br>Engineering.</x-slot:heading>
        <p class="lead">
            Ich programmiere nicht nur – ich konstruiere <strong>hochverfügbare Ökosysteme</strong>. Maßgeschneiderte
            ERP- und CRM-Architekturen für Unternehmen, die über Standardlösungen hinausgewachsen sind.
        </p>
        <p class="font-semibold">Systems Architect, Senior Engineering</p>
    </x-page-intro>

    <section class="border-y border-line bg-surface">
        <div class="wrap section">
            <h2 class="h-section">Expertise.</h2>

            <div class="mt-8 grid gap-5 md:mt-12 lg:grid-cols-2">
                @foreach ($systeme as $system)
                    <article class="rounded-2xl bg-canvas p-6 sm:p-9">
                        <h3 class="text-[clamp(1.75rem,7vw,2.25rem)]">{{ $system['title'] }}</h3>
                        <p class="mt-1 font-semibold text-signal-text">{{ $system['category'] }}</p>
                        <p class="mt-4 text-soft">{{ $system['description'] }}</p>
                        <ul class="mt-6 space-y-3 border-t border-line pt-6">
                            @foreach ($system['points'] as $point)
                                <li class="flex gap-3">
                                    <x-icon name="check" class="mt-1 size-5 shrink-0 text-signal-text" />
                                    <span>{{ $point }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="wrap section">
        <h2 class="h-section">Engineering statt „Code“.</h2>

        <div class="mt-8 grid gap-8 md:mt-12 md:grid-cols-3">
            @foreach ($philosophy as $item)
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
                <h2 class="h-section">Kein Spielzeug.</h2>
                <p class="lead mt-5">
                    Ich entwickle Lösungen für Szenarien, in denen Software nicht ausfallen darf. Von der Automatisierung
                    digitaler Verträge bis hin zu Analyse-Plattformen mit vielen Nutzern.
                </p>
            </div>
            <dl class="border-t border-line">
                @foreach ($benefits as $item)
                    <div class="border-b border-line py-5">
                        <dt class="text-xl font-extrabold font-stretch-[78%]">{{ $item['title'] }}</dt>
                        <dd class="mt-1 text-soft">{{ $item['desc'] }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </section>

    <x-cta heading="Systemkritisch? Lass uns bauen." button="Projekt-Analyse starten" />
</x-layouts.guest>
