@php
    use App\Pricing;

    $company = config('company');
    $packages = $company['packages'];
    $care = $company['care'];
    $rate = Pricing::euro($company['hourly_rate']);
    $vat = $company['vat_percent'];

    $example = collect($packages)->firstWhere('featured', true);
    $net = Pricing::euro($example['price']);
    $tax = Pricing::euro(Pricing::tax($example['price']));
    $gross = Pricing::euro(Pricing::gross($example['price']));

    $terms = [
        'Zahlung' => "{$company['payment']} Den Starttermin nennt das verbindliche Angebot. Mit dem ersten Abschlag ist er für Sie reserviert.",
        'Umsatzsteuer' => "Alle Preise zuzüglich {$vat}\u{00A0}% Umsatzsteuer. Mein Angebot richtet sich ausschließlich an Unternehmen (§\u{00A0}14\u{00A0}BGB).",
        'Zusatzleistungen' => "Was nicht im Paket steckt, biete ich vorher an, für {$rate} netto je Stunde.",
        $care['name'] => Pricing::euro($care['price'])." netto im Monat. {$care['terms']}",
        'Laufende Kosten' => 'Für meine Software zahlen Sie keine monatlichen Lizenzgebühren.',
        'Hosting' => $company['hosting'],
    ];

    $description = 'Website-Pakete zum Festpreis: '.Pricing::euro($packages[0]['price']).', '.Pricing::euro($packages[1]['price']).' und '.Pricing::euro($packages[2]['price']).' netto, bezahlt in drei Abschlägen. Mit Umfang, Dauer und Ablauf.';

    $anchors = ['pakete' => 'Pakete', 'zahlung' => 'Zahlung', 'finder' => 'Paketfinder', 'netto' => 'Netto erklärt', 'ablauf' => 'Ablauf'];
@endphp

