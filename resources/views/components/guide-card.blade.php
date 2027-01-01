{{--
    A guide as a card, clickable as a whole, with a small drawing: the tape measure for prices, fitted and ready-made
    shapes for the comparison.

    Usage: <x-guide-card href="/ratgeber/..." title="..." motif="price|compare" level="h3">Text</x-guide-card>
--}}
@props(['href', 'title', 'motif', 'level' => 'h2'])

<article {{ $attributes->merge(['class' => 'group relative flex flex-col overflow-hidden rounded-2xl border border-line-strong bg-surface transition-shadow hover:shadow-xl hover:shadow-black/10']) }}>
    <div class="on-night flex h-36 items-center justify-center overflow-hidden px-8" aria-hidden="true">
        @if ($motif === 'price')
            <div class="motif-tape w-full max-w-xs"><span></span></div>
        @else
            <div class="flex items-end gap-6">
                <div class="grid grid-cols-3 gap-1.5">
                    @for ($i = 0; $i < 9; $i++)
                        <span class="size-5 rounded-md border-2 border-[#4b569c]"></span>
                    @endfor
                </div>
                <div class="grid grid-cols-3 gap-1.5">
                    <span class="col-span-2 h-5 rounded-md bg-tape"></span><span class="h-5 rounded-md bg-[#2f47e8]"></span>
                    <span class="h-5 rounded-md bg-[#2f47e8]"></span><span class="col-span-2 row-span-2 rounded-md bg-white/90"></span>
                    <span class="h-5 rounded-md bg-[#2f47e8]"></span>
                </div>
            </div>
        @endif
    </div>
    <div class="flex grow flex-col p-6">
        <{{ $level }} class="h-item">
            <a href="{{ $href }}" class="after:absolute after:inset-0 group-hover:text-accent-text">{{ $title }}</a>
        </{{ $level }}>
        <p class="mt-2 grow text-soft">{{ $slot }}</p>
        <p class="mt-4 font-bold text-accent-text underline decoration-1 underline-offset-4 group-hover:decoration-2" aria-hidden="true">Ratgeber lesen</p>
    </div>
</article>
