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
                        <h2 class="text-2xl md:text-3xl font-black text-gray-900 uppercase italic tracking-tighter">Technologische Basis</h2>
                    </div>
                    <div class="text-sm md:text-base italic text-gray-700 leading-relaxed space-y-4">
                        <p>
                            Diese Website wurde mit dem PHP-Framework <strong>Laravel</strong> entwickelt. Die Seiten werden serverseitig erzeugt, interaktive Elemente (Navigation, FAQ, Kontaktformular) laufen über <strong>Alpine.js</strong> im Browser. Das Design-System basiert auf <strong>Tailwind CSS</strong>. Die Website setzt keine eigenen Session- oder Tracking-Cookies; gespeichert wird lediglich Ihre Auswahl im Cookie-Banner.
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
                            <p>Standort: Die Website wird in der Region Frankfurt am Main (Deutschland) auf Infrastruktur von Amazon Web Services (AWS) betrieben. Beim Aufruf verarbeitet der Hoster technisch notwendige Verbindungsdaten (z. B. IP-Adresse, Zeitpunkt, aufgerufene Seite) zur Auslieferung und Absicherung der Website (Art. 6 Abs. 1 lit. f DSGVO).</p>
                            <p>Rechtliches: Die Auftragsverarbeitung nach Art. 28 DSGVO ist über das Data Processing Agreement von Laravel geregelt, das Bestandteil der Nutzungsbedingungen ist. Da der Betreiber ein US-Unternehmen ist, kann ein Zugriff aus den USA nicht ausgeschlossen werden; dieser ist durch das EU-U.S. Data Privacy Framework sowie EU-Standardvertragsklauseln (SCC) abgesichert.</p>
                            <p>Fehler- und Leistungsüberwachung: Mit Laravel Nightwatch, einem Dienst desselben Anbieters, erfassen wir Fehler sowie bei einer zufälligen Auswahl von Seitenaufrufen aufgerufene Adresse, Dauer und Statuscode, ohne Ihre IP-Adresse. Die Daten liegen in Frankfurt am Main und werden nach 14 Tagen gelöscht (Art. 6 Abs. 1 lit. f DSGVO, berechtigtes Interesse an einem fehlerfreien Betrieb).</p>
                            <p>Link: <a href="https://laravel.com/legal/privacy" target="_blank" class="text-red-600 underline">Laravel Datenschutzerklärung</a></p>
                        </div>
                    </div>

                    <div class="p-8 bg-gray-50 rounded-3xl border border-gray-100 relative group overflow-hidden">
                        <div class="flex justify-between items-start mb-6">
                            <h3 class="font-black uppercase text-sm tracking-[0.2em] text-gray-900">03.2 // Mail-API (EmailJS)</h3>
                            <x-icon name="mail" class="w-5 h-5 text-red-600" />
                        </div>
                        <div class="text-sm italic text-gray-600 space-y-4 leading-relaxed">
                            <p>Betreiber: <strong>EmailJS.com</strong> (gBridge s.r.o.), Loretánské náměstí 109/3, 118 00 Prag, Tschechien.</p>
                            <p>Details: Übermittlung der Formulardaten zur E-Mail-Zustellung. Absicherung durch EU-Standardvertragsklauseln (SCC).</p>
                            <p>Link: <a href="https://www.emailjs.com/legal/privacy-policy/" target="_blank" class="text-red-600 underline">EmailJS Privacy Policy</a></p>
                        </div>
                    </div>

                    <div class="p-8 bg-gray-50 rounded-3xl border border-gray-100 relative group overflow-hidden">
                        <div class="flex justify-between items-start mb-6">
                            <h3 class="font-black uppercase text-sm tracking-[0.2em] text-gray-900">03.3 // Security (reCAPTCHA)</h3>
                            <x-icon name="lock" class="w-5 h-5 text-red-600" />
                        </div>
                        <div class="text-sm italic text-gray-600 space-y-4 leading-relaxed">
                            <p>Betreiber: <strong>Google Ireland Ltd.</strong>, Gordon House, Barrow Street, Dublin 4, Irland.</p>
                            <p>Zweck: Missbrauchsschutz der Formulare. Das Skript wird erst nach expliziter Einwilligung im Cookie-Banner geladen.</p>
                            <p>Link: <a href="https://policies.google.com/terms?hl=de" target="_blank" class="text-red-600 underline">Google Nutzungsbedingungen</a></p>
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