<x-layouts.guest title="Website-Pakete und Preise | VelWebSolutions" :description="$description">
    <x-page-intro crumb="Preise" heading="Website-Pakete und Preise">
        <p class="lead">
            Drei Pakete zum Festpreis, von {{ Pricing::euro($packages[0]['price']) }} bis {{ Pricing::euro(last($packages)['price']) }} netto.
            Hier steht, was drin ist, wie Sie zahlen und wie die Arbeit abläuft.
        </p>
        <nav aria-label="Auf dieser Seite">
            <ul class="flex flex-wrap gap-2">
                @foreach ($anchors as $id => $label)
                    <li><a href="#{{ $id }}" class="btn btn-secondary btn-sm">{{ $label }}</a></li>
                @endforeach
            </ul>
        </nav>
    </x-page-intro>

    <section id="pakete" class="wrap section">
        <h2 class="h-section">Die drei Pakete</h2>
        <p class="lead mt-4">Jedes Paket hat einen festen Preis und einen klaren Umfang. Das verbindliche Angebot nennt beides, bevor es losgeht.</p>

        <x-packages scale class="mt-12" />
        <p class="mt-4 text-sm text-soft">Die Skala zeigt drei Monate, ein Feld je Woche. Schraffiert ist die Spanne.</p>

        <h3 class="h-item mt-12">In jedem Paket</h3>
        <ul class="checks mt-5 gap-x-8 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($company['included'] as $point)
                <li><x-icon name="check" /><span>{{ $point }}</span></li>
            @endforeach
        </ul>
        <p class="mt-8 max-w-2xl text-soft">{{ $company['supplies'] }} Was darüber hinausgeht, biete ich vorher an, für {{ $rate }} netto je Stunde.</p>

        <div class="mt-10 max-w-2xl border-t-4 border-tape pt-5">
            <h3 class="h-item">So plane ich Termine</h3>
            <p class="mt-2 text-soft">{{ $company['pace'] }}</p>
        </div>
        <p class="mt-6"><a href="/ratgeber/was-kostet-eine-website" class="more-link">Was kostet eine Website? Der Ratgeber dazu</a></p>
    </section>

    <section id="zahlung" class="border-y border-line bg-subtle">
        <div class="wrap section">
            <h2 class="h-section">Zahlung in drei Abschlägen</h2>
            <p class="lead mt-4">{{ $company['payment'] }}</p>
            <x-payment-plan class="mt-8 max-w-2xl" />
            <x-payment-table class="mt-10" />
            <p class="mt-4 text-sm text-soft">Bruttobeträge mit {{ $vat }}&nbsp;% Umsatzsteuer.</p>

            <h3 class="h-item mt-14">Bedingungen</h3>
            <dl class="mt-5 max-w-4xl border-t border-line-strong">
                @foreach ($terms as $term => $text)
                    <div class="grid gap-1 border-b border-line-strong py-4 sm:grid-cols-[12rem_1fr] sm:gap-6">
                        <dt class="font-bold">{{ $term }}</dt>
                        <dd class="text-soft">{{ $text }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </section>

    <section id="finder" class="wrap section">
        <h2 class="h-section">Welches Paket passt?</h2>
        <x-package-finder class="mt-8" />
    </section>

    <section id="netto" class="border-y border-line bg-subtle">
        <div class="wrap section grid gap-12 lg:grid-cols-2 lg:gap-16">
            <div>
                <h2 class="h-section">Was „netto“ heißt</h2>
                <p class="lead mt-4">Netto ist der Preis ohne Umsatzsteuer. Auf der Rechnung kommen {{ $vat }}&nbsp;% dazu, hier am Beispiel {{ $example['name'] }}.</p>

                <div class="mt-8 flex h-16 overflow-hidden rounded-lg font-extrabold text-[#211a05]" aria-hidden="true">
                    <span class="grid place-items-center bg-tape" style="width: {{ round(100 / (100 + $vat) * 100, 2) }}%">{{ $net }} netto</span>
                    <span class="stripes grid grow place-items-center text-sm">+{{ $vat }}&nbsp;%</span>
                </div>
                <dl class="invoice mt-2">
                    <div>
                        <dt>{{ $example['name'] }}, netto</dt>
                        <dd>{{ $net }}</dd>
                    </div>
                    <div>
                        <dt>zzgl. {{ $vat }}&nbsp;% Umsatzsteuer</dt>
                        <dd>{{ $tax }}</dd>
                    </div>
                    <div class="invoice-total">
                        <dt>Rechnungsbetrag brutto</dt>
                        <dd>{{ $gross }}</dd>
                    </div>
                </dl>
            </div>

            <div class="grid content-start gap-8 lg:pt-4">
                <div class="border-t-4 border-tape pt-5">
                    <h3 class="h-item">Ihr Betrieb ist vorsteuerabzugsberechtigt</h3>
                    <p class="mt-2 text-soft">
                        Sie zahlen die {{ $gross }} und ziehen die {{ $tax }} Umsatzsteuer als Vorsteuer wieder ab.
                        Unterm Strich kostet Sie die {{ $example['name'] }} {{ $net }}.
                    </p>
                </div>
                <div class="border-t-4 border-tape pt-5">
                    <h3 class="h-item">Sie sind Kleinunternehmer oder ohne Vorsteuerabzug</h3>
                    <p class="mt-2 text-soft">Dann ist der Bruttobetrag Ihr Preis: {{ $gross }}.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="ablauf" class="wrap section">
        <h2 class="h-section">So entsteht Ihre Website</h2>
        <p class="lead mt-4">Sieben Schritte, in dieser Reihenfolge.</p>
        <x-process class="mt-10 md:mt-14" />
    </section>

    <x-cta heading="Welche Website braucht Ihr Betrieb?">
        Im kostenlosen Erstgespräch klären wir Ziele und Umfang. Danach erhalten Sie ein verbindliches Angebot mit Festpreis und Zeitplan.
    </x-cta>
</x-layouts.guest>
