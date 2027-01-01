@php
    $categories = [
        'all' => 'Alle Fragen',
        'preise' => 'Preise & Kosten',
        'prozess' => 'Prozess & Ablauf',
        'technik' => 'Technik & Features',
        'support' => 'Support & Wartung',
        'allgemein' => 'Allgemein',
    ];

    $faqs = [
        // Preise & Kosten
        [
            'category' => 'preise',
            'question' => 'Wie funktioniert das Abrechnungsmodell mit Stundenkontingenten?',
            'answer' => 'Mein Angebot richtet sich ausschließlich an Unternehmen (§ 14 BGB); alle Preise verstehen sich daher netto zzgl. 19 % Umsatzsteuer. Wir arbeiten transparent mit Stundenkontingenten. Im kostenlosen Erstgespräch klären wir Ziele und Umfang. Daraufhin erhalten Sie ein Angebot mit einem passenden Kontingent. Nicht verbrauchte Stunden bleiben weitere 6 Monate gültig. Bevor das Budget ausgeschöpft ist, informiere ich Sie rechtzeitig.',
            'relatedLinks' => [
                ['to' => '/kontakt', 'label' => 'Erstgespräch buchen'],
            ],
        ],
        [
            'category' => 'preise',
            'question' => 'Welche Kosten fallen für eine professionelle Website an?',
            'answer' => "Die Kosten richten sich nach Umfang: \n• Landing Page (40h): ab 5.000,00 € Netto (5.950,00 € Brutto) \n• Business-Website (80h): ab 10.000,00 € Netto (11.900,00 € Brutto) \n• Shop/Portal (120h): ab 15.000,00 € Netto (17.850,00 € Brutto) \n\nZusätzliche Kontingente werden zum Standard-Satz von 125,00 € Netto/h abgerechnet.",
            'relatedLinks' => [['to' => '/kontakt', 'label' => 'Angebot anfragen']],
        ],
        [
            'category' => 'preise',
            'question' => 'Gibt es versteckte Kosten?',
            'answer' => 'Nein. Sämtliche Kosten werden im Angebot transparent ausgewiesen – inklusive der gesetzlichen MwSt. (19%). Es gibt keine monatlichen Lizenzgebühren für meine Software, lediglich Ihre Hosting-Kosten fallen direkt beim Anbieter Ihrer Wahl an.',
            'relatedLinks' => [],
        ],

        // Prozess & Ablauf
        [
            'category' => 'prozess',
            'question' => 'Wie läuft ein Projekt ab?',
            'answer' => "1) Erstgespräch & Bedarfsanalyse \n2) Verbindliches Angebot & Zeitplan \n3) Designphase (UI/UX) \n4) Entwicklung (Laravel & Vue.js) \n5) QA & Bugfixing \n6) Launch & Dokumentation \n7) Inkludierter Support-Zeitraum.",
            'relatedLinks' => [],
        ],
        [
            'category' => 'prozess',
            'question' => 'Wie lange dauert die Entwicklung?',
            'answer' => "Je nach Umfang variieren die Zeiten: \n• Landing Page: ca. 2–3 Wochen \n• Business-Website: ca. 4–6 Wochen \n• Komplexe Webanwendung: ab 8–12 Wochen.",
            'relatedLinks' => [],
        ],

        // Technik & Features
        [
            'category' => 'technik',
            'question' => 'Welche Technologien setzen Sie ein?',
            'answer' => 'Mein Fokus liegt auf Laravel (PHP Framework) für ein sicheres Backend und Vue.js (Nuxt 3) für ein reaktives Frontend. Diese Kombination ermöglicht maximale Performance, SEO-Optimierung und unbegrenzte Skalierbarkeit. Ich entwickle bewusst keine WordPress-Seiten, um höchste Sicherheits- und Qualitätsstandards zu gewährleisten.',
            'relatedLinks' => [['to' => '/technologien', 'label' => 'Tech-Stack ansehen']],
        ],
        [
            'category' => 'technik',
            'question' => 'Ist die Website DSGVO-konform?',
            'answer' => 'Datenschutz plane ich von Anfang an mit: Schriften liefert die Website selbst aus, Dienste von Drittanbietern laden erst nach Einwilligung, und Datenschutzerklärung und Cookie-Hinweis passen zur tatsächlichen Technik. Die rechtliche Prüfung Ihrer Texte ersetzt das nicht – dafür ist eine Anwältin oder ein Anwalt zuständig.',
            'relatedLinks' => [],
        ],
        [
            'category' => 'technik',
            'question' => 'Warum setzen Sie keine Standard-CMS wie WordPress ein?',
            'answer' => 'Standard-Systeme sind oft überladen, langsam und wartungsintensiv. Maßgeschneiderte Laravel-Lösungen bieten exakt die Features, die Sie brauchen, sind deutlich performanter (Core Web Vitals) und bieten Angreifern weitaus weniger Angriffsfläche.',
            'relatedLinks' => [],
        ],

        // Support & Wartung
        [
            'category' => 'support',
            'question' => 'Was umfasst der Support?',
            'answer' => 'Der Support beinhaltet Bugfixes, technische Unterstützung bei Hosting-Fragen und Sicherheitsupdates für das Framework. Kleinere inhaltliche Anpassungen können ebenfalls über vorhandene Stundenkontingente abgedeckt werden.',
            'relatedLinks' => [],
        ],
        [
            'category' => 'support',
            'question' => 'Wie schnell erhalte ich Hilfe?',
            'answer' => 'In der Regel erhalten Sie innerhalb von 24 Stunden eine Rückmeldung. Bei kritischen Systemfehlern (SLA) reagiere ich umgehend, um die Verfügbarkeit Ihrer Anwendung sicherzustellen.',
            'relatedLinks' => [],
        ],

        // Allgemein
        [
            'category' => 'allgemein',
            'question' => 'Warum sollte ich mit Ihnen zusammenarbeiten?',
            'answer' => 'Als Informatiker biete ich Ihnen technisch fundiertes Engineering statt reiner Template-Anpassung. Sie kommunizieren direkt mit dem Entwickler, erhalten sauberen Code und eine transparente Kalkulation ohne Agentur-Overhead.',
            'relatedLinks' => [['to' => '/ueber-mich', 'label' => 'Mehr über mich']],
        ],
        [
            'category' => 'allgemein',
            'question' => 'Gehört die Website nach dem Launch mir?',
            'answer' => 'Ja. Mit Abschluss des Projekts und vollständiger Bezahlung gehen alle Nutzungsrechte am Code und den Inhalten auf Sie über. Sie erhalten den vollen Zugriff auf das Repository (GitHub/GitLab) – kein Vendor-Lock-in.',
            'relatedLinks' => [],
        ],
    ];

    // What the client-side filter searches in, per entry.
    $filterEntries = array_map(
        fn (array $faq) => ['category' => $faq['category'], 'text' => $faq['question'].' '.$faq['answer']],
        $faqs,
    );
