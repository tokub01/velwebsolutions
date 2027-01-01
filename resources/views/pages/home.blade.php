@php
    $company = config('company');
    $euro = fn (int $amount) => number_format($amount, 0, ',', '.')."\u{00A0}€";

    $services = [
        [
            'id' => 'erp',
            'icon' => 'layers',
            'title' => 'ERP-Systeme',
            'text' => 'Zentrale Betriebssysteme, die Ihre gewachsenen Abläufe abbilden und mitwachsen.',
            'points' => ['Automatisierte Workflows', 'Rollen und Rechte', 'Schnittstellen nach API-First'],
            'span' => 'lg:col-span-7',
        ],
        [
            'id' => 'crm',
            'icon' => 'user',
            'title' => 'CRM-Systeme',
            'text' => 'Mehr als eine Kundendatenbank: ein Werkzeug für Vertrieb und Abrechnung.',
            'points' => ['Leads erfassen und verfolgen', 'Dokumente automatisch erzeugen', 'Zahlungen abwickeln'],
            'span' => 'lg:col-span-5',
        ],
        [
            'id' => 'websites',
            'icon' => 'laptop',
            'title' => 'Websites, Shops und Portale',
            'text' => 'Individuell entwickelt statt WordPress, mit Datenschutz von Anfang an.',
            'points' => ['Landing Pages', 'Business-Websites', 'Shops und Kundenportale'],
            'span' => 'lg:col-span-5',
        ],
        [
            'id' => 'support',
            'icon' => 'shield-check',
            'title' => 'Wartung und Support',
            'text' => 'Auch nach dem Launch bleibe ich Ihr Ansprechpartner.',
            'points' => array_slice($company['support'], 0, 3),
            'span' => 'lg:col-span-7',
        ],
    ];

    $benefits = [
        ['title' => 'Struktur statt Suche', 'text' => 'Zentralisierte Abläufe in einem System, das exakt mit Ihren Anforderungen mitwächst.'],
        ['title' => 'Volle Kontrolle', 'text' => 'Die Software gehört nach vollständiger Bezahlung Ihnen. Ein Lizenz-Abo gibt es nicht.'],
        ['title' => 'Skalierbar', 'text' => 'Was heute für drei Mitarbeiter funktioniert, trägt morgen auch dreißig.'],
        ['title' => 'Intuitiv', 'text' => 'Wer ein Smartphone bedienen kann, kommt mit meinen Lösungen zurecht.'],
    ];

    $structuredData = [
        '@context' => 'https://schema.org',
        '@type' => 'ProfessionalService',
        'name' => $company['name'],
        'url' => url('/'),
        'image' => asset('og-image.png'),
        'email' => $company['email'],
        'founder' => ['@type' => 'Person', 'name' => $company['owner']],
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => $company['street'],
            'postalCode' => $company['zip'],
            'addressLocality' => $company['town'],
            'addressCountry' => 'DE',
        ],
        'areaServed' => 'DE',
    ];
@endphp

