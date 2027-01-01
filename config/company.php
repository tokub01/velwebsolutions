<?php

/*
 * The facts about VelWebSolutions that appear on more than one page. Every page reads them from here, so the FAQ,
 * the price calculator, the footer and the contact form cannot say different things.
 */

// Net, in euros. A package costs its hours times this rate.
$hourlyRate = 125;

// Paid in three parts. The same sentence stands wherever the terms are named.
$payment = "Bezahlt wird in drei Abschlägen: 30\u{00A0}% zum Start, 40\u{00A0}% beim vereinbarten Zwischenstand und 30\u{00A0}% bei der Abnahme.";

// Project work is planned with at most this many hours a month; the durations of the packages are based on it.
$projectHours = 32;
$pace = "Jedes Projekt entwickle ich persönlich. Für Projektarbeit stehen bis zu {$projectHours}\u{00A0}Stunden im Monat bereit, und ich nehme nur so viele Aufträge an, wie darin zuverlässig Platz haben. Die Zeiträume sind darauf gerechnet, den verbindlichen Zeitplan erhalten Sie mit dem Angebot.";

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
    'critical_bugs' => 'Kritische Fehler in laufenden Anwendungen bearbeite ich vorrangig.',

    // Prices are net; gross is net plus VAT.
    'vat_percent' => 19,
    'hourly_rate' => $hourlyRate,
    'unused_hours_months' => 6,
    'payment' => $payment,
    'project_hours_per_month' => $projectHours,
    // How the durations come about: in full next to the packages, in short where only a duration is named.
    'pace' => $pace,
    'pace_short' => "Die Dauer ist mit bis zu {$projectHours}\u{00A0}Stunden Projektarbeit im Monat gerechnet.",

    // 'weeks' is the same span as 'duration', for the drawing of the time scale.
    'packages' => [
        ['name' => 'Landing Page', 'hours' => 40, 'price' => 40 * $hourlyRate, 'duration' => 'ca. 6–8 Wochen', 'weeks' => [6, 8]],
        ['name' => 'Business-Website', 'hours' => 80, 'price' => 80 * $hourlyRate, 'duration' => 'ca. 3 Monate', 'weeks' => [12, 14]],
        ['name' => 'Shop, Portal oder Webanwendung', 'hours' => 120, 'price' => 120 * $hourlyRate, 'duration' => 'ab 4 Monaten', 'weeks' => [17, 26]],
    ],

    'steps' => [
        ['title' => 'Erstgespräch und Bedarfsanalyse', 'text' => 'Kostenlos: Wir klären Ziele und Umfang.'],
        ['title' => 'Verbindliches Angebot und Zeitplan', 'text' => 'Mit passendem Stundenkontingent und allen Kosten. '.$payment],
        ['title' => 'Design (UI/UX)', 'text' => 'Ich entwerfe Oberfläche und Bedienung.'],
        ['title' => 'Entwicklung', 'text' => 'Umsetzung mit Laravel.'],
        ['title' => 'Qualitätssicherung', 'text' => 'Testen und Fehler beheben.'],
        ['title' => 'Launch und Dokumentation', 'text' => 'Die Anwendung geht online, Sie erhalten die Dokumentation und Zugriff auf das Repository.'],
        ['title' => 'Inkludierter Support-Zeitraum', 'text' => 'Fehlerbehebung, Hilfe beim Hosting und Sicherheitsupdates.'],
    ],

    // What every package contains, shown with the packages.
    'included' => [
        'Design der Oberfläche',
        'Entwicklung',
        'Qualitätssicherung',
        'Launch mit Dokumentation und Zugriff auf das Repository',
        'Support-Zeitraum nach dem Launch',
        'Alle Nutzungsrechte nach vollständiger Bezahlung',
    ],

    // What a visitor can ask about in the short enquiry form; the choice becomes the subject of the e-mail.
    'topics' => ['Website oder Shop', 'ERP-System', 'CRM-System', 'App für iOS und Android', 'Etwas anderes'],

    'support' => [
        'Fehlerbehebung (Bugfixes)',
        'Technische Unterstützung bei Hosting-Fragen',
        'Sicherheitsupdates für das Framework',
        'Kleinere inhaltliche Anpassungen über vorhandene Stundenkontingente',
    ],

    'hosting' => 'Sie wählen den Hosting-Anbieter, auf Wunsch mit Servern in Deutschland, und bezahlen ihn direkt.',
    'ownership' => 'Nach Abschluss des Projekts und vollständiger Bezahlung gehen alle Nutzungsrechte an Code und Inhalten auf Sie über.',

];
