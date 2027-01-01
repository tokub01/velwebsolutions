{{--
    What the work by hand costs per year, worked out from the visitor's own numbers, next to what that money buys in
    development hours. Nothing is stored or sent. Without JavaScript the example stays.

    Usage: <x-savings-calculator href="#anfrage" />
--}}
@props(['href' => '#anfrage', 'stacked' => false])

@php
    use App\Pricing;

    $rate = config('company.hourly_rate');
    $hours = 6;
    $cost = 45;
    $weeks = 46;
    $yearly = $hours * $cost * $weeks;
@endphp

<div x-data="savingsCalculator(@js(['hours' => $hours, 'cost' => $cost, 'weeks' => $weeks, 'rate' => $rate]))" {{ $attributes->class(['grid gap-8', 'lg:grid-cols-2 lg:items-center lg:gap-16' => ! $stacked]) }}>
    <div class="grid gap-7">
        <div>
            <label for="savings-hours" class="flex items-baseline justify-between gap-4 font-bold">
                <span>Stunden pro Woche, die Ihr Team doppelt tippt oder sucht</span>
                <span class="text-xl whitespace-nowrap"><span x-text="hours">{{ $hours }}</span> Std.</span>
            </label>
            <input id="savings-hours" type="range" min="1" max="40" step="1" value="{{ $hours }}" x-on:input="hours = Number($event.target.value)" class="slider needs-js mt-3">
        </div>
        <div>
            <label for="savings-cost" class="flex items-baseline justify-between gap-4 font-bold">
                <span>Was Sie eine Arbeitsstunde kostet</span>
                <span class="text-xl whitespace-nowrap"><span x-text="cost">{{ $cost }}</span>&nbsp;€</span>
            </label>
            <input id="savings-cost" type="range" min="20" max="100" step="5" value="{{ $cost }}" x-on:input="cost = Number($event.target.value)" class="slider needs-js mt-3">
        </div>
    </div>

    <div class="rounded-2xl border border-line bg-surface p-6 sm:p-8">
        <div aria-live="polite">
            <p class="text-soft">So viel kostet diese Arbeit im Jahr</p>
            <p class="mt-1 text-4xl font-extrabold tracking-tight sm:text-5xl" x-text="money(yearly)">{{ Pricing::euro($yearly) }}</p>
            <p class="mt-3 text-soft">
                Zum Vergleich: Das entspricht rund <strong class="text-ink"><span x-text="developmentHours">{{ (int) round($yearly / $rate) }}</span>&nbsp;Entwicklungsstunden</strong> zu {{ Pricing::euro($rate) }} netto.
            </p>
        </div>
        <a href="{{ $href }}" class="btn btn-primary mt-6 w-full sm:w-auto">Darüber sprechen</a>
        <p class="mt-4 text-sm text-soft">Gerechnet mit {{ $weeks }} Arbeitswochen. Nicht alles davon lässt sich automatisieren; welcher Teil, klären wir im Erstgespräch.</p>
    </div>
</div>
