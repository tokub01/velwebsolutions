@php
    use App\Faqs;
    use App\Pricing;
    use App\Seo;
    use App\ServicePages;

    $company = config('company');

    $teaser = array_intersect_key(Faqs::all(), array_flip(['netto', 'kontingent', 'reststunden', 'eigentum']));

    $pages = ServicePages::all();
@endphp

<x-layouts.guest title="Websites und Software entwickeln lassen | VelWebSolutions" enquiry="#anfrage">
    <x-structured-data :data="[Seo::business(), Seo::website()]" />

    <div class="on-night overflow-x-clip">
        <div class="wrap grid gap-12 pt-8 pb-14 md:pt-14 md:pb-20 lg:grid-cols-2 lg:items-center lg:gap-14">
            <div>
                <h1 class="h-display">Websites und Software für Handwerk und Mittelstand</h1>
                <p class="lead mt-6">
                    Ich entwickle Websites, Shops, Portale und Webanwendungen nach Maß, passend zu Ihren Abläufen. ERP, CRM und
                    Apps entstehen Schritt für Schritt. Web und Server ausschließlich mit Laravel, <span class="whitespace-nowrap">100&nbsp;% remote</span> und für
                    <span class="whitespace-nowrap">{{ Pricing::euro($company['hourly_rate']) }} netto</span> pro Stunde.
                </p>
                <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:*:whitespace-nowrap lg:max-w-sm lg:flex-col xl:max-w-none xl:flex-row" data-cta-cover>
                    <a href="#anfrage" class="btn btn-light">Kostenloses Erstgespräch anfragen</a>
                    <a href="#preise" class="btn btn-secondary">Preis berechnen</a>
                </div>
                <p class="mt-4 max-w-xl text-[0.9375rem] text-soft">Angebot für Unternehmen, Preise zzgl. {{ $company['vat_percent'] }}&nbsp;% Umsatzsteuer. Antwort {{ $company['response_time'] }}.</p>
            </div>

            <x-mildcrowd-shots column priority class="mx-auto w-full max-w-2xl lg:max-w-none">
                Echte Screenshots aus Mildcrowd, meinem eigenen sozialen Netzwerk. Die Profile und Beiträge sind Beispiele.
                <a href="#mildcrowd" class="link font-bold">Mehr dazu</a>
            </x-mildcrowd-shots>
        </div>
    </div>

    <x-trust-band />

    <section id="preise" class="wrap section">
        <div class="max-w-3xl">
            <h2 class="h-section">Preise: {{ Pricing::euro($company['hourly_rate']) }} netto pro Stunde</h2>
            <p class="lead mt-4">
                Sie buchen ein Stundenkontingent, so groß, wie Ihr Vorhaben es braucht. Hier sehen Sie, was dabei
                herauskommt. {{ $company['pace_short'] }}
            </p>
        </div>

        <x-price-calculator class="mt-10" />

        <p class="mt-10"><a href="/preise" class="more-link">Preise, Ablauf und Zahlung im Detail</a></p>
    </section>

    <section class="border-y border-line bg-subtle">
        <div class="wrap section">
            <h2 class="h-section max-w-3xl">Websites, ERP, CRM und Apps, die ich entwickle</h2>
            <p class="lead mt-4 max-w-3xl">
                Websites und Webanwendungen liefere ich als abgeschlossene Projekte. ERP, CRM und Apps setze ich Schritt für
                Schritt um, in Bausteinen mit eigenem Angebot und Termin.
            </p>

            <div class="mt-10 grid gap-x-8 gap-y-14 md:mt-14 sm:grid-cols-2 xl:grid-cols-4">
                @foreach ([
                    'websites' => ['Websites, Shops und Portale', 'Die Website bringt keine Anfragen?', 'Schnell, ohne WordPress und ohne monatliche Lizenzgebühren, mit Datenschutz von Anfang an.', 'Website erstellen lassen'],
                    'erp' => ['ERP-Software', 'Angebote und Rechnungen entstehen noch von Hand?', 'Ihre gewachsenen Abläufe in einem System, mit automatisierten Schritten, Rollen und Rechten.', 'Mehr zu ERP-Software'],
                    'crm' => ['CRM-Software', 'Anfragen bleiben in Postfächern liegen?', 'Anfragen, Angebote und Zahlungen an einem Ort, statt in Postfächern und Tabellen.', 'Mehr zur CRM-Software'],
                    'app' => ['Apps für iOS und Android', 'Unterwegs hilft Ihr Programm nicht weiter?', 'Eine App für Ihr Team oder Ihre Kunden, verbunden mit Ihrer Software.', 'App entwickeln lassen'],
                ] as $key => [$heading, $question, $text, $link])
                    {{-- The link covers the whole card. --}}
                    <article class="group relative flex flex-col">
                        <x-dynamic-component :component="'illustration.'.$pages[$key]['picture']" class="transition-shadow group-hover:shadow-xl group-hover:shadow-black/10" />
                        <h3 class="h-item mt-6">{{ $heading }}</h3>
                        <p class="mt-2 font-bold">{{ $question }}</p>
                        <p class="mt-1 grow text-soft">{{ $text }}</p>
                        <p class="mt-2"><a href="{{ $pages[$key]['path'] }}" class="more-link after:absolute after:inset-0">{{ $link }}</a></p>
                    </article>
                @endforeach
            </div>

            <p class="mt-12 border-t border-line pt-6 text-soft">
                Nach dem Launch bleibe ich Ihr Ansprechpartner. <a href="/leistungen#support" class="link font-bold">Wartung und Support</a>
            </p>
        </div>
    </section>

    <section class="wrap section">
        <h2 class="h-section">So läuft ein Softwareprojekt</h2>

        <x-process class="mt-10 md:mt-14" />
    </section>

    <section class="on-night">
        <div class="wrap grid gap-10 pt-16 md:pt-24 lg:grid-cols-[minmax(0,5fr)_minmax(0,6fr)] lg:gap-16">
            <div class="lg:order-2 lg:self-center lg:pb-24">
                <h2 class="h-section">Sie sprechen direkt mit dem Entwickler</h2>
                <figure class="mt-6">
                    <blockquote class="text-xl leading-relaxed md:text-2xl">
                        <p>„Ich spreche Ihre Sprache, nicht die des Computers. Gemeinsam bauen wir Werkzeuge, die entlasten.“</p>
                    </blockquote>
                    <figcaption class="mt-5 text-soft">
                        <span class="block font-bold text-ink">{{ $company['owner'] }}</span>
                        {{ $company['degree'] }}, {{ $company['role'] }} aus {{ $company['town'] }}
                    </figcaption>
                </figure>
                <a href="/ueber-mich" class="btn btn-secondary mt-8">Mehr über mich</a>
            </div>

            <div class="self-end lg:order-1">
                <x-portrait sizes="(min-width: 1024px) 480px, calc(100vw - 40px)" class="mx-auto block aspect-square w-full max-w-md mask-[linear-gradient(to_right,transparent,#000_12%)] object-cover mix-blend-lighten lg:max-w-none" />
            </div>
        </div>
    </section>

    <x-mildcrowd id="mildcrowd" :pictures="false" />

    <section class="wrap section grid gap-10 lg:grid-cols-[minmax(0,4fr)_minmax(0,7fr)] lg:gap-16">
        <div>
            <h2 class="h-section">Häufige Fragen zu Preisen und Ablauf</h2>
            <p class="mt-4"><a href="/faq" class="more-link">Alle Fragen ansehen</a></p>
        </div>
        <div class="accordion border-t border-line">
            @foreach ($teaser as $faq)
                <details name="faq-start" class="border-b border-line">
                    <summary class="flex items-start justify-between gap-4 py-5">
                        <h3 class="h-item">{{ $faq['question'] }}</h3>
                        <x-icon name="plus" class="accordion-icon mt-0.5 size-5 shrink-0 text-accent-text" />
                    </summary>
                    <p class="max-w-2xl pb-6 whitespace-pre-line text-soft">{{ $faq['answer'] }}</p>
                </details>
            @endforeach
        </div>
    </section>

    <section class="border-t border-line">
        <div class="wrap section">
            <div class="flex flex-wrap items-baseline justify-between gap-x-8">
                <h2 class="h-section">Ratgeber zu Websites und Software</h2>
                <a href="/ratgeber" class="more-link">Alle Ratgeber</a>
            </div>
            <div class="mt-10 grid gap-6 md:grid-cols-2">
                <x-guide-card href="/ratgeber/was-kostet-eine-website" title="Was kostet eine Website 2027?" motif="price" level="h3">
                    Wovon der Preis abhängt und was laufend dazukommt.
                </x-guide-card>
                <x-guide-card href="/ratgeber/individualsoftware-oder-standardsoftware" title="Individualsoftware oder Standardsoftware?" motif="compare" level="h3">
                    Wann ein fertiges Programm reicht und wann sich eine eigene Lösung lohnt.
                </x-guide-card>
            </div>
        </div>
    </section>

    <x-enquiry />
</x-layouts.guest>
