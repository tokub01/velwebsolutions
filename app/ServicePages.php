<?php

namespace App;

/**
 * One page per kind of software, written around what people type into a search engine: how the problem shows in daily
 * work, what gets built, when a ready-made product is the better choice and the questions that follow. Prices and
 * other facts come from config/company.php.
 */
class ServicePages
{
    /**
     * @return array<string, array{
     *     path: string, label: string, title: string, description: string, crumb: string, heading: string,
     *     lead: string, picture: string, icon: string, teaser: string, topic: string, problemsHeading: string,
     *     problems: array<string, string>, partsHeading: string, parts: array<string, string>,
     *     standardHeading: string, standard: list<string>, custom: list<string>, faqs: array<string, string>,
     *     savings: bool, packages: bool
     * }>
     */
    public static function all(): array
    {
        $company = config('company');
        $rate = Pricing::euro($company['hourly_rate']);
        $gross = Pricing::euro(Pricing::gross($company['hourly_rate']));
        $lowest = Pricing::euro($company['packages'][0]['price']);

        $packageLines = implode("\n", array_map(
            fn (array $package) => '• '.$package['name'].' ('.$package['hours'].' Stunden): ab '.Pricing::euro($package['price']).' netto, '.$package['duration'],
            $company['packages'],
        ));

        $individualPrice = "ERP- und CRM-Systeme kalkuliere ich individuell nach dem kostenlosen Erstgespräch. Die Stunde kostet {$rate} netto ({$gross} brutto). Vor dem Start erhalten Sie ein verbindliches Angebot mit Stundenkontingent und Zeitplan.";

        return [
            'erp' => [
                'path' => '/erp-software',
                'label' => 'ERP-Software',
                'icon' => 'layers',
                'teaser' => 'Aufträge, Angebote und Rechnungen in einem System',
                'title' => 'ERP-Software für Handwerk und kleine Unternehmen | VelWebSolutions',
                'description' => "ERP-Software nach Maß: Angebote, Aufträge und Rechnungen in einem System statt in Excel. {$rate} netto pro Stunde, Erstgespräch kostenlos.",
                'crumb' => 'ERP-Software',
                'heading' => 'ERP-Software nach Maß für Handwerk und Mittelstand',
                'lead' => 'Angebote, Aufträge, Material und Rechnungen in einem System, gebaut um die Art herum, wie Ihr Betrieb wirklich arbeitet.',
                'picture' => 'erp',
                'topic' => 'ERP-System',
                'problemsHeading' => 'Wenn Excel und Zettel nicht mehr reichen',
                'problems' => [
                    'Alles wird mehrfach getippt' => 'Vom Angebot in den Auftrag, vom Auftrag in die Rechnung, und jedes Mal kann sich ein Fehler einschleichen.',
                    'Niemand sieht den Stand' => 'Wie weit ein Auftrag ist, weiß nur, wer gerade daran arbeitet. Alle anderen müssen nachfragen.',
                    'Das Programm passt nicht' => 'Ihre Abläufe werden passend gemacht, oder nebenher entstehen Listen, die niemand pflegen will.',
                ],
                'partsHeading' => 'Was Ihr ERP-System übernehmen kann',
                'parts' => [
                    'Angebote und Aufträge' => 'Vom Angebot als PDF bis zum abgeschlossenen Auftrag, ohne etwas neu zu tippen.',
                    'Rechnungen' => 'Rechnungen entstehen aus dem, was im Auftrag schon steht.',
                    'Material und Lager' => 'Bestände und Bestellungen liegen dort, wo auch die Aufträge liegen.',
                    'Zeiten und Einsätze' => 'Wer wann woran gearbeitet hat, wird direkt am Auftrag erfasst.',
                    'Rollen und Rechte' => 'Jede Person sieht und ändert nur, was zu ihrer Aufgabe gehört.',
                    'Schnittstellen' => 'Programme, die eine Schnittstelle (API) anbieten, lassen sich anbinden.',
                ],
                'standardHeading' => 'Standardsoftware reicht, wenn',
                'standard' => [
                    'Ihre Abläufe so laufen wie in den meisten Betrieben Ihrer Branche.',
                    'Sie sofort starten wollen und mit festen Masken gut leben können.',
                    'Eine monatliche Gebühr je Nutzer für Sie in Ordnung ist.',
                ],
                'custom' => [
                    'Sie ständig um Ihr Programm herumarbeiten.',
                    'Ihr eigener Ablauf Ihr Vorteil ist und so bleiben soll.',
                    'Dieselben Daten heute in mehreren Programmen gepflegt werden.',
                ],
                'faqs' => [
                    'Was kostet eine ERP-Software nach Maß?' => $individualPrice,
                    'Können wir mit einem Teil anfangen?' => 'Ja. Sie können mit dem Bereich beginnen, der heute am meisten Zeit kostet, etwa Angebote und Rechnungen, und das System später erweitern.',
                    'Wem gehört die Software?' => $company['ownership'],
                    'Wo liegen unsere Daten?' => $company['hosting'],
                ],
                'savings' => true,
                'packages' => false,
            ],

            'crm' => [
                'path' => '/crm-software',
                'label' => 'CRM-System',
                'icon' => 'message-circle',
                'teaser' => 'Anfragen und Kunden an einem Ort',
                'title' => 'CRM-System für Handwerk und Mittelstand | VelWebSolutions',
                'description' => "CRM nach Maß: Anfragen, Angebote und Zahlungen an einem Ort statt in Postfächern und Tabellen. Erstgespräch kostenlos, {$rate} netto pro Stunde.",
                'crumb' => 'CRM-System',
                'heading' => 'CRM-System nach Maß für Handwerk und Mittelstand',
                'lead' => 'Jede Anfrage, jedes Angebot und jede Zahlung an einem Ort. So sehen Sie auf einen Blick, wer auf Ihre Antwort wartet.',
                'picture' => 'crm',
                'topic' => 'CRM-System',
                'problemsHeading' => 'Wenn Anfragen liegen bleiben',
                'problems' => [
                    'Alles kommt woanders an' => 'Telefon, E-Mail, Formular, Messenger: Anfragen landen an vielen Stellen, und eine geht unter.',
                    'Niemand fasst nach' => 'Das Angebot ist raus, und ob noch jemand angerufen hat, weiß keiner sicher.',
                    'Wissen steckt in Köpfen' => 'Was mit dem Kunden besprochen wurde, weiß nur die Kollegin, die heute nicht da ist.',
                ],
                'partsHeading' => 'Was Ihr CRM-System übernehmen kann',
                'parts' => [
                    'Anfragen' => 'Neue Anfragen werden erfasst und bleiben sichtbar, bis sie erledigt sind.',
                    'Angebote und Dokumente' => 'PDFs entstehen aus den Kundendaten, auf Wunsch mit digitaler Unterschrift.',
                    'Zahlung und Abrechnung' => 'Bezahldienste wie Stripe lassen sich anbinden.',
                    'Auswertungen' => 'Sie sehen, woher Anfragen kommen und was aus ihnen wird.',
                    'Rollen und Rechte' => 'Jede Person sieht und ändert nur, was zu ihrer Aufgabe gehört.',
                    'Schnittstellen' => 'Programme, die eine Schnittstelle (API) anbieten, lassen sich anbinden.',
                ],
                'standardHeading' => 'Ein fertiges CRM reicht, wenn',
                'standard' => [
                    'Ihr Vertrieb nach einem üblichen Muster läuft.',
                    'Sie sofort loslegen wollen und eine Gebühr je Nutzer in Kauf nehmen.',
                    'Sie kaum andere Programme anbinden müssen.',
                ],
                'custom' => [
                    'Angebote, Termine und Abrechnung bei Ihnen zusammengehören.',
                    'Ihr Team ein fertiges CRM nicht pflegt, weil es zu viel verlangt.',
                    'Sie ohne Gebühr je Nutzer wachsen wollen.',
                ],
                'faqs' => [
                    'Was kostet ein CRM nach Maß?' => $individualPrice,
                    'Was ist der Unterschied zwischen CRM und ERP?' => 'Ein CRM kümmert sich um die Beziehung zu Ihren Kunden: Anfragen, Angebote, Nachfassen. Ein ERP steuert die Abläufe im Betrieb: Aufträge, Material, Rechnungen. Beides kann in einem System stecken.',
                    'Wie steht es um den Datenschutz?' => 'Datenschutz plane ich von Anfang an mit, zum Beispiel über Rollen und Rechte: Jede Person sieht nur, was sie braucht. Eine rechtliche Prüfung durch eine Anwältin oder einen Anwalt ersetzt das nicht.',
                    'Wem gehört die Software?' => $company['ownership'],
                ],
                'savings' => true,
                'packages' => false,
            ],

            'websites' => [
                'path' => '/website-erstellen-lassen',
                'label' => 'Website erstellen lassen',
                'icon' => 'laptop',
                'teaser' => 'Websites, Shops und Kundenportale ohne WordPress',
                'title' => 'Website erstellen lassen: Preise und Dauer | VelWebSolutions',
                'description' => "Website erstellen lassen ab {$lowest} netto: nach Maß mit Laravel, ohne WordPress, ohne monatliche Lizenzgebühren. Erstgespräch kostenlos.",
                'crumb' => 'Website erstellen lassen',
                'heading' => 'Website erstellen lassen für Handwerk und Mittelstand',
                'lead' => 'Schnell, ohne WordPress und ohne monatliche Lizenzgebühren. Sie sprechen direkt mit dem Entwickler und erhalten vor dem Start ein verbindliches Angebot.',
                'picture' => 'web',
                'topic' => 'Website oder Shop',
                'problemsHeading' => 'Wenn die Website nichts einbringt',
                'problems' => [
                    'Am Handy mühsam' => 'Wer unterwegs sucht und erst zoomen muss, ist schnell wieder weg.',
                    'Kein klarer nächster Schritt' => 'Besucher lesen, finden aber keinen einfachen Weg zur Anfrage.',
                    'Veraltet und unsicher' => 'Updates bleiben liegen, und irgendwann traut sich niemand mehr heran.',
                ],
                'partsHeading' => 'Was ich für Sie baue',
                'parts' => [
                    'Landing Pages' => 'Eine Seite für ein Angebot, mit einem klaren Ziel: die Anfrage.',
                    'Business-Websites' => 'Leistungen, Über uns und Kontakt, schnell und auch am Handy gut lesbar.',
                    'Shops' => 'Verkaufen, ohne monatliche Lizenzgebühren für meine Software zu zahlen.',
                    'Kundenportale' => 'Ihre Kunden sehen Aufträge, Dokumente und Termine selbst.',
                ],
                'standardHeading' => 'Ein Baukasten reicht, wenn',
                'standard' => [
                    'Sie nur eine digitale Visitenkarte brauchen.',
                    'Sie Zeit haben, die Seite selbst zu bauen und zu pflegen.',
                    'Eine monatliche Gebühr für Sie in Ordnung ist.',
                ],
                'custom' => [
                    'Die Website Anfragen oder Verkäufe bringen soll.',
                    'Sie etwas brauchen, das kein Baukasten passend anbietet, etwa ein Kundenportal.',
                    'Code und Inhalte Ihnen gehören sollen.',
                ],
                'faqs' => [
                    'Was kostet es, eine Website erstellen zu lassen?' => "Die Pakete bei mir:\n{$packageLines}\n\nJede weitere Stunde kostet {$rate} netto.",
                    'Welche laufenden Kosten gibt es?' => "Für meine Software zahlen Sie keine monatlichen Lizenzgebühren. {$company['hosting']} Dazu kommt die Gebühr für Ihre Domain.",
                    'Freelancer oder Agentur?' => 'Bei mir sprechen Sie direkt mit dem Entwickler, ohne Umweg über eine Projektleitung und ohne Agentur-Overhead.',
                    'Werde ich damit bei Google gefunden?' => 'Die technischen Grundlagen gehören dazu: schnelle Ladezeiten, saubere Struktur, passende Titel und Beschreibungen. Eine bestimmte Platzierung kann niemand garantieren.',
                    'Wer ändert später die Inhalte?' => 'Kleinere inhaltliche Anpassungen übernehme ich über vorhandene Stundenkontingente.',
                    'Arbeiten Sie mit KI?' => Faqs::all()['ki']['answer'],
                ],
                'savings' => false,
                'packages' => true,
            ],
        ];
    }

    /** @return array<string, mixed> */
    public static function find(string $key): array
    {
        return self::all()[$key];
    }
}
