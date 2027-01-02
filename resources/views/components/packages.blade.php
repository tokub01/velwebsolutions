{{--
    The website packages of config/company.php side by side, the recommended one marked. With "scale" each duration is
    also drawn on the time scale. "level" is the heading element of the package names.

    Usage: <x-packages class="mt-10" />
--}}
@props(['scale' => false, 'level' => 'h3'])

@php
    use App\Pricing;

    $packages = config('company.packages');
@endphp

<ul {{ $attributes->merge(['class' => 'grid gap-x-4 gap-y-8 lg:grid-cols-3']) }}>
    @foreach ($packages as $package)
        <li @class([
            'relative flex flex-col rounded-2xl border bg-surface p-6',
            'border-line-strong' => ! $package['featured'],
            'border-accent ring-1 ring-accent' => $package['featured'],
        ])>
            @if ($package['featured'])
                <p class="absolute -top-3.5 left-5 rounded-full bg-tape px-3 py-1 text-sm font-extrabold text-[#211a05]">Meine Empfehlung</p>
            @endif

            <{{ $level }} class="h-item">{{ $package['name'] }}</{{ $level }}>
            <p class="mt-1 text-soft">{{ $package['summary'] }}</p>

            <p class="mt-5 flex flex-wrap items-baseline gap-x-2">
                <span class="text-4xl font-extrabold tracking-tight whitespace-nowrap">{{ Pricing::euro($package['price']) }}</span>
                <span class="text-soft">netto</span>
            </p>
            <p class="text-sm text-soft">Festpreis, {{ Pricing::euro(Pricing::gross($package['price'])) }} brutto</p>

            <ul class="checks mt-6 text-[0.9375rem]">
                @foreach ($package['points'] as $point)
                    <li><x-icon name="check" /><span>{{ $point }}</span></li>
                @endforeach
            </ul>

            <div class="mt-auto pt-6">
                <div class="border-t border-line pt-4 text-[0.9375rem]">
                    <p class="font-bold">Bezahlt in drei Abschlägen (netto)</p>
                    <dl class="mt-2 grid gap-1">
                        @foreach (Pricing::instalments($package['price']) as $part)
                            <div class="flex justify-between gap-3">
                                <dt class="text-soft">{{ $part['percent'] }}&nbsp;% {{ $part['when'] }}</dt>
                                <dd class="font-bold whitespace-nowrap">{{ Pricing::euro($part['amount']) }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </div>

                @if ($scale)
                    <x-weeks :from="$package['weeks'][0]" :to="$package['weeks'][1]" class="mt-4" />
                @endif
                <p class="mt-2 text-sm text-soft">Dauer {{ $package['duration'] }}</p>

                <a href="/kontakt?paket={{ $package['key'] }}" @class(['btn mt-4 w-full', 'btn-primary' => $package['featured'], 'btn-secondary' => ! $package['featured']])>{{ $package['name'] }} anfragen</a>
            </div>
        </li>
    @endforeach
</ul>
