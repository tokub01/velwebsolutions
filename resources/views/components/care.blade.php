{{--
    The monthly care in short, with the way to its page. Facts from config/company.php.

    Usage: <x-care />
--}}
@props(['tinted' => true])

@php
    use App\Pricing;

    $care = config('company.care');
@endphp

<section {{ $attributes->class(['border-y border-line bg-subtle' => $tinted]) }}>
    <div class="wrap section grid gap-10 lg:grid-cols-2 lg:gap-16">
        <div>
            <h2 class="h-section">Nach dem Launch: die {{ $care['name'] }}</h2>
            <p class="lead mt-4">{{ $care['summary'] }}</p>
            <p class="mt-6 flex flex-wrap items-baseline gap-x-2">
                <span class="text-4xl font-extrabold tracking-tight whitespace-nowrap">{{ Pricing::euro($care['price']) }}</span>
                <span class="text-soft">netto im Monat, monatlich kündbar</span>
            </p>
            <a href="/website-pflege" class="btn btn-secondary mt-6">Was die Pflege enthält</a>
        </div>
        <ul class="checks self-center">
            @foreach ($care['points'] as $point)
                <li><x-icon name="check" /><span>{{ $point }}</span></li>
            @endforeach
        </ul>
    </div>
</section>
