{{--
    Illustration of a CRM for a trade business: enquiries, offers and orders side by side. Drawn in HTML with invented
    names and amounts, and labelled as such. On phones only the open offers are shown.
--}}
@php
    $columns = [
        'Anfragen' => [
            ['customer' => 'Familie Beispiel', 'topic' => 'Heizung tauschen', 'note' => 'Neu', 'state' => 'active'],
            ['customer' => 'Praxis Exempel', 'topic' => 'Wartungsvertrag', 'note' => 'Rückruf Di.', 'state' => 'planned'],
        ],
        'Angebote' => [
            ['customer' => 'Autohaus Exempel', 'topic' => 'Wärmepumpe', 'note' => '8.400 €', 'state' => 'open'],
            ['customer' => 'Bäckerei Muster', 'topic' => 'Kühlraum', 'note' => '3.150 €', 'state' => 'open'],
        ],
        'Aufträge' => [
            ['customer' => 'Kanzlei Muster', 'topic' => 'Klimaanlage', 'note' => '6.900 €', 'state' => 'done'],
        ],
    ];
@endphp

<figure {{ $attributes->merge(['class' => 'relative sm:pb-14']) }}>
    <div data-nosnippet role="img" aria-label="Beispiel eines CRM-Systems: Anfragen, Angebote und Aufträge eines Handwerksbetriebs nebeneinander, mit Erinnerung an ein offenes Angebot">
        <div class="mock overflow-hidden rounded-2xl shadow-2xl shadow-black/40">
            <div class="mock-line flex items-center gap-3 border-b px-4 py-3">
                <span class="grid size-7 place-items-center rounded-lg bg-accent text-xs font-extrabold text-white">MH</span>
                <span class="text-sm font-bold">Muster Haustechnik</span>
                <span class="ml-auto rounded-lg bg-accent px-2.5 py-1.5 text-xs font-bold text-white">Neue Anfrage</span>
            </div>

            <div class="grid gap-3 p-3 sm:grid-cols-3 sm:p-4">
                @foreach ($columns as $title => $cards)
                    <div @class(['mock-side rounded-xl p-2', 'max-sm:hidden' => $title !== 'Angebote'])>
                        <p class="flex items-center justify-between px-1 pb-2 text-xs font-extrabold">
                            {{ $title }} <span class="mock-soft">{{ count($cards) }}</span>
                        </p>
                        <ul class="grid gap-2">
                            @foreach ($cards as $card)
                                <li class="mock-card rounded-lg p-2.5 leading-tight">
                                    <span class="block truncate text-[0.8125rem] font-bold">{{ $card['customer'] }}</span>
                                    <span class="mock-soft block truncate text-xs">{{ $card['topic'] }}</span>
                                    <span class="chip mt-2 inline-block" data-state="{{ $card['state'] }}">{{ $card['note'] }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="mock mock-line absolute right-3 bottom-0 hidden w-64 rounded-2xl border p-3.5 shadow-2xl shadow-black/50 sm:block lg:-right-4">
            <p class="text-[0.8125rem] leading-snug font-extrabold">Angebot seit 5 Tagen offen</p>
            <p class="mock-soft text-xs">Autohaus Exempel, Wärmepumpe</p>
            <span class="mt-2.5 flex items-center justify-center gap-1.5 rounded-lg bg-accent py-2 text-xs font-bold text-white">
                <x-icon name="send" class="size-3.5" /> Nachfassen
            </span>
        </div>
    </div>

    <figcaption class="mt-4 text-sm text-soft">Beispielansicht mit erfundenen Daten.</figcaption>
</figure>
