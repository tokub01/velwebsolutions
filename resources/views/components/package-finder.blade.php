{{--
    Which package fits: set the number of pages on the tape measure and see the package with net amount, VAT, gross
    amount and instalments, on request with the monthly care. Everything comes from config/company.php. The tape needs
    JavaScript; without it the example for five pages is still there.

    Usage: <x-package-finder class="mt-8" />, or <x-package-finder stacked /> in a narrow column.
--}}
@props(['stacked' => false])

@php
    use App\Pricing;

    $company = config('company');
    $packages = $company['packages'];
    $care = $company['care'];
    $largest = last($packages)['pages'];
    // One notch beyond the largest package stands for "more than that".
    $max = $largest + 1;
    $pages = collect($packages)->firstWhere('featured', true)['pages'];
    $package = Pricing::packageFor($pages);

    $state = [
        'vat' => $company['vat_percent'],
        'pages' => $pages,
        'max' => $max,
        'shares' => array_column($company['instalments'], 'percent'),
        'packages' => array_map(fn (array $item) => [
            'key' => $item['key'],
            'name' => $item['name'],
            'pages' => $item['pages'],
            'price' => $item['price'],
        ], $packages),
    ];
@endphp

<div x-data="packageFinder(@js($state))" {{ $attributes->merge(['class' => 'rounded-2xl border border-line-strong bg-surface p-5 sm:p-8']) }}>
    <div class="needs-js">
        <p class="text-soft">Ziehen Sie das Maßband auf die Zahl Ihrer Seiten, zum Beispiel Start, Leistungen, Über uns, Referenzen und Kontakt.</p>
        <div class="tape" style="--position: {{ $pages / $max * 100 }}%; --from: {{ 1 / $max * 100 }}%" x-bind:style="{ '--position': position }">
            <svg class="tape-ticks" viewBox="0 0 {{ $max * 10 }} 40" preserveAspectRatio="none" aria-hidden="true">
                @for ($tick = 5; $tick < $max * 10; $tick += 5)
                    @php($isLimit = in_array($tick / 10, array_column($packages, 'pages'), true))
                    <line x1="{{ $tick }}" x2="{{ $tick }}" y1="0" y2="{{ $isLimit ? 26 : ($tick % 10 === 0 ? 17 : 9) }}" stroke-width="{{ $isLimit ? 3 : 1.25 }}" vector-effect="non-scaling-stroke" />
                @endfor
            </svg>
            <div class="tape-numbers" aria-hidden="true">
                @foreach (range(1, $max) as $number)
                    <span @class(['invisible' => $number === $pages]) x-bind:class="{ 'invisible': pages === {{ $number }} }" style="--at: {{ $number / $max * 100 }}%">{{ $number === $max ? '+' : $number }}</span>
                @endforeach
            </div>
            <input
                type="range"
                min="1"
                max="{{ $max }}"
                step="1"
                value="{{ $pages }}"
                aria-label="Anzahl der Seiten"
                x-bind:value="pages"
                x-on:input="set($event.target.value)"
                x-bind:aria-valuetext="spoken"
            >
            <span class="tape-pointer" aria-hidden="true"><span class="tape-value" x-text="pagesLabel">{{ $pages }} Seiten</span></span>
        </div>
    </div>

    <div @class(['mt-8 grid gap-x-16 gap-y-6', 'lg:grid-cols-2' => ! $stacked])>
        <div x-show="fit">
            <dl class="invoice">
                <div>
                    <dt>Paket <span class="font-bold text-ink" x-text="fit?.name">{{ $package['name'] }}</span></dt>
                    <dd><span x-text="money(net)">{{ Pricing::euro($package['price']) }}</span> <span class="text-base font-normal text-soft">netto</span></dd>
                </div>
                <div>
                    <dt>zzgl. {{ $company['vat_percent'] }}&nbsp;% Umsatzsteuer</dt>
                    <dd x-text="money(tax)">{{ Pricing::euro(Pricing::tax($package['price'])) }}</dd>
                </div>
                <div class="invoice-total">
                    <dt>Rechnungsbetrag brutto</dt>
                    <dd x-text="money(gross)">{{ Pricing::euro(Pricing::gross($package['price'])) }}</dd>
                </div>
            </dl>
            <p class="mt-4 text-sm font-bold">Bezahlt in drei Abschlägen (netto)</p>
            <ol class="mt-2 grid gap-2 text-sm sm:grid-cols-3">
                @foreach (Pricing::instalments($package['price']) as $part)
                    {{-- A row per instalment on phones, three boxes side by side from there on. --}}
                    <li class="flex items-baseline justify-between gap-3 rounded-lg bg-subtle p-3 sm:block">
                        <span class="block text-soft">{{ $part['percent'] }}&nbsp;% {{ $part['label'] }}</span>
                        <span class="block font-extrabold whitespace-nowrap" x-text="money(parts[{{ $loop->index }}])">{{ Pricing::euro($part['amount']) }}</span>
                    </li>
                @endforeach
            </ol>
        </div>
        <p class="text-soft" x-show="!fit" x-cloak>
            <strong class="text-ink">Mehr als {{ $largest }} Seiten?</strong> Dafür erstelle ich Ihnen ein eigenes Angebot,
            die Stunde zu {{ Pricing::euro($company['hourly_rate']) }} netto. Bezahlt wird auch dann {{ $company['payment_short'] }}.
        </p>

        <div @class(['self-end' => ! $stacked])>
            <label class="needs-js flex cursor-pointer items-start gap-3">
                <input type="checkbox" class="mt-1 size-5 shrink-0 accent-accent" x-model="care">
                <span>
                    <span class="block font-bold">Mit {{ $care['name'] }}</span>
                    <span class="block text-sm text-soft">{{ Pricing::euro($care['price']) }} netto im Monat ({{ Pricing::euro(Pricing::gross($care['price'])) }} brutto), monatlich kündbar</span>
                </span>
            </label>
            <a href="/kontakt?paket={{ $package['key'] }}" x-bind:href="href" class="btn btn-primary mt-5 w-full sm:w-auto">
                <span x-text="button">{{ $package['name'] }} anfragen</span>
            </a>
        </div>
    </div>
</div>
