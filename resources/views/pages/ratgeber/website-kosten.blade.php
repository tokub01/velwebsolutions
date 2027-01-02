@php
    use App\Pricing;
    use App\Seo;

    $company = config('company');
    $packages = $company['packages'];
    $care = $company['care'];
    $rate = Pricing::euro($company['hourly_rate']);
    $carePrice = Pricing::euro($care['price']);

    $heading = 'Was kostet eine Website 2027?';
    $title = $heading.' | VelWebSolutions';
    $description = 'Was kostet eine Website 2027? Wovon der Preis abhängt, welche laufenden Kosten dazukommen und was sie bei mir als Festpreis kostet.';
    $published = '2027-01-01';

    $faqs = [
        'Was kostet eine Website im Monat oder im Jahr?' => "Bei mir fällt für die Software keine monatliche Lizenzgebühr an. Laufend zahlen Sie Hosting und Domain direkt an die Anbieter; die Höhe hängt vom gewählten Tarif ab. Wer die Pflege abgeben möchte, nimmt die {$care['name']} für {$carePrice} netto im Monat.",
        'Bekomme ich einen verbindlichen Preis?' => "Ja, jedes Paket hat einen Festpreis, den das verbindliche Angebot nennt. Was darüber hinausgeht, biete ich vorher an, für {$rate} netto je Stunde. {$company['payment']}",
        'Kann ich die Website mit einem Baukasten oder mit KI selbst erstellen?' => 'Für eine einfache Seite ja. Soll die Website Anfragen bringen, mit anderen Programmen zusammenarbeiten oder über Jahre verlässlich laufen, ist ein Entwickler meist die bessere Wahl.',
    ];

    $structuredData = [
        Seo::article($heading, $description, $published),
        Seo::business(),
    ];
@endphp

