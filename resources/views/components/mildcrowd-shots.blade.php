{{--
    Real screenshots of Mildcrowd, showing example profiles and posts: the web app on a PC in a plain window, with the
    iPhone app and the Android app standing in front of it. The slot is the caption.

    Usage: <x-mildcrowd-shots>…</x-mildcrowd-shots> across the page, or <x-mildcrowd-shots column priority> beside a text
    above the fold.
--}}
@props(['column' => false, 'priority' => false])

@php
    // The widths on screen, so that the browser picks the right file: across the page or in one of two columns.
    $pcSizes = $column ? '(min-width: 76rem) 32rem, (min-width: 64rem) 42vw, 100vw' : '(min-width: 76rem) 57rem, (min-width: 64rem) 75vw, 100vw';

    $phones = [
        [
            'file' => 'mildcrowd-iphone',
            'widths' => [320, 506],
            'height' => 1100,
            'alt' => 'Mildcrowd als iPhone-App: die Startseite mit den Beiträgen von Freunden und Crowds',
            'sizes' => $column ? '(min-width: 64rem) 8rem, (min-width: 40rem) 20vw, 28vw' : '(min-width: 76rem) 12rem, (min-width: 64rem) 16vw, (min-width: 40rem) 21vw, 34vw',
            'place' => $column ? 'left-0 w-[28%] sm:w-[20%]' : 'left-[5%] w-[34%] sm:left-[3%] sm:w-[21%] lg:left-0 lg:w-[16%]',
        ],
        [
            'file' => 'mildcrowd-android-crowd',
            'widths' => [360, 720],
            'height' => 1280,
            'alt' => 'Mildcrowd als Android-App: die Crowd „Korn & Licht“ zur analogen Fotografie',
            'sizes' => $column ? '(min-width: 64rem) 10rem, (min-width: 40rem) 25vw, 34vw' : '(min-width: 76rem) 15rem, (min-width: 64rem) 20vw, (min-width: 40rem) 26vw, 41vw',
            'place' => $column ? 'right-0 w-[34%] sm:w-[24.5%]' : 'right-[5%] w-[41%] sm:right-[3%] sm:w-[25.5%] lg:right-0 lg:w-[19.5%]',
        ],
    ];
@endphp

<figure {{ $attributes }}>
    <div @class(['relative', 'pb-[38%] sm:pb-[16%] lg:pb-[12%]' => $column, 'pb-[60%] sm:pb-[24%] lg:pb-[5%]' => ! $column])>
        <div @class(['mx-auto overflow-hidden rounded-xl border border-line-strong/50 bg-white shadow-2xl shadow-black/25', 'w-[92%] lg:w-[88%]' => $column, 'lg:w-4/5' => ! $column])>
            <div aria-hidden="true" class="flex gap-1.5 border-b border-[#e5e8f5] bg-[#f5f7fd] px-3 py-2">
                <span class="size-2 rounded-full bg-[#c9cee6] sm:size-2.5"></span>
                <span class="size-2 rounded-full bg-[#c9cee6] sm:size-2.5"></span>
                <span class="size-2 rounded-full bg-[#c9cee6] sm:size-2.5"></span>
            </div>
            <picture>
                <source type="image/avif" srcset="/mildcrowd-pc-640.avif 640w, /mildcrowd-pc-1280.avif 1280w" sizes="{{ $pcSizes }}">
                <source type="image/webp" srcset="/mildcrowd-pc-640.webp 640w, /mildcrowd-pc-1280.webp 1280w" sizes="{{ $pcSizes }}">
                <img src="/mildcrowd-pc-1280.webp" width="1280" height="800" alt="Mildcrowd im Browser am PC: die Seite „Entdecken“ mit Beiträgen der Reihe nach und einer Liste von Crowds" @if ($priority) fetchpriority="high" @else loading="lazy" @endif decoding="async" class="h-auto w-full">
            </picture>
        </div>

        @foreach ($phones as $phone)
            <picture class="absolute bottom-0 {{ $phone['place'] }}">
                @foreach (['avif', 'webp'] as $format)
                    <source type="image/{{ $format }}" srcset="/{{ $phone['file'] }}-{{ $phone['widths'][0] }}.{{ $format }} {{ $phone['widths'][0] }}w, /{{ $phone['file'] }}-{{ $phone['widths'][1] }}.{{ $format }} {{ $phone['widths'][1] }}w" sizes="{{ $phone['sizes'] }}">
                @endforeach
                <img src="/{{ $phone['file'] }}-{{ $phone['widths'][1] }}.webp" width="{{ $phone['widths'][1] }}" height="{{ $phone['height'] }}" alt="{{ $phone['alt'] }}" @if (! $priority) loading="lazy" @endif decoding="async" @class(['h-auto w-full border-[#05071a] bg-[#05071a] shadow-2xl shadow-black/40', 'rounded-2xl border-4' => $column, 'rounded-2xl border-[5px] sm:rounded-3xl' => ! $column])>
            </picture>
        @endforeach
    </div>
    <figcaption class="mt-5 text-center text-sm text-soft">{{ $slot }}</figcaption>
</figure>
