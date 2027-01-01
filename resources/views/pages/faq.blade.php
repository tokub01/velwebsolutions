@php
    $company = config('company');
    $euro = fn (int|float $amount) => number_format($amount, 0, ',', '.')."\u{00A0}€";
    $gross = fn (int $net) => $net * (100 + $company['vat_percent']) / 100;
    $bullets = fn (array $lines) => implode("\n", array_map(fn (string $line) => '• '.$line, $lines));

    // Prices, durations and steps come from config/company.php, like the tables on /ablauf.
    $priceList = $bullets(array_map(
        fn (array $package) => $package['name'].' ('.$package['hours'].' Stunden): ab '.$euro($package['price']).' netto ('.$euro($gross($package['price'])).' brutto)',
        $company['packages'],
    ));
    $durationList = $bullets(array_map(fn (array $package) => $package['name'].': '.$package['duration'], $company['packages']));
    $stepList = implode("\n", array_map(
        fn (int $index, array $step) => ($index + 1).'. '.$step['title'],
        array_keys($company['steps']),
        $company['steps'],
    ));

    $categories = [
        'all' => 'Alle Fragen',
        'preise' => 'Preise und Kosten',
        'prozess' => 'Ablauf und Dauer',
        'technik' => 'Technik',
        'support' => 'Support und Wartung',
        'allgemein' => 'Allgemein',
    ];

    $faqs = [
        [
            'category' => 'preise',
            'question' => 'Wie funktioniert das Abrechnungsmodell mit Stundenkontingenten?',
            'answer' => 'Im kostenlosen Erstgespräch klären wir Ziele und Umfang. Danach erhalten Sie ein verbindliches Angebot mit passendem Stundenkontingent. Das Projekt startet nach 100 % Vorkasse. Nicht verbrauchte Stunden bleiben weitere '.$company['unused_hours_months'].' Monate gültig, und bevor das Budget ausgeschöpft ist, informiere ich Sie rechtzeitig. Mein Angebot richtet sich ausschließlich an Unternehmen (§ 14 BGB); alle Preise verstehen sich netto zuzüglich '.$company['vat_percent'].' % Umsatzsteuer.',
            'links' => ['/ablauf#preise' => 'Alle Preise ansehen', '/kontakt' => 'Erstgespräch anfragen'],
        ],
        [
            'category' => 'preise',
            'question' => 'Welche Kosten fallen für eine professionelle Website an?',
            'answer' => "Die Kosten richten sich nach dem Umfang:\n".$priceList."\n\nZusätzliche Stunden kosten ".$euro($company['hourly_rate']).' netto. ERP- und CRM-Systeme kalkuliere ich individuell nach dem kostenlosen Erstgespräch.',
            'links' => ['/kontakt' => 'Angebot anfragen'],
        ],
        [
            'category' => 'preise',
            'question' => 'Gibt es versteckte Kosten?',
            'answer' => 'Nein. Das Angebot weist alle Kosten aus, einschließlich '.$company['vat_percent'].' % Umsatzsteuer. Für meine Software zahlen Sie keine monatlichen Lizenzgebühren. '.$company['hosting'],
            'links' => [],
        ],
        [
            'category' => 'prozess',
            'question' => 'Wie läuft ein Projekt ab?',
            'answer' => $stepList."\n\nDas Projekt startet nach 100 % Vorkasse.",
            'links' => ['/ablauf' => 'Ablauf im Detail'],
        ],
        [
            'category' => 'prozess',
            'question' => 'Wie lange dauert die Entwicklung?',
            'answer' => "Das hängt vom Umfang ab:\n".$durationList,
            'links' => [],
        ],
        [
            'category' => 'technik',
            'question' => 'Welche Technologien setzen Sie ein?',
            'answer' => 'Im Kern Laravel (PHP) im Backend und Vue.js, bei Bedarf mit Nuxt, im Frontend. Dazu kommen PostgreSQL, Tailwind CSS, Docker und GitHub Actions. WordPress-Seiten entwickle ich bewusst nicht.',
            'links' => ['/leistungen#technik' => 'Technik ansehen'],
        ],
        [
            'category' => 'technik',
            'question' => 'Ist die Website DSGVO-konform?',
            'answer' => 'Datenschutz plane ich bei jedem Projekt von Anfang an mit: Schriften liefert Ihre Website selbst aus, Dienste von Drittanbietern laden erst nach Einwilligung, und Datenschutzerklärung und Cookie-Hinweis passen zur tatsächlichen Technik. Die rechtliche Prüfung Ihrer Texte ersetzt das nicht – dafür ist eine Anwältin oder ein Anwalt zuständig.',
            'links' => [],
        ],
        [
            'category' => 'technik',
            'question' => 'Warum setzen Sie keine Standard-CMS wie WordPress ein?',
            'answer' => 'Standard-Systeme sind oft überladen, langsam und wartungsintensiv. Maßgeschneiderte Laravel-Lösungen bieten genau die Funktionen, die Sie brauchen, sind deutlich performanter (Core Web Vitals) und bieten Angreifern weniger Angriffsfläche.',
            'links' => [],
        ],
        [
            'category' => 'support',
            'question' => 'Was umfasst der Support?',
            'answer' => "Der Support umfasst:\n".$bullets($company['support']),
            'links' => ['/leistungen#support' => 'Wartung und Support'],
        ],
        [
            'category' => 'support',
            'question' => 'Wie schnell erhalte ich Hilfe?',
            'answer' => 'Eine Rückmeldung erhalten Sie '.$company['response_time'].'. Bei kritischen Fehlern in einer laufenden Anwendung reagiere ich umgehend.',
            'links' => [],
        ],
        [
            'category' => 'allgemein',
            'question' => 'Warum sollte ich mit Ihnen zusammenarbeiten?',
            'answer' => 'Sie sprechen direkt mit dem Entwickler. Als Informatiker (B.Sc.) liefere ich sauberen Code statt reiner Template-Anpassung und kalkuliere transparent, ohne Agentur-Overhead.',
            'links' => ['/ueber-mich' => 'Mehr über mich'],
        ],
        [
            'category' => 'allgemein',
            'question' => 'Gehört die Website nach dem Launch mir?',
            'answer' => 'Ja. '.$company['ownership'].' Sie erhalten vollen Zugriff auf das Repository (GitHub oder GitLab), ohne Vendor-Lock-in.',
            'links' => [],
        ],
    ];

    // What the client-side filter searches in, per entry.
    $filterEntries = array_map(
        fn (array $faq) => ['category' => $faq['category'], 'text' => $faq['question'].' '.$faq['answer']],
        $faqs,
    );

    $structuredData = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => array_map(
            fn (array $faq) => [
                '@type' => 'Question',
                'name' => $faq['question'],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq['answer']],
            ],
            $faqs,
        ),
    ];
