@php
    $usps = [
        ['title' => 'Stack Expertise', 'desc' => 'High-End Entwicklung mit <span class="text-ink font-bold">PHP/Laravel</span> & <span class="text-ink font-bold">JS/Vue.js</span>.'],
        ['title' => 'Academic Level', 'desc' => 'Fundierte Beratung durch <span class="text-ink font-bold">Bachelor of Science</span> Informatik.'],
        ['title' => 'Fast Lane', 'desc' => 'Projektstart <span class="text-ink font-bold">unmittelbar</span> nach Zahlungseingang (Vorkasse).'],
        ['title' => 'Remote Only', 'desc' => 'Effiziente digitale Kollaboration. Deutschlandweite Realisierung.'],
    ];

    $formConfig = ['action' => route('kontakt.store')];
@endphp

<x-layouts.guest title="Schnittstelle: Kontakt | VelWebSolutions">
    <div x-data="contactForm(@js($formConfig))">
        <x-page-intro crumb="Kontakt">
            <x-slot:heading>Starten wir den <br>Dialog.</x-slot:heading>
            <p class="lead">
                Professionelle Web-Lösungen erfordern präzise Kommunikation. Ich freue mich auf Ihre technische
                Herausforderung.
            </p>
            <p class="flex items-start gap-3">
                <span class="dot-ok mt-2"></span>
                <span><strong>Available for Remote Projects.</strong> <span class="text-soft">Antwort in der Regel innerhalb von 24 Stunden.</span></span>
            </p>
        </x-page-intro>

        <section class="border-y border-line bg-surface">
            <div class="wrap section grid gap-14 lg:grid-cols-[1.25fr_0.75fr] lg:gap-16">
                <div>
                    <h2 class="h-section">Projekt Briefing.</h2>

                    <div class="mt-7 space-y-3">
                        <p class="rounded-xl bg-canvas p-4">
                            <strong class="block">Workflow-Protokoll</strong>
                            Projektstarts erfolgen nach 100% Vorkasse. Dies garantiert die sofortige Reservierung Ihrer Kapazitäten.
                        </p>
                        <p class="rounded-xl bg-canvas p-4">
                            <strong class="block">Erstkontakt</strong>
                            Bitte nutzen Sie für Erstanfragen ausschließlich das Formular oder <span class="whitespace-nowrap">E-Mail</span>. Telefonischer Support erfolgt nach Projektstart.
                        </p>
                    </div>

                    <div hidden :hidden="!sent" x-ref="success" tabindex="-1" role="status" class="mt-8 flex items-start gap-4 rounded-2xl bg-ok-soft p-6">
                        <span class="grid size-11 shrink-0 place-items-center rounded-full bg-ok text-surface">
                            <x-icon name="check" class="size-6" />
                        </span>
                        <div>
                            <h3 class="h-item">Nachricht im System</h3>
                            <p class="mt-1">Ich melde mich in der Regel innerhalb von 24 Stunden.</p>
                        </div>
                    </div>

                    <form :hidden="sent" @submit.prevent="submit" class="mt-8 grid gap-5">
                        <input type="hidden" x-ref="startedAt" value="{{ Crypt::encryptString((string) now()->timestamp) }}">
                        {{-- Honeypot: hidden from people, bots fill it in. --}}
                        <div class="hidden" aria-hidden="true">
                            <label>Website <input type="text" x-model="form.website" tabindex="-1" autocomplete="off"></label>
                        </div>

                        <div>
                            <label for="contact-title" class="label">Betreff *</label>
                            <input id="contact-title" type="text" x-model="form.title" placeholder="Worum geht es?" class="input" maxlength="150" enterkeyhint="next" required x-bind:aria-invalid="errors.title ? 'true' : 'false'" aria-describedby="contact-title-error">
                            <p id="contact-title-error" x-show="errors.title" x-cloak x-text="errors.title?.[0]" class="field-error"></p>
                        </div>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label for="contact-name" class="label">Name *</label>
                                <input id="contact-name" type="text" x-model="form.name" placeholder="Ihr Name" class="input" maxlength="120" autocomplete="name" enterkeyhint="next" required x-bind:aria-invalid="errors.name ? 'true' : 'false'" aria-describedby="contact-name-error">
                                <p id="contact-name-error" x-show="errors.name" x-cloak x-text="errors.name?.[0]" class="field-error"></p>
                            </div>
                            <div>
                                <label for="contact-email" class="label">E-Mail *</label>
                                <input id="contact-email" type="email" x-model="form.email" placeholder="mail@beispiel.de" class="input" maxlength="190" autocomplete="email" enterkeyhint="next" required x-bind:aria-invalid="errors.email ? 'true' : 'false'" aria-describedby="contact-email-error">
                                <p id="contact-email-error" x-show="errors.email" x-cloak x-text="errors.email?.[0]" class="field-error"></p>
                            </div>
                        </div>

                        <div>
                            <label for="contact-message" class="label">Nachricht *</label>
                            <textarea id="contact-message" x-model="form.message" rows="5" placeholder="Beschreiben Sie Ihr Vorhaben..." class="input" maxlength="5000" required x-bind:aria-invalid="errors.message ? 'true' : 'false'" aria-describedby="contact-message-error"></textarea>
                            <p id="contact-message-error" x-show="errors.message" x-cloak x-text="errors.message?.[0]" class="field-error"></p>
                        </div>

                        <button
                            type="submit"
                            class="btn btn-primary min-h-14 text-lg disabled:cursor-wait disabled:opacity-60"
                            x-bind:disabled="loading"
                            x-text="loading ? 'Sende Daten...' : 'Anfrage absenden'"
                        >Anfrage absenden</button>

                        <p class="text-sm text-soft">* Pflichtfelder. Ihre Angaben nutzen wir nur, um Ihre Anfrage zu beantworten (<a href="/datenschutz" class="link">Datenschutzerklärung</a>). Das Formular braucht JavaScript; ohne schreiben Sie uns einfach per E-Mail.</p>
                    </form>
                </div>

                <aside>
                    <h2 class="h-section">Direkt Kontakt.</h2>

                    <ul class="mt-7 border-t border-line">
                        <li class="flex items-center gap-4 border-b border-line py-4">
                            <span class="icon-tile"><x-icon name="mail" class="size-5" /></span>
                            <span class="min-w-0">
                                <span class="block text-sm text-soft">E-Mail</span>
                                <a href="mailto:info@velwebsolutions.de" class="inline-flex min-h-8 items-center text-[clamp(1rem,4.8vw,1.125rem)] font-bold break-all hover:text-signal-text">info@velwebsolutions.de</a>
                            </span>
                        </li>
                        <li class="flex items-center gap-4 border-b border-line py-4">
                            <span class="icon-tile"><x-icon name="phone" class="size-5" /></span>
                            <span>
                                <span class="block text-sm text-soft">Mobilfunk (Bestandskunden)</span>
                                <a href="tel:+4917632544620" class="inline-flex min-h-8 items-center text-lg font-bold hover:text-signal-text">0176 32544620</a>
                            </span>
                        </li>
                    </ul>

                    <div class="mt-6 rounded-2xl border border-band-line bg-band p-6 text-band-ink">
                        <p class="text-sm text-band-soft">Diensteanbieter</p>
                        <h3 class="mt-1 text-2xl text-white">Tobias Kubina&nbsp;– VelWebSolutions</h3>
                        <p class="mt-1 text-sm text-band-soft">Einzelunternehmen | B.Sc. Informatik</p>
                        <address class="mt-4 not-italic">Gubener Str. 14<br>47829 Krefeld</address>
                    </div>
                </aside>
            </div>
        </section>

        <section class="wrap section">
            <h2 class="sr-only">So arbeite ich</h2>
            <ul class="grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($usps as $usp)
                    <li class="border-t-2 border-ink dark:border-ink/40 pt-4">
                        <h3 class="text-xl">{{ $usp['title'] }}</h3>
                        {{-- Trusted, hard-coded markup from the array above. --}}
                        <p class="mt-2 text-soft">{!! $usp['desc'] !!}</p>
                    </li>
                @endforeach
            </ul>
        </section>

        <div class="fixed inset-x-0 bottom-[calc(1rem+env(safe-area-inset-bottom))] z-50 mx-auto flex w-full max-w-md flex-col gap-3 px-4" role="status" aria-live="polite">
            <template x-for="toast in toasts" :key="toast.id">
                <div class="toast" x-bind:data-type="toast.type" x-text="toast.message"></div>
            </template>
        </div>
    </div>
</x-layouts.guest>
