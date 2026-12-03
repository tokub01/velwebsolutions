@php
    $baseUrl = 'https://velwebsolutions.de';
    $seoCategories = [
        [
            'label' => 'ERP & CRM Fokus',
            'prefix' => '/leistungen/',
            'slugs' => ['erp-entwicklung', 'crm-systeme', 'prozess-automatisierung', 'handwerk-digitalisierung', 'kmu-software', 'daten-souveraenitaet'],
        ],
    ];
@endphp

<footer class="bg-gray-900 border-t-8 border-red-600 pt-16 pb-12 text-white selection:bg-red-600 selection:text-white overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 grid grid-cols-1 lg:grid-cols-3 gap-12 lg:gap-24">

        <div class="space-y-6">
            <div class="flex items-center gap-4 group">
                <div class="bg-red-600 p-3 rounded-2xl group-hover:rotate-6 transition-transform shadow-lg shadow-red-900/20">
                    <x-icon name="laptop" class="h-7 w-7 text-white" />
                </div>
                <h3 class="text-2xl sm:text-3xl font-black italic uppercase tracking-tighter">
                    VelWeb<span class="text-red-600">Solutions</span>
                </h3>
            </div>
            <p class="text-gray-400 text-base sm:text-lg leading-relaxed italic font-medium max-w-md">
                Individuelle <span class="text-white">ERP- & CRM-Systeme</span> für Handwerk, Handel und Mittelstand.
                Ich mache Ihre tägliche Arbeit digitaler, einfacher und schneller.
            </p>
            <div class="flex gap-4">
                <a href="https://www.linkedin.com/in/tobias-kubina-9683a6199" target="_blank" class="p-4 bg-gray-800 rounded-2xl hover:bg-red-600 transition-all hover:-translate-y-1">
                    <x-icon name="linkedin" class="h-6 w-6 text-white" />
                </a>
                <a href="mailto:info@velwebsolutions.de" class="p-4 bg-gray-800 rounded-2xl hover:bg-red-600 transition-all hover:-translate-y-1">
                    <x-icon name="mail" class="h-6 w-6 text-white" />
                </a>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4 sm:gap-8 border-t border-gray-800 pt-10 lg:border-none lg:pt-0">
            <div class="space-y-6">
                <h4 class="text-[10px] font-black text-red-600 uppercase tracking-[0.3em] italic">// Menü</h4>
                <ul class="space-y-4">
                    <li><a href="/leistungen" class="footer-link">Was ich anbiete</a></li>
                    <li><a href="/ueber-mich" class="footer-link">Über mich</a></li>
                    <li><a href="/technologien" class="footer-link">Die Technik</a></li>
                </ul>
            </div>
            <div class="space-y-6">
                <h4 class="text-[10px] font-black text-red-600 uppercase tracking-[0.3em] italic">// Hilfe</h4>
                <ul class="space-y-4">
                    <li><a href="/faq" class="footer-link">Häufige Fragen</a></li>
                    <li><a href="/kontakt" class="footer-link">Kontakt</a></li>
                </ul>
            </div>
        </div>

        <div class="bg-gray-800/50 p-6 sm:p-10 rounded-[2.5rem] border border-gray-700/50 space-y-8 relative overflow-hidden">
            <div class="absolute top-0 right-0 p-6 opacity-5 pointer-events-none text-white">
                <x-icon name="send" class="w-20 h-20" />
            </div>
            <div>
                <h4 class="text-[10px] font-black text-red-600 uppercase tracking-[0.3em] mb-4 italic">// Direkter Draht</h4>
                <div class="space-y-4">
                    <a href="mailto:info@velwebsolutions.de"
                       class="text-[min(5.2vw,20px)] sm:text-xl font-black text-white hover:text-red-600 transition-colors block italic tracking-tighter uppercase whitespace-nowrap">
                        info@velwebsolutions.de
                    </a>
                    <p class="text-gray-400 font-medium text-[11px] tracking-tight italic leading-tight">
                        Antwort in der Regel <br>
                        innerhalb von 24 Stunden.
                    </p>
                </div>
            </div>
            <a href="/kontakt" class="block w-full py-5 bg-white text-gray-900 text-center rounded-2xl font-black uppercase tracking-widest hover:bg-red-600 hover:text-white transition-all italic shadow-xl text-sm">
                Beratung anfordern
            </a>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 mt-20">
        <details class="group border-t border-gray-800">
            <summary class="list-none py-6 cursor-pointer flex items-center justify-between text-gray-500 hover:text-red-600 transition-colors">
                <span class="text-[10px] font-black uppercase tracking-[0.3em] italic">Informationen für Suchmaschinen</span>
                <x-icon name="chevron-down" class="w-5 h-5 transition-transform group-open:rotate-180" />
            </summary>

            <div class="pb-10 space-y-12">
                @foreach ($seoCategories as $category)
                    <div class="space-y-4">
                        <h5 class="text-[9px] font-bold text-gray-700 uppercase tracking-[0.2em] border-b border-gray-800 pb-2">
                            {{ $category['label'] }}
                        </h5>
                        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-x-8 gap-y-3">
                            @foreach ($category['slugs'] as $slug)
                                <a
                                    href="{{ $baseUrl.$category['prefix'].$slug }}"
                                    class="text-[9px] text-gray-600 hover:text-white font-bold uppercase tracking-widest italic transition-colors truncate"
                                >
                                    {{ str_replace('-', '_', $slug) }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </details>
    </div>

    <div class="max-w-7xl mx-auto px-4 mt-12 pt-8 border-t border-gray-800 flex flex-col md:flex-row justify-between items-center gap-8">
        <p class="text-[10px] font-black text-gray-600 uppercase tracking-[0.2em] italic text-center md:text-left leading-relaxed">
            © {{ date('Y') }} Tobias Kubina // VelWebSolutions <br class="md:hidden">
            <span class="text-red-900/50 ml-2 hidden md:inline">|</span>
            Softwareentwicklung & Digitalisierung
        </p>
        <div class="flex flex-wrap justify-center gap-x-8 gap-y-4 items-center">
            <button
                x-data
                @click="$store.consent.open()"
                class="text-[10px] font-black text-gray-500 hover:text-red-600 uppercase tracking-[0.2em] italic transition-colors outline-hidden"
            >
                Cookie_Einstellungen
            </button>
            <a href="/impressum" class="text-[10px] font-black text-gray-500 hover:text-white uppercase tracking-[0.2em] italic">Impressum</a>
            <a href="/datenschutz" class="text-[10px] font-black text-gray-500 hover:text-white uppercase tracking-[0.2em] italic">Datenschutz</a>
        </div>
    </div>
</footer>
