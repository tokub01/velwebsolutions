<?php

namespace App;

/**
 * Questions and answers, for the FAQ page and the short list on the home page. Prices, durations, steps and the other
 * facts come from config/company.php, so the answers cannot contradict the rest of the site.
 */
class Faqs
{
    /** @return array<string, string> category id => name, in the order of the filter buttons */
    public static function categories(): array
    {
        return [
            'preise' => 'Preise und Pakete',
            'prozess' => 'Ablauf und Dauer',
            'technik' => 'Technik',
            'support' => 'Pflege und Support',
            'allgemein' => 'Allgemein',
        ];
    }

    /**
     * @return array<string, array{category: string, question: string, answer: string, links: array<string, string>}>
     */
    public static function all(): array
    {
        $company = config('company');
        $packages = $company['packages'];
        $care = $company['care'];
        $rate = Pricing::euro($company['hourly_rate']);
        $vat = $company['vat_percent'];
        $carePrice = Pricing::euro($care['price']);
        $bullets = fn (array $lines) => implode("\n", array_map(fn (string $line) => '• '.$line, $lines));

        $priceList = $bullets(array_map(
            fn (array $package) => $package['name'].': '.Pricing::euro($package['price']).' netto ('.Pricing::euro(Pricing::gross($package['price'])).' brutto)',
            $packages,
        ));
        $durationList = $bullets(array_map(fn (array $package) => $package['name'].': '.$package['duration'], $packages));
        $stepList = implode("\n", array_map(
            fn (int $index, array $step) => ($index + 1).'. '.$step['title'],
            array_keys($company['steps']),
            $company['steps'],
        ));

        $example = collect($packages)->firstWhere('featured', true);
        $exampleNet = Pricing::euro($example['price']);
        $exampleGross = Pricing::euro(Pricing::gross($example['price']));
        $instalmentList = $bullets(array_map(
            fn (array $package) => $package['name'].': '
                .implode(' + ', array_map(fn (array $part) => Pricing::euro($part['amount']), Pricing::instalments($package['price'])))
                .' = '.Pricing::euro($package['price']),
            $packages,
        ));

        return [
            'netto' => [
                'category' => 'preise',
                'question' => 'Was bedeutet „netto“?',
                'answer' => "Netto ist der Preis ohne Umsatzsteuer. Auf der Rechnung kommen {$vat}\u{00A0}% dazu: Aus {$exampleNet} netto für die {$example['name']} werden {$exampleGross} brutto.\n\nIst Ihr Betrieb vorsteuerabzugsberechtigt, ziehen Sie die Umsatzsteuer als Vorsteuer wieder ab; dann kostet Sie die Website {$exampleNet}. Kleinunternehmer können das nicht und zahlen den Bruttobetrag.",
                'links' => ['/preise#netto' => 'Netto erklärt'],
            ],
            'festpreis' => [
                'category' => 'preise',
                'question' => 'Ist der Paketpreis ein Festpreis?',
                'answer' => "Ja. Im kostenlosen Erstgespräch klären wir Ziele und Umfang. Danach erhalten Sie ein verbindliches Angebot mit Paket, Festpreis und Zeitplan. {$company['payment']} Mein Angebot richtet sich ausschließlich an Unternehmen (§\u{00A0}14\u{00A0}BGB); alle Preise verstehen sich netto zuzüglich {$vat}\u{00A0}% Umsatzsteuer.",
                'links' => ['/preise' => 'Alle Pakete ansehen', '/kontakt' => 'Erstgespräch anfragen'],
            ],
            'zahlung' => [
                'category' => 'preise',
                'question' => 'Wann und wie bezahle ich?',
                'answer' => "{$company['payment']} Durchgerechnet, netto:\n{$instalmentList}\n\nAuf jeden Abschlag kommen {$vat}\u{00A0}% Umsatzsteuer. Den Starttermin nennt das verbindliche Angebot, mit dem ersten Abschlag ist er für Sie reserviert. Die {$care['name']} läuft getrennt davon und kostet {$carePrice} netto im Monat.",
                'links' => ['/preise#zahlung' => 'Zahlung im Detail'],
            ],
            'kosten' => [
                'category' => 'preise',
                'question' => 'Was kostet eine Website?',
                'answer' => "Es gibt drei Pakete:\n{$priceList}\n\nBezahlt wird {$company['payment_short']}. Mehr als ".last($packages)['pages']." Seiten oder besondere Funktionen biete ich nach dem kostenlosen Erstgespräch an, die Stunde zu {$rate} netto.",
                'links' => ['/kontakt' => 'Angebot anfragen'],
            ],
            'zusatzleistungen' => [
                'category' => 'preise',
                'question' => 'Was ist, wenn ich mehr brauche, als das Paket enthält?',
                'answer' => "Weitere Seiten oder besondere Funktionen biete ich Ihnen vorher an, für {$rate} netto je Stunde. Ohne Ihre Zusage entstehen keine Mehrkosten.",
                'links' => [],
            ],
            'versteckte-kosten' => [
                'category' => 'preise',
                'question' => 'Gibt es versteckte Kosten?',
                'answer' => "Nein. Das Angebot weist alle Kosten aus, einschließlich {$vat}\u{00A0}% Umsatzsteuer. Für meine Software zahlen Sie keine monatlichen Lizenzgebühren. {$company['hosting']} Die {$care['name']} ist freiwillig.",
                'links' => [],
            ],
            'ablauf' => [
                'category' => 'prozess',
                'question' => 'Wie läuft ein Projekt ab?',
                'answer' => "{$stepList}\n\n{$company['payment']}",
                'links' => ['/preise#ablauf' => 'Ablauf im Detail'],
            ],
            'dauer' => [
                'category' => 'prozess',
                'question' => 'Wie lange dauert es bis zur fertigen Website?',
                'answer' => "Das hängt vom Paket ab:\n{$durationList}\n\n{$company['pace']}",
                'links' => [],
            ],
            'inhalte' => [
                'category' => 'prozess',
                'question' => 'Was muss ich selbst liefern?',
                'answer' => "{$company['supplies']} Impressum und Datenschutzerklärung stellen Sie bereit, ich binde sie ein. Im Paket Firmenwebsite Plus überarbeite ich Ihre Texte für Suchmaschinen.",
                'links' => [],
            ],
            'remote' => [
                'category' => 'prozess',
                'question' => 'Arbeiten Sie vor Ort oder remote?',
                'answer' => "100\u{00A0}% remote. Wir stimmen uns online ab, Termine vor Ort sind nicht nötig. Mein Sitz ist in {$company['town']}, ich arbeite für Betriebe in ganz Deutschland.",
                'links' => ['/kontakt' => 'Erstgespräch anfragen'],
            ],
            'technologien' => [
                'category' => 'technik',
                'question' => 'Welche Technik setzen Sie ein?',
                'answer' => 'Web und Server baue ich ausschließlich mit Laravel (PHP), dazu Alpine.js, Livewire und Tailwind CSS. WordPress-Seiten entwickle ich bewusst nicht.',
                'links' => ['/website-erstellen-lassen#technik' => 'Technik ansehen'],
            ],
            'ki' => [
                'category' => 'technik',
                'question' => 'Arbeiten Sie mit KI?',
                'answer' => 'Ja. Beim Entwickeln und beim Schreiben nutze ich KI-Werkzeuge, unter anderem Claude. Die Verantwortung für das Ergebnis liegt bei mir.',
                'links' => [],
            ],
            'dsgvo' => [
                'category' => 'technik',
                'question' => 'Ist die Website DSGVO-konform?',
                'answer' => 'Datenschutz plane ich bei jeder Website von Anfang an mit: Schriften liefert Ihre Website selbst aus, und Dienste von Drittanbietern laden erst nach Einwilligung. Welche Dienste Ihre Website nutzt, sage ich Ihnen, damit Ihre Datenschutzerklärung dazu passt. Die rechtliche Prüfung Ihrer Texte ersetzt das nicht – dafür ist eine Anwältin oder ein Anwalt zuständig.',
                'links' => [],
            ],
            'wordpress' => [
                'category' => 'technik',
                'question' => 'Warum setzen Sie keine Standard-CMS wie WordPress ein?',
                'answer' => 'Standard-Systeme bringen oft vieles mit, was Sie nicht brauchen, und ihre Erweiterungen müssen laufend gepflegt werden. Eine maßgeschneiderte Laravel-Lösung enthält nur die Funktionen, die Sie brauchen. Das hält sie schlank und verringert die Angriffsfläche.',
                'links' => [],
            ],
            'support' => [
                'category' => 'support',
                'question' => 'Was passiert nach dem Launch?',
                'answer' => "Zu jedem Paket gehört ein Support-Zeitraum:\n".$bullets($company['support'])."\n\nDanach können Sie die {$care['name']} für {$carePrice} netto im Monat dazunehmen.",
                'links' => ['/website-pflege' => 'Zur Website-Pflege'],
            ],
            'pflege' => [
                'category' => 'support',
                'question' => 'Was enthält die Website-Pflege?',
                'answer' => "Für {$carePrice} netto im Monat:\n".$bullets($care['points'])."\n\n{$care['terms']}",
                'links' => ['/website-pflege' => 'Zur Website-Pflege'],
            ],
            'reaktion' => [
                'category' => 'support',
                'question' => 'Wie schnell erhalte ich Hilfe?',
                'answer' => "Eine Rückmeldung erhalten Sie {$company['response_time']}. {$company['critical_bugs']}",
                'links' => [],
            ],
            'zusammenarbeit' => [
                'category' => 'allgemein',
                'question' => 'Warum sollte ich mit Ihnen zusammenarbeiten?',
                'answer' => 'Sie sprechen direkt mit dem Entwickler. Ich bin Informatiker (B.Sc.), nenne Ihnen den Preis vor dem Start und arbeite ohne Agentur-Overhead.',
                'links' => ['/ueber-mich' => 'Mehr über mich'],
            ],
            'eigentum' => [
                'category' => 'allgemein',
                'question' => 'Gehört die Website nach dem Launch mir?',
                'answer' => "Ja. {$company['ownership']} Sie erhalten vollen Zugriff auf das Repository (GitHub oder GitLab), ohne Vendor-Lock-in.",
                'links' => [],
            ],
        ];
    }
}
