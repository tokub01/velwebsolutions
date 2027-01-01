{{--
    Signature element of the start page: four loose notes settle into one job list. The switch between both views
    is two radio buttons and CSS (:has), so it works without JavaScript. The names are made up.
--}}
@php
    $jobs = [
        ['job' => 'Badsanierung Becker', 'status' => 'Termin steht', 'done' => true, 'when' => 'Di 9:00',
            'kind' => 'note', 'icon' => 'sticky-note', 'loose' => 'Becker zurückrufen!!', 'scatter' => 'translate(5%, 6px) rotate(-4deg)'],
        ['job' => 'Heizungswartung Yilmaz', 'status' => 'Angebot offen', 'done' => false, 'when' => 'Mi 13:30',
            'kind' => 'chat', 'icon' => 'message-circle', 'loose' => 'Wann kommt ihr denn jetzt?', 'scatter' => 'translate(-3%, 2px) rotate(3deg)'],
        ['job' => 'Küchenmontage Weber', 'status' => 'Material da', 'done' => true, 'when' => 'Do 8:00',
            'kind' => 'paper', 'icon' => 'file-text', 'loose' => 'Lieferschein – wo ist der?', 'scatter' => 'translate(8%, -4px) rotate(-2.5deg)'],
        ['job' => 'Dachfenster Schulz', 'status' => 'Rechnung raus', 'done' => true, 'when' => 'Fr 11:00',
            'kind' => 'file', 'icon' => 'file-spreadsheet', 'loose' => 'Kunden_final_NEU(2).xlsx', 'scatter' => 'translate(-2%, -6px) rotate(3.5deg)'],
    ];
@endphp

<div class="board sheet" role="group" aria-labelledby="board-title">
    <div class="flex flex-wrap items-center justify-between gap-3 p-4">
        <p id="board-title" class="font-bold">Ein Beispiel</p>
        <fieldset class="segmented">
            <legend class="sr-only">Ansicht des Beispiels</legend>
            <label>
                <input type="radio" name="board-view" id="board-before" class="sr-only">
                <span>Heute</span>
            </label>
            <label>
                <input type="radio" name="board-view" id="board-after" class="sr-only" checked>
                <span>Mit System</span>
            </label>
        </fieldset>
    </div>

    <ul class="pb-2">
        @foreach ($jobs as $job)
            <li class="board-item" style="--scatter: {{ $job['scatter'] }}">
                <div class="board-row">
                    <span class="leading-snug font-bold">{{ $job['job'] }}</span>
                    <span @class([
                        'col-start-1 w-fit rounded-md px-2 text-sm font-semibold @min-[30rem]:col-start-2',
                        'bg-ok-soft text-ok' => $job['done'],
                        'bg-warn-soft text-warn' => ! $job['done'],
                    ])>{{ $job['status'] }}</span>
                    <span class="col-start-2 row-start-1 justify-self-end text-sm text-soft tabular-nums @min-[30rem]:col-start-3">{{ $job['when'] }}</span>
                </div>
                <div class="board-loose board-loose-{{ $job['kind'] }}">
                    <x-icon :name="$job['icon']" class="size-4 shrink-0" />
                    <span class="min-w-0 break-words">{{ $job['loose'] }}</span>
                </div>
            </li>
        @endforeach
    </ul>
</div>
