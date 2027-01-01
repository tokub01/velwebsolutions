{{-- Illustration: a business website that takes enquiries. --}}
<div data-nosnippet {{ $attributes->merge(['class' => 'mock mock-line h-60 overflow-hidden rounded-2xl border']) }} aria-hidden="true">
    <div class="mock-side mock-line flex items-center gap-1.5 border-b px-4 py-2.5">
        <span class="size-2.5 rounded-full bg-[#c5cae0]"></span><span class="size-2.5 rounded-full bg-[#c5cae0]"></span><span class="size-2.5 rounded-full bg-[#c5cae0]"></span>
        <span class="mock-soft ml-3 text-xs">ihr-betrieb.de</span>
    </div>
    <div class="p-5">
        <p class="text-lg leading-tight font-extrabold">Termin beim Profi, online gebucht</p>
        <span class="mt-3 inline-block rounded-lg bg-accent px-3 py-1.5 text-xs font-bold text-white">Termin anfragen</span>
        <div class="mt-4 grid grid-cols-3 gap-2 text-center text-xs font-bold">
            <span class="mock-side rounded-lg py-3">Wartung</span>
            <span class="mock-side rounded-lg py-3">Einbau</span>
            <span class="mock-side rounded-lg py-3">Notdienst</span>
        </div>
    </div>
</div>
