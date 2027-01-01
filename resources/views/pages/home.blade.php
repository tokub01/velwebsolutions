@php
    use App\Faqs;
    use App\Pricing;

    $company = config('company');

    $teaser = array_intersect_key(Faqs::all(), array_flip(['netto', 'kontingent', 'reststunden', 'eigentum']));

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

    <div class="on-night overflow-x-clip">
        <div class="wrap grid gap-12 pt-8 pb-14 md:pt-14 md:pb-20 lg:grid-cols-[minmax(0,5fr)_minmax(0,6fr)] lg:items-center lg:gap-12">
            <div>
                <h1 class="h-display">Software nach&nbsp;Maß für Ihren&nbsp;Betrieb</h1>
                <p class="lead mt-6">
                    ERP- und CRM-Systeme, Websites und Portale für {{ $company['audience'] }}. Zugeschnitten auf Ihre
                    Abläufe, für <span class="whitespace-nowrap">{{ Pricing::euro($company['hourly_rate']) }} netto</span> pro Stunde.
                </p>
                <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:*:whitespace-nowrap">
                    <a href="/kontakt" class="btn btn-light">Erstgespräch anfragen</a>
                    <a href="#preise" class="btn btn-secondary">Preis nachrechnen</a>
                </div>
                <p class="mt-4 text-[0.9375rem] text-soft">Das Erstgespräch ist kostenlos. Antwort {{ $company['response_time'] }}.</p>
            </div>

            <x-app-preview />
        </div>
    </div>

    <section id="preise" class="wrap section">
        <div class="max-w-3xl">
            <h2 class="h-section">{{ Pricing::euro($company['hourly_rate']) }} netto pro Stunde</h2>
            <p class="lead mt-4">
                Sie buchen ein Stundenkontingent, so groß, wie Ihr Vorhaben es braucht. Hier sehen Sie, was dabei
                herauskommt.
            </p>
        </div>

        <x-price-calculator class="mt-10" />

        <p class="mt-10"><a href="/preise" class="more-link">Preise, Ablauf und Zahlung im Detail</a></p>
    </section>

    <section class="border-y border-line bg-subtle">
        <div class="wrap section">
            <h2 class="h-section">Was ich baue</h2>

            <div class="mt-10 grid gap-x-8 gap-y-14 md:mt-14 lg:grid-cols-3">
                <article class="flex flex-col">
                    <x-illustration.erp />
                    <h3 class="h-item mt-6">ERP-Systeme</h3>
                    <p class="mt-2 grow text-soft">Ihre gewachsenen Abläufe in einem System, mit automatisierten Schritten, Rollen und Rechten.</p>
                    <p class="mt-2"><a href="/leistungen#erp" class="more-link">Mehr zu ERP-Systemen</a></p>
                </article>

                <article class="flex flex-col">
                    <x-illustration.crm />
                    <h3 class="h-item mt-6">CRM-Systeme</h3>
                    <p class="mt-2 grow text-soft">Anfragen, Angebote und Zahlungen an einem Ort, statt in Postfächern und Tabellen.</p>
                    <p class="mt-2"><a href="/leistungen#crm" class="more-link">Mehr zu CRM-Systemen</a></p>
                </article>

                <article class="flex flex-col">
                    <x-illustration.web />
                    <h3 class="h-item mt-6">Websites, Shops und Portale</h3>
                    <p class="mt-2 grow text-soft">Schnell, ohne WordPress und ohne monatliche Lizenzgebühren, mit Datenschutz von Anfang an.</p>
                    <p class="mt-2"><a href="/leistungen#websites" class="more-link">Mehr zu Websites und Shops</a></p>
                </article>
            </div>

            <p class="mt-12 border-t border-line pt-6 text-soft">
                Nach dem Launch bleibe ich Ihr Ansprechpartner. <a href="/leistungen#support" class="link font-bold">Wartung und Support</a>
            </p>
        </div>
    </section>

    <section class="wrap section">
        <h2 class="h-section">So läuft ein Projekt</h2>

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

    <section class="wrap section grid gap-10 lg:grid-cols-[minmax(0,4fr)_minmax(0,7fr)] lg:gap-16">
        <div>
            <h2 class="h-section">Häufige Fragen</h2>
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

    <x-cta />
</x-layouts.guest>
