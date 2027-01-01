@php
    $sections = [
        '01' => 'Verantwortung',
        '02' => 'Technologische Basis',
        '03' => 'Drittanbieter & Hosting',
        '04' => 'Cookies',
        '05' => 'Ihre Rechte',
        '06' => 'Stand',
    ];
@endphp

<x-layouts.guest
    title="Datenschutz & Compliance | VelWebSolutions"
    description="DSGVO Dokumentation der Web-Infrastruktur: Laravel, Laravel Cloud, Cloudflare und Resend."
    robots="noindex, follow"
>
    <x-page-intro crumb="Datenschutz">
        <x-slot:heading>Datenschutz.</x-slot:heading>
        <p class="lead">Umfassende Dokumentation der Datenverarbeitungsprozesse und Infrastruktur-Logik.</p>
    </x-page-intro>

    <div class="border-t border-line bg-surface">
        <div class="wrap section grid gap-12 lg:grid-cols-[16rem_1fr] lg:gap-16">
            <nav aria-label="Inhalt der Datenschutzerklärung" class="lg:sticky lg:top-24 lg:self-start">
                <ul class="border-t border-line">
                    @foreach ($sections as $number => $title)
                        <li class="border-b border-line">
                            <a href="#abschnitt-{{ $number }}" class="flex min-h-11 items-center gap-3 py-2 font-semibold hover:text-signal-text">
                                <span class="text-soft tabular-nums">{{ $number }}</span>
                                {{ $title }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>

            <div class="legal min-w-0">
                <section id="abschnitt-01">
                    <h2><span class="text-soft">01</span> Verantwortung</h2>
                    <address>
                        <p><strong class="text-2xl">Tobias Kubina, B.Sc.</strong><br>VelWebSolutions</p>
                        <p>Gubener Str. 14, 47829 Krefeld, Deutschland</p>
                    </address>
                    <div class="mt-5 flex flex-col gap-3 sm:flex-row">
                        <a href="/kontakt" class="btn btn-outline"><x-icon name="send" class="size-5" /> Kontaktformular</a>
                        <a href="mailto:info@velwebsolutions.de" class="btn btn-outline"><x-icon name="mail" class="size-5" /> info@velwebsolutions.de</a>
                    </div>
                </section>

                <section id="abschnitt-02">
                    <h2><span class="text-soft">02</span> Technologische Basis</h2>
                    <p>
                        Diese Website wurde mit dem PHP-Framework <strong>Laravel</strong> entwickelt. Die Seiten werden serverseitig erzeugt, interaktive Elemente (Navigation, FAQ, Kontaktformular) laufen über <strong>Alpine.js</strong> im Browser. Das Design-System basiert auf <strong>Tailwind CSS</strong>. Die Website setzt keine eigenen Cookies und bindet keine Skripte von Drittanbietern ein; welche Cookies unser Netzwerkdienstleister setzt, steht in <a href="#abschnitt-04">Abschnitt 04</a>.
                    </p>
                    <p>
                        Im Sinne der maximalen Transparenz („Open Source“) ist die Code-Basis dieser Website öffentlich einsehbar. Dies unterstreicht den Anspruch an eine saubere Architektur und die Einhaltung technischer Standards.
                    </p>
                    <a href="https://github.com/tokub01/velwebsolutions" target="_blank" rel="noopener" class="btn btn-outline mt-5">
                        <x-icon name="github" class="size-5" /> View Source on GitHub
                    </a>
                </section>

                <section id="abschnitt-03">
                    <h2><span class="text-soft">03</span> Drittanbieter & Hosting</h2>

                    <h3>03.1 Hosting (Laravel Cloud)</h3>
                    <p>Betreiber: <strong>Laravel Holdings Inc.</strong>, 60 Broad Street, 24th Floor, #1559, New York, NY 10004, USA.</p>
                    <p>Standort: Die Website wird in der Region Frankfurt am Main (Deutschland) auf Infrastruktur von Amazon Web Services (AWS) betrieben. Ausgeliefert und vor Angriffen und automatisierten Zugriffen geschützt wird sie über das Netzwerk der <strong>Cloudflare, Inc.</strong>, 101 Townsend Street, San Francisco, CA 94107, USA. Beim Aufruf werden dabei technisch notwendige Verbindungsdaten verarbeitet: IP-Adresse, Zeitpunkt, aufgerufene Seite, Statuscode, Browser und Betriebssystem sowie die zuvor besuchte Seite (Referrer). Diese Server-Logdateien werden nach 7 Tagen gelöscht.</p>
                    <p>Zweck und Rechtsgrundlage: sichere und zuverlässige Auslieferung der Website und Abwehr von Angriffen (<span class="whitespace-nowrap">Art. 6 Abs. 1 lit. f DSGVO</span>). Die Anbieter verarbeiten die Daten in unserem Auftrag (<span class="whitespace-nowrap">Art. 28 DSGVO</span>, Data Processing Agreement von Laravel als Teil der Nutzungsbedingungen).</p>
                    <p>Fehler- und Leistungsüberwachung: Mit Laravel Nightwatch, einem Dienst desselben Anbieters, erfassen wir Fehler sowie bei einer zufälligen Auswahl von Seitenaufrufen aufgerufene Adresse, Dauer und Statuscode, ohne Ihre IP-Adresse. Die Daten liegen in Frankfurt am Main und werden nach 14 Tagen gelöscht (<span class="whitespace-nowrap">Art. 6 Abs. 1 lit. f DSGVO</span>, berechtigtes Interesse an einem fehlerfreien Betrieb).</p>
                    <p>Link: <a href="https://laravel.com/legal/privacy" target="_blank" rel="noopener noreferrer">Laravel Datenschutzerklärung</a></p>

                    <h3>03.2 Kontaktformular</h3>
                    <p>Wenn Sie uns über das Kontaktformular schreiben, schickt Ihr Browser Betreff, Name, E-Mail-Adresse und Nachricht an unseren eigenen Server, der sie als E-Mail an unser Postfach info@velwebsolutions.de weiterleitet. Auf dem Server speichern wir die Nachricht nicht. Betreff, Name, E-Mail-Adresse und Nachricht sind Pflichtangaben; ohne sie können wir Ihnen nicht antworten.</p>
                    <p>Versanddienst: Die E-Mail wird über Resend der <strong>Plus Five Five, Inc.</strong>, 2261 Market Street #5039, San Francisco, CA 94114, USA, verschickt, der in unserem Auftrag handelt (<span class="whitespace-nowrap">Art. 28 DSGVO</span>). Resend versendet über Server in der EU (Irland), speichert die E-Mails und Angaben zu ihrer Zustellung aber in den USA (<a href="#abschnitt-03-4">Abschnitt 03.4</a>). Unser Postfach liegt bei der IONOS SE, Elgendorfer Straße 57, 56410 Montabaur.</p>
                    <p>Spamschutz: Das Formular enthält ein für Menschen unsichtbares Feld und einen verschlüsselten Zeitstempel; außerdem begrenzen wir, wie oft das Formular von einer IP-Adresse aus in kurzer Zeit genutzt werden kann, und merken uns die IP-Adresse dafür höchstens zehn Minuten. Dienste Dritter wie ein Captcha setzen wir nicht ein.</p>
                    <p>Rechtsgrundlage: Anbahnung eines Vertrags (<span class="whitespace-nowrap">Art. 6 Abs. 1 lit. b DSGVO</span>) bzw. unser berechtigtes Interesse an der Beantwortung sonstiger Anfragen und am Schutz vor Missbrauch (<span class="whitespace-nowrap">Art. 6 Abs. 1 lit. f DSGVO</span>).</p>
                    <p>Speicherdauer: Ihre Nachricht in unserem Postfach löschen wir, sobald Ihr Anliegen erledigt ist; kommt ein Auftrag zustande, bewahren wir geschäftliche Korrespondenz nach den handels- und steuerrechtlichen Fristen auf (bis zu 6 bzw. 8 Jahre, <span class="whitespace-nowrap">§ 257 HGB</span>, <span class="whitespace-nowrap">§ 147 AO</span>).</p>
                    <p>Link: <a href="https://resend.com/legal/privacy-policy" target="_blank" rel="noopener noreferrer">Datenschutzerklärung von Resend</a></p>

                    <h3>03.3 Kontakt per E-Mail oder Telefon</h3>
                    <p>Wenn Sie uns per E-Mail oder Telefon kontaktieren, verarbeiten wir Ihre Angaben, um Ihr Anliegen zu bearbeiten (<span class="whitespace-nowrap">Art. 6 Abs. 1</span> lit. b bzw. f DSGVO), und löschen sie wie beim Kontaktformular.</p>

                    <h3 id="abschnitt-03-4">03.4 Übermittlung in die USA</h3>
                    <p>Laravel Holdings Inc., Cloudflare, Inc. und Plus Five Five, Inc. (Resend) haben ihren Sitz in den USA. Auch wenn die Website in Frankfurt am Main betrieben wird, lässt sich ein Zugriff aus den USA, etwa für Wartung und Support, nicht ausschließen. Die Anbieter sind nach dem EU-US Data Privacy Framework zertifiziert (nachzulesen unter <a href="https://www.dataprivacyframework.gov" target="_blank" rel="noopener noreferrer">dataprivacyframework.gov</a>); die Übermittlung stützt sich auf den Angemessenheitsbeschluss der EU-Kommission (<span class="whitespace-nowrap">Art. 45 DSGVO</span>), zusätzlich auf die Standardvertragsklauseln der EU-Kommission in den Auftragsverarbeitungsverträgen (<span class="whitespace-nowrap">Art. 46 Abs. 2 lit. c DSGVO</span>). Eine Kopie erhalten Sie auf Anfrage.</p>
                </section>

                <section id="abschnitt-04">
                    <h2><span class="text-soft">04</span> Cookies</h2>

                    <h3>04.1 Was auf Ihrem Gerät gespeichert wird</h3>
                    <ul>
                        <li><strong>__cf_bm</strong> (Cloudflare, 30 Minuten) und <strong>_cfuvid</strong> (Cloudflare, bis zum Schließen des Browsers): Erkennung automatisierter Zugriffe und Begrenzung der Zugriffe pro Besucher. Beide enthalten keine Angaben, mit denen wir Sie wiedererkennen könnten.</li>
                    </ul>
                    <p>Diese Cookies sind für den sicheren Betrieb der Website unbedingt erforderlich; eine Einwilligung ist dafür nicht nötig (<span class="whitespace-nowrap">§ 25 Abs. 2 Nr. 2 TDDDG</span>, <span class="whitespace-nowrap">Art. 6 Abs. 1 lit. f DSGVO</span>). Eigene Cookies sowie Analyse-, Tracking- oder Werbe-Cookies setzt diese Website nicht, deshalb gibt es auch kein Cookie-Banner.</p>
                </section>

                <section id="abschnitt-05">
                    <h2><span class="text-soft">05</span> Ihre Rechte</h2>

                    <h3>05.1 Betroffenenrechte</h3>
                    <p>Sie haben gegenüber uns das Recht auf:</p>
                    <ul>
                        <li>Auskunft über Ihre gespeicherten Daten (<span class="whitespace-nowrap">Art. 15 DSGVO</span>)</li>
                        <li>Berichtigung unrichtiger Daten (<span class="whitespace-nowrap">Art. 16 DSGVO</span>)</li>
                        <li>Löschung (<span class="whitespace-nowrap">Art. 17 DSGVO</span>), soweit keine Aufbewahrungspflicht besteht</li>
                        <li>Einschränkung der Verarbeitung (<span class="whitespace-nowrap">Art. 18 DSGVO</span>)</li>
                        <li>Datenübertragbarkeit (<span class="whitespace-nowrap">Art. 20 DSGVO</span>)</li>
                    </ul>
                    <p>Wenden Sie sich dazu formlos an info@velwebsolutions.de. Außerdem können Sie sich bei einer Datenschutz-Aufsichtsbehörde beschweren (<span class="whitespace-nowrap">Art. 77 DSGVO</span>), zum Beispiel bei der für uns zuständigen: Landesbeauftragte für Datenschutz und Informationsfreiheit Nordrhein-Westfalen, Kavalleriestraße 2–4, 40213 Düsseldorf.</p>
                    <p>Eine automatisierte Entscheidungsfindung einschließlich Profiling findet nicht statt. Einen Datenschutzbeauftragten haben wir nicht benannt, weil wir dazu nicht verpflichtet sind.</p>

                    {{-- Art. 21 (4) GDPR: the right to object is shown apart from the other information. --}}
                    <div class="mt-8 rounded-2xl border-2 border-signal p-5 sm:p-7">
                        <h3 class="!mt-0">05.2 Widerspruchsrecht (Art. 21 DSGVO)</h3>
                        <p>
                            Verarbeiten wir Ihre Daten auf Grundlage unseres berechtigten Interesses (<span class="whitespace-nowrap">Art. 6 Abs. 1 lit. f DSGVO</span>), können Sie dem aus Gründen, die sich aus Ihrer besonderen Situation ergeben, jederzeit widersprechen. Wir verarbeiten die Daten dann nicht mehr, es sei denn, wir können zwingende schutzwürdige Gründe nachweisen, die Ihre Interessen überwiegen, oder die Verarbeitung dient der Geltendmachung, Ausübung oder Verteidigung von Rechtsansprüchen. Ein formloser Hinweis an info@velwebsolutions.de genügt.
                        </p>
                    </div>
                </section>

                <section id="abschnitt-06">
                    <h2><span class="text-soft">06</span> Stand</h2>

                    <h3>06.1 Änderungen</h3>
                    <p>Diese Datenschutzerklärung hat den Stand Dezember 2026. Wir passen sie an, bevor wir Daten für einen neuen Zweck verarbeiten oder einen neuen Dienstleister einsetzen.</p>
                </section>
            </div>
        </div>
    </div>
</x-layouts.guest>
