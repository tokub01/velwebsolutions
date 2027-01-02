{{--
    How a package is paid: the instalments as parts of a tape, each as wide as its share. With a "price" every part
    also names what falls due. Shares and wording come from config/company.php.

    Usage: <x-payment-plan /> or <x-payment-plan :price="3000" />
--}}
@props(['price' => null])

@php
    use App\Pricing;

    $parts = $price === null ? config('company.instalments') : Pricing::instalments($price);
@endphp

<ol {{ $attributes->merge(['class' => 'flex gap-1 text-[0.9375rem] leading-snug']) }}>
    @foreach ($parts as $part)
        <li class="min-w-0" style="flex: {{ $part['percent'] }} 1 0%">
            <span class="payment-part">{{ $part['percent'] }}&nbsp;%</span>
            <span class="mt-2 block text-soft">{{ $part['when'] }}</span>
            @isset ($part['amount'])
                <span class="block font-bold">{{ Pricing::euro($part['amount']) }}</span>
            @endisset
        </li>
    @endforeach
</ol>
