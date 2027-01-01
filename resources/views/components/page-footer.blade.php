@php
    $company = config('company');

    $columns = [
        'Lösungen' => [
            ...array_column(\App\ServicePages::all(), 'label', 'path'),
            '/webdesign-krefeld' => 'Webdesign Krefeld',
        ],
        'Ratgeber' => [
            '/ratgeber/was-kostet-eine-website' => 'Was kostet eine Website?',
            '/ratgeber/individualsoftware-oder-standardsoftware' => 'Individual- oder Standardsoftware?',
        ],
        'Seiten' => [
            '/leistungen' => 'Leistungen',
            '/preise' => 'Preise und Ablauf',
            '/ueber-mich' => 'Über mich',
            '/faq' => 'Häufige Fragen',
            '/kontakt' => 'Kontakt',
        ],
    ];
@endphp

<footer class="on-night mt-auto border-t border-line pb-[env(safe-area-inset-bottom)]" data-cta-cover>
    <div class="wrap grid gap-10 py-14 sm:grid-cols-2 lg:grid-cols-[1.5fr_1fr_1fr_1fr] lg:py-20">
        <div class="sm:col-span-2 lg:col-span-1">
            <p class="flex items-center gap-3 text-2xl font-extrabold tracking-tight">
                <x-logo class="size-8 text-tape" />
                {{ $company['name'] }}
            </p>
            <p class="mt-5 max-w-sm text-soft">
                Individuelle ERP- und CRM-Systeme, Websites, Portale und Apps für {{ $company['audience'] }}.
                Web und Server ausschließlich mit Laravel.
                <span class="font-bold text-ink">100&nbsp;% remote</span> aus {{ $company['town'] }}, für ganz Deutschland.
            </p>
            <a href="mailto:{{ $company['email'] }}" class="mt-4 inline-flex min-h-11 items-center font-bold break-all underline decoration-line-strong decoration-2 underline-offset-4 hover:decoration-tape">{{ $company['email'] }}</a>
            <p class="text-soft">Antwort {{ $company['response_time'] }}.</p>
            <div class="mt-3 flex flex-col items-start">
                <a href="{{ $company['linkedin'] }}" target="_blank" rel="noopener" class="inline-flex min-h-11 items-center gap-2.5 text-soft hover:text-ink">
                    <x-icon name="linkedin" class="size-5" /> LinkedIn
                </a>
                <a href="{{ $company['mildcrowd']['url'] }}" target="_blank" rel="noopener" class="inline-flex min-h-11 items-center gap-2.5 text-soft hover:text-ink">
                    <x-mildcrowd-logo class="size-5" /> Mildcrowd, mein eigenes Projekt
                </a>
            </div>
        </div>

        @foreach ($columns as $heading => $pages)
            <nav aria-label="{{ $heading }}">
                <h2 class="text-base">{{ $heading }}</h2>
                <ul class="mt-3">
                    @foreach ($pages as $href => $label)
                        <li><a href="{{ $href }}" class="inline-flex min-h-11 items-center text-soft hover:text-ink">{{ $label }}</a></li>
                    @endforeach
                </ul>
            </nav>
        @endforeach
    </div>

    <div class="border-t border-line">
        <div class="wrap flex flex-col gap-1 py-5 text-sm text-soft md:flex-row md:items-center md:justify-between">
            <p>© {{ date('Y') }} {{ $company['owner'] }}, {{ $company['name'] }}</p>
            <p>Angebot nur für Unternehmen (§&nbsp;14&nbsp;BGB). Preise netto zzgl. {{ $company['vat_percent'] }}&nbsp;% Umsatzsteuer.</p>
            <ul class="flex gap-6">
                <li><a href="/impressum" class="inline-flex min-h-11 items-center hover:text-ink">Impressum</a></li>
                <li><a href="/datenschutz" class="inline-flex min-h-11 items-center hover:text-ink">Datenschutz</a></li>
            </ul>
        </div>
    </div>
</footer>
