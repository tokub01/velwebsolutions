{{--
    The price calculator: choose a contingent of hours and see net amount, VAT and gross amount. Everything comes from
    config/company.php. The tape measure needs JavaScript; without it the example calculation (80 hours) is still there.

    Usage: <x-price-calculator class="mt-10" />
    A page that lists the packages and explains "netto" itself passes :presets="false" and :explain="false"; in a
    narrow column, "stacked" puts the parts below each other. The packages are website packages, so other pages hide
    the note about the matching one with :hint="false".
--}}
@props(['presets' => true, 'explain' => true, 'stacked' => false, 'hint' => true])

@php
    use App\Pricing;

    $company = config('company');
    $packages = $company['packages'];
    $rate = $company['hourly_rate'];
    $min = $packages[0]['hours'];
    $max = 200;
    $step = 5;
    $hours = $packages[1]['hours'];
    $net = $hours * $rate;
    $fit = Pricing::fit($hours);

    $state = [
        'rate' => $rate,
        'vat' => $company['vat_percent'],
        'hours' => $hours,
        'min' => $min,
        'max' => $max,
        'step' => $step,
        'hoursPerMonth' => $company['project_hours_per_month'],
        'packages' => array_map(fn (array $package) => [
            'name' => $package['name'],
            'hours' => $package['hours'],
            'duration' => $package['duration'],
        ], $packages),
    ];
@endphp

