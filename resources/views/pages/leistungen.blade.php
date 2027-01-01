@php
    $company = config('company');

    $services = [
        [
            'id' => 'erp',
            'title' => 'ERP-Systeme',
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
            'title' => 'CRM-Systeme',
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
            'title' => 'Websites, Shops und Portale',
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
            'id' => 'support',
            'title' => 'Wartung und Support',
            'subline' => null,
            'description' => 'Auch nach dem Launch bleibe ich Ihr Ansprechpartner. Eine Rückmeldung erhalten Sie '.$company['response_time'].', bei kritischen Fehlern reagiere ich umgehend.',
            'points' => $company['support'],
        ],
    ];

    $principles = [
        ['title' => 'Architektur zuerst', 'text' => 'Jedes System wird nach SOLID-Prinzipien und Domain-Driven Design entworfen, damit es langfristig wartbar bleibt.'],
        ['title' => 'Kein Vendor-Lock-in', 'text' => 'Die Nutzungsrechte gehen nach vollständiger Bezahlung auf Sie über, und Sie entscheiden, wo Ihre Daten liegen.'],
        ['title' => 'Skalierbarkeit', 'text' => 'Die Architektur hält Lastspitzen stand und lässt sich modular erweitern, ohne das Fundament zu sprengen.'],
        ['title' => 'Direkte Zusammenarbeit', 'text' => 'Kein Outsourcing. Software „Made in Krefeld“, von der Person, mit der Sie sprechen.'],
        ['title' => 'Praxiserfahrung', 'text' => 'Mitarbeit an Projekten mit großen Nutzerzahlen in produktiven Umgebungen mit hoher Last.'],
        ['title' => 'Full Stack', 'text' => 'Backend mit PHP und Laravel, Oberflächen mit Vue.js: alles aus einer Hand.'],
    ];

    $stack = [
        ['name' => 'Laravel', 'area' => 'Backend', 'text' => 'Das Rückgrat für komplexe Logik: skalierbar, sicher und mit Fokus auf Clean Architecture.'],
        ['name' => 'Vue.js', 'area' => 'Frontend', 'text' => 'Reaktive Oberflächen mit der Composition API, bei Bedarf mit Nuxt.'],
        ['name' => 'Tailwind CSS', 'area' => 'Design', 'text' => 'Responsive Layouts und schlanke Stylesheets für schnelle Ladezeiten.'],
        ['name' => 'PostgreSQL', 'area' => 'Datenbank', 'text' => 'Datenintegrität und Performance für anspruchsvolle Anwendungen.'],
        ['name' => 'Docker', 'area' => 'Betrieb', 'text' => 'Identische Umgebungen von der Entwicklung bis in die Cloud.'],
        ['name' => 'GitHub Actions', 'area' => 'Qualität', 'text' => 'Automatisierte Tests und Quality Gates vor jedem Release.'],
    ];

    $tools = ['Redis', 'Vite', 'Inertia.js', 'Alpine.js', 'AWS', 'Postman'];

    $rules = [
        'Single Responsibility' => 'Jede Komponente hat genau eine Aufgabe.',
        'Test-Driven Development' => 'Code gilt erst mit automatisierten Tests als stabil.',
        'Security First' => 'Schutz vor SQL-Injection, XSS und CSRF gehört zum Standard.',
    ];
@endphp

<x-layouts.guest
    title="Leistungen | VelWebSolutions"
    description="ERP- und CRM-Systeme, Websites, Shops und Portale, Wartung und Support. Entwickelt mit Laravel und Vue.js."
>
    <x-page-intro crumb="Leistungen" heading="Leistungen">
        <p class="lead">
            Maßgeschneiderte ERP- und CRM-Systeme, Websites und Portale für Unternehmen, die über Standardlösungen
            hinausgewachsen sind.
        </p>
        <nav aria-label="Auf dieser Seite">
            <ul class="flex flex-wrap gap-2">
                @foreach ([...array_column($services, 'title', 'id'), 'technik' => 'Technik'] as $id => $label)
                    <li><a href="#{{ $id }}" class="btn btn-secondary btn-sm">{{ $label }}</a></li>
                @endforeach
            </ul>
        </nav>
    </x-page-intro>

    <div class="wrap">
        @foreach ($services as $service)
            <section id="{{ $service['id'] }}" class="register border-b border-line py-12 md:py-16">
                <div>
                    <h2 class="h-section">{{ $service['title'] }}</h2>
                    @if ($service['subline'])
                        <p class="mt-2 text-soft">{{ $service['subline'] }}</p>
                    @endif
                </div>
                <div>
                    <p class="max-w-2xl text-lg">{{ $service['description'] }}</p>
                    <ul class="checks mt-7 gap-x-8 sm:grid-cols-2">
                        @foreach ($service['points'] as $point)
                            <li><x-icon name="check" /><span>{{ $point }}</span></li>
                        @endforeach
                    </ul>
                </div>
            </section>
        @endforeach
    </div>

    <section class="border-b border-line bg-subtle">
        <div class="wrap section">
            <h2 class="h-section">Arbeitsweise</h2>
            <ul class="mt-8 grid gap-4 sm:grid-cols-2 md:mt-10 lg:grid-cols-3 lg:gap-5">
                @foreach ($principles as $principle)
                    <li class="tile">
                        <h3 class="h-item">{{ $principle['title'] }}</h3>
                        <p class="mt-2 text-soft">{{ $principle['text'] }}</p>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    <section id="technik" class="wrap section register">
        <div>
            <h2 class="h-section">Technik</h2>
            <p class="mt-4 text-soft">Bewährte, aktuelle Werkzeuge. WordPress-Seiten entwickle ich bewusst nicht.</p>
        </div>
        <div>
            <ul class="grid gap-x-8 sm:grid-cols-2">
                @foreach ($stack as $tech)
                    <li class="border-t border-line py-5">
                        <div class="flex items-baseline justify-between gap-4">
                            <h3 class="h-item">{{ $tech['name'] }}</h3>
                            <p class="text-sm text-soft">{{ $tech['area'] }}</p>
                        </div>
                        <p class="mt-2 text-soft">{{ $tech['text'] }}</p>
                    </li>
                @endforeach
            </ul>

            <h3 class="h-item mt-8">Weitere Werkzeuge</h3>
            <ul class="mt-4 flex flex-wrap gap-2">
                @foreach ($tools as $tool)
                    <li class="rounded-md border border-line bg-subtle px-3 py-1.5 text-[0.9375rem] font-medium">{{ $tool }}</li>
                @endforeach
            </ul>

            <h3 class="h-item mt-10">Grundsätze im Code</h3>
            <dl class="mt-4 border-t border-line">
                @foreach ($rules as $name => $text)
                    <div class="grid gap-1 border-b border-line py-4 sm:grid-cols-[15rem_1fr] sm:gap-6">
                        <dt class="font-semibold">{{ $name }}</dt>
                        <dd class="text-soft">{{ $text }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </section>

    <div class="border-t border-line">
        <x-cta />
    </div>
</x-layouts.guest>
