@php
    $company = config('company');

    $notes = [
        'Erstanfragen bitte über das Formular oder per E-Mail. Telefonisch bin ich für Bestandskunden da.',
        'Das Erstgespräch ist kostenlos.',
        'Ein Projekt startet nach 100 % Vorkasse.',
        'Mein Angebot richtet sich ausschließlich an Unternehmen (§ 14 BGB).',
        "Ich arbeite 100\u{00A0}% remote, für Betriebe in ganz Deutschland.",
    ];
@endphp

<x-layouts.guest
    title="Kostenloses Erstgespräch anfragen | VelWebSolutions"
    :description="'Kontakt zu '.$company['name'].': Schildern Sie kurz Ihr Vorhaben. Das Erstgespräch ist kostenlos, Antwort '.$company['response_time'].'.'"
    :bar="false"
>
    <x-page-intro crumb="Kontakt" heading="Kostenloses Erstgespräch">
        <p class="lead">
            Schildern Sie mir kurz Ihr Software- oder Website-Projekt. Das Erstgespräch ist kostenlos, und ich antworte
            {{ $company['response_time'] }}.
        </p>
    </x-page-intro>

    <div class="wrap section grid gap-12 lg:grid-cols-[minmax(0,1fr)_22rem] lg:gap-16">
        <section class="min-w-0">
            <h2 class="h-section">Ihre Anfrage</h2>

            <x-enquiry-form class="mt-8" fresh />
        </section>

        <aside class="grid content-start gap-10">
            <div class="border-t-4 border-tape pt-5">
                <h2 class="h-item">Direkt erreichen</h2>
                <x-contact-person :email="false" class="mt-4" />
                <dl class="mt-5 grid gap-4">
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
</x-layouts.guest>
