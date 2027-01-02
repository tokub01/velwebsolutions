{{--
    The enquiry form with its confirmation and error messages. It posts JSON to our own server (ContactController).

    Without "topics" the subject is a text field, as on the contact page. With "topics" the visitor picks one with a
    tap instead. "fresh" is for pages that are never cached: they carry the timestamp of the spam check themselves,
    all others fetch it when the visitor starts filling in the form.

    Usage: <x-enquiry-form :topics="config('company.topics')" topic="Website-Pflege" />
--}}
@props(['topics' => null, 'topic' => null, 'fresh' => false])

@php
    $company = config('company');
    $state = [
        'action' => route('kontakt.store', absolute: false),
        'tokenUrl' => route('kontakt.token', absolute: false),
        'subject' => $topic ? 'Anfrage: '.$topic : '',
        'prefill' => $topics === null,
        // What the package buttons and the package finder may name in the address (?paket=…&pflege=1).
        'packages' => [
            ...array_column($company['packages'], 'name', 'key'),
            'individuell' => 'Website mit mehr als '.last($company['packages'])['pages'].' Seiten',
        ],
        'care' => $company['care']['name'],
    ];
    $message = $topics === null ? 'Beschreiben Sie Ihr Vorhaben' : 'Was möchten Sie verbessern? Ein paar Sätze reichen.';
    $button = $topics === null ? 'Anfrage absenden' : 'Kostenloses Erstgespräch anfragen';
@endphp

<div x-data="contactForm(@js($state))" {{ $attributes }}>
    <div hidden :hidden="!sent" x-ref="success" tabindex="-1" role="status" class="flex items-start gap-4 rounded-2xl bg-ok-soft p-6">
        <span class="grid size-11 shrink-0 place-items-center rounded-full bg-ok text-canvas">
            <x-icon name="check" class="size-6" />
        </span>
        <div>
            <h3 class="h-item">Anfrage gesendet</h3>
            <p class="mt-1">Ich melde mich {{ $company['response_time'] }}.</p>
        </div>
    </div>

    <form :hidden="sent" @submit.prevent="submit" x-on:focusin="prepare" class="grid gap-5">
        <input type="hidden" x-ref="startedAt" value="{{ $fresh ? Crypt::encryptString((string) now()->timestamp) : '' }}">
        {{-- Honeypot: hidden from people, bots fill it in. --}}
        <div class="hidden" aria-hidden="true">
            <label>Website <input type="text" x-model="form.website" tabindex="-1" autocomplete="off"></label>
        </div>

        @if ($topics === null)
            <div>
                <label for="contact-title" class="label">Betreff *</label>
                <input id="contact-title" type="text" x-model="form.title" placeholder="Worum geht es?" class="input" maxlength="150" enterkeyhint="next" required x-bind:aria-invalid="errors.title ? 'true' : 'false'" aria-describedby="contact-title-error">
                <p id="contact-title-error" x-show="errors.title" x-cloak x-text="errors.title?.[0]" class="field-error"></p>
            </div>
        @else
            <fieldset aria-describedby="contact-title-error">
                <legend class="label">Worum geht es? *</legend>
                <div class="flex flex-wrap gap-2">
                    @foreach ($topics as $option)
                        <label class="choice">
                            <input type="radio" name="topic" value="Anfrage: {{ $option }}" x-model="form.title" required x-bind:aria-invalid="errors.title ? 'true' : 'false'" @checked($option === $topic)>
                            <span>{{ $option }}</span>
                        </label>
                    @endforeach
                </div>
                <p id="contact-title-error" x-show="errors.title" x-cloak x-text="errors.title?.[0]" class="field-error"></p>
            </fieldset>
        @endif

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
            <textarea id="contact-message" x-model="form.message" rows="5" placeholder="{{ $message }}" class="input" maxlength="5000" required x-bind:aria-invalid="errors.message ? 'true' : 'false'" aria-describedby="contact-message-error"></textarea>
            <p id="contact-message-error" x-show="errors.message" x-cloak x-text="errors.message?.[0]" class="field-error"></p>
        </div>

        <button
            type="submit"
            @class(['btn btn-primary justify-self-stretch disabled:cursor-wait disabled:opacity-60', 'sm:justify-self-start' => $topics === null])
            x-bind:disabled="loading"
            x-text="loading ? 'Wird gesendet …' : @js($button)"
        >{{ $button }}</button>

        <p class="text-sm text-soft">* Pflichtfelder. Ihre Angaben nutze ich nur, um Ihre Anfrage zu beantworten (<a href="/datenschutz" class="link">Datenschutzerklärung</a>). Das Formular braucht JavaScript; ohne schreiben Sie mir einfach per E-Mail.</p>
    </form>

    <div class="fixed inset-x-0 bottom-[calc(1rem+env(safe-area-inset-bottom))] z-50 mx-auto flex w-full max-w-md flex-col gap-3 px-4" role="status" aria-live="polite">
        <template x-for="toast in toasts" :key="toast.id">
            <div class="toast" x-bind:data-type="toast.type" x-text="toast.message"></div>
        </template>
    </div>
</div>
