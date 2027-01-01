@php
    $company = config('company');

    $pages = [
        '/leistungen' => 'Leistungen',
        '/ablauf' => 'Ablauf und Preise',
        '/ueber-mich' => 'Über mich',
        '/faq' => 'Häufige Fragen',
        '/kontakt' => 'Kontakt',
    ];
@endphp

<footer class="on-navy mt-auto bg-navy pb-[env(safe-area-inset-bottom)] text-navy-ink">
    <div class="wrap grid gap-10 py-12 md:grid-cols-2 lg:grid-cols-[1.4fr_0.8fr_1.1fr] lg:gap-16 lg:py-16">
        <div class="md:col-span-2 lg:col-span-1">
            <p class="flex items-center gap-3 text-xl font-bold">
                <span class="grid size-10 place-items-center rounded-md bg-white text-brand">
                    <x-logo class="size-5" />
                </span>
                {{ $company['name'] }}
            </p>
            <p class="mt-5 max-w-sm text-navy-soft">
                Individuelle ERP- und CRM-Systeme, Websites und Portale für {{ $company['audience'] }}. Aus
                {{ $company['town'] }}, remote in ganz Deutschland.
            </p>
        </div>

        <nav aria-label="Seiten">
            <h2 class="text-base">Seiten</h2>
            <ul class="mt-3">
                @foreach ($pages as $href => $label)
                    <li><a href="{{ $href }}" class="inline-flex min-h-11 items-center text-navy-soft hover:text-white">{{ $label }}</a></li>
                @endforeach
            </ul>
        </nav>

        <div>
            <h2 class="text-base">Kontakt</h2>
            <a href="mailto:{{ $company['email'] }}" class="mt-3 inline-flex min-h-11 items-center text-lg font-semibold break-all underline decoration-navy-line decoration-2 underline-offset-4 hover:decoration-white">{{ $company['email'] }}</a>
            <p class="mt-1 text-navy-soft">Antwort {{ $company['response_time'] }}.</p>
            <a href="{{ $company['linkedin'] }}" target="_blank" rel="noopener" class="mt-5 inline-flex min-h-11 items-center gap-2.5 text-navy-soft hover:text-white">
                <x-icon name="linkedin" class="size-5" /> LinkedIn
            </a>
        </div>
    </div>

    <div class="border-t border-navy-line">
        <div class="wrap flex flex-col gap-1 py-5 text-sm text-navy-soft md:flex-row md:items-center md:justify-between">
            <p>© {{ date('Y') }} {{ $company['owner'] }}, {{ $company['name'] }}</p>
            <ul class="flex gap-6">
                <li><a href="/impressum" class="inline-flex min-h-11 items-center hover:text-white">Impressum</a></li>
                <li><a href="/datenschutz" class="inline-flex min-h-11 items-center hover:text-white">Datenschutz</a></li>
            </ul>
        </div>
    </div>
</footer>
