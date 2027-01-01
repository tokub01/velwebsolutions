@php
    use App\Pricing;
    use App\Seo;

    $company = config('company');
    $rate = Pricing::euro($company['hourly_rate']);
    $large = $company['packages'][2];

    $heading = 'Individualsoftware oder Standardsoftware?';
    // The large headline gets soft hyphens, so the long words break cleanly on narrow phones.
    $headline = "Individual\u{00AD}software oder Standard\u{00AD}software?";
    $title = 'Individualsoftware vs. Standardsoftware | VelWebSolutions';
    $description = 'Wann reicht Standardsoftware, wann lohnt sich Individualsoftware? Unterschiede, Kosten im Vergleich und eine Rechnung zum Nachmachen.';
    $published = '2027-01-01';

    $comparison = [
        'Start' => ['Sofort nutzbar, nach der Einrichtung.', 'Erst nach der Entwicklung.'],
        'Kosten am Anfang' => ['Niedrig.', 'Höher.'],
        'Laufende Kosten' => ['Meist eine Gebühr je Nutzer und Monat.', 'Hosting und Pflege; bei mir keine Lizenzgebühr.'],
        'Anpassung' => ['Im Rahmen dessen, was das Produkt vorsieht.', 'So, wie Ihr Betrieb arbeitet.'],
        'Rechte' => ['Nutzung über Lizenz oder Abo.', 'Bei mir gehen die Nutzungsrechte nach vollständiger Bezahlung auf Sie über.'],
        'Abhängigkeit' => ['Vom Anbieter und seinen Preisen.', 'Vom Entwickler; mit Code und Dokumentation ist ein Wechsel möglich.'],
    ];

    $faqs = [
        'Was kostet Individualsoftware?' => "Das hängt vom Umfang ab. Eine Stunde kostet bei mir {$rate} netto, und vor dem Start erhalten Sie ein verbindliches Angebot mit Stundenkontingent.",
        'Wie lange dauert die Entwicklung?' => "Für eine Webanwendung mit {$large['hours']} Stunden plane ich mit einer Dauer {$large['duration']}. Größere Systeme entstehen in Bausteinen, jeweils mit eigenem Zeitplan im Angebot.",
        'Geht auch beides zusammen?' => 'Ja. Sie behalten das Standardprogramm dort, wo es passt, und eine eigene Anwendung schließt die Lücke. Voraussetzung ist eine Schnittstelle (API).',
    ];

    $structuredData = [
        Seo::article($heading, $description, $published),
        Seo::business(),
    ];
@endphp

<x-layouts.guest :title="$title" :description="$description" type="article" enquiry="#anfrage">
    <x-structured-data :data="$structuredData" />

    <x-page-intro crumb="Individualsoftware" :parent="['Ratgeber' => '/ratgeber']" :heading="$headline">
        <p class="lead">Beides hat seinen Platz. So finden Sie heraus, was zu Ihrem Betrieb passt.</p>
        <p class="text-sm text-soft">Von {{ $company['owner'] }}, Stand <time datetime="{{ $published }}">Januar 2027</time></p>
    </x-page-intro>

    <x-guide :contents="[
        'unterschied' => 'Der Unterschied',
        'vergleich' => 'Vor- und Nachteile',
        'standard' => 'Wann Standardsoftware passt',
        'individuell' => 'Wann sich Individualsoftware lohnt',
        'rechnen' => 'Rechnen Sie nach',
        'fragen' => 'Häufige Fragen',
    ]">
        <div class="article">
            <div class="answer">
                <p class="font-bold">Kurz beantwortet</p>
                <p class="mt-2">
                    Nehmen Sie Standardsoftware, wenn sie Ihre Abläufe fast genau abdeckt. Individualsoftware lohnt sich,
                    wenn Sie ständig drumherum arbeiten, Daten doppelt pflegen oder Ihr eigener Ablauf Ihr Vorteil ist.
                </p>
            </div>

            <h2 id="unterschied">Unterschied zwischen Standard- und Individualsoftware</h2>
            <p>Standardsoftware ist ein fertiges Produkt für viele Betriebe. Sie lässt sich schnell einführen und nur in Grenzen anpassen.</p>
            <p>Individualsoftware wird für einen Betrieb gebaut. Das braucht am Anfang Zeit und Geld, dafür folgt das Programm den Abläufen und wächst mit ihnen.</p>

            <h2 id="vergleich">Vor- und Nachteile im Vergleich</h2>
            <table class="price-table">
                <caption class="sr-only">Standardsoftware und Individualsoftware im Vergleich</caption>
                <thead>
                    <tr><th scope="col">Merkmal</th><th scope="col">Standardsoftware</th><th scope="col">Individualsoftware</th></tr>
                </thead>
                <tbody>
                    @foreach ($comparison as $feature => [$standard, $custom])
                        <tr>
                            <th scope="row">{{ $feature }}</th>
                            <td data-label="Standardsoftware">{{ $standard }}</td>
                            <td data-label="Individualsoftware">{{ $custom }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <h2 id="standard">Wann Standardsoftware die bessere Wahl ist</h2>
            <ul>
                <li>Ihre Aufgabe ist in den meisten Betrieben gleich, zum Beispiel die Buchhaltung.</li>
                <li>Sie brauchen die Lösung sofort.</li>
                <li>Sie können sich nach den Masken des Programms richten, ohne dass es Zeit kostet.</li>
            </ul>

            <h2 id="individuell">Wann sich Individualsoftware lohnt</h2>
            <ul>
                <li>Neben dem Programm entstehen Listen, Zettel und Umwege.</li>
                <li>Daten werden in mehreren Programmen von Hand gepflegt.</li>
                <li>Ihr Ablauf unterscheidet Sie von anderen und soll so bleiben.</li>
                <li>Gebühren je Nutzer bremsen Sie, wenn der Betrieb wächst.</li>
            </ul>
            <p>Typische Fälle sind eine eigene <a href="/erp-software">ERP-Software</a>, eine <a href="/crm-software">CRM-Software für Handwerker</a> oder eine <a href="/app-entwickeln-lassen">eigene App</a>.</p>

            <h2 id="rechnen">Rechnen Sie nach</h2>
            <p>Der ehrlichste Maßstab ist die Zeit, die heute verloren geht. Stellen Sie Ihre Zahlen ein:</p>
        </div>

        <x-savings-calculator class="mt-8" stacked />

        <div class="article mt-12">
            <h2 id="fragen">Häufige Fragen</h2>
        </div>
        <x-faq-list :faqs="$faqs" class="mt-4" />
    </x-guide>

    <x-enquiry topic="Etwas anderes" heading="Welcher Ablauf kostet Sie Zeit?" />
</x-layouts.guest>