<x-layouts.guest title="VelWebSolutions | Digitale Lösungen für den Mittelstand">
    @push('head')
        <script type="application/ld+json">{!! json_encode($structuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
    @endpush

    <div class="blueprint border-b border-line">
        <div class="wrap grid gap-10 pt-10 pb-12 md:pt-16 md:pb-20 lg:grid-cols-[minmax(0,1.6fr)_minmax(0,1fr)] lg:items-center lg:gap-16">
            <div>
                <h1 class="h-display">Individuelle Software für {{ $company['audience'] }}</h1>
                <p class="lead mt-6">
                    Ich entwickle ERP- und CRM-Systeme, Websites und Portale, die Ordnung schaffen: einfach zu bedienen,
                    sicher und ohne monatliche Lizenzgebühren.
                </p>
                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    <a href="/kontakt" class="btn btn-primary">Projekt anfragen</a>
                    <a href="/ablauf" class="btn btn-secondary">Ablauf und Preise</a>
                </div>
                <p class="mt-4 text-[0.9375rem] text-soft">Das Erstgespräch ist kostenlos. Antwort {{ $company['response_time'] }}.</p>
            </div>

            <aside aria-label="Ihr Ansprechpartner" class="tile overflow-hidden !p-0 lg:max-w-md lg:justify-self-end">
                <div class="grid grid-cols-[6rem_1fr] items-center gap-4 p-5 lg:block lg:p-0">
                    <x-portrait sizes="(min-width: 1024px) 448px, 96px" priority class="size-24 rounded-lg object-cover object-top lg:aspect-[4/3] lg:h-auto lg:w-full lg:rounded-none" />
                    <div class="lg:px-7 lg:pt-6">
                        <p class="text-xl font-bold">{{ $company['owner'] }}</p>
                        <p class="text-[0.9375rem] text-soft">{{ $company['degree'] }}, {{ $company['role'] }}</p>
                    </div>
                </div>
                <dl class="mx-5 border-t border-line pb-2 text-[0.9375rem] lg:mx-7 lg:mt-5 lg:pb-3">
                    <div class="flex justify-between gap-4 border-b border-line py-3">
                        <dt class="text-soft">Standort</dt>
                        <dd class="text-right font-semibold">{{ $company['town'] }}</dd>
                    </div>
                    <div class="flex justify-between gap-4 border-b border-line py-3">
                        <dt class="text-soft">Einsatzgebiet</dt>
                        <dd class="text-right font-semibold">remote, deutschlandweit</dd>
                    </div>
                    <div class="flex justify-between gap-4 py-3">
                        <dt class="text-soft">Ihr Kontakt</dt>
                        <dd class="text-right font-semibold">direkt der Entwickler</dd>
                    </div>
                </dl>
            </aside>
        </div>
    </div>

    <section class="wrap section">
        <div class="flex flex-col gap-3 md:flex-row md:items-end md:justify-between md:gap-10">
            <div class="max-w-2xl">
                <h2 class="h-section">Leistungen</h2>
                <p class="mt-4 text-soft">Vom System für Ihre Abläufe bis zur Website, auf Wunsch mit laufendem Support.</p>
            </div>
            <a href="/leistungen" class="more-link shrink-0"><span>Alle Leistungen ansehen</span><x-icon name="arrow-right" class="size-4" /></a>
        </div>

        <ul class="mt-8 grid gap-4 md:mt-10 md:grid-cols-2 lg:grid-cols-12 lg:gap-5">
            @foreach ($services as $service)
                <li class="tile tile-linked {{ $service['span'] }}">
                    <div class="flex items-center gap-4">
                        <span class="tile-icon"><x-icon :name="$service['icon']" class="size-5" /></span>
                        <h3 class="text-xl">
                            <a href="/leistungen#{{ $service['id'] }}" class="tile-link">{{ $service['title'] }}</a>
                        </h3>
                    </div>
                    <p class="mt-4 text-soft">{{ $service['text'] }}</p>
                    <ul class="checks mt-5">
                        @foreach ($service['points'] as $point)
                            <li><x-icon name="check" /><span>{{ $point }}</span></li>
                        @endforeach
                    </ul>
                </li>
            @endforeach
        </ul>
    </section>

    <section class="border-y border-line bg-subtle">
        <div class="wrap section">
            <h2 class="h-section">Was Sie davon haben</h2>
            <ul class="mt-8 grid gap-x-8 gap-y-8 sm:grid-cols-2 md:mt-10 lg:grid-cols-4">
                @foreach ($benefits as $benefit)
                    <li class="border-t-2 border-t-ink pt-4 dark:border-t-line-strong">
                        <h3 class="h-item">{{ $benefit['title'] }}</h3>
                        <p class="mt-2 text-soft">{{ $benefit['text'] }}</p>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    <section class="wrap section">
        <h2 class="h-section">So läuft ein Projekt</h2>
        <ol class="mt-8 grid gap-x-8 gap-y-6 sm:grid-cols-2 sm:gap-y-8 md:mt-10 lg:grid-cols-4">
            @foreach ($company['steps'] as $step)
                <li class="grid grid-cols-[auto_1fr] content-start gap-x-4 border-t border-line pt-5 sm:block">
                    <span class="row-span-2 grid size-9 place-items-center rounded-full border border-line-strong font-bold tabular-nums" aria-hidden="true">{{ $loop->iteration }}</span>
                    <h3 class="pt-1 text-lg sm:mt-4 sm:pt-0">{{ $step['title'] }}</h3>
                    <p class="mt-1 text-soft sm:mt-2">{{ $step['text'] }}</p>
                </li>
            @endforeach
            <li class="tile tile-linked flex flex-col justify-between gap-4 bg-subtle !p-6">
                <p class="text-lg font-semibold">Pakete ab {{ $euro(min(array_column($company['packages'], 'price'))) }} netto, weitere Stunden {{ $euro($company['hourly_rate']) }} netto.</p>
                <a href="/ablauf" class="more-link tile-link"><span>Ablauf und Preise</span><x-icon name="arrow-right" class="size-4" /></a>
            </li>
        </ol>
    </section>

    <div class="border-t border-line">
        <x-cta heading="Sprechen wir über Ihr Vorhaben">
            „Ich spreche Ihre Sprache, nicht die des Computers. Gemeinsam bauen wir Werkzeuge, die entlasten.“
        </x-cta>
    </div>
</x-layouts.guest>
