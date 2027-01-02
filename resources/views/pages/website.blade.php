@php
    use App\Faqs;
    use App\Pricing;
    use App\Seo;

    $company = config('company');
    $packages = $company['packages'];
    $care = $company['care'];
    $cheapest = Pricing::euro($packages[0]['price']);

    $title = 'Website erstellen lassen zum Festpreis | VelWebSolutions';
    $description = "Website erstellen lassen zum Festpreis ab {$cheapest} netto: mit Laravel statt WordPress, bezahlt in drei Abschlägen. Erstgespräch kostenlos.";

    $problems = [
        'Am Handy mühsam' => 'Wer unterwegs sucht und erst zoomen muss, ist schnell wieder weg.',
        'Kein klarer nächster Schritt' => 'Besucher lesen, finden aber keinen einfachen Weg zur Anfrage.',
        'Veraltet und unsicher' => 'Updates bleiben liegen, und irgendwann traut sich niemand mehr heran.',
    ];

    $builder = [
        'Sie nur eine digitale Visitenkarte brauchen.',
        'Sie Zeit haben, die Seite selbst zu bauen und zu pflegen.',
        'Eine monatliche Gebühr für Sie in Ordnung ist.',
    ];
    $custom = [
        'Die Website Anfragen bringen soll.',
        'Sie keine Zeit haben, sie selbst zu bauen.',
        'Sie Code und Inhalte dauerhaft nutzen und ändern wollen.',
    ];

    $stack = [
        'Laravel' => 'Die Grundlage jeder Website: sicher, schnell und gut wartbar.',
        'Livewire und Alpine.js' => 'Für Formulare und bewegliche Teile, ohne die Seite schwer zu machen.',
        'Tailwind CSS' => 'Layouts, die am Handy und am Computer passen, mit schlanken Stylesheets.',
    ];

    $packageLines = implode("\n", array_map(
        fn (array $package) => '• '.$package['name'].': '.Pricing::euro($package['price']).' netto, '.$package['duration'],
        $packages,
    ));

    $faqs = [
        'Was kostet es, eine Website erstellen zu lassen?' => "Die Pakete bei mir, jeweils zum Festpreis:\n{$packageLines}\n\nBezahlt wird {$company['payment_short']}.",
        'Welche laufenden Kosten gibt es?' => "Für meine Software zahlen Sie keine monatlichen Lizenzgebühren. {$company['hosting']} Dazu kommen die Gebühr für Ihre Domain und, wenn Sie möchten, die {$care['name']} für ".Pricing::euro($care['price']).' netto im Monat.',
        'Freelancer oder Agentur?' => 'Bei mir sprechen Sie direkt mit dem Entwickler, ohne Umweg über eine Projektleitung und ohne Agentur-Overhead.',
        'Werde ich damit bei Google gefunden?' => 'Die technischen Grundlagen gehören dazu: schnelle Ladezeiten, saubere Struktur, passende Titel und Beschreibungen. Eine bestimmte Platzierung kann niemand garantieren.',
        'Wer ändert später die Inhalte?' => "Mit der {$care['name']} übernehme ich kleine Änderungen jeden Monat. In der Firmenwebsite Plus pflegen Sie Neuigkeiten oder Referenzen selbst.",
        'Wem gehört die Website?' => $company['ownership'],
        'Arbeiten Sie mit KI?' => Faqs::all()['ki']['answer'],
    ];
@endphp

