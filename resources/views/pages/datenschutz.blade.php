<x-layouts.guest
    title="Datenschutz & Compliance | VelWebSolutions"
    description="DSGVO Dokumentation der Web-Infrastruktur: Laravel, Laravel Cloud, EmailJS und Google reCAPTCHA."
    robots="noindex, follow"
>
    <div class="font-sans text-gray-900 bg-white selection:bg-red-100 selection:text-red-600">

        <header class="relative pt-32 pb-16 md:pt-48 md:pb-32 bg-linear-to-br from-red-700 via-red-600 to-red-500 text-white px-6 overflow-hidden mt-[81px]">
            <div class="absolute inset-0 opacity-10 pointer-events-none">
                <div class="absolute inset-0 bg-[linear-gradient(to_right,rgba(255,255,255,0.1)_1px,transparent_1px),linear-gradient(to_bottom,rgba(255,255,255,0.1)_1px,transparent_1px)] bg-[size:40px_40px] animate-[grid-move_20s_linear_infinite]"></div>
            </div>

            <div class="relative z-10 max-w-5xl mx-auto text-center px-4">
                <div class="inline-flex items-center gap-2 px-4 py-2 mb-8 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-[10px] font-black uppercase tracking-[0.2em] italic text-white">
                    <x-icon name="shield-check" class="w-3 h-3 text-red-300" /> Professional Privacy Layer // B.Sc. Standard
                </div>
                <h1 class="text-3xl sm:text-5xl md:text-7xl font-black mb-6 leading-tight tracking-tighter uppercase italic">
                    Data<span class="text-white/80 underline decoration-white/30 italic">Privacy.</span>
                </h1>
                <p class="text-base md:text-xl text-red-50 max-w-3xl mx-auto leading-relaxed font-medium italic opacity-90">
                    Umfassende Dokumentation der Datenverarbeitungsprozesse und Infrastruktur-Logik.
                </p>
            </div>
        </header>

        <main class="py-16 md:py-24 px-4 sm:px-6 bg-white">
            <div class="max-w-4xl mx-auto space-y-24">

                <section>
                    <div class="flex items-center gap-4 mb-8">
                        <span class="text-red-600 font-black text-2xl italic tracking-tighter">01 //</span>
                        <h2 class="text-2xl md:text-3xl font-black text-gray-900 uppercase italic tracking-tighter">Verantwortung</h2>
                    </div>
                    <div class="bg-gray-900 p-8 rounded-[2rem] text-white shadow-2xl relative overflow-hidden group">
                        <div class="absolute top-0 right-0 p-8 opacity-5 group-hover:opacity-10 transition-opacity">
                            <x-icon name="user" class="w-32 h-32" />
                        </div>
                        <div class="relative z-10 space-y-4 italic">
                            <div>
                                <p class="text-2xl md:text-3xl font-black tracking-tight italic uppercase">Tobias Kubina, B.Sc.</p>
                                <p class="text-red-500 font-bold uppercase tracking-widest text-sm">VelWebSolutions</p>
                            </div>
                            <p class="text-gray-400 font-medium">Gubener Str. 14, 47829 Krefeld, Deutschland</p>
                            <div class="pt-4 flex flex-wrap gap-6 text-xs font-bold uppercase tracking-widest">
                                <a href="/kontakt" class="flex items-center gap-2 hover:text-red-500 transition-colors"><x-icon name="mail" class="w-4 h-4" /> Kontaktformular</a>
                                <a href="mailto:info@velwebsolutions.de" class="flex items-center gap-2 hover:text-red-500 transition-colors"><x-icon name="mail" class="w-4 h-4" /> info@velwebsolutions.de</a>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="bg-gray-50 p-8 md:p-12 rounded-[3rem] border border-gray-200">
                    <div class="flex items-center gap-4 mb-8">
                        <x-icon name="code" class="text-red-600 w-8 h-8" />
                        <h2 class="text-2xl md:text-3xl font-black text-gray-900 uppercase italic tracking-tighter">02 // Technologische Basis</h2>
                    </div>
                    <div class="text-sm md:text-base italic text-gray-700 leading-relaxed space-y-4">
                        <p>
                            Diese Website wurde mit dem PHP-Framework <strong>Laravel</strong> entwickelt. Die Seiten werden serverseitig erzeugt, interaktive Elemente (Navigation, FAQ, Kontaktformular) laufen über <strong>Alpine.js</strong> im Browser. Das Design-System basiert auf <strong>Tailwind CSS</strong>. Die Website setzt keine eigenen Session- oder Tracking-Cookies; welche Cookies es gibt, steht in Abschnitt 04.
                        </p>
                        <p>
                            Im Sinne der maximalen Transparenz („Open Source“) ist die Code-Basis dieser Website öffentlich einsehbar. Dies unterstreicht den Anspruch an eine saubere Architektur und die Einhaltung technischer Standards.
                        </p>
                        <div class="pt-2">
                            <a href="https://github.com/tokub01/velwebsolutions" target="_blank" class="inline-flex items-center gap-2 text-red-600 font-bold hover:underline">
                                <x-icon name="github" class="w-4 h-4" /> // View Source on GitHub
                            </a>
                        </div>
                    </div>
                </section>

                <section class="space-y-12">
                    <div class="flex items-center gap-4">
                        <span class="text-red-600 font-black text-2xl italic tracking-tighter">03 //</span>
                        <h2 class="text-2xl md:text-3xl font-black text-gray-900 uppercase italic tracking-tighter">Drittanbieter & Hosting</h2>
                    </div>
                    <div class="p-8 bg-gray-50 rounded-3xl border border-gray-100 relative group overflow-hidden">
                        <div class="flex justify-between items-start mb-6">
                            <h3 class="font-black uppercase text-sm tracking-[0.2em] text-gray-900">03.1 // Hosting (Laravel Cloud)</h3>
                            <x-icon name="server" class="w-5 h-5 text-red-600" />
                        </div>
                        <div class="text-sm italic text-gray-600 space-y-4 leading-relaxed">
                            <p>Betreiber: <strong>Laravel Holdings Inc.</strong>, 60 Broad Street, 24th Floor, #1559, New York, NY 10004, USA.</p>
                            <p>Standort: Die Website wird in der Region Frankfurt am Main (Deutschland) auf Infrastruktur von Amazon Web Services (AWS) betrieben. Ausgeliefert und vor Angriffen und automatisierten Zugriffen geschützt wird sie über das Netzwerk der <strong>Cloudflare, Inc.</strong>, 101 Townsend Street, San Francisco, CA 94107, USA. Beim Aufruf werden dabei technisch notwendige Verbindungsdaten verarbeitet: IP-Adresse, Zeitpunkt, aufgerufene Seite, Statuscode, Browser und Betriebssystem sowie die zuvor besuchte Seite (Referrer). Diese Server-Logdateien werden nach 7 Tagen gelöscht.</p>
                            <p>Zweck und Rechtsgrundlage: sichere und zuverlässige Auslieferung der Website und Abwehr von Angriffen (Art. 6 Abs. 1 lit. f DSGVO). Die Anbieter verarbeiten die Daten in unserem Auftrag (Art. 28 DSGVO, Data Processing Agreement von Laravel als Teil der Nutzungsbedingungen).</p>
                            <p>Fehler- und Leistungsüberwachung: Mit Laravel Nightwatch, einem Dienst desselben Anbieters, erfassen wir Fehler sowie bei einer zufälligen Auswahl von Seitenaufrufen aufgerufene Adresse, Dauer und Statuscode, ohne Ihre IP-Adresse. Die Daten liegen in Frankfurt am Main und werden nach 14 Tagen gelöscht (Art. 6 Abs. 1 lit. f DSGVO, berechtigtes Interesse an einem fehlerfreien Betrieb).</p>
                            <p>Link: <a href="https://laravel.com/legal/privacy" target="_blank" rel="noopener noreferrer" class="text-red-600 underline">Laravel Datenschutzerklärung</a></p>
                        </div>
                    </div>
                    <div class="p-8 bg-gray-50 rounded-3xl border border-gray-100 relative group overflow-hidden">
                        <div class="flex justify-between items-start mb-6">
                            <h3 class="font-black uppercase text-sm tracking-[0.2em] text-gray-900">03.2 // Kontaktformular (EmailJS)</h3>
                            <x-icon name="mail" class="w-5 h-5 text-red-600" />
                        </div>
                        <div class="text-sm italic text-gray-600 space-y-4 leading-relaxed">
                            <p>Betreiber: <strong>EmailJS Pte. Ltd.</strong>, Singapur. Die Server von EmailJS stehen bei Amazon Web Services in den USA.</p>
                            <p>Details: Erst nach Ihrer Einwilligung (Abschnitt 04) schickt Ihr Browser die Formulardaten – Betreff, Name, E-Mail-Adresse und Nachricht – an EmailJS, das sie als E-Mail an unser Postfach info@velwebsolutions.de zustellt. Rechtsgrundlage für die Übermittlung ist Ihre Einwilligung (Art. 6 Abs. 1 lit. a DSGVO, § 25 Abs. 1 TDDDG); die Bearbeitung Ihrer Anfrage selbst stützen wir auf Art. 6 Abs. 1 lit. b DSGVO (Anbahnung eines Vertrags) bzw. lit. f (Beantwortung sonstiger Anfragen).</p>
                            <p>Drittland: EmailJS verarbeitet die Daten in den USA; die Übermittlung ist durch die Standardvertragsklauseln der EU-Kommission abgesichert (Art. 46 Abs. 2 lit. c DSGVO), die Teil des Auftragsverarbeitungsvertrags von EmailJS sind. Eine Kopie erhalten Sie auf Anfrage.</p>
                            <p>Speicherdauer: EmailJS löscht den Versandverlauf nach seinen Bedingungen spätestens nach 30 Tagen. Ihre Nachricht in unserem Postfach löschen wir, sobald Ihr Anliegen erledigt ist; kommt ein Auftrag zustande, bewahren wir geschäftliche Korrespondenz nach den handels- und steuerrechtlichen Fristen auf (bis zu 6 bzw. 8 Jahre, § 257 HGB, § 147 AO).</p>
                            <p>Pflichtangaben: Betreff, Name, E-Mail-Adresse und Nachricht; ohne sie können wir Ihnen nicht antworten. Ohne Einwilligung erreichen Sie uns jederzeit direkt per E-Mail. Nach dem Absenden merkt sich Ihr Browser fünf Minuten lang im lokalen Speicher, dass Sie gerade eine Nachricht geschickt haben, um doppelte Anfragen zu verhindern; diese Angabe verlässt Ihr Gerät nicht.</p>
                            <p>Link: <a href="https://www.emailjs.com/legal/privacy-policy/" target="_blank" rel="noopener noreferrer" class="text-red-600 underline">EmailJS Privacy Policy</a></p>
                        </div>
                    </div>
                    <div class="p-8 bg-gray-50 rounded-3xl border border-gray-100 relative group overflow-hidden">
                        <div class="flex justify-between items-start mb-6">
                            <h3 class="font-black uppercase text-sm tracking-[0.2em] text-gray-900">03.3 // Spamschutz (reCAPTCHA)</h3>
                            <x-icon name="lock" class="w-5 h-5 text-red-600" />
                        </div>
                        <div class="text-sm italic text-gray-600 space-y-4 leading-relaxed">
                            <p>Betreiber: <strong>Google Ireland Limited</strong>, Gordon House, Barrow Street, Dublin 4, Irland.</p>
                            <p>Zweck: Schutz des Kontaktformulars vor Missbrauch durch automatisierte Programme. reCAPTCHA wertet dazu Informationen wie Ihre IP-Adresse, Angaben zu Browser und Gerät und Ihr Verhalten auf der Seite aus und speichert dafür Informationen auf Ihrem Gerät.</p>
                            <p>Rechtsgrundlage: Das Skript wird erst nach Ihrer ausdrücklichen Einwilligung im Cookie-Banner oder über „Dienste aktivieren“ auf der Kontaktseite geladen (Art. 6 Abs. 1 lit. a DSGVO, § 25 Abs. 1 TDDDG).</p>
                            <p>Drittland: Dabei können Daten an die Google LLC in den USA übermittelt werden. Google LLC ist nach dem EU-US Data Privacy Framework zertifiziert; die Übermittlung stützt sich auf den Angemessenheitsbeschluss der EU-Kommission (Art. 45 DSGVO).</p>
                            <p>Link: <a href="https://policies.google.com/privacy?hl=de" target="_blank" rel="noopener noreferrer" class="text-red-600 underline">Datenschutzerklärung von Google</a></p>
                        </div>
                    </div>
                    <div class="p-8 bg-gray-50 rounded-3xl border border-gray-100 relative group overflow-hidden">
                        <div class="flex justify-between items-start mb-6">
                            <h3 class="font-black uppercase text-sm tracking-[0.2em] text-gray-900">03.4 // Übermittlung in die USA</h3>
                            <x-icon name="scale" class="w-5 h-5 text-red-600" />
                        </div>
                        <div class="text-sm italic text-gray-600 space-y-4 leading-relaxed">
                            <p>Laravel Holdings Inc. und Cloudflare, Inc. haben ihren Sitz in den USA. Auch wenn die Website in Frankfurt am Main betrieben wird, lässt sich ein Zugriff aus den USA, etwa für Wartung und Support, nicht ausschließen. Beide Anbieter sind nach dem EU-US Data Privacy Framework zertifiziert (nachzulesen unter <a href="https://www.dataprivacyframework.gov" target="_blank" rel="noopener noreferrer" class="text-red-600 underline">dataprivacyframework.gov</a>); die Übermittlung stützt sich auf den Angemessenheitsbeschluss der EU-Kommission (Art. 45 DSGVO), zusätzlich auf die Standardvertragsklauseln der EU-Kommission (Art. 46 Abs. 2 lit. c DSGVO).</p>
                        </div>
                    </div>
                </section>

                <section class="space-y-12">
                    <div class="flex items-center gap-4">
                        <span class="text-red-600 font-black text-2xl italic tracking-tighter">04 //</span>
                        <h2 class="text-2xl md:text-3xl font-black text-gray-900 uppercase italic tracking-tighter">Cookies & Einwilligung</h2>
                    </div>
                    <div class="p-8 bg-gray-50 rounded-3xl border border-gray-100 relative group overflow-hidden">
                        <div class="flex justify-between items-start mb-6">
                            <h3 class="font-black uppercase text-sm tracking-[0.2em] text-gray-900">04.1 // Was auf Ihrem Gerät gespeichert wird</h3>
                            <x-icon name="shield-check" class="w-5 h-5 text-red-600" />
                        </div>
                        <div class="text-sm italic text-gray-600 space-y-4 leading-relaxed">
                            <ul class="list-disc pl-5 space-y-2">
                                <li><strong>user_consent</strong> (unsere Website, 1 Jahr): Ihre Auswahl im Cookie-Banner, damit wir nicht bei jedem Besuch erneut fragen. Technisch notwendig (§ 25 Abs. 2 Nr. 2 TDDDG).</li>
                                <li><strong>__cf_bm</strong> (Cloudflare, 30 Minuten) und <strong>_cfuvid</strong> (Cloudflare, bis zum Schließen des Browsers): Erkennung automatisierter Zugriffe und Begrenzung der Zugriffe pro Besucher. Technisch notwendig für den sicheren Betrieb (§ 25 Abs. 2 Nr. 2 TDDDG, Art. 6 Abs. 1 lit. f DSGVO).</li>
                                <li>Nur mit Ihrer Einwilligung: Cookies und Speichereinträge von Google reCAPTCHA (Abschnitt 03.3).</li>
                            </ul>
                            <p>Eigene Sitzungs-, Analyse-, Tracking- oder Werbe-Cookies setzt diese Website nicht.</p>
                        </div>
                    </div>
                    <div class="p-8 bg-gray-50 rounded-3xl border border-gray-100 relative group overflow-hidden">
                        <div class="flex justify-between items-start mb-6">
                            <h3 class="font-black uppercase text-sm tracking-[0.2em] text-gray-900">04.2 // Einwilligung widerrufen</h3>
                            <x-icon name="lock" class="w-5 h-5 text-red-600" />
                        </div>
                        <div class="text-sm italic text-gray-600 space-y-4 leading-relaxed">
                            <p>Ihre Einwilligung für reCAPTCHA und EmailJS ist freiwillig. Sie können sie jederzeit mit Wirkung für die Zukunft widerrufen, indem Sie unten auf jeder Seite „Cookie_Einstellungen“ öffnen und „Nur notwendige“ wählen (Art. 7 Abs. 3 DSGVO). Die Rechtmäßigkeit der bis dahin erfolgten Verarbeitung bleibt unberührt.</p>
                        </div>
                    </div>
                </section>

                <section class="space-y-12">
                    <div class="flex items-center gap-4">
                        <span class="text-red-600 font-black text-2xl italic tracking-tighter">05 //</span>
                        <h2 class="text-2xl md:text-3xl font-black text-gray-900 uppercase italic tracking-tighter">Ihre Rechte</h2>
                    </div>
                    <div class="p-8 bg-gray-50 rounded-3xl border border-gray-100 relative group overflow-hidden">
                        <div class="flex justify-between items-start mb-6">
                            <h3 class="font-black uppercase text-sm tracking-[0.2em] text-gray-900">05.1 // Betroffenenrechte</h3>
                            <x-icon name="user" class="w-5 h-5 text-red-600" />
                        </div>
                        <div class="text-sm italic text-gray-600 space-y-4 leading-relaxed">
                            <p>Sie haben gegenüber uns das Recht auf:</p>
                            <ul class="list-disc pl-5 space-y-2">
                                <li>Auskunft über Ihre gespeicherten Daten (Art. 15 DSGVO)</li>
                                <li>Berichtigung unrichtiger Daten (Art. 16 DSGVO)</li>
                                <li>Löschung (Art. 17 DSGVO), soweit keine Aufbewahrungspflicht besteht</li>
                                <li>Einschränkung der Verarbeitung (Art. 18 DSGVO)</li>
                                <li>Datenübertragbarkeit (Art. 20 DSGVO)</li>
                            </ul>
                            <p>Wenden Sie sich dazu formlos an info@velwebsolutions.de. Außerdem können Sie sich bei einer Datenschutz-Aufsichtsbehörde beschweren (Art. 77 DSGVO), zum Beispiel bei der für uns zuständigen: Landesbeauftragte für Datenschutz und Informationsfreiheit Nordrhein-Westfalen, Kavalleriestraße 2–4, 40213 Düsseldorf.</p>
                            <p>Eine automatisierte Entscheidungsfindung einschließlich Profiling findet nicht statt. Einen Datenschutzbeauftragten haben wir nicht benannt, weil wir dazu nicht verpflichtet sind.</p>
                        </div>
                    </div>
                    <div class="p-8 bg-white rounded-3xl border-2 border-red-600 relative overflow-hidden">
                        <h3 class="font-black uppercase text-sm tracking-[0.2em] text-gray-900 mb-6">05.2 // Widerspruchsrecht (Art. 21 DSGVO)</h3>
                        <p class="text-sm italic text-gray-700 leading-relaxed">
                            Verarbeiten wir Ihre Daten auf Grundlage unseres berechtigten Interesses (Art. 6 Abs. 1 lit. f DSGVO), können Sie dem aus Gründen, die sich aus Ihrer besonderen Situation ergeben, jederzeit widersprechen. Wir verarbeiten die Daten dann nicht mehr, es sei denn, wir können zwingende schutzwürdige Gründe nachweisen, die Ihre Interessen überwiegen, oder die Verarbeitung dient der Geltendmachung, Ausübung oder Verteidigung von Rechtsansprüchen. Ein formloser Hinweis an info@velwebsolutions.de genügt.
                        </p>
                    </div>
                </section>

                <section class="space-y-12">
                    <div class="flex items-center gap-4">
                        <span class="text-red-600 font-black text-2xl italic tracking-tighter">06 //</span>
                        <h2 class="text-2xl md:text-3xl font-black text-gray-900 uppercase italic tracking-tighter">Stand</h2>
                    </div>
                    <div class="p-8 bg-gray-50 rounded-3xl border border-gray-100 relative group overflow-hidden">
                        <div class="flex justify-between items-start mb-6">
                            <h3 class="font-black uppercase text-sm tracking-[0.2em] text-gray-900">06.1 // Änderungen</h3>
                            <x-icon name="info" class="w-5 h-5 text-red-600" />
                        </div>
                        <div class="text-sm italic text-gray-600 space-y-4 leading-relaxed">
                            <p>Diese Datenschutzerklärung hat den Stand Dezember 2026. Wir passen sie an, bevor wir Daten für einen neuen Zweck verarbeiten oder einen neuen Dienstleister einsetzen.</p>
                        </div>
                    </div>
                </section>

                <section class="border-t border-gray-100 pt-16">
                    <div class="flex flex-wrap gap-8 text-xs font-black uppercase tracking-widest italic text-gray-400">
                        <a href="/" class="hover:text-red-600 transition-colors">Startseite</a>
                        <a href="/impressum" class="hover:text-red-600 transition-colors">Impressum</a>
                        <a href="/kontakt" class="hover:text-red-600 transition-colors">Kontakt</a>
                    </div>
                </section>

            </div>
        </main>
    </div>
</x-layouts.guest>
