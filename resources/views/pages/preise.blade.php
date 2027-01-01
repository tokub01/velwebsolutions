@php
    use App\Pricing;

    $company = config('company');
    $packages = $company['packages'];
    $rate = $company['hourly_rate'];
    $vat = $company['vat_percent'];
    $netRate = Pricing::euro($rate);
    $taxRate = Pricing::euro(Pricing::tax($rate));
    $grossRate = Pricing::euro(Pricing::gross($rate));

    $terms = [
        'Zahlung' => "{$company['payment']} Das Projekt startet, sobald der erste Abschlag eingegangen ist. Damit ist Ihre Kapazität reserviert.",
        'Umsatzsteuer' => "Alle Preise zuzüglich {$vat}\u{00A0}% Umsatzsteuer. Mein Angebot richtet sich ausschließlich an Unternehmen (§\u{00A0}14\u{00A0}BGB).",
        'Weitere Stunden' => "{$netRate} netto je Stunde.",
        'Kontingent' => "Nicht verbrauchte Stunden bleiben weitere {$company['unused_hours_months']} Monate gültig. Bevor das Kontingent aufgebraucht ist, informiere ich Sie rechtzeitig.",
        'Laufende Kosten' => 'Für meine Software zahlen Sie keine monatlichen Lizenzgebühren.',
        'Hosting' => $company['hosting'],
    ];

    $description = "Was Software, Websites und Apps bei mir kosten: {$netRate} netto pro Stunde ({$grossRate} brutto), Pakete ab ".Pricing::euro($packages[0]['price']).' netto, Ablauf in sieben Schritten.';

    $anchors = ['netto' => 'Netto erklärt', 'pakete' => 'Pakete', 'rechner' => 'Rechner', 'zahlung' => 'Zahlung', 'ablauf' => 'Ablauf'];
@endphp

