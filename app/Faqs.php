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
            'preise' => 'Preise und Kosten',
            'prozess' => 'Ablauf und Dauer',
            'technik' => 'Technik',
            'support' => 'Wartung und Support',
            'allgemein' => 'Allgemein',
        ];
    }

    /**
     * @return array<string, array{category: string, question: string, answer: string, links: array<string, string>}>
     */
    public static function all(): array
    {
        $company = config('company');
        $rate = Pricing::euro($company['hourly_rate']);
        $months = $company['unused_hours_months'];
        $bullets = fn (array $lines) => implode("\n", array_map(fn (string $line) => '• '.$line, $lines));

        $priceList = $bullets(array_map(
            fn (array $package) => $package['name'].' ('.$package['hours'].' Stunden): ab '.Pricing::euro($package['price']).' netto ('.Pricing::euro(Pricing::gross($package['price'])).' brutto)',
            $company['packages'],
        ));
        $durationList = $bullets(array_map(fn (array $package) => $package['name'].': '.$package['duration'], $company['packages']));
        $stepList = implode("\n", array_map(
            fn (int $index, array $step) => ($index + 1).'. '.$step['title'],
            array_keys($company['steps']),
            $company['steps'],
        ));

        return [
            'netto' => [
                'category' => 'preise',
                'question' => "Was bedeutet {$rate} netto?",
                'answer' => "Netto ist der Preis ohne Umsatzsteuer. Auf der Rechnung kommen {$company['vat_percent']}\u{00A0}% dazu: Eine Stunde kostet {$rate} netto oder ".Pricing::euro(Pricing::gross($company['hourly_rate']))." brutto.\n\nIst Ihr Betrieb vorsteuerabzugsberechtigt, ziehen Sie die Umsatzsteuer als Vorsteuer wieder ab; dann kostet Sie die Stunde {$rate}. Kleinunternehmer können das nicht und zahlen den Bruttobetrag.",
                'links' => ['/preise#rechner' => 'Selbst nachrechnen'],
            ],
            'kontingent' => [
                'category' => 'preise',
                'question' => 'Wie funktioniert das Abrechnungsmodell mit Stundenkontingenten?',
                'answer' => "Im kostenlosen Erstgespräch klären wir Ziele und Umfang. Danach erhalten Sie ein verbindliches Angebot mit passendem Stundenkontingent. {$company['payment']} Nicht verbrauchte Stunden bleiben weitere {$months} Monate gültig, und bevor das Kontingent aufgebraucht ist, informiere ich Sie rechtzeitig. Mein Angebot richtet sich ausschließlich an Unternehmen (§\u{00A0}14\u{00A0}BGB); alle Preise verstehen sich netto zuzüglich {$company['vat_percent']}\u{00A0}% Umsatzsteuer.",
                'links' => ['/preise' => 'Alle Preise ansehen', '/kontakt' => 'Erstgespräch anfragen'],
            ],
            'kosten' => [
                'category' => 'preise',
                'question' => 'Welche Kosten fallen für eine professionelle Website an?',
                'answer' => "Die Kosten richten sich nach dem Umfang:\n{$priceList}\n\nZusätzliche Stunden kosten {$rate} netto. ERP-Systeme, CRM-Systeme und Apps entstehen Schritt für Schritt; ich kalkuliere sie individuell nach dem kostenlosen Erstgespräch.",
                'links' => ['/kontakt' => 'Angebot anfragen'],
            ],
            'versteckte-kosten' => [
                'category' => 'preise',
                'question' => 'Gibt es versteckte Kosten?',
                'answer' => "Nein. Das Angebot weist alle Kosten aus, einschließlich {$company['vat_percent']}\u{00A0}% Umsatzsteuer. Für meine Software zahlen Sie keine monatlichen Lizenzgebühren. {$company['hosting']}",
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
                'question' => 'Wie lange dauert die Entwicklung?',
                'answer' => "Das hängt vom Umfang ab:\n{$durationList}\n\n{$company['pace']}",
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
                'question' => 'Welche Technologien setzen Sie ein?',
                'answer' => 'Web und Server baue ich ausschließlich mit Laravel (PHP) und Werkzeugen aus seinem Umfeld wie Livewire, Vue.js, Inertia.js und Alpine.js, dazu PostgreSQL, Tailwind CSS, Docker und GitHub Actions. Apps für iOS und Android entstehen nativ in Swift und Kotlin. WordPress-Seiten entwickle ich bewusst nicht.',
                'links' => ['/leistungen#technik' => 'Technik ansehen'],
            ],
            'apps' => [
                'category' => 'technik',
                'question' => 'Entwickeln Sie auch Apps?',
                'answer' => 'Ja, nativ für iOS und Android, dazu die Oberfläche am PC. Konten, Daten und Schnittstellen laufen in einem Backend mit Laravel. Ein eigenes Beispiel ist Mildcrowd, mein soziales Netzwerk, für das ich gerade Tester suche.',
                'links' => ['/app-entwickeln-lassen' => 'App entwickeln lassen'],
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
                'answer' => 'Datenschutz plane ich bei jedem Projekt von Anfang an mit: Schriften liefert Ihre Website selbst aus, Dienste von Drittanbietern laden erst nach Einwilligung, und Datenschutzerklärung und Cookie-Hinweis passen zur tatsächlichen Technik. Die rechtliche Prüfung Ihrer Texte ersetzt das nicht – dafür ist eine Anwältin oder ein Anwalt zuständig.',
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
                'question' => 'Was umfasst der Support?',
                'answer' => "Der Support umfasst:\n".$bullets($company['support']),
                'links' => ['/leistungen#support' => 'Wartung und Support'],
            ],
            'reaktion' => [
                'category' => 'support',
                'question' => 'Wie schnell erhalte ich Hilfe?',
                'answer' => "Eine Rückmeldung erhalten Sie {$company['response_time']}. Bei kritischen Fehlern in einer laufenden Anwendung reagiere ich umgehend.",
                'links' => [],
            ],
            'reststunden' => [
                'category' => 'preise',
                'question' => 'Was passiert mit Stunden, die ich nicht verbrauche?',
                'answer' => "Nicht verbrauchte Stunden bleiben weitere {$months} Monate gültig. Bevor das Kontingent aufgebraucht ist, informiere ich Sie rechtzeitig.",
                'links' => [],
            ],
            'zusammenarbeit' => [
                'category' => 'allgemein',
                'question' => 'Warum sollte ich mit Ihnen zusammenarbeiten?',
                'answer' => 'Sie sprechen direkt mit dem Entwickler. Als Informatiker (B.Sc.) liefere ich sauberen Code statt reiner Template-Anpassung und kalkuliere transparent, ohne Agentur-Overhead.',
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
