<?php

/*
 * The facts about VelWebSolutions that appear on more than one page. Every page reads them from here, so the FAQ,
 * the price table, the footer and the contact form cannot say different things.
 */
return [

    'name' => 'VelWebSolutions',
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
    'linkedin' => 'https://www.linkedin.com/in/tobias-kubina-9683a6199',
    'audience' => 'Handwerk, Handel und Mittelstand',

    'response_time' => 'in der Regel innerhalb von 24 Stunden',

    // Net amounts in euros; gross is net plus VAT.
    'vat_percent' => 19,
    'hourly_rate' => 125,
    'unused_hours_months' => 6,

    'packages' => [
        ['name' => 'Landing Page', 'hours' => 40, 'price' => 5000, 'duration' => 'ca. 2–3 Wochen'],
        ['name' => 'Business-Website', 'hours' => 80, 'price' => 10000, 'duration' => 'ca. 4–6 Wochen'],
        ['name' => 'Shop, Portal oder Webanwendung', 'hours' => 120, 'price' => 15000, 'duration' => 'ab 8–12 Wochen'],
    ],

    'steps' => [
        ['title' => 'Erstgespräch und Bedarfsanalyse', 'text' => 'Kostenlos: Wir klären Ziele und Umfang.'],
        ['title' => 'Verbindliches Angebot und Zeitplan', 'text' => 'Mit passendem Stundenkontingent und allen Kosten. Das Projekt startet nach 100 % Vorkasse.'],
        ['title' => 'Design (UI/UX)', 'text' => 'Ich entwerfe Oberfläche und Bedienung.'],
        ['title' => 'Entwicklung', 'text' => 'Umsetzung mit Laravel und Vue.js.'],
        ['title' => 'Qualitätssicherung', 'text' => 'Testen und Fehler beheben.'],
        ['title' => 'Launch und Dokumentation', 'text' => 'Die Anwendung geht online, Sie erhalten die Dokumentation und Zugriff auf das Repository.'],
        ['title' => 'Inkludierter Support-Zeitraum', 'text' => 'Fehlerbehebung, Hilfe beim Hosting und Sicherheitsupdates.'],
    ],

    'support' => [
        'Fehlerbehebung (Bugfixes)',
        'Technische Unterstützung bei Hosting-Fragen',
        'Sicherheitsupdates für das Framework',
        'Kleinere inhaltliche Anpassungen über vorhandene Stundenkontingente',
    ],

    'hosting' => 'Sie wählen den Hosting-Anbieter, auf Wunsch mit Servern in Deutschland, und bezahlen ihn direkt.',
    'ownership' => 'Nach Abschluss des Projekts und vollständiger Bezahlung gehen alle Nutzungsrechte an Code und Inhalten auf Sie über.',

];
