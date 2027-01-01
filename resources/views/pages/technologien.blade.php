@php
    $stack = [
        ['name' => 'Laravel 12', 'type' => 'Backend', 'icon' => 'layers', 'description' => 'Das Rückgrat für komplexe Logik. Skalierbar, sicher und mit einem Fokus auf Clean Architecture.', 'tags' => ['PHP 8.4', 'Eloquent', 'Security']],
        ['name' => 'Vue.js 3', 'type' => 'Frontend', 'icon' => 'zap', 'description' => 'Hochreaktive Interfaces durch die Composition API. Maximale Performance für die User Experience.', 'tags' => ['Vite', 'Pinia', 'Nuxt 3']],
        ['name' => 'Tailwind CSS', 'type' => 'Design', 'icon' => 'pen-tool', 'description' => 'Utility-First Framework für extrem schnelle Ladezeiten und pixelperfekte, responsive Layouts.', 'tags' => ['v4', 'Responsive', 'Atomic']],
        ['name' => 'Docker', 'type' => 'DevOps', 'icon' => 'container', 'description' => 'Containerisierung sorgt für identische Umgebungen von der Entwicklung bis zur Cloud-Infrastruktur.', 'tags' => ['Stability', 'Scaling', 'CI/CD']],
        ['name' => 'PostgreSQL', 'type' => 'Database', 'icon' => 'database', 'description' => 'Höchste Datenintegrität und Performance für anspruchsvolle Enterprise-Anwendungen.', 'tags' => ['ACID', 'Indexing', 'Reliable']],
        ['name' => 'GitHub Actions', 'type' => 'Workflow', 'icon' => 'rocket', 'description' => 'Automatisierte Tests und Quality-Gates vor jedem Release. Deployment per Knopfdruck.', 'tags' => ['Automated', 'DevOps', 'Quality']],
    ];

    $principles = [
        ['title' => 'Single Responsibility', 'desc' => 'Jede Komponente tut genau eine Sache – und die perfekt.'],
        ['title' => 'Test-Driven Development', 'desc' => 'Code wird erst nach automatisierten Tests als stabil markiert.'],
        ['title' => 'Security First', 'desc' => 'Schutz gegen SQL-Injection, XSS und CSRF ist nativer Standard.'],
    ];

    $otherTools = ['Redis', 'Vite', 'Inertia.js', 'AWS', 'Postman', 'Alpine.js'];

    $seoDescription = 'Modernste Technologien wie Laravel 12, Vue.js 3 und Docker für Ihre Enterprise-Lösung.';
@endphp

<x-layouts.guest
    title="Tech-Stack & Engineering | VelWebSolutions"
    :description="$seoDescription"
    og-title="Tech-Stack & Engineering | VelWebSolutions"
    :og-description="$seoDescription"
>
    <x-page-intro crumb="Technologien">
        <x-slot:heading>Modern <br>Engineering.</x-slot:heading>
        <p class="lead">
            Wir setzen auf einen technologisch fundierten Stack, der auf Performance, Sicherheit und Skalierbarkeit
            ausgelegt ist. Kein Overhead, nur präziser Code.
        </p>
    </x-page-intro>

    <section class="border-y border-line bg-surface">
        <div class="wrap section">
            <h2 class="sr-only">Tech-Stack</h2>

            <ul class="grid gap-x-10 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($stack as $tech)
                    <li class="border-t border-line py-8 max-md:first:border-t-0 max-md:first:pt-0">
                        <div class="flex items-center gap-4">
                            <span class="icon-tile"><x-icon :name="$tech['icon']" class="size-5" /></span>
                            <div>
                                <h3 class="h-item">{{ $tech['name'] }}</h3>
                                <p class="text-sm font-semibold text-soft">{{ $tech['type'] }}</p>
                            </div>
                        </div>
                        <p class="mt-4 text-soft">{{ $tech['description'] }}</p>
                        <ul class="mt-4 flex flex-wrap gap-2">
                            @foreach ($tech['tags'] as $tag)
                                <li class="tag">{{ $tag }}</li>
                            @endforeach
                        </ul>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    <section class="wrap section grid gap-10 lg:grid-cols-2 lg:gap-16">
        <div>
            <h2 class="h-section">Clean Code Principles.</h2>
            <p class="lead mt-5">
                Unsere Entwicklung folgt strengen wissenschaftlichen und technischen Standards. Wir bauen keine
                Einweg-Software, sondern zukunftssichere Systeme.
            </p>
        </div>

        <div>
            <ul class="border-t border-line">
                @foreach ($principles as $principle)
                    <li class="border-b border-line py-5">
                        <h3 class="text-xl">{{ $principle['title'] }}</h3>
                        <p class="mt-1 text-soft">{{ $principle['desc'] }}</p>
                    </li>
                @endforeach
            </ul>

            <h3 class="mt-10 text-xl">Additional Tools & Infrastructure</h3>
            <ul class="mt-4 flex flex-wrap gap-2">
                @foreach ($otherTools as $tool)
                    <li class="sheet px-4 py-2.5 font-semibold">{{ $tool }}</li>
                @endforeach
            </ul>
        </div>
    </section>

    <x-cta heading="Kein Legacy Code. Nur Performance." button="Projekt besprechen">
        Lassen Sie uns Ihre technische Vision in eine performante Realität umsetzen – ohne Altlasten, dafür mit modernster
        Architektur.
    </x-cta>
</x-layouts.guest>
