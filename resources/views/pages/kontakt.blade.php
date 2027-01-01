@php
    $company = config('company');
    $formConfig = ['action' => route('kontakt.store')];

    $notes = [
        'Erstanfragen bitte über das Formular oder per E-Mail. Telefonisch bin ich für Bestandskunden da.',
        'Das Erstgespräch ist kostenlos.',
        'Ein Projekt startet nach 100 % Vorkasse.',
        'Mein Angebot richtet sich ausschließlich an Unternehmen (§ 14 BGB).',
        'Die Zusammenarbeit läuft remote, deutschlandweit.',
    ];
@endphp

<x-layouts.guest
    title="Kontakt | VelWebSolutions"
    :description="'Kontakt zu '.$company['name'].': Das Erstgespräch ist kostenlos, Antwort '.$company['response_time'].'.'"
>
    <div x-data="contactForm(@js($formConfig))">
        <x-page-intro crumb="Kontakt" heading="Kontakt">
            <p class="lead">
                Schildern Sie mir kurz Ihr Vorhaben. Das Erstgespräch ist kostenlos, und ich antworte
                {{ $company['response_time'] }}.
            </p>
        </x-page-intro>

        <div class="wrap section grid gap-12 lg:grid-cols-[minmax(0,1fr)_22rem] lg:gap-16">
            <section class="min-w-0">
                <h2 class="h-section">Ihre Anfrage</h2>

                <div hidden :hidden="!sent" x-ref="success" tabindex="-1" role="status" class="mt-8 flex items-start gap-4 rounded-2xl bg-ok-soft p-6">
                    <span class="grid size-11 shrink-0 place-items-center rounded-full bg-ok text-canvas">
                        <x-icon name="check" class="size-6" />
                    </span>
                    <div>
                        <h3 class="h-item">Anfrage gesendet</h3>
                        <p class="mt-1">Ich melde mich {{ $company['response_time'] }}.</p>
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
                        <textarea id="contact-message" x-model="form.message" rows="5" placeholder="Beschreiben Sie Ihr Vorhaben" class="input" maxlength="5000" required x-bind:aria-invalid="errors.message ? 'true' : 'false'" aria-describedby="contact-message-error"></textarea>
                        <p id="contact-message-error" x-show="errors.message" x-cloak x-text="errors.message?.[0]" class="field-error"></p>
                    </div>

                    <button
                        type="submit"
                        class="btn btn-primary justify-self-stretch disabled:cursor-wait disabled:opacity-60 sm:justify-self-start"
                        x-bind:disabled="loading"
                        x-text="loading ? 'Wird gesendet …' : 'Anfrage absenden'"
                    >Anfrage absenden</button>

                    <p class="text-sm text-soft">* Pflichtfelder. Ihre Angaben nutze ich nur, um Ihre Anfrage zu beantworten (<a href="/datenschutz" class="link">Datenschutzerklärung</a>). Das Formular braucht JavaScript; ohne schreiben Sie mir einfach per E-Mail.</p>
                </form>
            </section>

            <aside class="grid content-start gap-10">
                <div class="border-t-4 border-tape pt-5">
                    <h2 class="h-item">Direkt erreichen</h2>
                    <dl class="mt-4 grid gap-4">
                        <div>
                            <dt class="text-sm text-soft">E-Mail</dt>
                            <dd><a href="mailto:{{ $company['email'] }}" class="link inline-flex min-h-8 items-center font-bold break-all">{{ $company['email'] }}</a></dd>
                        </div>
                        <div>
                            <dt class="text-sm text-soft">Telefon (Bestandskunden)</dt>
                            <dd><a href="tel:{{ $company['phone_link'] }}" class="link inline-flex min-h-8 items-center font-bold">{{ $company['phone'] }}</a></dd>
                        </div>
                        <div>
                            <dt class="text-sm text-soft">Anschrift</dt>
                            <dd>{{ $company['owner'] }}<br>{{ $company['street'] }}<br>{{ $company['zip'] }} {{ $company['town'] }}</dd>
                        </div>
                    </dl>
                </div>

                <div class="rounded-2xl bg-subtle p-6">
                    <h2 class="h-item">Gut zu wissen</h2>
                    <ul class="checks mt-4 text-[0.9375rem]">
                        @foreach ($notes as $note)
                            <li><x-icon name="check" /><span>{{ $note }}</span></li>
                        @endforeach
                    </ul>
                    <p class="mt-4"><a href="/preise" class="more-link">Preise und Ablauf</a></p>
                </div>
            </aside>
        </div>

        <div class="fixed inset-x-0 bottom-[calc(1rem+env(safe-area-inset-bottom))] z-50 mx-auto flex w-full max-w-md flex-col gap-3 px-4" role="status" aria-live="polite">
            <template x-for="toast in toasts" :key="toast.id">
                <div class="toast" x-bind:data-type="toast.type" x-text="toast.message"></div>
            </template>
        </div>
    </div>
</x-layouts.guest>
