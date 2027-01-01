{{--
    Illustration of a business website that brings enquiries, on a large screen and on a phone. Drawn in HTML with
    invented names and labelled as such.
--}}
<figure {{ $attributes->merge(['class' => 'relative sm:pb-12']) }}>
    <div data-nosnippet role="img" aria-label="Beispiel einer Website für einen Handwerksbetrieb am Computer und am Handy, mit Knopf für eine Terminanfrage">
        <div class="mock overflow-hidden rounded-2xl shadow-2xl shadow-black/40">
            <div class="mock-side mock-line flex items-center gap-1.5 border-b px-4 py-2.5">
                <span class="size-2.5 rounded-full bg-[#c5cae0]"></span><span class="size-2.5 rounded-full bg-[#c5cae0]"></span><span class="size-2.5 rounded-full bg-[#c5cae0]"></span>
                <span class="mock-soft ml-3 text-xs">ihr-betrieb.de</span>
            </div>
            <div class="mock-line flex items-center justify-between gap-3 border-b px-5 py-3 text-xs font-bold">
                <span class="text-sm font-extrabold">Muster Haustechnik</span>
                <span class="mock-soft hidden gap-4 sm:flex"><span>Leistungen</span><span>Über uns</span><span>Kontakt</span></span>
            </div>
            <div class="p-5 sm:p-6">
                <p class="text-2xl leading-tight font-extrabold tracking-tight sm:max-w-[70%]">Heizung und Bad aus einer Hand</p>
                <p class="mock-soft mt-2 text-[0.8125rem] sm:max-w-[60%]">Termin online anfragen, wir melden uns.</p>
                <span class="mt-4 inline-block rounded-lg bg-accent px-4 py-2 text-[0.8125rem] font-bold text-white">Termin anfragen</span>
                <div class="mt-5 grid grid-cols-3 gap-2 text-center text-xs font-bold sm:max-w-[70%]">
                    <span class="mock-side rounded-lg py-4">Wartung</span>
                    <span class="mock-side rounded-lg py-4">Einbau</span>
                    <span class="mock-side rounded-lg py-4">Notdienst</span>
                </div>
            </div>
        </div>

        <div class="mock absolute right-0 bottom-0 hidden w-40 rounded-[1.75rem] border-[6px] border-[#05071a] p-3 shadow-2xl shadow-black/50 sm:block lg:-right-4">
            <p class="text-[0.6875rem] font-extrabold">Muster Haustechnik</p>
            <p class="mt-2 text-sm leading-tight font-extrabold">Termin anfragen</p>
            <span class="mock-field mt-2 block rounded-md px-2 py-1.5 text-[0.6875rem]">Ihr Name</span>
            <span class="mock-field mt-1.5 block rounded-md px-2 py-1.5 text-[0.6875rem]">Wann passt es?</span>
            <span class="mt-2.5 block rounded-lg bg-accent py-2 text-center text-xs font-bold text-white">Absenden</span>
        </div>
    </div>

    <figcaption class="mt-4 text-sm text-soft">Beispielansicht mit erfundenen Daten.</figcaption>
</figure>
