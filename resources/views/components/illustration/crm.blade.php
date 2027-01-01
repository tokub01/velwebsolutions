{{-- Illustration: everything that happened with one customer, in one place. --}}
<div data-nosnippet {{ $attributes->merge(['class' => 'mock mock-line h-60 rounded-2xl border p-5']) }} aria-hidden="true">
    <div class="flex items-center gap-3">
        <span class="grid size-10 place-items-center rounded-full bg-accent text-sm font-extrabold text-white">BM</span>
        <span class="leading-tight"><span class="block text-sm font-extrabold">Bäckerei Muster</span><span class="mock-soft block text-xs">Kundin seit März</span></span>
    </div>
    <ol class="mock-line mt-4 ml-5 grid gap-2.5 border-l-2 pl-5 text-[0.8125rem] leading-snug">
        <li><span class="block font-bold">Anfrage über die Website</span><span class="mock-soft">automatisch erfasst</span></li>
        <li><span class="block font-bold">Angebot verschickt</span><span class="mock-soft">als PDF erzeugt</span></li>
        <li><span class="block font-bold">Zahlung eingegangen</span><span class="mock-soft">Rechnung abgeschlossen</span></li>
    </ol>
</div>