<x-layouts.guest :title="$title" :description="$description" type="article" enquiry="#anfrage">
    <x-structured-data :data="$structuredData" />

    <x-page-intro crumb="Website-Kosten" :heading="$heading">
        <p class="lead">Wovon der Preis abhängt, was laufend dazukommt und was eine Website bei mir kostet.</p>
        <p class="text-sm text-soft">Von {{ $company['owner'] }}, Stand <time datetime="{{ $published }}">Januar 2027</time></p>
    </x-page-intro>

    <x-guide :contents="[
        'faktoren' => 'Wovon der Preis abhängt',
        'kosten' => 'Einmalige und laufende Kosten',
        'wege' => 'Baukasten, Freelancer oder Agentur?',
        'preise' => 'Was eine Website bei mir kostet',
        'zahlung' => 'Wann Sie was bezahlen',
        'vergleichen' => 'So vergleichen Sie Website-Angebote',
        'fragen' => 'Häufige Fragen',
    ]">
        <div class="article">
            <div class="answer">
                <p class="font-bold">Kurz beantwortet</p>
                <p class="mt-2">
                    Bei {{ $company['name'] }} kostet ein {{ $packages[0]['name'] }} {{ Pricing::euro($packages[0]['price']) }} netto,
                    eine {{ $packages[1]['name'] }} {{ Pricing::euro($packages[1]['price']) }} netto und eine {{ $packages[2]['name'] }}
                    {{ Pricing::euro($packages[2]['price']) }} netto, jeweils als Festpreis. Bezahlt wird {{ $company['payment_short'] }}.
                    Laufend kommen Hosting und Domain dazu.
                </p>
            </div>

            <h2 id="faktoren">Wovon der Preis abhängt</h2>
            <p>Bevor jemand einen Preis nennen kann, sollten diese Punkte geklärt sein:</p>
            <ul>
                <li><strong>Umfang:</strong> Eine Seite für ein einzelnes Angebot ist schneller gebaut als ein Auftritt mit vielen Leistungen.</li>
                <li><strong>Design:</strong> Ein eigener Entwurf kostet mehr Zeit als eine angepasste Vorlage, passt dafür zum Betrieb.</li>
                <li><strong>Inhalte:</strong> Wer liefert Texte und Fotos? Das gehört vor das Angebot.</li>
                <li><strong>Funktionen:</strong> Terminbuchung, Shop, Kundenbereich oder die Anbindung anderer Programme machen den größten Unterschied.</li>
                <li><strong>Pflege:</strong> Wer spielt nach dem Start Updates ein und ändert Inhalte?</li>
            </ul>

            <h2 id="kosten">Einmalige und laufende Kosten</h2>
            <p>Einmalig bezahlen Sie Entwurf und Entwicklung. Laufend kommen dazu:</p>
            <ul>
                <li><strong>Hosting:</strong> der Server, auf dem die Website liegt.</li>
                <li><strong>Domain:</strong> Ihre Adresse im Netz, meist mit jährlicher Gebühr.</li>
                <li><strong>Pflege:</strong> Updates, Sicherungen und Änderungen.</li>
                <li><strong>Lizenzen:</strong> bei Baukästen und manchen Erweiterungen monatlich oder jährlich.</li>
            </ul>
            <p>Für meine Software zahlen Sie keine monatlichen Lizenzgebühren. {{ $company['hosting'] }}</p>

            <h2 id="wege">Baukasten, Freelancer oder Agentur?</h2>
            <h3>Baukasten</h3>
            <p>Sie bauen die Seite selbst und zahlen eine monatliche Gebühr. Für eine einfache Visitenkarte reicht das oft, wenn Sie die Zeit dafür haben.</p>
            <h3>Freelancer</h3>
            <p>Sie sprechen direkt mit der Person, die baut. Fragen Sie, ob Sie den Code bekommen und wie eine Übergabe aussähe, dann bleiben Sie unabhängig.</p>
            <h3>Agentur</h3>
            <p>Mehrere Fachleute und eine Projektleitung. Das hilft bei großen Vorhaben, bringt aber mehr Abstimmung mit sich.</p>

            <h2 id="preise">Was eine Website bei mir kostet</h2>
            <table class="price-table">
                <caption class="sr-only">Pakete mit Umfang, Preisen und Dauer</caption>
                <thead>
                    <tr><th scope="col">Paket</th><th scope="col">netto</th><th scope="col">brutto</th><th scope="col">Dauer</th></tr>
                </thead>
                <tbody>
                    @foreach ($packages as $package)
                        <tr>
                            <th scope="row">{{ $package['name'] }}<span class="block text-sm font-normal text-soft">{{ $package['pages'] === 1 ? '1 Seite' : 'bis '.$package['pages'].' Seiten' }}</span></th>
                            <td data-label="netto">{{ Pricing::euro($package['price']) }}</td>
                            <td data-label="brutto">{{ Pricing::euro(Pricing::gross($package['price'])) }}</td>
                            <td data-label="Dauer">{{ $package['duration'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <p>{{ config('company.pace_short') }}</p>
            <p>Netto heißt ohne Umsatzsteuer. Mein Angebot richtet sich ausschließlich an Unternehmen; wer vorsteuerabzugsberechtigt ist, holt sich die Steuer zurück.</p>
            <p>Was Sie bekommen und wie ich arbeite, steht unter <a href="/website-erstellen-lassen">Website erstellen lassen</a>.</p>

            <h2 id="zahlung">Wann Sie was bezahlen</h2>
            <p>{{ $company['payment'] }} So sieht das je Paket aus:</p>
        </div>
        <x-payment-table class="mt-6" />

        <div class="mt-12">
            <h3 class="h-item">Welches Paket passt?</h3>
            <x-package-finder class="mt-4" stacked />
        </div>

        <div class="article mt-12">
            <h2 id="vergleichen">So vergleichen Sie Website-Angebote</h2>
            <p>Diese fünf Fragen machen Angebote vergleichbar, egal von wem sie kommen:</p>
            <ol>
                <li><strong>Was ist enthalten?</strong> Bei mir: Design, Entwicklung, Qualitätssicherung, Launch mit Dokumentation und ein Support-Zeitraum.</li>
                <li><strong>Wem gehören Code und Inhalte?</strong> {{ $company['ownership'] }}</li>
                <li><strong>Was zahlen Sie laufend und an wen?</strong> Hosting und Domain an die Anbieter, keine Lizenzgebühren für meine Software, die Pflege nur auf Wunsch.</li>
                <li><strong>Wann ist welcher Betrag fällig?</strong> {{ $company['payment'] }}</li>
                <li><strong>Wer ist nach dem Start erreichbar?</strong> Ich selbst, mit Antwort {{ $company['response_time'] }}.</li>
            </ol>

            <h2 id="fragen">Häufige Fragen</h2>
        </div>
        <x-faq-list :faqs="$faqs" class="mt-4" />
    </x-guide>

    <x-enquiry />
</x-layouts.guest>
