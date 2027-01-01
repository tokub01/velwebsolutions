@php
    $company = config('company');
    $euro = fn (int|float $amount) => number_format($amount, 0, ',', '.')."\u{00A0}€";
    $gross = fn (int $net) => $net * (100 + $company['vat_percent']) / 100;

    $description = 'So läuft ein Projekt ab, und das kostet es: Pakete ab '.number_format(min(array_column($company['packages'], 'price')), 0, ',', '.')
        .' € netto, weitere Stunden '.$company['hourly_rate'].' € netto.';

    $terms = [
        'Stundensatz' => $euro($company['hourly_rate']).' netto für zusätzliche Kontingente.',
        'Umsatzsteuer' => 'Alle Preise zuzüglich '.$company['vat_percent'].' % Umsatzsteuer. Mein Angebot richtet sich ausschließlich an Unternehmen (§ 14 BGB).',
        'Zahlung' => 'Das Projekt startet nach 100 % Vorkasse.',
        'Reststunden' => 'Nicht verbrauchte Stunden bleiben weitere '.$company['unused_hours_months'].' Monate gültig. Bevor das Budget ausgeschöpft ist, informiere ich Sie rechtzeitig.',
        'Laufende Kosten' => 'Für meine Software zahlen Sie keine monatlichen Lizenzgebühren.',
        'Hosting' => $company['hosting'],
        'ERP und CRM' => 'Diese Systeme kalkuliere ich individuell nach dem kostenlosen Erstgespräch.',
    ];
@endphp

<x-layouts.guest title="Ablauf und Preise | VelWebSolutions" :description="$description">
    <x-page-intro crumb="Ablauf und Preise" heading="Ablauf und Preise">
        <p class="lead">Vom ersten Gespräch bis zum Support: so läuft ein Projekt, und das kostet es.</p>
        <nav aria-label="Auf dieser Seite">
            <ul class="flex flex-wrap gap-2">
                <li><a href="#ablauf" class="btn btn-secondary btn-sm">Ablauf</a></li>
                <li><a href="#preise" class="btn btn-secondary btn-sm">Preise</a></li>
            </ul>
        </nav>
    </x-page-intro>

    <section id="ablauf" class="wrap section register">
        <div>
            <h2 class="h-section">Ablauf</h2>
            <p class="mt-4 text-soft">Sieben Schritte, in dieser Reihenfolge.</p>
        </div>
        <ol class="timeline max-w-2xl">
            @foreach ($company['steps'] as $step)
                <li>
                    <span class="step-number" aria-hidden="true">{{ $loop->iteration }}</span>
                    <h3 class="h-item pt-1.5">{{ $step['title'] }}</h3>
                    <p class="mt-2 text-soft">{{ $step['text'] }}</p>
                </li>
            @endforeach
        </ol>
    </section>

    <section id="preise" class="border-y border-line bg-subtle">
        <div class="wrap section register">
            <div>
                <h2 class="h-section">Preise</h2>
                <p class="mt-4 text-soft">Pakete mit Stundenkontingent. Den genauen Preis nennt das verbindliche Angebot.</p>
            </div>
            <div class="min-w-0">
                <div class="tile !py-6">
                    <table class="price-table">
                        <thead>
                            <tr>
                                <th scope="col">Paket</th>
                                <th scope="col" class="max-sm:hidden">Aufwand</th>
                                <th scope="col" class="max-sm:hidden">Dauer</th>
                                <th scope="col" class="price">Preis netto</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($company['packages'] as $package)
                                <tr>
                                    <th scope="row" class="font-semibold">
                                        {{ $package['name'] }}
                                        <span class="block text-sm font-normal text-soft sm:hidden">{{ $package['hours'] }} Stunden, {{ $package['duration'] }}</span>
                                    </th>
                                    <td class="max-sm:hidden">{{ $package['hours'] }} Stunden</td>
                                    <td class="max-sm:hidden">{{ $package['duration'] }}</td>
                                    <td class="price">
                                        <span class="block font-semibold">ab {{ $euro($package['price']) }}</span>
                                        <span class="block text-sm text-soft">{{ $euro($gross($package['price'])) }} brutto</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <dl class="mt-8 border-t border-line">
                    @foreach ($terms as $term => $text)
                        <div class="grid gap-1 border-b border-line py-4 sm:grid-cols-[11rem_1fr] sm:gap-6">
                            <dt class="font-semibold">{{ $term }}</dt>
                            <dd class="text-soft">{{ $text }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>
        </div>
    </section>

    <x-cta heading="Was braucht Ihr Vorhaben?">
        Im kostenlosen Erstgespräch klären wir Ziele und Umfang. Danach erhalten Sie ein verbindliches Angebot mit Zeitplan.
    </x-cta>
</x-layouts.guest>