@endphp

<x-layouts.guest
    title="FAQ | VelWebSolutions"
    description="Antworten zu Preisen, Ablauf, Technik und Support von VelWebSolutions."
>
    @push('head')
        <script type="application/ld+json">{!! json_encode($structuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
    @endpush

    <div x-data="faq(@js($filterEntries))">
        <x-page-intro crumb="FAQ" heading="Häufige Fragen">
            <p class="lead">Antworten zu Preisen, Ablauf, Technik und Support.</p>
        </x-page-intro>

        <section class="wrap section register">
            <div class="min-w-0 lg:sticky lg:top-24 lg:self-start">
                <label class="relative block">
                    <span class="sr-only">Fragen durchsuchen</span>
                    <x-icon name="search" class="pointer-events-none absolute top-1/2 left-3.5 size-5 -translate-y-1/2 text-soft" />
                    <input x-model="searchQuery" type="search" enterkeyhint="search" placeholder="Fragen durchsuchen" class="input pl-11">
                </label>

                <div class="mt-3 flex flex-wrap gap-2 lg:flex-col" role="group" aria-label="Kategorie">
                    @foreach ($categories as $id => $name)
                        <button
                            type="button"
                            class="filter"
                            @click="selectedCategory = @js($id)"
                            x-bind:aria-pressed="(selectedCategory === @js($id)).toString()"
                            aria-pressed="{{ $id === 'all' ? 'true' : 'false' }}"
                        >{{ $name }}</button>
                    @endforeach
                </div>
            </div>

            <div class="min-h-96 min-w-0">
                <h2 class="sr-only">Antworten</h2>
                <p class="sr-only" role="status" x-text="count === 1 ? '1 Frage' : count + ' Fragen'"></p>

                {{-- Native exclusive accordion: details with the same name close each other. --}}
                <div x-show="hasMatches" class="accordion border-t border-line">
                    @foreach ($faqs as $index => $faq)
                        <details name="faq" x-show="matches({{ $index }})" class="border-b border-line">
                            <summary class="flex items-start justify-between gap-4 py-5">
                                <h3 class="h-item">{{ $faq['question'] }}</h3>
                                <x-icon name="plus" class="accordion-icon mt-0.5 size-5 shrink-0 text-accent-text" />
                            </summary>
                            <div class="pb-7">
                                <p class="max-w-2xl whitespace-pre-line text-soft">{{ $faq['answer'] }}</p>
                                @if ($faq['links'])
                                    <div class="mt-5 flex flex-wrap gap-3">
                                        @foreach ($faq['links'] as $href => $label)
                                            <a href="{{ $href }}" class="btn btn-secondary btn-sm">{{ $label }}</a>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </details>
                    @endforeach
                </div>

                <div x-show="!hasMatches" x-cloak class="border-y border-line py-12">
                    <h3 class="h-item">Keine Treffer</h3>
                    <p class="mt-2 text-soft">Ändern Sie den Suchbegriff oder die Kategorie, oder fragen Sie mich direkt.</p>
                    <button type="button" @click="reset" class="btn btn-secondary mt-6">Filter zurücksetzen</button>
                </div>
            </div>
        </section>
    </div>

    <div class="border-t border-line">
        <x-cta heading="Frage nicht beantwortet?">
            Schreiben Sie mir. Ich antworte {{ $company['response_time'] }}.
        </x-cta>
    </div>
</x-layouts.guest>
