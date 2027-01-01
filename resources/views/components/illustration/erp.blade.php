{{-- Illustration: an order on its way from enquiry to invoice. --}}
<div data-nosnippet {{ $attributes->merge(['class' => 'mock mock-line h-60 rounded-2xl border p-5']) }} aria-hidden="true">
    <ol class="grid gap-2 text-sm font-bold">
        <li class="mock-side flex items-center justify-between rounded-lg px-3 py-2"><span>Anfrage</span><span class="chip" data-state="done">Erledigt</span></li>
        <li class="mock-side flex items-center justify-between rounded-lg px-3 py-2"><span>Angebot als PDF</span><span class="chip" data-state="done">Erledigt</span></li>
        <li class="mock-current flex items-center justify-between rounded-lg px-3 py-2"><span>Auftrag</span><span class="chip" data-state="active">In Arbeit</span></li>
        <li class="mock-side flex items-center justify-between rounded-lg px-3 py-2"><span>Rechnung</span><span class="chip">Offen</span></li>
    </ol>
</div>
