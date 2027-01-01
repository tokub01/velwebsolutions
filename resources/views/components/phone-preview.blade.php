{{--
    Illustration of an app for a trade business on two phones: the jobs of a day on one, a single job on the other.
    Drawn in HTML with invented names and data, and labelled as such.
--}}
@php
    $jobs = [
        ['time' => '08:00', 'customer' => 'Familie Beispiel', 'state' => 'done', 'label' => 'Erledigt'],
        ['time' => '10:30', 'customer' => 'Bäckerei Muster', 'state' => 'active', 'label' => 'In Arbeit'],
        ['time' => '13:00', 'customer' => 'Autohaus Exempel', 'state' => 'planned', 'label' => 'Geplant'],
    ];
@endphp

<figure {{ $attributes }}>
    <div data-nosnippet role="img" aria-label="Beispiel einer App für einen Handwerksbetrieb auf zwei Handys: die Aufträge eines Tages und ein einzelner Auftrag mit Checkliste, Fotos und Unterschrift" class="flex items-start justify-center gap-3 sm:gap-5">
        <div class="mock w-full max-w-52 min-w-0 rounded-[2rem] border-[6px] border-[#05071a] p-2.5 shadow-2xl shadow-black/50 sm:p-3">
            <span class="mx-auto block h-1.5 w-12 rounded-full bg-[#05071a]"></span>
            <p class="mock-soft mt-3 text-xs leading-tight font-bold">Muster Haustechnik</p>
            <p class="text-base font-extrabold">Heute</p>
            <ul class="mt-2 grid grid-cols-1 gap-2">
                @foreach ($jobs as $job)
                    <li @class(['rounded-lg p-2 leading-tight', 'mock-current' => $job['state'] === 'active', 'mock-side' => $job['state'] !== 'active'])>
                        <span class="block text-xs font-extrabold">{{ $job['time'] }}</span>
                        <span class="block text-xs">{{ $job['customer'] }}</span>
                        <span class="chip mt-1.5" data-state="{{ $job['state'] }}">{{ $job['label'] }}</span>
                    </li>
                @endforeach
            </ul>
            <span class="mt-3 flex items-center justify-center gap-1.5 rounded-lg bg-accent py-2 text-xs font-bold text-white">
                <x-icon name="clock" class="size-3.5" /> Zeit erfassen
            </span>
        </div>

        <div class="mock mt-8 w-full max-w-52 min-w-0 rounded-3xl border-[6px] border-[#05071a] p-2.5 shadow-2xl shadow-black/50 sm:p-3">
            <span class="mx-auto block size-2 rounded-full bg-[#05071a]"></span>
            <p class="mock-soft mt-3 text-xs font-bold">Auftrag 2041</p>
            <p class="text-sm leading-tight font-extrabold">Rohrbruch im Lager</p>
            <p class="mock-soft text-xs">Bäckerei Muster</p>
            <ul class="mt-3 grid grid-cols-1 gap-1.5 text-xs font-medium">
                <li class="flex items-center gap-2"><span class="tick" data-done="true"><x-icon name="check" class="size-3" /></span> Wasser abgestellt</li>
                <li class="flex items-center gap-2"><span class="tick" data-done="true"><x-icon name="check" class="size-3" /></span> Fotos hinzugefügt</li>
                <li class="flex items-center gap-2"><span class="tick"></span> Unterschrift</li>
            </ul>
            <div class="mt-3 grid grid-cols-3 gap-1.5">
                @foreach (range(1, 3) as $photo)
                    <span class="mock-side mock-soft grid aspect-square place-items-center rounded-lg"><x-icon name="camera" class="size-4" /></span>
                @endforeach
            </div>
            <span class="mock-field mt-3 block rounded-lg px-2 py-3 text-xs">Hier unterschreiben</span>
            <span class="mt-3 block rounded-lg bg-accent py-2 text-center text-xs font-bold text-white">Abschließen</span>
        </div>
    </div>

    <figcaption class="mt-4 text-center text-sm text-soft">Beispielansicht mit erfundenen Daten.</figcaption>
</figure>
