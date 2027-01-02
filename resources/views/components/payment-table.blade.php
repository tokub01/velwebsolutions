{{--
    The instalments of every package worked out, net and gross. Shares, prices and VAT come from config/company.php.
    On phones every package becomes a small card with the three instalments and the total.

    Usage: <x-payment-table class="mt-8" />
--}}
@php
    use App\Pricing;

    $company = config('company');
@endphp

<table {{ $attributes->merge(['class' => 'price-table price-table-split']) }}>
    <caption class="sr-only">Die drei Abschläge je Paket, netto und brutto</caption>
    <thead>
        <tr>
            <th scope="col">Paket</th>
            @foreach ($company['instalments'] as $part)
                <th scope="col">{{ $part['percent'] }}&nbsp;% {{ $part['label'] }}</th>
            @endforeach
            <th scope="col">Gesamt</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($company['packages'] as $package)
            <tr>
                <th scope="row">{{ $package['name'] }}</th>
                @foreach (Pricing::instalments($package['price']) as $part)
                    <td data-label="{{ $part['percent'] }} % {{ $part['label'] }}">
                        <span class="block font-bold whitespace-nowrap">{{ Pricing::euro($part['amount']) }}</span>
                        <span class="block text-sm text-soft">{{ Pricing::euro(Pricing::gross($part['amount'])) }} brutto</span>
                    </td>
                @endforeach
                <td data-label="Gesamt">
                    <span class="block font-extrabold whitespace-nowrap">{{ Pricing::euro($package['price']) }}</span>
                    <span class="block text-sm text-soft">{{ Pricing::euro(Pricing::gross($package['price'])) }} brutto</span>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
