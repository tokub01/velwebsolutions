<?php

/*
 * The facts about VelWebSolutions that appear on more than one page. Every page reads them from here, so the FAQ,
 * the package finder, the footer and the contact form cannot say different things.
 */

// Net, in euros. A package costs its hours times this rate, and work beyond a package is billed at it.
$hourlyRate = 125;

// A package is paid in three parts. The shares and the sentences below stand wherever the terms are named.
$instalments = [
    ['percent' => 30, 'label' => 'Start', 'when' => 'zum Start'],
    ['percent' => 40, 'label' => 'Zwischenstand', 'when' => 'beim vereinbarten Zwischenstand'],
    ['percent' => 30, 'label' => 'Abnahme', 'when' => 'bei der Abnahme'],
];
[$atStart, $halfway, $atAcceptance] = $instalments;
$payment = "Bezahlt wird in drei Abschlägen: {$atStart['percent']}\u{00A0}% {$atStart['when']}, {$halfway['percent']}\u{00A0}% {$halfway['when']} und {$atAcceptance['percent']}\u{00A0}% {$atAcceptance['when']}.";
$paymentShort = "in drei Abschlägen: {$atStart['percent']}\u{00A0}%, {$halfway['percent']}\u{00A0}% und {$atAcceptance['percent']}\u{00A0}%";

// Project work is planned with at most this many hours a month; the durations of the packages are based on it.
$projectHours = 32;
$pace = "Jedes Projekt entwickle ich persönlich. Für Projektarbeit stehen bis zu {$projectHours}\u{00A0}Stunden im Monat bereit, und ich nehme nur so viele Aufträge an, wie darin zuverlässig Platz haben. Die Zeiträume sind darauf gerechnet, den verbindlichen Zeitplan erhalten Sie mit dem Angebot.";

/*
 * The website packages, from small to large. 'hours' are the basis for price and duration and are not shown, 'pages'
 * says how many pages a package has room for, and 'weeks' is the same span as 'duration', for the time scale.
 */
$packages = [
    [
        'key' => 'onepager',
        'name' => 'Onepager',
        'summary' => 'Eine Seite mit allem Wichtigen, für den Start.',
        'hours' => 12,
        'price' => 12 * $hourlyRate,
        'pages' => 1,
        'duration' => 'ca. 2–3 Wochen',
        'weeks' => [2, 3],
        'featured' => false,
        'points' => [
            'Eine Seite: Leistungen, Über uns, Kontakt',
            'Meine Vorlage in Ihren Farben und mit Ihrem Logo',
            'Kontaktformular',
            'Eine Korrekturrunde',
        ],
    ],
    [
        'key' => 'firmenwebsite',
        'name' => 'Firmenwebsite',
        'summary' => 'Der Auftritt für Ihren Betrieb, mit eigenem Design.',
        'hours' => 24,
        'price' => 24 * $hourlyRate,
        'pages' => 5,
        'duration' => 'ca. 4–6 Wochen',
        'weeks' => [4, 6],
        'featured' => true,
        'points' => [
            'Bis zu 5 Seiten',
            'Eigenes Design für Ihren Betrieb',
            'Kontaktformular',
            'Titel und Beschreibung je Seite für Google',
            'Zwei Korrekturrunden',
        ],
    ],
    [
        'key' => 'plus',
        'name' => 'Firmenwebsite Plus',
        'summary' => 'Mehr Seiten und ein Bereich, den Sie selbst pflegen.',
        'hours' => 40,
        'price' => 40 * $hourlyRate,
        'pages' => 10,
        'duration' => 'ca. 6–8 Wochen',
        'weeks' => [6, 8],
        'featured' => false,
        'points' => [
            'Bis zu 10 Seiten',
            'Eigenes Design für Ihren Betrieb',
            'Neuigkeiten oder Referenzen, die Sie selbst pflegen',
            'Überarbeitung Ihrer Texte für Suchmaschinen',
            'Kontaktformular und zwei Korrekturrunden',
        ],
    ],
];

// Monthly care for websites that I built; net, in euros per month.
$care = [
    'name' => 'Website-Pflege',
    'price' => 79,
    'summary' => 'Updates, Fehlerbehebung und kleine Änderungen, damit Ihre Website läuft.',
    'points' => [
        'Sicherheitsupdates für Ihre Website',
        'Fehlerbehebung',
        'Bis zu 30 Minuten Änderungen an Texten und Bildern im Monat',
        'Monatliche Prüfung, ob Seite und Kontaktformular funktionieren',
    ],
    'excluded' => [
        'Neue Seiten oder Funktionen, die biete ich gesondert an',
        'Hosting und Domain, die bezahlen Sie direkt beim Anbieter',
        'Notdienst rund um die Uhr',
    ],
    'terms' => 'Die Pflege ist monatlich kündbar. Nicht genutzte Änderungszeit verfällt am Monatsende.',
];

