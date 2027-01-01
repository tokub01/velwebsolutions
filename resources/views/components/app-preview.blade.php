{{--
    The opening picture: what a system for a trade business can look like. An illustration drawn in HTML, with invented
    names and data, and labelled as such. On phones only the list of jobs is shown.
--}}
@php
    $jobs = [
        ['time' => '08:00', 'customer' => 'Familie Beispiel', 'task' => 'Heizungswartung', 'state' => 'done', 'label' => 'Erledigt'],
        ['time' => '10:30', 'customer' => 'Bäckerei Muster', 'task' => 'Rohrbruch im Lager', 'state' => 'active', 'label' => 'In Arbeit'],
        ['time' => '13:00', 'customer' => 'Autohaus Exempel', 'task' => 'Wärmepumpe montieren', 'state' => 'planned', 'label' => 'Geplant'],
        ['time' => '15:30', 'customer' => 'Kanzlei Muster', 'task' => 'Klimaanlage Serverraum', 'state' => 'open', 'label' => 'Angebot offen'],
    ];

    $menu = ['layers' => 'Übersicht', 'clock' => 'Aufträge', 'file-text' => 'Angebote', 'user' => 'Kunden', 'file-spreadsheet' => 'Rechnungen'];
@endphp

<figure {{ $attributes->merge(['class' => 'relative md:pb-12']) }}>
    <div data-nosnippet role="img" aria-label="Beispiel einer Auftragsverwaltung für einen Handwerksbetrieb: die Aufträge eines Tages mit Uhrzeit, Kunde und Stand">
        <div class="mock overflow-hidden rounded-2xl shadow-2xl shadow-black/40">
            <div class="mock-line flex items-center gap-3 border-b px-4 py-3">
                <span class="grid size-7 place-items-center rounded-lg bg-accent text-xs font-extrabold text-white">MH</span>
                <span class="text-sm font-bold">Muster Haustechnik</span>
                <span class="mock-field ml-auto hidden w-40 items-center gap-2 rounded-lg px-3 py-1.5 text-xs sm:flex">
                    <x-icon name="search" class="size-3.5" /> Suchen
                </span>
            </div>

            <div class="grid sm:grid-cols-[9.5rem_1fr]">
                <ul class="mock-side mock-line hidden border-r p-2 text-[0.8125rem] font-medium sm:block">
                    @foreach ($menu as $icon => $entry)
                        <li @class(['flex items-center gap-2 rounded-lg px-2.5 py-2', 'mock-current font-bold' => $entry === 'Aufträge'])>
                            <x-icon :name="$icon" class="size-4" /> {{ $entry }}
                        </li>
                    @endforeach
                </ul>

                <div class="min-w-0 p-3 sm:p-4">
                    <div class="flex items-center justify-between gap-3 px-1">
                        <span class="text-base font-extrabold">Heute</span>
                        <span class="rounded-lg bg-accent px-2.5 py-1.5 text-xs font-bold text-white">Neuer Auftrag</span>
                    </div>

                    <ul class="mt-3">
                        @foreach ($jobs as $job)
                            <li class="mock-line grid grid-cols-[2.75rem_1fr_auto] items-center gap-2 border-t px-1 py-2.5">
                                <span class="mock-soft text-xs font-bold">{{ $job['time'] }}</span>
                                <span class="min-w-0 leading-tight">
                                    <span class="block truncate text-[0.8125rem] font-bold">{{ $job['customer'] }}</span>
                                    <span class="mock-soft block truncate text-xs">{{ $job['task'] }}</span>
                                </span>
                                <span class="chip" data-state="{{ $job['state'] }}">{{ $job['label'] }}</span>
                            </li>
                        @endforeach
                    </ul>

                    {{-- The week at a glance; the phone covers only the empty part of this row. --}}
                    <p class="mock-line hidden border-t px-1 pt-3 text-xs font-bold md:block">Offen</p>
                    <dl class="mt-2 hidden gap-2 px-1 pb-1 md:grid md:grid-cols-[repeat(2,minmax(0,5.5rem))]">
                        @foreach (['Anfragen' => 5, 'Angebote' => 3] as $term => $count)
                            <div class="mock-side rounded-lg px-2.5 py-2">
                                <dt class="mock-soft text-xs font-medium">{{ $term }}</dt>
                                <dd class="text-lg leading-tight font-extrabold">{{ $count }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </div>
            </div>
        </div>

        <div class="mock absolute right-0 bottom-0 hidden w-48 rounded-[1.75rem] lg:w-44 xl:w-48 border-[6px] border-[#05071a] p-3 shadow-2xl shadow-black/50 md:block lg:-right-6">
            <p class="mock-soft text-xs font-bold">Auftrag 2041</p>
            <p class="mt-0.5 text-sm leading-tight font-extrabold">Rohrbruch im Lager</p>
            <p class="mock-soft text-xs">Bäckerei Muster</p>
            <ul class="mt-3 grid gap-1.5 text-xs font-medium">
                <li class="flex items-center gap-2"><span class="tick" data-done="true"><x-icon name="check" class="size-3" /></span> Wasser abgestellt</li>
                <li class="flex items-center gap-2"><span class="tick" data-done="true"><x-icon name="check" class="size-3" /></span> Fotos hinzugefügt</li>
                <li class="flex items-center gap-2"><span class="tick"></span> Unterschrift Kunde</li>
            </ul>
            <span class="mt-3 flex items-center justify-center gap-1.5 rounded-lg bg-accent py-2 text-xs font-bold text-white">
                <x-icon name="clock" class="size-3.5" /> Zeit erfassen
            </span>
        </div>
    </div>

    <figcaption class="mt-4 text-sm text-soft">Beispielansicht mit erfundenen Daten.</figcaption>
</figure>
