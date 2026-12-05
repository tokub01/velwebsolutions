<div
    x-data="cookieBanner"
    x-show="$store.consent.visible"
    x-cloak
    x-transition:enter="transition-all duration-600 ease-[cubic-bezier(0.34,1.56,0.64,1)]"
    x-transition:enter-start="opacity-0 translate-y-[100px] scale-95"
    x-transition:enter-end="opacity-100 translate-y-0 scale-100"
    x-transition:leave="transition-all duration-600 ease-[cubic-bezier(0.34,1.56,0.64,1)]"
    x-transition:leave-start="opacity-100 translate-y-0 scale-100"
    x-transition:leave-end="opacity-0 translate-y-[100px] scale-95"
    class="fixed inset-0 z-[9999] flex items-end justify-center p-6 sm:p-10 pointer-events-none"
>
    <div class="fixed inset-0 bg-gray-900/60 backdrop-blur-xs pointer-events-auto"></div>

    <div class="relative w-full max-w-2xl bg-white rounded-[3rem] shadow-2xl border border-gray-100 p-8 md:p-12 pointer-events-auto overflow-hidden">
        <div class="absolute top-0 left-0 w-full h-2 bg-linear-to-r from-red-600 to-red-400"></div>

        <div class="mb-8">
            <div class="text-[10px] font-black text-red-600 uppercase tracking-[0.3em] mb-4 italic">
                // Privacy_Control_Panel
            </div>
            <h2 class="text-3xl md:text-5xl font-black uppercase italic tracking-tighter leading-none mb-6 text-gray-900">
                Datenschutz & <br/><span class="text-red-600">Einwilligung.</span>
            </h2>
            <p class="text-gray-500 italic font-medium leading-relaxed">
                Für das Kontaktformular nutzen wir zwei Dienste von Drittanbietern: Google reCAPTCHA schützt es vor Spam, EmailJS stellt Ihre Nachricht zu. Dabei werden Daten auch in die USA übermittelt. Beides laden wir nur mit Ihrer Einwilligung; ohne sie erreichen Sie uns per E-Mail. Sie können Ihre Wahl jederzeit unter „Cookie_Einstellungen“ ändern. Mehr in der <a href="/datenschutz" class="text-red-600 underline">Datenschutzerklärung</a> · <a href="/impressum" class="text-red-600 underline">Impressum</a>.
            </p>
        </div>

        <div class="space-y-4 mb-10">
            <div class="flex items-center justify-between p-6 bg-gray-50 rounded-3xl border border-gray-100">
                <div>
                    <h4 class="font-black uppercase italic text-sm tracking-tight text-gray-900">System-Kern</h4>
                    <p class="text-[10px] text-gray-400 font-bold uppercase italic">Ihre Auswahl & Bot-Schutz (immer aktiv)</p>
                </div>
                <div class="w-12 h-6 bg-red-600 rounded-full relative opacity-50 cursor-not-allowed">
                    <div class="absolute right-1 top-1 w-4 h-4 bg-white rounded-full"></div>
                </div>
            </div>

            <label
                class="flex items-center justify-between p-6 rounded-3xl border-2 transition-all cursor-pointer group"
                x-bind:class="analyticsAccepted ? 'border-red-600 bg-red-50' : 'border-gray-100 bg-white hover:border-gray-200'"
            >
                <div>
                    <h4 class="font-black uppercase italic text-sm tracking-tight" x-bind:class="analyticsAccepted ? 'text-red-600' : 'text-gray-900'">
                        Security & Kontakt
                    </h4>
                    <p class="text-[10px] text-gray-400 font-bold uppercase italic">Aktiviert reCAPTCHA & EmailJS (Datenübermittlung in die USA)</p>
                </div>
                <input type="checkbox" x-model="analyticsAccepted" class="hidden" />
                <div class="w-12 h-6 rounded-full relative transition-colors" x-bind:class="analyticsAccepted ? 'bg-red-600' : 'bg-gray-200'">
                    <div class="absolute top-1 w-4 h-4 bg-white rounded-full transition-all shadow-xs" x-bind:class="analyticsAccepted ? 'right-1' : 'left-1'"></div>
                </div>
            </label>
        </div>

        {{-- Accepting and refusing sit side by side with the same weight (no nudging towards consent). --}}
        <div class="flex flex-col sm:flex-row gap-4">
            <button
                @click="acceptAll"
                class="flex-1 bg-gray-900 text-white font-black py-6 rounded-2xl uppercase italic tracking-widest hover:bg-red-600 transition-all text-sm shadow-xl active:scale-95"
            >
                Alle akzeptieren
            </button>
            <button
                @click="declineAll"
                class="flex-1 bg-gray-900 text-white font-black py-6 rounded-2xl uppercase italic tracking-widest hover:bg-red-600 transition-all text-sm shadow-xl active:scale-95"
            >
                Nur notwendige
            </button>
        </div>
        <button
            @click="saveSelection"
            class="mt-4 w-full border-2 border-gray-200 text-gray-900 font-black py-4 rounded-2xl uppercase italic tracking-widest hover:border-gray-900 transition-all text-xs active:scale-95"
        >
            Auswahl speichern
        </button>
    </div>
</div>