<x-layouts.guest title="Preise für Software, Websites und Apps | VelWebSolutions" :description="$description">
    <x-page-intro crumb="Preise" heading="Preise für Software, Websites und Apps">
        <p class="lead">
            {{ $netRate }} netto pro Stunde, gebucht als Kontingent. Hier steht, was das heißt, was die Pakete enthalten
            und wie ein Projekt abläuft.
        </p>
        <nav aria-label="Auf dieser Seite">
            <ul class="flex flex-wrap gap-2">
                @foreach ($anchors as $id => $label)
                    <li><a href="#{{ $id }}" class="btn btn-secondary btn-sm">{{ $label }}</a></li>
                @endforeach
            </ul>
        </nav>
    </x-page-intro>

    <section id="netto" class="wrap section grid gap-12 lg:grid-cols-2 lg:gap-16">
        <div>
            <h2 class="h-section">Was „{{ $netRate }}&nbsp;netto“ heißt</h2>
            <p class="lead mt-4">Netto ist der Preis ohne Umsatzsteuer. Auf der Rechnung kommen {{ $vat }}&nbsp;% dazu.</p>

            <div class="mt-8 flex h-16 overflow-hidden rounded-lg font-extrabold text-[#211a05]" aria-hidden="true">
                <span class="grid place-items-center bg-tape" style="width: {{ round(100 / (100 + $vat) * 100, 2) }}%">{{ $netRate }} netto</span>
                <span class="stripes grid grow place-items-center text-sm">+{{ $vat }}&nbsp;%</span>
            </div>
            <dl class="invoice mt-2">
                <div>
                    <dt>Eine Stunde, netto</dt>
                    <dd>{{ $netRate }}</dd>
                </div>
                <div>
                    <dt>zzgl. {{ $vat }}&nbsp;% Umsatzsteuer</dt>
                    <dd>{{ $taxRate }}</dd>
                </div>
                <div class="invoice-total">
                    <dt>Eine Stunde, brutto</dt>
                    <dd>{{ $grossRate }}</dd>
                </div>
            </dl>
        </div>

        <div class="grid content-start gap-8 lg:pt-4">
            <div class="border-t-4 border-tape pt-5">
                <h3 class="h-item">Ihr Betrieb ist vorsteuerabzugsberechtigt</h3>
                <p class="mt-2 text-soft">
                    Sie zahlen die {{ $grossRate }} und ziehen die {{ $taxRate }} Umsatzsteuer als Vorsteuer wieder ab.
                    Unterm Strich kostet Sie die Stunde {{ $netRate }}.
                </p>
            </div>
            <div class="border-t-4 border-tape pt-5">
                <h3 class="h-item">Sie sind Kleinunternehmer oder ohne Vorsteuerabzug</h3>
                <p class="mt-2 text-soft">Dann ist der Bruttobetrag Ihr Preis: {{ $grossRate }} je Stunde.</p>
            </div>
            <div class="border-t-4 border-tape pt-5">
                <h3 class="h-item">Was Sie mit den Stunden kaufen</h3>
                <p class="mt-2 text-soft">
                    Sie buchen ein Kontingent, so groß, wie Ihr Vorhaben es braucht. Das verbindliche Angebot nennt die
                    Stundenzahl und alle Kosten, bevor es losgeht. Das Erstgespräch ist kostenlos.
                </p>
            </div>
        </div>
    </section>

    <section id="pakete" class="border-y border-line bg-subtle">
        <div class="wrap section">
            <h2 class="h-section">Pakete für Websites, Shops und Portale</h2>
            <p class="lead mt-4">
                Drei Größen als Ausgangspunkt für <a href="/website-erstellen-lassen" class="link">eine neue Website</a>.
                <a href="/erp-software" class="link">ERP-Software</a>, <a href="/crm-software" class="link">CRM-Software</a> und
                <a href="/app-entwickeln-lassen" class="link">Apps</a> entstehen Schritt für Schritt und werden individuell kalkuliert.
                Den genauen Preis nennt das verbindliche Angebot.
            </p>

            <ul class="mt-10 border-t border-line-strong">
                @foreach ($packages as $package)
                    <li class="grid gap-4 border-b border-line-strong py-7 md:grid-cols-2 lg:grid-cols-[minmax(0,15rem)_minmax(0,12rem)_minmax(0,1fr)_auto] lg:items-center lg:gap-8">
                        <div>
                            <h3 class="h-item">{{ $package['name'] }}</h3>
                            <p class="text-soft">{{ $package['hours'] }} Stunden</p>
                        </div>
                        <p class="md:text-right lg:text-left">
                            <span class="block text-2xl font-extrabold">ab {{ Pricing::euro($package['price']) }}</span>
                            <span class="block text-sm text-soft">netto, {{ Pricing::euro(Pricing::gross($package['price'])) }} brutto</span>
                        </p>
                        <div class="min-w-0">
                            <x-weeks :from="$package['weeks'][0]" :to="$package['weeks'][1]" />
                            <p class="mt-2 text-sm text-soft">Dauer {{ $package['duration'] }}</p>
                        </div>
                        <a href="/kontakt?stunden={{ $package['hours'] }}" class="btn btn-secondary btn-sm justify-self-start md:justify-self-end">
                            <span>Anfragen<span class="sr-only"> zum Paket {{ $package['name'] }}</span></span>
                        </a>
                    </li>
                @endforeach
            </ul>
            <p class="mt-4 text-sm text-soft">Die Skala zeigt ein halbes Jahr, ein Feld je Woche. Schraffiert ist die Spanne.</p>

            <div class="mt-10 max-w-2xl border-t-4 border-tape pt-5">
                <h3 class="h-item">So plane ich Termine</h3>
                <p class="mt-2 text-soft">{{ $company['pace'] }}</p>
            </div>

            <h3 class="h-item mt-12">In jedem Paket</h3>
            <ul class="checks mt-5 gap-x-8 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($company['included'] as $point)
                    <li><x-icon name="check" /><span>{{ $point }}</span></li>
                @endforeach
            </ul>
            <p class="mt-8 max-w-2xl text-soft">ERP-Systeme, CRM-Systeme und Apps setze ich in Bausteinen um, jeden mit eigenem Angebot. Das Erstgespräch dazu ist kostenlos.</p>
            <p class="mt-2"><a href="/ratgeber/was-kostet-eine-website" class="more-link">Was kostet eine Website? Der Ratgeber dazu</a></p>
        </div>
    </section>

    <section id="rechner" class="wrap section">
        <h2 class="h-section">Preisrechner: Ihre Stundenzahl</h2>
        <p class="lead needs-js mt-4">Ziehen Sie das Maßband auf Ihre Stundenzahl.</p>
        <x-price-calculator class="mt-6" :presets="false" :explain="false" />
    </section>

    <section id="zahlung" class="border-y border-line bg-subtle">
        <div class="wrap section grid gap-8 lg:grid-cols-[minmax(0,4fr)_minmax(0,7fr)] lg:gap-16">
            <h2 class="h-section">Zahlung und Bedingungen</h2>
            <dl class="border-t border-line-strong">
                @foreach ($terms as $term => $text)
                    <div class="grid gap-1 border-b border-line-strong py-4 sm:grid-cols-[11rem_1fr] sm:gap-6">
                        <dt class="font-bold">{{ $term }}</dt>
                        <dd class="text-soft">{{ $text }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </section>

    <section id="ablauf" class="wrap section">
        <h2 class="h-section">So läuft ein Softwareprojekt</h2>
        <p class="lead mt-4">Sieben Schritte, in dieser Reihenfolge.</p>
        <x-process class="mt-10 md:mt-14" />
    </section>

    <x-cta heading="Wie groß ist Ihr Vorhaben?">
        Im kostenlosen Erstgespräch klären wir Ziele und Umfang. Danach erhalten Sie ein verbindliches Angebot mit Zeitplan.
    </x-cta>
</x-layouts.guest>
