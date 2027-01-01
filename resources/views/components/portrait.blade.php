{{-- The photo in modern formats and three widths, so phones download a small file. --}}
@props(['sizes', 'priority' => false, 'alt' => 'Tobias Kubina, Softwareentwickler aus Krefeld'])

<picture>
    <source type="image/avif" srcset="/tobias-kubina-320.avif 320w, /tobias-kubina-640.avif 640w, /tobias-kubina-800.avif 800w" sizes="{{ $sizes }}">
    <source type="image/webp" srcset="/tobias-kubina-320.webp 320w, /tobias-kubina-640.webp 640w, /tobias-kubina-800.webp 800w" sizes="{{ $sizes }}">
    <img src="/tobias_kubina.jpeg" alt="{{ $alt }}" width="800" height="800" @if ($priority) fetchpriority="high" @else loading="lazy" @endif decoding="async" {{ $attributes }}>
</picture>
