@php
    use App\Pricing;
    use App\Seo;
    use App\ServicePages;

    $company = config('company');
    $heading = "Webdesign und Software\u{00AD}entwicklung in {$company['town']}";
    $pages = ServicePages::all();
    $rate = Pricing::euro($company['hourly_rate']);

    $title = 'Webdesign und Softwareentwicklung in Krefeld | VelWebSolutions';
    $description = 'Webdesign und Softwareentwicklung aus Krefeld, 100 % remote: Websites, Shops, Apps, ERP und CRM. Sie sprechen direkt mit dem Entwickler.';

    $faqs = [
        'Sitzen Sie in Krefeld?' => "Ja, {$company['name']} hat den Sitz in der {$company['street']}, {$company['zip']} {$company['town']}. Ich arbeite 100\u{00A0}% remote: Wir stimmen uns online ab, ein Termin vor Ort ist nicht nötig.",
        'Was kostet Webdesign bei Ihnen?' => "Eine Stunde kostet {$rate} netto. Eine Landing Page beginnt bei ".Pricing::euro($company['packages'][0]['price']).' netto, eine Business-Website bei '.Pricing::euro($company['packages'][1]['price']).' netto.',
        'Wie erreiche ich Sie?' => "Über das Formular oder per E-Mail; eine Antwort erhalten Sie {$company['response_time']}. Telefonisch bin ich für Bestandskunden da.",
    ];

@endphp

<x-layouts.guest :title="$title" :description="$description" enquiry="#anfrage">
    <x-structured-data :data="[Seo::business()]" />

    <x-page-intro crumb="Webdesign Krefeld" :heading="$heading">
        <p class="lead">
            Ich bin {{ $company['owner'] }}, Informatiker aus {{ $company['town'] }}. Websites, Shops, ERP und CRM entwickle ich
            ausschließlich mit Laravel, dazu Apps für iOS und Android, für Betriebe am Niederrhein und in ganz Deutschland, <span class="whitespace-nowrap">100&nbsp;% remote</span>.
        </p>
        <div class="flex flex-col gap-3 sm:flex-row sm:flex-wrap" data-cta-cover>
            <a href="#anfrage" class="btn btn-light">Kostenloses Erstgespräch anfragen</a>
            <a href="/preise" class="btn btn-secondary">Preise ansehen</a>
        </div>
    </x-page-intro>

    <section class="wrap section">
        <h2 class="h-section">Was ich für Betriebe in {{ $company['town'] }} baue</h2>
        <div class="mt-10 grid gap-x-8 gap-y-14 sm:grid-cols-2 xl:grid-cols-4">
            @foreach (['websites', 'erp', 'crm', 'app'] as $key)
                <article class="group relative flex flex-col">
                    <x-dynamic-component :component="'illustration.'.$pages[$key]['picture']" class="transition-shadow group-hover:shadow-xl group-hover:shadow-black/10" />
                    <h3 class="h-item mt-6">{{ ['websites' => 'Websites, Shops und Portale', 'app' => 'Apps für iOS und Android'][$key] ?? $pages[$key]['label'] }}</h3>
                    <p class="mt-2 grow text-soft">{{ $pages[$key]['lead'] }}</p>
                    <p class="mt-2"><a href="{{ $pages[$key]['path'] }}" class="more-link after:absolute after:inset-0">Mehr zu {{ ['websites' => 'Websites', 'app' => 'Apps'][$key] ?? $pages[$key]['label'] }}</a></p>
                </article>
            @endforeach
        </div>
    </section>

    <section class="on-night">
        <div class="wrap grid gap-10 pt-16 md:pt-24 lg:grid-cols-[minmax(0,5fr)_minmax(0,6fr)] lg:gap-16">
            <div class="lg:order-2 lg:self-center lg:pb-24">
                <h2 class="h-section">Ihr Entwickler aus {{ $company['town'] }} statt Agentur</h2>
                <p class="lead mt-4">
                    Sie sprechen mit der Person, die Ihre Software baut. Von der ersten Frage bis zum Support nach dem
                    Launch.
                </p>
                <ul class="checks mt-7">
                    <li><x-icon name="check" /><span>{{ $company['degree'] }}, {{ $company['role'] }}</span></li>
                    <li><x-icon name="check" /><span>100&nbsp;% remote, ohne Anfahrtskosten</span></li>
                    <li><x-icon name="check" /><span>Antwort {{ $company['response_time'] }}</span></li>
                    <li><x-icon name="check" /><span>Nutzungsrechte bei Ihnen, keine monatlichen Lizenzgebühren für meine Software</span></li>
                </ul>
                <a href="/ueber-mich" class="btn btn-secondary mt-8">Mehr über mich</a>
            </div>
            <div class="self-end lg:order-1">
                <x-portrait sizes="(min-width: 1024px) 480px, calc(100vw - 40px)" class="mx-auto block aspect-square w-full max-w-md mask-[linear-gradient(to_right,transparent,#000_12%)] object-cover mix-blend-lighten lg:max-w-none" />
            </div>
        </div>
    </section>

    <section class="wrap section grid gap-10 lg:grid-cols-[minmax(0,4fr)_minmax(0,7fr)] lg:gap-16">
        <h2 class="h-section">Fragen zu Webdesign in {{ $company['town'] }}</h2>
        <x-faq-list :faqs="$faqs" />
    </section>

    <x-enquiry heading="Aus Krefeld für Ihren Betrieb" />
</x-layouts.guest>
