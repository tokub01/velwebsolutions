@php
    use App\Pricing;
    use App\Seo;

    $company = config('company');
    $care = $company['care'];
    $price = Pricing::euro($care['price']);
    $gross = Pricing::euro(Pricing::gross($care['price']));
    $rate = Pricing::euro($company['hourly_rate']);

    $title = "Website-Pflege für {$price} im Monat | VelWebSolutions";
    $description = "Website-Pflege für {$price} netto im Monat: Sicherheitsupdates, Fehlerbehebung und kleine Änderungen. Monatlich kündbar, direkt vom Entwickler.";

    $steps = [
        'Sie schreiben mir' => 'Eine E-Mail mit dem neuen Text oder Bild genügt.',
        'Ich melde mich' => ucfirst($company['response_time']).'. '.$company['critical_bugs'],
        'Einmal im Monat prüfe ich' => 'Lädt die Seite, und kommt die Anfrage aus dem Kontaktformular an?',
    ];

    $faqs = [
        'Muss ich die Pflege nehmen?' => 'Nein, sie ist freiwillig. Zu jedem Paket gehört ein Support-Zeitraum nach dem Launch, danach entscheiden Sie.',
        'Kann ich jederzeit kündigen?' => $care['terms'],
        'Was, wenn ich mehr ändern möchte?' => "Größere Änderungen und neue Seiten biete ich Ihnen vorher an, für {$rate} netto je Stunde.",
        'Pflegen Sie auch Websites, die jemand anderes gebaut hat?' => 'Nein. Die Pflege gibt es für Websites, die ich entwickelt habe.',
        'Wie bezahle ich die Website selbst?' => $company['payment'].' Die Pflege kommt erst danach und läuft monatlich.',
    ];
@endphp

<x-layouts.guest :title="$title" :description="$description" enquiry="#anfrage">
    <x-structured-data :data="[Seo::service('Website-Pflege', $description), Seo::business()]" />

    <x-page-intro crumb="Website-Pflege" :heading="'Website-Pflege für '.$price.' im Monat'">
        <p class="lead">
            {{ $care['summary'] }} Für Websites, die ich entwickelt habe.
        </p>
        <div class="flex flex-col gap-3 sm:flex-row sm:flex-wrap" data-cta-cover>
            <a href="#anfrage" class="btn btn-light">Pflege anfragen</a>
            <a href="/preise" class="btn btn-secondary">Website-Pakete ansehen</a>
        </div>
    </x-page-intro>

    <section class="wrap section grid gap-12 lg:grid-cols-[minmax(0,6fr)_minmax(0,5fr)] lg:gap-16">
        <div>
            <h2 class="h-section">Das ist drin</h2>
            <ul class="checks mt-8">
                @foreach ($care['points'] as $point)
                    <li><x-icon name="check" /><span>{{ $point }}</span></li>
                @endforeach
            </ul>

            <h3 class="h-item mt-12">Nicht enthalten</h3>
            <ul class="mt-5 grid gap-2.5 text-soft">
                @foreach ($care['excluded'] as $point)
                    <li class="grid grid-cols-[auto_1fr] gap-3"><x-icon name="x" class="mt-0.5 size-5" /><span>{{ $point }}</span></li>
                @endforeach
            </ul>
        </div>

        <div class="self-start rounded-2xl border border-line-strong bg-surface p-6 sm:p-8">
            <h2 class="h-item">Der Preis</h2>
            <dl class="invoice mt-4">
                <div>
                    <dt>{{ $care['name'] }}, je Monat</dt>
                    <dd>{{ $price }} <span class="text-base font-normal text-soft">netto</span></dd>
                </div>
                <div>
                    <dt>zzgl. {{ $company['vat_percent'] }}&nbsp;% Umsatzsteuer</dt>
                    <dd>{{ Pricing::euro(Pricing::tax($care['price'])) }}</dd>
                </div>
                <div class="invoice-total">
                    <dt>Brutto im Monat</dt>
                    <dd>{{ $gross }}</dd>
                </div>
            </dl>
            <p class="mt-4 text-soft">{{ $care['terms'] }}</p>
            <a href="#anfrage" class="btn btn-primary mt-6 w-full">Pflege anfragen</a>
        </div>
    </section>

    <section class="border-y border-line bg-subtle">
        <div class="wrap section">
            <h2 class="h-section">So läuft die Pflege</h2>
            <ol class="mt-10 grid gap-8 md:grid-cols-3">
                @foreach ($steps as $step => $text)
                    <li class="border-t-4 border-tape pt-5">
                        <h3 class="h-item">{{ $step }}</h3>
                        <p class="mt-2 text-soft">{{ $text }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    <section class="wrap section grid gap-10 lg:grid-cols-[minmax(0,4fr)_minmax(0,7fr)] lg:gap-16">
        <h2 class="h-section">Fragen zur Website-Pflege</h2>
        <x-faq-list :faqs="$faqs" />
    </section>

    <x-enquiry :topic="$care['name']" heading="Website-Pflege anfragen" />
</x-layouts.guest>