@endphp

<x-layouts.guest
    title="FAQ - Häufig gestellte Fragen | VelWebSolutions"
    description="Antworten auf Fragen zu Preisen, Laravel, Vue.js und Projektablauf. Volle Transparenz für Ihre Webentwicklung."
>
    <div x-data="faq(@js($filterEntries))">
        <x-page-intro crumb="FAQ">
            <x-slot:heading>Fragen & <br>Antworten.</x-slot:heading>
            <p class="lead">
                Alles, was Sie über den Ablauf, die Technik und die faire Preisgestaltung (125,00 €/h Netto) wissen
                müssen.
            </p>
        </x-page-intro>

        <div class="border-y border-line bg-canvas">
            <div class="wrap py-4">
                <div class="mx-auto flex max-w-3xl flex-col gap-3">
                    <label class="relative block">
                        <span class="sr-only">Fragen durchsuchen</span>
                        <x-icon name="search" class="pointer-events-none absolute top-1/2 left-3.5 size-5 -translate-y-1/2 text-soft" />
                        <input x-model="searchQuery" type="search" enterkeyhint="search" placeholder="z. B. Laravel oder Kosten" class="input pl-11">
                    </label>

                    <div class="-mx-5 flex gap-2 overflow-x-auto px-5 py-1 [scrollbar-width:none] md:mx-0 md:flex-wrap md:px-0" role="group" aria-label="Kategorie">
                        @foreach ($categories as $id => $name)
                            <button
                                type="button"
                                class="chip"
                                @click="selectedCategory = @js($id)"
                                x-bind:aria-pressed="(selectedCategory === @js($id)).toString()"
                                aria-pressed="{{ $id === 'all' ? 'true' : 'false' }}"
                            >{{ $name }}</button>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <section class="bg-surface">
            <div class="wrap section">
                <div class="mx-auto min-h-96 max-w-3xl">
                    <h2 class="sr-only">Antworten</h2>
                    <p class="sr-only" role="status" x-text="count === 1 ? '1 Frage' : count + ' Fragen'"></p>

                    {{-- Native exclusive accordion: details with the same name close each other. --}}
                    <div x-show="hasMatches" class="accordion border-t border-line">
                        @foreach ($faqs as $index => $faq)
                            <details name="faq" x-show="matches({{ $index }})" class="border-b border-line">
                                <summary class="grid grid-cols-[1fr_auto] items-center gap-x-4 py-5">
                                    <span class="text-sm font-semibold text-soft">{{ $categories[$faq['category']] }}</span>
                                    <h3 class="col-start-1 mt-1 text-[clamp(1.3125rem,5.4vw,1.625rem)] leading-tight">{{ $faq['question'] }}</h3>
                                    <span class="accordion-icon col-start-2 row-span-2 row-start-1 grid size-10 place-items-center rounded-full bg-muted">
                                        <x-icon name="plus" class="size-5" />
                                    </span>
                                </summary>
                                <div class="pb-7">
                                    <p class="whitespace-pre-line text-soft">{{ $faq['answer'] }}</p>
                                    @if ($faq['relatedLinks'])
                                        <div class="mt-5 flex flex-wrap gap-3">
                                            @foreach ($faq['relatedLinks'] as $link)
                                                <a href="{{ $link['to'] }}" class="btn btn-outline btn-sm">{{ $link['label'] }}</a>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </details>
                        @endforeach
                    </div>

                    <div x-show="!hasMatches" x-cloak class="py-16 text-center">
                        <x-icon name="search" class="mx-auto size-10 text-soft" />
                        <h3 class="h-item mt-5">Keine Treffer gefunden.</h3>
                        <p class="mt-2 text-soft">Passen Sie Ihre Suche an oder kontaktieren Sie mich direkt.</p>
                        <button type="button" @click="reset" class="btn btn-outline mt-6">Filter zurücksetzen</button>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <x-cta heading="Frage nicht beantwortet?" button="Jetzt Nachricht senden">
        Kein Problem. Als Ihr persönlicher Ansprechpartner stehe ich Ihnen für alle technischen und organisatorischen
        Fragen zur Verfügung.
    </x-cta>
</x-layouts.guest>
