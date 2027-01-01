{{--
    A guide: the text in a comfortable column and, beside it on large screens, the contents and the person to ask.

    Usage: <x-guide :contents="['fragen' => 'Häufige Fragen']"> ... <h2 id="fragen"> ... </x-guide>
--}}
@props(['contents'])

<div class="wrap section lg:grid lg:grid-cols-[minmax(0,1fr)_17rem] lg:gap-12 xl:grid-cols-[minmax(0,44rem)_minmax(0,1fr)] xl:gap-24">
    <div class="min-w-0">{{ $slot }}</div>

    <aside class="hidden lg:block">
        <div class="sticky top-28 grid gap-8">
            <nav aria-label="Inhalt">
                <p class="font-bold">Inhalt</p>
                <ul class="mt-3 border-l border-line-strong">
                    @foreach ($contents as $id => $label)
                        <li><a href="#{{ $id }}" class="-ml-px block border-l-2 border-transparent py-1.5 pl-4 text-[0.9375rem] leading-snug text-soft hover:border-accent hover:text-ink">{{ $label }}</a></li>
                    @endforeach
                </ul>
            </nav>

            <div class="rounded-2xl border border-line-strong p-6">
                <x-contact-person :email="false" />
                <p class="mt-4 text-[0.9375rem] text-soft">Fragen zu Ihrem Vorhaben? Das Erstgespräch ist kostenlos.</p>
                <a href="#anfrage" class="btn btn-primary mt-4 w-full">Erstgespräch anfragen</a>
            </div>
        </div>
    </aside>
</div>
