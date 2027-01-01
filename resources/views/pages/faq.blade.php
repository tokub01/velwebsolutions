@php
    use App\Faqs;

    $company = config('company');
    $categories = ['all' => 'Alle Fragen', ...Faqs::categories()];
    $faqs = array_values(Faqs::all());

    // What the client-side filter searches in, per entry.
    $filterEntries = array_map(
        fn (array $faq) => ['category' => $faq['category'], 'text' => $faq['question'].' '.$faq['answer']],
        $faqs,
    );

    $structuredData = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => array_map(
            fn (array $faq) => [
                '@type' => 'Question',
                'name' => $faq['question'],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq['answer']],
            ],
            $faqs,
        ),
    ];
@endphp

<x-layouts.guest
    title="Fragen zu Website- und Softwarekosten | VelWebSolutions"
    description="Was kostet eine Website oder Software, wie lange dauert ein Projekt, wem gehört der Code? Antworten zu Preisen, Ablauf, Technik und Support."
>
    @push('head')
        <script type="application/ld+json">{!! json_encode($structuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
    @endpush

    <div x-data="faq(@js($filterEntries))">
        <x-page-intro crumb="FAQ" heading="Häufige Fragen zu Website und Software">
            <p class="lead">Antworten zu Website- und Softwarekosten, Ablauf, Technik und Support.</p>
        </x-page-intro>

        <section class="wrap section grid gap-10 lg:grid-cols-[minmax(0,4fr)_minmax(0,7fr)] lg:gap-16">
            <div class="min-w-0 lg:sticky lg:top-24 lg:self-start">
                <label class="relative block">
                    <span class="sr-only">Fragen durchsuchen</span>
                    <x-icon name="search" class="pointer-events-none absolute top-1/2 left-3.5 size-5 -translate-y-1/2 text-soft" />
                    <input x-model="searchQuery" type="search" enterkeyhint="search" placeholder="Fragen durchsuchen" class="input pl-11">
                </label>

                <div class="mt-3 flex flex-wrap gap-2 lg:flex-col" role="group" aria-label="Kategorie">
                    @foreach ($categories as $id => $name)
                        <button
                            type="button"
                            class="filter"
                            @click="selectedCategory = @js($id)"
                            x-bind:aria-pressed="(selectedCategory === @js($id)).toString()"
                            aria-pressed="{{ $id === 'all' ? 'true' : 'false' }}"
                        >{{ $name }}</button>
                    @endforeach
                </div>
            </div>

            <div class="min-h-96 min-w-0">
                <h2 class="sr-only">Antworten</h2>
                <p class="sr-only" role="status" x-text="count === 1 ? '1 Frage' : count + ' Fragen'"></p>

                {{-- Native exclusive accordion: details with the same name close each other. --}}
                <div x-show="hasMatches" class="accordion border-t border-line">
                    @foreach ($faqs as $index => $faq)
                        <details name="faq" x-show="matches({{ $index }})" class="border-b border-line">
                            <summary class="flex items-start justify-between gap-4 py-5">
                                <h3 class="h-item">{{ $faq['question'] }}</h3>
                                <x-icon name="plus" class="accordion-icon mt-0.5 size-5 shrink-0 text-accent-text" />
                            </summary>
                            <div class="pb-7">
                                <p class="max-w-2xl whitespace-pre-line text-soft">{{ $faq['answer'] }}</p>
                                @if ($faq['links'])
                                    <div class="mt-5 flex flex-wrap gap-3">
                                        @foreach ($faq['links'] as $href => $label)
                                            <a href="{{ $href }}" class="btn btn-secondary btn-sm">{{ $label }}</a>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </details>
                    @endforeach
                </div>

                <div x-show="!hasMatches" x-cloak class="border-y border-line py-12">
                    <h3 class="h-item">Keine Treffer</h3>
                    <p class="mt-2 text-soft">Ändern Sie den Suchbegriff oder die Kategorie, oder fragen Sie mich direkt.</p>
                    <button type="button" @click="reset" class="btn btn-secondary mt-6">Filter zurücksetzen</button>
                </div>
            </div>
        </section>
    </div>

    <x-cta heading="Frage nicht beantwortet?">
        Schreiben Sie mir. Ich antworte {{ $company['response_time'] }}.
    </x-cta>
</x-layouts.guest>