<div x-data="priceCalculator(@js($state))" {{ $attributes }}>
    @if ($presets)
    <div class="grid gap-3 md:grid-cols-3" role="group" aria-label="Paket wählen">
        @foreach ($packages as $package)
            <button
                type="button"
                class="preset"
                x-on:click="set({{ $package['hours'] }})"
                x-bind:aria-pressed="(hours === {{ $package['hours'] }}).toString()"
                aria-pressed="{{ $package['hours'] === $hours ? 'true' : 'false' }}"
            >
                <span class="col-start-1 font-bold">{{ $package['name'] }}</span>
                <span class="col-start-1 text-sm text-soft">{{ $package['hours'] }} Stunden</span>
                <span class="col-start-2 row-span-2 row-start-1 text-right md:col-start-1 md:row-span-1 md:row-start-3 md:self-end md:pt-2 md:text-left">
                    <span class="block text-lg font-extrabold whitespace-nowrap md:text-2xl">ab {{ Pricing::euro($package['price']) }}</span>
                    <span class="block text-sm text-soft">netto</span>
                </span>
            </button>
        @endforeach
    </div>
    @endif

    <div class="needs-js">
        <div class="tape" style="--position: {{ $hours / $max * 100 }}%; --from: {{ $min / $max * 100 }}%" x-bind:style="{ '--position': position }">
            <svg class="tape-ticks" viewBox="0 0 {{ $max }} 40" preserveAspectRatio="none" aria-hidden="true">
                @for ($tick = $step; $tick < $max; $tick += $step)
                    @php($isPackage = in_array($tick, array_column($packages, 'hours'), true))
                    <line x1="{{ $tick }}" x2="{{ $tick }}" y1="0" y2="{{ $isPackage ? 26 : ($tick % 20 === 0 ? 17 : 9) }}" stroke-width="{{ $isPackage ? 3 : 1.25 }}" vector-effect="non-scaling-stroke" />
                @endfor
            </svg>
            <div class="tape-numbers" aria-hidden="true">
                @foreach (range(0, $max, 40) as $number)
                    <span @class(['invisible' => abs($hours - $number) <= $step]) x-bind:class="{ 'invisible': Math.abs(hours - {{ $number }}) <= {{ $step }} }" style="--at: {{ $number / $max * 100 }}%">{{ $number }}</span>
                @endforeach
            </div>
            <input
                type="range"
                min="{{ $min }}"
                max="{{ $max }}"
                step="{{ $step }}"
                value="{{ $hours }}"
                aria-label="Stundenkontingent"
                x-bind:value="hours"
                x-on:input="set($event.target.value)"
                x-bind:aria-valuetext="`${hours} Stunden, ${money(net)} netto, ${money(gross)} brutto`"
            >
            <span class="tape-pointer" aria-hidden="true"><span class="tape-value"><span x-text="hours">{{ $hours }}</span> Std.</span></span>
        </div>
        <p class="mt-6 text-sm text-soft">Ziehen Sie den Regler, von {{ $min }} bis {{ $max }} Stunden.</p>
    </div>

    {{-- Invoice and next step side by side; with the explanation, the next step moves below the invoice. --}}
    <div @class(['mt-10 grid gap-x-16 gap-y-4', 'lg:grid-cols-2' => ! $stacked, 'lg:grid-rows-[auto_1fr]' => $explain && ! $stacked])>
        <dl class="invoice lg:col-start-1">
                <div>
                    <dt><span x-text="hours">{{ $hours }}</span> Stunden × {{ Pricing::euro($rate) }}</dt>
                    <dd><span x-text="money(net)">{{ Pricing::euro($net) }}</span> <span class="text-base font-normal text-soft">netto</span></dd>
                </div>
                <div>
                    <dt>zzgl. {{ $company['vat_percent'] }}&nbsp;% Umsatzsteuer</dt>
                    <dd x-text="money(tax)">{{ Pricing::euro(Pricing::tax($net)) }}</dd>
                </div>
                <div class="invoice-total">
                    <dt>Rechnungsbetrag brutto</dt>
                    <dd x-text="money(gross)">{{ Pricing::euro(Pricing::gross($net)) }}</dd>
                </div>
        </dl>

        <div @class(['lg:col-start-1' => $explain, 'lg:col-start-2 lg:row-start-1 lg:self-end' => ! $explain && ! $stacked])>
            @if ($hint)
            <p class="text-soft" x-show="fit.extra === 0">
                Das entspricht dem Paket <strong class="text-ink" x-text="fit.name">{{ $fit['name'] }}</strong>, Dauer <span class="whitespace-nowrap" x-text="fit.duration">{{ $fit['duration'] }}</span>.
            </p>
            <p class="text-soft" x-show="fit.extra > 0" x-cloak>
                Das ist das Paket <strong class="text-ink" x-text="fit.name"></strong> plus <span x-text="fit.extra"></span> weitere Stunden, Dauer <span class="whitespace-nowrap">ab <span x-text="fit.months"></span> Monaten</span>.
            </p>
            @endif

            <a href="/kontakt?stunden={{ $hours }}" x-bind:href="`/kontakt?stunden=${hours}`" class="btn btn-primary mt-6 w-full sm:w-auto">
                <span>Mit <span x-text="hours">{{ $hours }}</span> Stunden anfragen</span>
            </a>
        </div>

        @if ($explain)
        <div class="mt-6 lg:col-start-2 lg:row-span-2 lg:row-start-1 lg:mt-0">
            <h3 class="h-item">Was „{{ Pricing::euro($rate) }}&nbsp;netto“ heißt</h3>
            <p class="mt-3 text-soft">
                Netto ist der Preis ohne Umsatzsteuer. Auf der Rechnung kommen {{ $company['vat_percent'] }}&nbsp;% dazu, aus
                {{ Pricing::euro($rate) }} je Stunde werden {{ Pricing::euro(Pricing::gross($rate)) }}.
            </p>
            <p class="mt-3 text-soft">
                Ist Ihr Betrieb vorsteuerabzugsberechtigt, ziehen Sie die Umsatzsteuer als Vorsteuer wieder ab; dann kostet
                Sie die Stunde {{ Pricing::euro($rate) }}. Kleinunternehmer können das nicht und zahlen den Bruttobetrag.
            </p>
            <ul class="checks mt-6">
                <li><x-icon name="check" /><span>Nicht verbrauchte Stunden bleiben weitere {{ $company['unused_hours_months'] }} Monate gültig.</span></li>
                <li><x-icon name="check" /><span>Bevor das Kontingent aufgebraucht ist, informiere ich Sie rechtzeitig.</span></li>
                <li><x-icon name="check" /><span>Keine monatlichen Lizenzgebühren für meine Software.</span></li>
                <li><x-icon name="check" /><span>{{ $company['hosting'] }}</span></li>
            </ul>
        </div>
        @endif
    </div>
</div>
