@php
    $company = config('company');

    $services = [
        [
            'id' => 'erp',
            'picture' => 'erp',
            'page' => ['/erp-software', 'Mehr zu ERP-Software'],
            'title' => 'ERP-Software',
            'heading' => 'ERP-Software nach Maß',
            'subline' => 'Enterprise Resource Planning',
            'description' => 'Ich überführe Ihre gewachsenen, oft analogen Prozesse in eine digitale Architektur, die mitwächst.',
            'points' => [
                'Komplexe Business-Logik mit automatisierten Workflows',
                'Schnittstellen nach dem API-First-Prinzip',
                'Performante Datenhaltung auch für große Datenmengen',
                'Rollen- und Rechtemanagement auf Enterprise-Niveau',
            ],
        ],
        [
            'id' => 'crm',
            'picture' => 'crm',
            'page' => ['/crm-software', 'Mehr zur CRM-Software'],
            'title' => 'CRM-Software',
            'heading' => 'CRM-Software nach Maß',
            'subline' => 'Customer Relationship Management',
            'description' => 'Keine reine Kundendatenbank, sondern ein Werkzeug für mehr Umsatz, mit automatisierten Abläufen und tiefen Integrationen.',
            'points' => [
                'Leads automatisiert gewinnen und nachverfolgen',
                'Payment und Billing anbinden, zum Beispiel Stripe',
                'Dokumente automatisch erstellen (PDF, DocuSign)',
                'Auswertungen und Prognosen (Predictive Analytics)',
            ],
        ],
        [
            'id' => 'websites',
            'picture' => 'web',
            'page' => ['/website-erstellen-lassen', 'Website erstellen lassen'],
            'title' => 'Websites, Shops und Portale',
            'heading' => 'Websites, Shops und Portale',
            'subline' => null,
            'description' => 'Maßgeschneidert mit Laravel entwickelt: schneller und mit weniger Angriffsfläche als ein überladenes Standard-CMS.',
            'points' => [
                'Landing Pages und Business-Websites',
                'Shops und Kundenportale',
                'Datenschutz von Anfang an mitgeplant',
                'Optimiert für Core Web Vitals und Suchmaschinen',
            ],
        ],
        [
            'id' => 'apps',
            'picture' => 'app',
            'page' => ['/app-entwickeln-lassen', 'App entwickeln lassen'],
            'title' => 'Apps für iOS und Android',
            'heading' => 'Apps für iOS und Android',
            'subline' => null,
            'description' => 'Native Apps für Ihr Team oder Ihre Kunden, dazu die Oberfläche am PC, mit Backend in Laravel und verbunden mit Ihrer Software.',
            'points' => [
                'iPhone mit Swift, Android mit Kotlin, dazu der PC',
                'Fotos, Unterschriften und Benachrichtigungen',
                'Anbindung an ERP, CRM und Schnittstellen',
                'Auf Wunsch Veröffentlichung im App Store und bei Google Play',
            ],
        ],
    ];

    $principles = [
        ['title' => 'Architektur zuerst', 'text' => 'Jedes System wird nach SOLID-Prinzipien und Domain-Driven Design entworfen, damit es langfristig wartbar bleibt.'],
        ['title' => 'Kein Vendor-Lock-in', 'text' => 'Die Nutzungsrechte gehen nach vollständiger Bezahlung auf Sie über, und Sie entscheiden, wo Ihre Daten liegen.'],
        ['title' => 'Skalierbarkeit', 'text' => 'Die Architektur hält Lastspitzen stand und lässt sich modular erweitern, ohne das Fundament zu sprengen.'],
        ['title' => 'Direkte Zusammenarbeit', 'text' => 'Kein Outsourcing. Software „Made in Krefeld“, von der Person, mit der Sie sprechen.'],
        ['title' => 'Praxiserfahrung', 'text' => 'Mitarbeit an Projekten mit großen Nutzerzahlen in produktiven Umgebungen mit hoher Last.'],
        ['title' => 'Full Stack', 'text' => 'Web und Server mit Laravel, Apps in Swift und Kotlin: alles aus einer Hand.'],
    ];

    $stack = [
        ['name' => 'Laravel', 'area' => 'Backend', 'text' => 'Das Rückgrat für komplexe Logik: skalierbar, sicher und mit Fokus auf Clean Architecture.'],
        ['name' => 'Vue.js', 'area' => 'Frontend', 'text' => 'Reaktive Oberflächen mit der Composition API, mit Inertia.js direkt in Laravel eingebunden.'],
        ['name' => 'Swift', 'area' => 'iPhone', 'text' => 'Native Apps für iOS mit SwiftUI.'],
        ['name' => 'Kotlin', 'area' => 'Android', 'text' => 'Native Apps für Android mit Jetpack Compose.'],
        ['name' => 'Tailwind CSS', 'area' => 'Design', 'text' => 'Responsive Layouts und schlanke Stylesheets für schnelle Ladezeiten.'],
        ['name' => 'PostgreSQL', 'area' => 'Datenbank', 'text' => 'Datenintegrität und Performance für anspruchsvolle Anwendungen.'],
        ['name' => 'Docker', 'area' => 'Betrieb', 'text' => 'Identische Umgebungen von der Entwicklung bis in die Cloud.'],
        ['name' => 'GitHub Actions', 'area' => 'Qualität', 'text' => 'Automatisierte Tests und Quality Gates vor jedem Release.'],
    ];

    $tools = ['Livewire', 'Redis', 'Vite', 'Inertia.js', 'Alpine.js', 'AWS', 'Postman'];

    $heading = "Software\u{00AD}entwicklung, Websites und Apps";

    $rules = [
        'Single Responsibility' => 'Jede Komponente hat genau eine Aufgabe.',
        'Test-Driven Development' => 'Code gilt erst mit automatisierten Tests als stabil.',
        'Security First' => 'Schutz vor SQL-Injection, XSS und CSRF gehört zum Standard.',
    ];
