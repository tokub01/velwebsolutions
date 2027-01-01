@php
    $columns = [
        'Menü' => ['/leistungen' => 'Was ich anbiete', '/ueber-mich' => 'Über mich', '/technologien' => 'Die Technik'],
        'Hilfe' => ['/faq' => 'Häufige Fragen', '/kontakt' => 'Kontakt'],
    ];
@endphp

<footer class="mt-auto border-t border-band-line bg-band pb-[env(safe-area-inset-bottom)] text-band-ink">
    <div class="wrap grid gap-12 py-14 lg:grid-cols-[1.2fr_1fr_1.1fr] lg:gap-16">
        <div>
            <p class="flex items-center gap-3 text-2xl font-extrabold font-stretch-[78%]">
                <span class="grid size-11 place-items-center rounded-lg bg-white text-brand">
                    <x-logo class="size-6" />
                </span>
                VelWebSolutions
            </p>
            <p class="mt-5 max-w-md text-band-soft">
                Individuelle <span class="text-white">ERP- & CRM-Systeme</span> für Handwerk, Handel und Mittelstand.
                Ich mache Ihre tägliche Arbeit digitaler, einfacher und schneller.
            </p>
            <ul class="mt-6 flex gap-3">
                <li>
                    <a href="https://www.linkedin.com/in/tobias-kubina-9683a6199" target="_blank" rel="noopener" class="grid size-12 place-items-center rounded-lg border border-band-line hover:border-white" aria-label="Tobias Kubina auf LinkedIn">
                        <x-icon name="linkedin" class="size-5" />
                    </a>
                </li>
                <li>
                    <a href="mailto:info@velwebsolutions.de" class="grid size-12 place-items-center rounded-lg border border-band-line hover:border-white" aria-label="E-Mail schreiben">
                        <x-icon name="mail" class="size-5" />
                    </a>
                </li>
            </ul>
        </div>

        <div class="grid grid-cols-2 gap-6 border-t border-band-line pt-10 lg:border-0 lg:pt-0">
            @foreach ($columns as $heading => $links)
                <nav aria-label="{{ $heading }}">
                    <h2 class="text-lg text-white">{{ $heading }}</h2>
                    <ul class="mt-3">
                        @foreach ($links as $href => $label)
                            <li><a href="{{ $href }}" class="inline-flex min-h-11 items-center text-band-soft hover:text-white">{{ $label }}</a></li>
                        @endforeach
                    </ul>
                </nav>
            @endforeach
        </div>

        <div class="border-t border-band-line pt-10 lg:border-0 lg:pt-0">
            <h2 class="text-lg text-white">Direkter Draht</h2>
            <a href="mailto:info@velwebsolutions.de" class="mt-3 inline-flex min-h-11 items-center text-[clamp(1.125rem,5.6vw,1.375rem)] font-bold text-white underline decoration-signal decoration-2 underline-offset-4">
                info@velwebsolutions.de
            </a>
            <p class="mt-2 text-band-soft">Antwort in der Regel innerhalb von 24 Stunden.</p>
            <a href="/kontakt" class="btn btn-light mt-6 w-full sm:w-auto">Beratung anfordern</a>
        </div>
    </div>

    <div class="border-t border-band-line">
        <div class="wrap flex flex-col gap-3 py-6 text-sm text-band-soft md:flex-row md:items-center md:justify-between">
            <p>© {{ date('Y') }} Tobias Kubina, VelWebSolutions. Softwareentwicklung & Digitalisierung.</p>
            <ul class="flex gap-6">
                <li><a href="/impressum" class="inline-flex min-h-11 items-center hover:text-white">Impressum</a></li>
                <li><a href="/datenschutz" class="inline-flex min-h-11 items-center hover:text-white">Datenschutz</a></li>
            </ul>
        </div>
    </div>
</footer>
