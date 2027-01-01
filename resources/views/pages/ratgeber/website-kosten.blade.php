@php
    use App\Pricing;
    use App\Seo;

    $company = config('company');
    $packages = $company['packages'];
    $rate = Pricing::euro($company['hourly_rate']);

    $heading = 'Was kostet eine Website 2027?';
    $title = $heading.' | VelWebSolutions';
    $description = 'Was kostet eine Website 2027? Wovon der Preis abhängt, welche laufenden Kosten dazukommen und was sie bei mir kostet. Mit Preisrechner.';
    $published = '2027-01-01';

    $faqs = [
        'Was kostet eine Website im Monat oder im Jahr?' => "Bei mir fällt für die Software keine monatliche Lizenzgebühr an. Laufend zahlen Sie Hosting und Domain direkt an die Anbieter; die Höhe hängt vom gewählten Tarif ab. Änderungen und Pflege laufen über Stunden zu {$rate} netto.",
        'Bekomme ich einen verbindlichen Preis?' => "Sie erhalten vor dem Start ein verbindliches Angebot mit Stundenkontingent und allen Kosten. Kommen später neue Wünsche dazu, kostet jede weitere Stunde {$rate} netto.",
        'Kann ich die Website mit einem Baukasten oder mit KI selbst erstellen?' => 'Für eine einfache Seite ja. Soll die Website Anfragen bringen, mit anderen Programmen zusammenarbeiten oder über Jahre verlässlich laufen, ist ein Entwickler meist die bessere Wahl.',
    ];

    $structuredData = [
        Seo::article($heading, $description, $published),
        Seo::business(),
    ];
@endphp

<x-layouts.guest :title="$title" :description="$description" type="article" enquiry="#anfrage">
    <x-structured-data :data="$structuredData" />

    <x-page-intro crumb="Website-Kosten" :parent="['Ratgeber' => '/ratgeber']" :heading="$heading">
        <p class="lead">Wovon der Preis abhängt, was laufend dazukommt und was eine Website bei mir kostet.</p>
        <p class="text-sm text-soft">Von {{ $company['owner'] }}, Stand <time datetime="{{ $published }}">Januar 2027</time></p>
    </x-page-intro>

    <x-guide :contents="[
        'faktoren' => 'Wovon der Preis abhängt',
        'kosten' => 'Einmalige und laufende Kosten',
        'wege' => 'Baukasten, Freelancer oder Agentur?',
        'preise' => 'Was eine Website bei mir kostet',
        'vergleichen' => 'So vergleichen Sie Website-Angebote',
        'fragen' => 'Häufige Fragen',
    ]">
        <div class="article">
            <div class="answer">
                <p class="font-bold">Kurz beantwortet</p>
                <p class="mt-2">
                    Bei {{ $company['name'] }} beginnt eine Landing Page bei {{ Pricing::euro($packages[0]['price']) }} netto,
                    eine Business-Website bei {{ Pricing::euro($packages[1]['price']) }} netto und ein Shop, Portal oder eine
                    Webanwendung bei {{ Pricing::euro($packages[2]['price']) }} netto. Laufend kommen Hosting und Domain dazu.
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
                <caption class="sr-only">Pakete mit Stunden, Preisen und Dauer</caption>
                <thead>
                    <tr><th scope="col">Paket</th><th scope="col">ab, netto</th><th scope="col">ab, brutto</th><th scope="col">Dauer</th></tr>
                </thead>
                <tbody>
                    @foreach ($packages as $package)
                        <tr>
                            <th scope="row">{{ $package['name'] }}<span class="block text-sm font-normal text-soft">{{ $package['hours'] }} Stunden</span></th>
                            <td data-label="ab, netto">{{ Pricing::euro($package['price']) }}</td>
                            <td data-label="ab, brutto">{{ Pricing::euro(Pricing::gross($package['price'])) }}</td>
                            <td data-label="Dauer">{{ $package['duration'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <p>{{ config('company.pace_short') }}</p>
            <p>Netto heißt ohne Umsatzsteuer. Mein Angebot richtet sich ausschließlich an Unternehmen; wer vorsteuerabzugsberechtigt ist, holt sich die Steuer zurück.</p>
            <p>Was Sie bekommen und wie ich arbeite, steht unter <a href="/website-erstellen-lassen">Website erstellen lassen</a>.</p>
        </div>

        <div class="mt-12">
            <h3 class="h-item">Eigene Größe nachrechnen</h3>
            <x-price-calculator class="mt-4" :presets="false" :explain="false" stacked />
        </div>

        <div class="article mt-12">
            <h2 id="vergleichen">So vergleichen Sie Website-Angebote</h2>
            <p>Diese fünf Fragen machen Angebote vergleichbar, egal von wem sie kommen:</p>
            <ol>
                <li><strong>Was ist enthalten?</strong> Bei mir: Design, Entwicklung, Qualitätssicherung, Launch mit Dokumentation und ein Support-Zeitraum.</li>
                <li><strong>Wem gehören Code und Inhalte?</strong> {{ $company['ownership'] }}</li>
                <li><strong>Was zahlen Sie laufend und an wen?</strong> Hosting und Domain an die Anbieter, keine Lizenzgebühren für meine Software.</li>
                <li><strong>Was passiert mit nicht verbrauchten Stunden?</strong> Sie bleiben weitere {{ $company['unused_hours_months'] }} Monate gültig.</li>
                <li><strong>Wer ist nach dem Start erreichbar?</strong> Ich selbst, mit Antwort {{ $company['response_time'] }}.</li>
            </ol>

            <h2 id="fragen">Häufige Fragen</h2>
        </div>
        <x-faq-list :faqs="$faqs" class="mt-4" />
    </x-guide>

    <x-enquiry topic="Website oder Shop" heading="Was soll Ihre Website leisten?" />
</x-layouts.guest>
