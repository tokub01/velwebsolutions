@php
    $helpCards = [
        ['category' => 'Zeitgewinn', 'icon' => 'clock', 'title' => 'Struktur statt Suche', 'text' => 'Zentralisierte Abläufe in einem System, das exakt mit Ihren Anforderungen mitwächst.'],
        ['category' => 'Sicherheit', 'icon' => 'shield-check', 'title' => 'Volle Kontrolle', 'text' => 'Ihre Software gehört Ihnen, Ihre Daten liegen auf Servern in Deutschland – ohne Lizenz-Abo.'],
        ['category' => 'Wachstum', 'icon' => 'trending-up', 'title' => 'Skalierbar', 'text' => 'Software ohne Sackgassen. Was heute für drei Mitarbeiter funktioniert, trägt morgen auch dreißig.'],
        ['category' => 'Fokus', 'icon' => 'smartphone', 'title' => 'Intuitiv', 'text' => 'Wer ein Smartphone bedienen kann, kommt mit meinen individuellen Lösungen sofort zurecht.'],
    ];
@endphp

<x-layouts.guest title="VelWebSolutions | Digitale Lösungen für den Mittelstand">
    <div class="wrap grid gap-12 pt-10 pb-14 md:pt-16 md:pb-20 lg:grid-cols-[1.15fr_1fr] lg:items-center lg:gap-14">
        <div>
            <h1 class="h-display text-[length:clamp(2.375rem,12vw,5.25rem)] lg:text-[length:min(6.4vw,4.75rem)]">Schluss mit <br>Chaos-Systemen.</h1>
            <p class="lead mt-6">
                Ich entwickle die digitale Lösung, die <strong>Ordnung schafft</strong>. Einfach bedienbar, sicher und
                ohne monatliche Abo-Fallen.
            </p>
            <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                <a href="/kontakt" class="btn btn-primary">System planen</a>
                <a href="/leistungen" class="btn btn-outline">Leistungen ansehen</a>
            </div>
        </div>

        <x-order-board />
    </div>

    <section class="border-y border-line bg-surface">
        <div class="wrap section">
            <h2 class="h-section">Effizienz.</h2>

            <ul class="mt-8 border-t border-line md:mt-12">
                @foreach ($helpCards as $card)
                    <li class="grid grid-cols-[2.75rem_1fr] items-center gap-x-4 border-b border-line py-7 md:grid-cols-[2.75rem_10rem_1fr] md:items-start md:gap-x-8">
                        <span class="icon-tile"><x-icon :name="$card['icon']" class="size-5" /></span>
                        <p class="font-semibold text-soft md:pt-2">{{ $card['category'] }}</p>
                        <div class="col-span-2 mt-4 md:col-span-1 md:mt-0">
                            <h3 class="h-item">{{ $card['title'] }}</h3>
                            <p class="mt-2 max-w-[36em] text-soft">{{ $card['text'] }}</p>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    <section class="border-y border-band-line bg-band text-band-ink">
        <div class="wrap section grid gap-8 md:grid-cols-[auto_1fr] md:items-center md:gap-14">
            <x-portrait sizes="(min-width: 768px) 288px, 160px" class="size-40 rounded-2xl object-cover md:size-72" />

            <figure>
                <h2 class="h-section text-white">Direkter Kontakt.</h2>
                <blockquote class="mt-5 max-w-2xl text-xl leading-normal md:text-2xl">
                    <p>„Ich spreche Ihre Sprache, nicht die des Computers. Gemeinsam bauen wir Werkzeuge, die entlasten.“</p>
                </blockquote>
                <figcaption class="mt-5 text-band-soft">Tobias Kubina, VelWebSolutions Engineering</figcaption>
            </figure>
        </div>
    </section>

    <x-cta heading="Bereit für den Umbau?" button="Kontakt aufnehmen" />
</x-layouts.guest>
