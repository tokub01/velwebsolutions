{{-- The seven steps of config/company.php in three phases, used on the home page and on the prices page. --}}
@php
    $steps = config('company.steps');
    $phases = ['Klären' => [0, 1], 'Bauen' => [2, 3, 4], 'Betreiben' => [5, 6]];
@endphp

<div {{ $attributes->merge(['class' => 'grid gap-12 lg:grid-cols-3 lg:gap-8']) }}>
    @foreach ($phases as $phase => $indexes)
        <div class="border-t-4 border-tape pt-5">
            <h3 class="text-2xl font-extrabold">{{ $phase }}</h3>
            <ol class="mt-6 grid gap-6" start="{{ $indexes[0] + 1 }}">
                @foreach ($indexes as $index)
                    <li class="grid grid-cols-[2rem_1fr] gap-3">
                        <span class="grid size-8 place-items-center rounded-full bg-accent-soft text-sm font-extrabold text-accent-text" aria-hidden="true">{{ $index + 1 }}</span>
                        <div>
                            <h4 class="pt-1 leading-snug">{{ $steps[$index]['title'] }}</h4>
                            <p class="mt-1 text-[0.9375rem] text-soft">{{ $steps[$index]['text'] }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>
    @endforeach
</div>
