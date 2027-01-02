@php
    use App\Faqs;
    use App\Pricing;
    use App\Seo;

    $company = config('company');
    $cheapest = Pricing::euro($company['packages'][0]['price']);

    $teaser = array_intersect_key(Faqs::all(), array_flip(['netto', 'zahlung', 'festpreis', 'dauer', 'eigentum']));
@endphp

<x-layouts.guest title="Websites für Handwerk und Mittelstand | VelWebSolutions" enquiry="#anfrage">
    <x-structured-data :data="[Seo::business(), Seo::website()]" />

    <div class="on-night overflow-x-clip">
        <div class="wrap grid gap-12 pt-8 pb-14 md:pt-14 md:pb-20 lg:grid-cols-2 lg:items-center lg:gap-14">
            <div>
                <h1 class="h-display">Websites für Handwerk und Mittelstand zum Festpreis</h1>
                <p class="lead mt-6">
                    Drei Pakete ab <span class="whitespace-nowrap">{{ $cheapest }} netto</span>, mit klarem Umfang und
                    Zeitplan. Ich entwickle Ihre Website selbst, mit Laravel und <span class="whitespace-nowrap">100&nbsp;% remote</span>.
                </p>
                <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:*:whitespace-nowrap lg:max-w-sm lg:flex-col xl:max-w-none xl:flex-row" data-cta-cover>
                    <a href="#anfrage" class="btn btn-light">Kostenloses Erstgespräch anfragen</a>
                    <a href="#preise" class="btn btn-secondary">Pakete ansehen</a>
                </div>
                <p class="mt-4 max-w-xl text-[0.9375rem] text-soft">
                    Angebot für Unternehmen, Preise zzgl. {{ $company['vat_percent'] }}&nbsp;% Umsatzsteuer. Bezahlt wird
                    {{ $company['payment_short'] }}. Antwort {{ $company['response_time'] }}.
                </p>
            </div>

            <x-mildcrowd-shots column priority class="mx-auto w-full max-w-2xl lg:max-w-none">
                Echte Screenshots aus Mildcrowd, meinem eigenen sozialen Netzwerk. Die Profile und Beiträge sind Beispiele.
                <a href="#mildcrowd" class="link font-bold">Mehr dazu</a>
            </x-mildcrowd-shots>
        </div>
    </div>

    <x-trust-band />

    <section id="preise" class="wrap section">
        <div class="max-w-3xl">
            <h2 class="h-section">Website-Pakete zum Festpreis</h2>
            <p class="lead mt-4">
                Sie wissen vor dem Start, was Ihre Website kostet und was drin ist. {{ $company['pace_short'] }}
            </p>
        </div>

        <x-packages class="mt-12" />

        <div class="mt-16 grid gap-6 lg:grid-cols-[minmax(0,4fr)_minmax(0,7fr)] lg:gap-16">
            <div>
                <h3 class="h-item">Bezahlt wird in drei Abschlägen</h3>
                <p class="mt-2 text-soft">Nie alles im Voraus: Erst wenn Sie die Website abnehmen, ist der letzte Teil fällig.</p>
            </div>
            <x-payment-plan class="self-center" />
        </div>

        <h3 class="h-section mt-20">Welches Paket passt?</h3>
        <x-package-finder class="mt-8" />

        <p class="mt-10"><a href="/preise" class="more-link">Pakete, Zahlung und Ablauf im Detail</a></p>
    </section>

    <x-care />

    <section class="wrap section">
        <h2 class="h-section">So entsteht Ihre Website</h2>

        <x-process class="mt-10 md:mt-14" />
    </section>

    <section class="on-night">
        <div class="wrap grid gap-10 pt-16 md:pt-24 lg:grid-cols-[minmax(0,5fr)_minmax(0,6fr)] lg:gap-16">
            <div class="lg:order-2 lg:self-center lg:pb-24">
                <h2 class="h-section">Sie sprechen direkt mit dem Entwickler</h2>
                <figure class="mt-6">
                    <blockquote class="text-xl leading-relaxed md:text-2xl">
                        <p>„Ich spreche Ihre Sprache, nicht die des Computers. Gemeinsam bauen wir Werkzeuge, die entlasten.“</p>
                    </blockquote>
                    <figcaption class="mt-5 text-soft">
                        <span class="block font-bold text-ink">{{ $company['owner'] }}</span>
                        {{ $company['degree'] }}, {{ $company['role'] }} aus {{ $company['town'] }}
                    </figcaption>
                </figure>
                <a href="/ueber-mich" class="btn btn-secondary mt-8">Mehr über mich</a>
            </div>

            <div class="self-end lg:order-1">
                <x-portrait sizes="(min-width: 1024px) 480px, calc(100vw - 40px)" class="mx-auto block aspect-square w-full max-w-md mask-[linear-gradient(to_right,transparent,#000_12%)] object-cover mix-blend-lighten lg:max-w-none" />
            </div>
        </div>
    </section>

    <x-mildcrowd id="mildcrowd" :pictures="false" />

    <section class="wrap section grid gap-10 lg:grid-cols-[minmax(0,4fr)_minmax(0,7fr)] lg:gap-16">
        <div>
            <h2 class="h-section">Häufige Fragen zu Preisen und Ablauf</h2>
            <p class="mt-4"><a href="/faq" class="more-link">Alle Fragen ansehen</a></p>
            <p><a href="/ratgeber/was-kostet-eine-website" class="more-link">Ratgeber: Was kostet eine Website?</a></p>
        </div>
        <div class="accordion border-t border-line">
            @foreach ($teaser as $faq)
                <details name="faq-start" class="border-b border-line">
                    <summary class="flex items-start justify-between gap-4 py-5">
                        <h3 class="h-item">{{ $faq['question'] }}</h3>
                        <x-icon name="plus" class="accordion-icon mt-0.5 size-5 shrink-0 text-accent-text" />
                    </summary>
                    <p class="max-w-2xl pb-6 whitespace-pre-line text-soft">{{ $faq['answer'] }}</p>
                </details>
            @endforeach
        </div>
    </section>

    <x-enquiry />
</x-layouts.guest>