<x-layouts.guest :title="$title" :description="$description" enquiry="#anfrage">
    <x-structured-data :data="[Seo::service('Website erstellen lassen', $description), Seo::business()]" />

    <x-page-intro crumb="Website erstellen lassen" heading="Website erstellen lassen zum Festpreis" showcase>
        <p class="lead">
            Websites für {{ $company['audience'] }}, ohne WordPress und ohne monatliche Lizenzgebühren. Ab
            <span class="whitespace-nowrap">{{ $cheapest }} netto</span>, bezahlt {{ $company['payment_short'] }}.
        </p>
        <div class="flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:*:whitespace-nowrap lg:max-w-sm lg:flex-col xl:max-w-none xl:flex-row" data-cta-cover>
            <a href="#anfrage" class="btn btn-light">Kostenloses Erstgespräch anfragen</a>
            <a href="#preise" class="btn btn-secondary">Pakete ansehen</a>
        </div>

        <x-slot:aside>
            <x-web-preview />
        </x-slot:aside>
    </x-page-intro>

    <section class="wrap section">
        <h2 class="h-section">Wenn die Website nichts einbringt</h2>
        <ul class="mt-10 grid gap-8 md:grid-cols-3">
            @foreach ($problems as $problem => $text)
                <li class="border-t-4 border-tape pt-5">
                    <h3 class="h-item">{{ $problem }}</h3>
                    <p class="mt-2 text-soft">{{ $text }}</p>
                </li>
            @endforeach
        </ul>
    </section>

    <section id="preise" class="border-y border-line bg-subtle">
        <div class="wrap section">
            <h2 class="h-section">Pakete und Preise</h2>
            <p class="lead mt-4">Jedes Paket hat einen festen Preis und einen klaren Umfang. {{ $company['pace_short'] }}</p>

            <x-packages scale class="mt-12" />
            <p class="mt-4 text-sm text-soft">Die Skala zeigt drei Monate, ein Feld je Woche. Schraffiert ist die Spanne.</p>

            <h3 class="h-item mt-12">In jedem Paket</h3>
            <ul class="checks mt-5 gap-x-8 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($company['included'] as $point)
                    <li><x-icon name="check" /><span>{{ $point }}</span></li>
                @endforeach
            </ul>
            <p class="mt-8 max-w-2xl text-soft">{{ $company['supplies'] }} {{ $company['payment'] }}</p>
            <p class="mt-4"><a href="/preise#zahlung" class="more-link">Alle Abschläge durchgerechnet</a></p>
        </div>
    </section>

    <section class="wrap section">
        <h2 class="h-section">Baukasten oder Website nach Maß?</h2>
        <div class="mt-10 grid gap-10 md:grid-cols-2 lg:gap-16">
            <div class="border-t-4 border-line-strong pt-5">
                <h3 class="h-item">Ein Baukasten reicht, wenn</h3>
                <ul class="checks mt-5">
                    @foreach ($builder as $point)
                        <li><x-icon name="check" /><span>{{ $point }}</span></li>
                    @endforeach
                </ul>
            </div>
            <div class="border-t-4 border-tape pt-5">
                <h3 class="h-item">Nach Maß lohnt sich, wenn</h3>
                <ul class="checks mt-5">
                    @foreach ($custom as $point)
                        <li><x-icon name="check" /><span>{{ $point }}</span></li>
                    @endforeach
                </ul>
            </div>
        </div>
        <p class="mt-10"><a href="/ratgeber/was-kostet-eine-website" class="more-link">Was kostet eine Website? Der Ratgeber dazu</a></p>
    </section>

    <section id="technik" class="border-y border-line bg-subtle">
        <div class="wrap section">
            <h2 class="h-section">Technik: Laravel statt WordPress</h2>
            <p class="lead mt-4">Web und Server baue ich ausschließlich mit Laravel und den Werkzeugen aus seinem Umfeld. WordPress-Seiten entwickle ich bewusst nicht.</p>
            <dl class="mt-10 border-t border-line-strong">
                @foreach ($stack as $tool => $text)
                    <div class="grid gap-x-8 gap-y-1 border-b border-line-strong py-5 md:grid-cols-[16rem_1fr] md:items-baseline">
                        <dt class="h-item font-bold">{{ $tool }}</dt>
                        <dd class="text-soft">{{ $text }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </section>

    <x-care :tinted="false" />

    <section class="wrap section grid gap-10 border-t border-line lg:grid-cols-[minmax(0,4fr)_minmax(0,7fr)] lg:gap-16">
        <h2 class="h-section">Fragen zu Ihrer neuen Website</h2>
        <x-faq-list :faqs="$faqs" />
    </section>

    <x-enquiry heading="Sprechen wir über Ihre Website" />
</x-layouts.guest>
