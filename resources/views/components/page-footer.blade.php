@php
    $company = config('company');

    $pages = [
        '/leistungen' => 'Leistungen',
        '/preise' => 'Preise und Ablauf',
        '/ueber-mich' => 'Über mich',
        '/faq' => 'Häufige Fragen',
        '/kontakt' => 'Kontakt',
    ];
@endphp

<footer class="on-night mt-auto border-t border-line pb-[env(safe-area-inset-bottom)]">
    <div class="wrap grid gap-10 py-14 md:grid-cols-2 lg:grid-cols-[1.4fr_0.8fr_1.1fr] lg:gap-16 lg:py-20">
        <div class="md:col-span-2 lg:col-span-1">
            <p class="flex items-center gap-3 text-2xl font-extrabold tracking-tight">
                <x-logo class="size-8 text-tape" />
                {{ $company['name'] }}
            </p>
            <p class="mt-5 max-w-sm text-soft">
                Individuelle ERP- und CRM-Systeme, Websites und Portale für {{ $company['audience'] }}. Aus
                {{ $company['town'] }}, remote in ganz Deutschland.
            </p>
        </div>

        <nav aria-label="Seiten">
            <h2 class="text-base">Seiten</h2>
            <ul class="mt-3">
                @foreach ($pages as $href => $label)
                    <li><a href="{{ $href }}" class="inline-flex min-h-11 items-center text-soft hover:text-ink">{{ $label }}</a></li>
                @endforeach
            </ul>
        </nav>

        <div>
            <h2 class="text-base">Kontakt</h2>
            <a href="mailto:{{ $company['email'] }}" class="mt-3 inline-flex min-h-11 items-center text-lg font-bold break-all underline decoration-line-strong decoration-2 underline-offset-4 hover:decoration-tape">{{ $company['email'] }}</a>
            <p class="mt-1 text-soft">Antwort {{ $company['response_time'] }}.</p>
            <a href="{{ $company['linkedin'] }}" target="_blank" rel="noopener" class="mt-5 inline-flex min-h-11 items-center gap-2.5 text-soft hover:text-ink">
                <x-icon name="linkedin" class="size-5" /> LinkedIn
            </a>
        </div>
    </div>

    <div class="border-t border-line">
        <div class="wrap flex flex-col gap-1 py-5 text-sm text-soft md:flex-row md:items-center md:justify-between">
            <p>© {{ date('Y') }} {{ $company['owner'] }}, {{ $company['name'] }}</p>
            <ul class="flex gap-6">
                <li><a href="/impressum" class="inline-flex min-h-11 items-center hover:text-ink">Impressum</a></li>
                <li><a href="/datenschutz" class="inline-flex min-h-11 items-center hover:text-ink">Datenschutz</a></li>
            </ul>
        </div>
    </div>
</footer>
