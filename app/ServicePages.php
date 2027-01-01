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
     *     compareHeading: string, faqHeading: string, savings: bool, calculator: bool, packages: bool,
     *     stages: array{lead: string, steps: array<string, string>}|null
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

        $individualPrice = "ERP- und CRM-Systeme kalkuliere ich individuell nach dem kostenlosen Erstgespräch. Die Stunde kostet {$rate} netto ({$gross} brutto). Vor dem Start erhalten Sie ein verbindliches Angebot mit Stundenkontingent und Zeitplan. Umgesetzt wird Schritt für Schritt, Baustein für Baustein.";

        return [
            'websites' => [
                'path' => '/website-erstellen-lassen',
                'label' => 'Website erstellen lassen',
                'icon' => 'laptop',
                'teaser' => 'Websites, Shops und Kundenportale ohne WordPress',
                'title' => 'Website erstellen lassen: Preise und Dauer | VelWebSolutions',
                'description' => "Website erstellen lassen ab {$lowest} netto: nach Maß mit Laravel, ohne WordPress, ohne monatliche Lizenzgebühren. Erstgespräch kostenlos.",
                'crumb' => 'Website erstellen lassen',
                'heading' => 'Website erstellen lassen für Handwerk und Mittelstand',
                'lead' => 'Schnelle Websites und Shops, ohne WordPress und ohne monatliche Lizenzgebühren. Sie sprechen direkt mit dem Entwickler und erhalten vor dem Start ein verbindliches Angebot.',
                'picture' => 'web',
                'topic' => 'Website oder Shop',
                'problemsHeading' => 'Wenn die Website nichts einbringt',
                'problems' => [
                    'Am Handy mühsam' => 'Wer unterwegs sucht und erst zoomen muss, ist schnell wieder weg.',
                    'Kein klarer nächster Schritt' => 'Besucher lesen, finden aber keinen einfachen Weg zur Anfrage.',
                    'Veraltet und unsicher' => 'Updates bleiben liegen, und irgendwann traut sich niemand mehr heran.',
                ],
                'partsHeading' => 'Websites, Shops und Portale, die ich baue',
                'parts' => [
                    'Landing Pages' => 'Eine Seite für ein Angebot, mit einem klaren Ziel: die Anfrage.',
                    'Business-Websites' => 'Leistungen, Über uns und Kontakt, schnell und auch am Handy gut lesbar.',
                    'Shops' => 'Verkaufen, ohne monatliche Lizenzgebühren für meine Software zu zahlen.',
                    'Kundenportale' => 'Ihre Kunden sehen Aufträge, Dokumente und Termine selbst.',
                ],
                'stages' => null,
                'compareHeading' => 'Baukasten oder Website nach Maß?',
                'faqHeading' => 'Fragen zu Ihrer neuen Website',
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
                'calculator' => false,
                'packages' => true,
            ],

            'erp' => [
                'path' => '/erp-software',
                'label' => 'ERP-Software',
                'icon' => 'layers',
                'teaser' => 'Aufträge, Angebote und Rechnungen in einem System',
                'title' => 'ERP-Software für Handwerk und kleine Unternehmen | VelWebSolutions',
                'description' => "ERP-Software für Handwerk und kleine Unternehmen: Angebote, Aufträge und Rechnungen in einem System statt in Excel. {$rate} netto pro Stunde.",
                'crumb' => 'ERP-Software',
                'heading' => 'ERP-Software nach Maß für Handwerk und Mittelstand',
                'lead' => 'Ein ERP-System, das Angebote, Aufträge, Material und Rechnungen zusammenbringt, gebaut um die Art herum, wie Ihr Betrieb wirklich arbeitet.',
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
                'stages' => [
                    'lead' => 'Ein ERP-System entsteht bei mir in Bausteinen. Jeder Baustein hat ein eigenes Angebot mit Preis und Termin und ist danach nutzbar.',
                    'steps' => [
                        'Erster Baustein' => 'Der Bereich, der heute am meisten Zeit kostet, etwa Angebote und Rechnungen.',
                        'Im Alltag nutzen' => 'Sie arbeiten damit, und wir sehen, was als Nächstes den größten Nutzen bringt.',
                        'Erweitern' => 'Der nächste Baustein setzt darauf auf, zum Beispiel Material und Lager.',
                    ],
                ],
                'compareHeading' => 'ERP-Software kaufen oder nach Maß?',
                'faqHeading' => 'Fragen zur ERP-Software',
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
                'calculator' => false,
                'packages' => false,
            ],

            'crm' => [
                'path' => '/crm-software',
                'label' => 'CRM-Software',
                'icon' => 'message-circle',
                'teaser' => 'Anfragen und Kunden an einem Ort',
                'title' => 'CRM-Software für Handwerker und Mittelstand | VelWebSolutions',
                'description' => "CRM-Software für Handwerker: Anfragen, Angebote und Zahlungen an einem Ort statt in Postfächern und Tabellen. {$rate} netto pro Stunde.",
                'crumb' => 'CRM-Software',
                'heading' => 'CRM-Software nach Maß für Handwerk und Mittelstand',
                'lead' => 'Ihr CRM zeigt jede Anfrage, jedes Angebot und jede Zahlung an einem Ort. So sehen Sie auf einen Blick, wer auf Ihre Antwort wartet.',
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
                'stages' => [
                    'lead' => 'Auch ein CRM entsteht in Bausteinen, jeder mit eigenem Angebot, Preis und Termin.',
                    'steps' => [
                        'Erster Baustein' => 'Alle Anfragen an einem Ort, sichtbar, bis sie erledigt sind.',
                        'Im Alltag nutzen' => 'Sie arbeiten damit, und wir sehen, was als Nächstes den größten Nutzen bringt.',
                        'Erweitern' => 'Der nächste Baustein setzt darauf auf, zum Beispiel Angebote als PDF oder Auswertungen.',
                    ],
                ],
                'compareHeading' => 'CRM-Software kaufen oder nach Maß?',
                'faqHeading' => 'Fragen zur CRM-Software',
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
                'calculator' => false,
                'packages' => false,
            ],

            'app' => [
                'path' => '/app-entwickeln-lassen',
                'label' => 'App entwickeln lassen',
                'icon' => 'smartphone',
                'teaser' => 'Apps für iOS und Android, für Team oder Kunden',
                'title' => 'App entwickeln lassen für iOS und Android | VelWebSolutions',
                'description' => "App entwickeln lassen für iOS und Android: native Apps, Oberfläche am PC und Backend mit Laravel, für Team oder Kunden. {$rate} netto pro Stunde.",
                'crumb' => 'App entwickeln lassen',
                'heading' => 'App entwickeln lassen für iOS und Android',
                'lead' => 'Eine App für iPhone und Android, für Ihr Team oder Ihre Kunden, dazu die Oberfläche am PC. Die Apps entstehen nativ mit Swift und Kotlin, das Backend mit Laravel, auf Wunsch verbunden mit Ihrem ERP oder CRM.',
                'picture' => 'app',
                'topic' => 'App für iOS und Android',
                'problemsHeading' => 'Wenn die Arbeit nicht am Schreibtisch passiert',
                'problems' => [
                    'Notizen landen auf Zetteln' => 'Unterwegs ist kein Rechner da. Was vor Ort passiert, wird später aus dem Gedächtnis nachgetragen.',
                    'Fotos liegen in privaten Handys' => 'Bilder vom Einsatz stecken in Galerien und Chats statt beim Auftrag.',
                    'Kunden müssen anrufen' => 'Termine, Stand und Dokumente erfahren sie nur, wenn jemand ans Telefon geht.',
                ],
                'partsHeading' => 'Was Ihre App übernehmen kann',
                'parts' => [
                    'Aufträge unterwegs' => 'Aufträge ansehen, Zeiten erfassen und Notizen direkt vor Ort eintragen.',
                    'Fotos und Unterschriften' => 'Mit der Kamera dokumentieren und auf dem Display unterschreiben lassen.',
                    'Benachrichtigungen' => 'Neue Aufträge und Änderungen melden sich als Push-Nachricht.',
                    'Kundenbereich' => 'Ihre Kunden sehen Termine, Dokumente und den Stand selbst.',
                    'Rollen und Rechte' => 'Jede Person sieht und ändert nur, was zu ihrer Aufgabe gehört.',
                    'Schnittstellen' => 'Über das Backend spricht die App mit ERP, CRM und anderen Programmen, die eine API anbieten.',
                ],
                'stages' => [
                    'lead' => 'Eine App beginnt mit wenigen Funktionen, die sitzen. Jede Erweiterung hat ein eigenes Angebot mit Preis und Termin.',
                    'steps' => [
                        'Erste Version' => 'Was Ihr Team jeden Tag braucht, etwa Aufträge ansehen und Zeiten erfassen.',
                        'Im Alltag nutzen' => 'Sie arbeiten damit, und wir sehen, was als Nächstes den größten Nutzen bringt.',
                        'Erweitern' => 'Danach kommt hinzu, was fehlt, zum Beispiel Fotos, Unterschriften oder ein Kundenbereich.',
                    ],
                ],
                'compareHeading' => 'Fertige App kaufen oder nach Maß?',
                'faqHeading' => 'Fragen zur App-Entwicklung',
                'standardHeading' => 'Eine fertige App reicht, wenn',
                'standard' => [
                    'Es für Ihren Ablauf schon eine passende App gibt.',
                    'Sie sofort starten wollen und mit festen Funktionen gut leben können.',
                    'Eine monatliche Gebühr je Nutzer für Sie in Ordnung ist.',
                ],
                'custom' => [
                    'Die App genau zu Ihrem Ablauf passen soll.',
                    'Sie mit Ihrer eigenen Software zusammenspielen muss.',
                    'Sie unter Ihrem Namen auftreten soll.',
                ],
                'faqs' => [
                    'Was kostet es, eine App programmieren zu lassen?' => "Das hängt vom Umfang ab. Apps kalkuliere ich individuell nach dem kostenlosen Erstgespräch. Die Stunde kostet {$rate} netto ({$gross} brutto), und vor dem Start erhalten Sie ein verbindliches Angebot mit Stundenkontingent und Zeitplan.",
                    'Für welche Geräte entwickeln Sie?' => 'Für iPhones mit iOS, für Smartphones mit Android und für den PC im Browser. Die Handy-Apps entstehen nativ in Swift und Kotlin, die Oberfläche am PC mit Laravel, so wie bei Mildcrowd.',
                    'Kommt die App in den App Store und zu Google Play?' => 'Ja, auf Wunsch kümmere ich mich um die Veröffentlichung. Apple und Google prüfen jede App, bevor sie erscheint, und verlangen dafür ein Entwicklerkonto mit eigenen Gebühren.',
                    'Wem gehört die App?' => $company['ownership'],
                    'Haben Sie schon eine App gebaut?' => 'Ja: Mildcrowd, mein eigenes soziales Netzwerk für iPhone, Android und den PC. Es ist noch nicht gestartet, gerade suche ich Tester.',
                ],
                'savings' => false,
                'calculator' => true,
                'packages' => false,
            ],
        ];
    }

    /** @return array<string, mixed> */
    public static function find(string $key): array
    {
        return self::all()[$key];
    }
}