return [

    // The brand, and the name of the business as it belongs into the imprint and the footer.
    'name' => 'VelWebSolutions',
    'legal_name' => 'Tobias Kubina - VelWebSolutions',
    // The one address search engines should index; the same pages also answer on other host names.
    'url' => 'https://velwebsolutions.de',
    'owner' => 'Tobias Kubina',
    'degree' => 'B.Sc. Informatik',
    'role' => 'Senior Software Engineer',
    'street' => 'Gubener Str. 14',
    'zip' => '47829',
    'town' => 'Krefeld',
    'email' => 'info@velwebsolutions.de',
    // For existing clients only; first requests come in through the form or by e-mail.
    'phone' => '0176 32544620',
    'phone_link' => '+4917632544620',
    'phone_terms' => 'Telefonisch bin ich für Bestandskunden nach Terminabsprache da.',
    'linkedin' => 'https://www.linkedin.com/in/tobias-kubina-9683a6199',
    'audience' => 'Handwerk, Handel und Mittelstand',

    // My own product; the site links to it.
    'mildcrowd' => ['url' => 'https://mildcrowd.com', 'join' => 'https://mildcrowd.com/#mitmachen'],

    // What a client can count on; it has to fit into the project hours above.
    'response_time' => 'in der Regel innerhalb von zwei Werktagen',
    'critical_bugs' => 'Kritische Fehler auf laufenden Websites bearbeite ich vorrangig.',

    // Prices are net; gross is net plus VAT.
    'vat_percent' => 19,
    'hourly_rate' => $hourlyRate,
    'instalments' => $instalments,
    'payment' => $payment,
    'payment_short' => $paymentShort,
    'project_hours_per_month' => $projectHours,
    // How the durations come about: in full next to the packages, in short where only a duration is named.
    'pace' => $pace,
    'pace_short' => "Die Dauer ist mit bis zu {$projectHours}\u{00A0}Stunden Projektarbeit im Monat gerechnet.",

    'packages' => $packages,
    'care' => $care,

    // What the client brings along.
    'supplies' => 'Texte, Fotos und Logo kommen von Ihnen.',

    'steps' => [
        ['title' => 'Erstgespräch und Bedarfsanalyse', 'text' => 'Kostenlos: Wir klären, was Ihre Website leisten soll und welches Paket passt.'],
        ['title' => 'Verbindliches Angebot und Zeitplan', 'text' => 'Mit Paket, Festpreis und Zeitplan. '.$payment],
        ['title' => 'Design', 'text' => 'Ich entwerfe das Aussehen Ihrer Website, zuerst für das Handy.'],
        ['title' => 'Entwicklung', 'text' => 'Umsetzung mit Laravel.'],
        ['title' => 'Qualitätssicherung', 'text' => 'Testen und Fehler beheben.'],
        ['title' => 'Launch und Dokumentation', 'text' => 'Die Website geht online, Sie erhalten die Dokumentation und Zugriff auf das Repository.'],
        ['title' => 'Inkludierter Support-Zeitraum', 'text' => 'Fehlerbehebung, Hilfe beim Hosting und Sicherheitsupdates. Danach auf Wunsch die Website-Pflege.'],
    ],

    // What every package contains, shown with the packages.
    'included' => [
        'Am Handy und am Computer gut lesbar',
        'Schnelle Ladezeiten, Sitemap und saubere Struktur für Google',
        'Impressum und Datenschutzerklärung eingebunden, die Texte stellen Sie',
        'Launch mit Dokumentation und Zugriff auf das Repository',
        'Support-Zeitraum nach dem Launch',
        'Nutzungsrechte nach vollständiger Bezahlung',
    ],

    // What a visitor can ask about in the short enquiry form; the choice becomes the subject of the e-mail.
    'topics' => [...array_column($packages, 'name'), $care['name'], 'Etwas anderes'],

    // What the support period after a launch covers.
    'support' => [
        'Fehlerbehebung (Bugfixes)',
        'Technische Unterstützung bei Hosting-Fragen',
        'Sicherheitsupdates für das Framework',
    ],

    'hosting' => 'Sie wählen den Hosting-Anbieter, auf Wunsch mit Servern in Deutschland, und bezahlen ihn direkt.',
    'ownership' => 'Nach vollständiger Bezahlung dürfen Sie Ihre Website mit Code und Inhalten zeitlich unbegrenzt nutzen und ändern, auch mit einem anderen Entwickler. Allgemeine Bausteine, die ich in mehreren Projekten einsetze, darf ich weiter verwenden.',

];
