@php
    use App\Pricing;
    use App\Seo;

    $company = config('company');
    $heading = "Webdesign in {$company['town']} zum Festpreis";
    $cheapest = Pricing::euro($company['packages'][0]['price']);

    $title = $heading.' | VelWebSolutions';
    $description = "Webdesign aus {$company['town']}: Websites zum Festpreis ab {$cheapest} netto, 100 % remote. Bezahlt in drei Abschlägen, direkt mit dem Entwickler.";

    $priceList = implode(', ', array_map(
        fn (array $package) => $package['name'].' '.Pricing::euro($package['price']),
        $company['packages'],
    ));

    $faqs = [
        'Sitzen Sie in Krefeld?' => "Ja, {$company['name']} hat den Sitz in der {$company['street']}, {$company['zip']} {$company['town']}. Ich arbeite 100\u{00A0}% remote: Wir stimmen uns online ab, ein Termin vor Ort ist nicht nötig.",
        'Was kostet Webdesign bei Ihnen?' => "Es gibt drei Pakete zum Festpreis, netto: {$priceList}. Bezahlt wird {$company['payment_short']}.",
        'Wie erreiche ich Sie?' => "Über das Formular oder per E-Mail; eine Antwort erhalten Sie {$company['response_time']}. {$company['phone_terms']}",
    ];
@endphp

<x-layouts.guest :title="$title" :description="$description" enquiry="#anfrage">
    <x-structured-data :data="[Seo::business()]" />

    <x-page-intro crumb="Webdesign Krefeld" :heading="$heading">
        <p class="lead">
            Ich bin {{ $company['owner'] }}, Informatiker aus {{ $company['town'] }}. Ich entwickle Websites mit Laravel
            für Betriebe am Niederrhein und in ganz Deutschland, <span class="whitespace-nowrap">100&nbsp;% remote</span>.
        </p>
        <div class="flex flex-col gap-3 sm:flex-row sm:flex-wrap" data-cta-cover>
            <a href="#anfrage" class="btn btn-light">Kostenloses Erstgespräch anfragen</a>
            <a href="#preise" class="btn btn-secondary">Pakete ansehen</a>
        </div>
    </x-page-intro>

    <section id="preise" class="wrap section">
        <h2 class="h-section">Website-Pakete für Betriebe in {{ $company['town'] }}</h2>
        <p class="lead mt-4">Festpreis, klarer Umfang und Zeitplan. {{ $company['payment'] }}</p>
        <x-packages class="mt-12" />
        <p class="mt-4 text-sm text-soft">{{ $company['pace_short'] }}</p>
        <p class="mt-6"><a href="/website-erstellen-lassen" class="more-link">Website erstellen lassen: Vergleich und Technik</a></p>
    </section>

    <section class="on-night">
        <div class="wrap grid gap-10 pt-16 md:pt-24 lg:grid-cols-[minmax(0,5fr)_minmax(0,6fr)] lg:gap-16">
            <div class="lg:order-2 lg:self-center lg:pb-24">
                <h2 class="h-section">Ihr Webdesigner aus {{ $company['town'] }} statt Agentur</h2>
                <p class="lead mt-4">
                    Sie sprechen mit der Person, die Ihre Website baut. Von der ersten Frage bis zum Support nach dem
                    Launch.
                </p>
                <ul class="checks mt-7">
                    <li><x-icon name="check" /><span>{{ $company['degree'] }}, {{ $company['role'] }}</span></li>
                    <li><x-icon name="check" /><span>100&nbsp;% remote, ohne Anfahrtskosten</span></li>
                    <li><x-icon name="check" /><span>Antwort {{ $company['response_time'] }}</span></li>
                    <li><x-icon name="check" /><span>Nutzungsrechte bei Ihnen, keine monatlichen Lizenzgebühren für meine Software</span></li>
                </ul>
                <a href="/ueber-mich" class="btn btn-secondary mt-8">Mehr über mich</a>
            </div>
            <div class="self-end lg:order-1">
                <x-portrait sizes="(min-width: 1024px) 480px, calc(100vw - 40px)" class="mx-auto block aspect-square w-full max-w-md mask-[linear-gradient(to_right,transparent,#000_12%)] object-cover mix-blend-lighten lg:max-w-none" />
            </div>
        </div>
    </section>

    <section class="wrap section grid gap-10 lg:grid-cols-[minmax(0,4fr)_minmax(0,7fr)] lg:gap-16">
        <h2 class="h-section">Fragen zu Webdesign in {{ $company['town'] }}</h2>
        <x-faq-list :faqs="$faqs" />
    </section>

    <x-enquiry heading="Aus Krefeld für Ihren Betrieb" />
</x-layouts.guest>
