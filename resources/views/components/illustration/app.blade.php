{{-- Illustration: one app on two phones. --}}
<div data-nosnippet {{ $attributes->merge(['class' => 'mock mock-line flex h-60 justify-center gap-2.5 overflow-hidden rounded-2xl border px-3 pt-5']) }} aria-hidden="true">
    <div class="mock-side w-full max-w-32 min-w-0 rounded-t-3xl border-x-[5px] border-t-[5px] border-[#05071a] px-1.5 pt-2">
        <span class="mx-auto block h-1.5 w-9 rounded-full bg-[#05071a]"></span>
        <p class="mt-2.5 px-0.5 text-sm font-extrabold">Heute</p>
        <ul class="mt-1.5 grid grid-cols-1 gap-1.5 text-xs font-bold">
            <li class="mock-card rounded-md px-1.5 py-1.5">08:00 <span class="chip mt-1 block w-fit" data-state="done">Erledigt</span></li>
            <li class="mock-card rounded-md px-1.5 py-1.5">10:30 <span class="chip mt-1 block w-fit" data-state="active">In Arbeit</span></li>
            <li class="mock-card rounded-md px-1.5 py-1.5">13:00 <span class="chip mt-1 block w-fit">Geplant</span></li>
        </ul>
    </div>
    <div class="mock-side w-full max-w-32 min-w-0 rounded-t-2xl border-x-[5px] border-t-[5px] border-[#05071a] px-2 pt-2">
        <span class="mx-auto block size-2 rounded-full bg-[#05071a]"></span>
        <p class="mt-2.5 text-sm font-extrabold">Auftrag</p>
        <ul class="mt-2 grid grid-cols-1 gap-2 text-xs font-medium">
            <li class="flex items-center gap-1.5"><span class="tick" data-done="true"><x-icon name="check" class="size-3" /></span> Fotos</li>
            <li class="flex items-center gap-1.5"><span class="tick" data-done="true"><x-icon name="check" class="size-3" /></span> Zeit</li>
            <li class="flex items-center gap-1.5"><span class="tick"></span> Fertig</li>
        </ul>
        <span class="mt-3 flex items-center justify-center gap-1.5 rounded-lg bg-accent py-2 text-xs font-bold text-white">
            <x-icon name="camera" class="size-3.5" /> Foto
        </span>
    </div>
</div>
