@php
    use App\Seo;
    use App\ServicePages;

    $company = config('company');
    $page = ServicePages::find($key);

    $structuredData = [Seo::service($page['crumb'], $page['description']), Seo::business()];

@endphp

<x-layouts.guest :title="$page['title']" :description="$page['description']" enquiry="#anfrage">
    <x-structured-data :data="$structuredData" />

    <x-page-intro :crumb="$page['crumb']" :heading="$page['heading']" showcase>
        <p class="lead">{{ $page['lead'] }}</p>
        <div class="flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:*:whitespace-nowrap lg:max-w-sm lg:flex-col xl:max-w-none xl:flex-row" data-cta-cover>
            <a href="#anfrage" class="btn btn-light">Kostenloses Erstgespräch anfragen</a>
            @if ($page['packages'])
                <a href="#preise" class="btn btn-secondary">Preise ansehen</a>
            @else
                <a href="#rechner" class="btn btn-secondary">{{ $page['calculator'] ? 'Preis berechnen' : 'Zum Rechner' }}</a>
            @endif
        </div>

        <x-slot:aside>
            <x-dynamic-component :component="['erp' => 'app-preview', 'crm' => 'crm-preview', 'websites' => 'web-preview', 'app' => 'phone-preview'][$key]" />
        </x-slot:aside>
    </x-page-intro>

    <section class="wrap section">
        <h2 class="h-section">{{ $page['problemsHeading'] }}</h2>
        <ul class="mt-10 grid gap-8 md:grid-cols-3">
            @foreach ($page['problems'] as $title => $text)
                <li class="border-t-4 border-tape pt-5">
                    <h3 class="h-item">{{ $title }}</h3>
                    <p class="mt-2 text-soft">{{ $text }}</p>
                </li>
            @endforeach
        </ul>
    </section>

    <section class="border-y border-line bg-subtle">
        <div class="wrap section">
            <h2 class="h-section">{{ $page['partsHeading'] }}</h2>
            <ul class="mt-10 grid gap-x-16 border-t border-line-strong md:grid-cols-2">
                @foreach ($page['parts'] as $title => $text)
                    <li class="flex gap-3 border-b border-line-strong py-5">
                        <x-icon name="check" class="mt-1 size-5 shrink-0 text-accent-text" />
                        <div>
                            <h3 class="h-item">{{ $title }}</h3>
                            <p class="mt-1 text-soft">{{ $text }}</p>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    @if ($page['stages'])
        <section class="wrap section grid gap-10 lg:grid-cols-[minmax(0,4fr)_minmax(0,7fr)] lg:gap-16">
            <h2 class="h-section">Schritt für Schritt statt Großprojekt</h2>
            <div>
                <p class="lead">{{ $page['stages']['lead'] }}</p>
                <ol class="mt-8 border-t border-line">
                    @foreach ($page['stages']['steps'] as $title => $text)
                        <li class="flex gap-4 border-b border-line py-5">
                            <span class="grid size-9 shrink-0 place-items-center rounded-lg bg-accent-soft font-bold text-accent-text" aria-hidden="true">{{ $loop->iteration }}</span>
                            <div>
                                <h3 class="h-item">{{ $title }}</h3>
                                <p class="mt-1 text-soft">{{ $text }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>
    @endif

    @if ($key === 'app')
        <x-mildcrowd heading="Eine App von mir: Mildcrowd" :tinted="false" />
    @endif

    @if ($page['calculator'])
        <section id="rechner" class="wrap section border-t border-line">
            <h2 class="h-section">Was kostet eine App?</h2>
            <p class="lead mt-4">Der Preis richtet sich nach den Stunden. Wählen Sie ein Kontingent und sehen Sie, was herauskommt.</p>
            <x-price-calculator class="mt-10" :presets="false" :hint="false" />
        </section>
    @endif

    @if ($page['savings'])
        <section id="rechner" class="wrap section">
            <h2 class="h-section">Was kostet Sie die Handarbeit?</h2>
            <x-savings-calculator class="mt-10" />
        </section>
    @endif

    @if ($page['packages'])
        <section id="preise" class="wrap section">
            <h2 class="h-section">Website-Preise und Dauer</h2>
            <p class="lead mt-4">
                Drei Größen als Ausgangspunkt, gerechnet mit {{ \App\Pricing::euro($company['hourly_rate']) }} netto je Stunde.
                Den genauen Preis nennt das verbindliche Angebot.
            </p>
            <ul class="mt-10 grid gap-4 lg:grid-cols-3">
                @foreach ($company['packages'] as $package)
                    <li class="flex flex-col rounded-2xl border border-line-strong p-6">
                        <h3 class="h-item">{{ $package['name'] }}</h3>
                        <p class="text-soft">{{ $package['hours'] }} Stunden</p>
                        <p class="mt-4 text-3xl font-extrabold">ab {{ \App\Pricing::euro($package['price']) }}</p>
                        <p class="text-sm text-soft">netto, {{ \App\Pricing::euro(\App\Pricing::gross($package['price'])) }} brutto</p>
                        <x-weeks :from="$package['weeks'][0]" :to="$package['weeks'][1]" class="mt-5" />
                        <p class="mt-2 grow text-sm text-soft">Dauer {{ $package['duration'] }}</p>
                        <a href="/kontakt?stunden={{ $package['hours'] }}" class="btn btn-secondary mt-5">
                            <span>Anfragen<span class="sr-only"> zum Paket {{ $package['name'] }}</span></span>
                        </a>
                    </li>
                @endforeach
            </ul>
            <div class="mt-10 max-w-2xl border-t-4 border-tape pt-5">
                <h3 class="h-item">So plane ich Termine</h3>
                <p class="mt-2 text-soft">{{ $company['pace'] }}</p>
            </div>
            <h3 class="h-item mt-12">In jedem Paket</h3>
            <ul class="checks mt-5 gap-x-8 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($company['included'] as $point)
                    <li><x-icon name="check" /><span>{{ $point }}</span></li>
                @endforeach
            </ul>
            <p class="mt-8"><a href="/ratgeber/was-kostet-eine-website" class="more-link">Was kostet eine Website? Der Ratgeber dazu</a></p>
        </section>
    @endif

    <section @class(['border-y border-line bg-subtle' => $page['savings'] || $page['packages'] || $page['calculator']])>
        <div class="wrap section">
            <h2 class="h-section">{{ $page['compareHeading'] }}</h2>
            <div class="mt-10 grid gap-10 md:grid-cols-2 lg:gap-16">
                <div class="border-t-4 border-line-strong pt-5">
                    <h3 class="h-item">{{ $page['standardHeading'] }}</h3>
                    <ul class="checks mt-5">
                        @foreach ($page['standard'] as $point)
                            <li><x-icon name="check" /><span>{{ $point }}</span></li>
                        @endforeach
                    </ul>
                </div>
                <div class="border-t-4 border-tape pt-5">
                    <h3 class="h-item">Nach Maß lohnt sich, wenn</h3>
                    <ul class="checks mt-5">
                        @foreach ($page['custom'] as $point)
                            <li><x-icon name="check" /><span>{{ $point }}</span></li>
                        @endforeach
                    </ul>
                </div>
            </div>
            @unless ($page['packages'])
                <p class="mt-10"><a href="/ratgeber/individualsoftware-oder-standardsoftware" class="more-link">Individualsoftware oder Standardsoftware? Der Vergleich</a></p>
            @endunless
        </div>
    </section>

    <section class="wrap section grid gap-10 lg:grid-cols-[minmax(0,4fr)_minmax(0,7fr)] lg:gap-16">
        <h2 class="h-section">{{ $page['faqHeading'] }}</h2>
        <x-faq-list :faqs="$page['faqs']" />
    </section>

    <x-enquiry :topic="$page['topic']" heading="Sprechen wir über Ihr Vorhaben" />
</x-layouts.guest>