@endphp

<x-layouts.guest
    title="Softwareentwicklung, Websites und Apps | VelWebSolutions"
    description="ERP, CRM, Websites, Shops und Apps für iOS und Android, dazu Wartung: Web und Server mit Laravel, 100 % remote aus Krefeld für ganz Deutschland."
>
    <x-page-intro crumb="Leistungen" :heading="$heading">
        <p class="lead">
            Softwareentwicklung für Unternehmen, die über Standardlösungen hinausgewachsen sind: ERP- und CRM-Systeme,
            Websites, Portale und Apps nach Maß.
        </p>
        <p>Was das kostet, steht auf der <a href="/preise" class="link">Seite mit Preisen und Ablauf</a>.</p>
        <nav aria-label="Auf dieser Seite">
            <ul class="flex flex-wrap gap-2">
                @foreach ([...array_column($services, 'title', 'id'), 'support' => 'Wartung und Support', 'technik' => 'Technik'] as $id => $label)
                    <li><a href="#{{ $id }}" class="btn btn-secondary btn-sm">{{ $label }}</a></li>
                @endforeach
            </ul>
        </nav>
    </x-page-intro>

    {{-- The three kinds of software, picture and text changing sides. --}}
    @foreach ($services as $service)
        <section id="{{ $service['id'] }}" @class(['border-y border-line bg-subtle' => $loop->even])>
            <div class="wrap section grid gap-10 lg:grid-cols-2 lg:items-center lg:gap-16">
                {{-- The same stage as in the opening of the home page: software on the dark blue. --}}
                <div @class(['w-full rounded-3xl bg-night p-5 sm:p-10', 'lg:order-2' => $loop->even])>
                    <x-dynamic-component :component="'illustration.'.$service['picture']" class="mx-auto max-w-md" />
                </div>
                <div @class(['lg:order-1' => $loop->even])>
                    <h2 class="h-section">{{ $service['heading'] }}</h2>
                    @if ($service['subline'])
                        <p class="mt-2 text-soft">{{ $service['subline'] }}</p>
                    @endif
                    <p class="lead mt-4">{{ $service['description'] }}</p>
                    <ul class="checks mt-7">
                        @foreach ($service['points'] as $point)
                            <li><x-icon name="check" /><span>{{ $point }}</span></li>
                        @endforeach
                    </ul>
                    <p class="mt-6"><a href="{{ $service['page'][0] }}" class="more-link">{{ $service['page'][1] }}</a></p>
                </div>
            </div>
        </section>
    @endforeach

    <section id="support" class="on-night">
        <div class="wrap section grid gap-10 lg:grid-cols-2 lg:gap-16">
            <div>
                <h2 class="h-section">Wartung und Support für Ihre Software</h2>
                <p class="lead mt-4">
                    Auch nach dem Launch bleibe ich Ihr Ansprechpartner. Eine Rückmeldung erhalten Sie
                    {{ $company['response_time'] }}, bei kritischen Fehlern reagiere ich umgehend.
                </p>
            </div>
            <ul class="border-t border-line">
                @foreach ($company['support'] as $point)
                    <li class="flex items-start gap-3 border-b border-line py-4">
                        <x-icon name="check" class="mt-0.5 size-5 shrink-0 text-[#ffc736]" />
                        <span>{{ $point }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    <section class="wrap section">
        <h2 class="h-section">So entwickle ich Ihre Software</h2>
        <dl class="mt-10 grid gap-x-16 border-t border-line md:grid-cols-2">
            @foreach ($principles as $principle)
                <div class="border-b border-line py-6">
                    <dt class="h-item font-bold">{{ $principle['title'] }}</dt>
                    <dd class="mt-2 text-soft">{{ $principle['text'] }}</dd>
                </div>
            @endforeach
        </dl>
    </section>

    <section id="technik" class="border-t border-line bg-subtle">
        <div class="wrap section">
            <h2 class="h-section">Technik: Laravel, Swift und Kotlin</h2>
            <p class="lead mt-4">Web und Server baue ich ausschließlich mit Laravel und den Werkzeugen aus seinem Umfeld, Apps nativ mit Swift und Kotlin. WordPress-Seiten entwickle ich bewusst nicht.</p>

            <ul class="mt-10 border-t border-line-strong">
                @foreach ($stack as $tech)
                    <li class="grid gap-x-8 gap-y-1 border-b border-line-strong py-5 md:grid-cols-[14rem_8rem_1fr] md:items-baseline">
                        <h3 class="h-item">{{ $tech['name'] }}</h3>
                        <p class="text-sm font-bold text-accent-text">{{ $tech['area'] }}</p>
                        <p class="text-soft">{{ $tech['text'] }}</p>
                    </li>
                @endforeach
            </ul>

            <div class="mt-12 grid gap-12 lg:grid-cols-2 lg:gap-16">
                <div>
                    <h3 class="h-item">Weitere Werkzeuge</h3>
                    <ul class="mt-4 flex flex-wrap gap-2">
                        @foreach ($tools as $tool)
                            <li class="rounded-lg border border-line-strong bg-surface px-3.5 py-2 text-[0.9375rem] font-bold">{{ $tool }}</li>
                        @endforeach
                    </ul>
                </div>
                <div>
                    <h3 class="h-item">Grundsätze im Code</h3>
                    <dl class="mt-4 border-t border-line-strong">
                        @foreach ($rules as $name => $text)
                            <div class="grid gap-1 border-b border-line-strong py-4 sm:grid-cols-[14rem_1fr] sm:gap-6">
                                <dt class="font-bold">{{ $name }}</dt>
                                <dd class="text-soft">{{ $text }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </div>
            </div>
        </div>
    </section>

    <x-cta />
</x-layouts.guest>
