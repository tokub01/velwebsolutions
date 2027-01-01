{{--
    Mildcrowd, my own product (config/company.php), presented as such: what it is and how to join its test. The screen
    is an illustration in the app's own colours with invented posts.

    Usage: <x-mildcrowd /> or <x-mildcrowd heading="…" :tinted="false" />
--}}
@props(['heading' => 'Mildcrowd: mein soziales Netzwerk ohne Werbung', 'tinted' => true])

@php
    $links = config('company.mildcrowd');

    $facts = [
        'Keine Werbung, finanziert durch Mitgliedsbeiträge',
        'Kein Algorithmus, der Sie festhalten will',
        'Für iPhone und Android, mit Servern in Deutschland',
        'Chats mit Ende-zu-Ende-Verschlüsselung',
    ];

    $posts = [
        ['name' => 'Lena Berger', 'meta' => 'vor 12 Min.', 'text' => 'Handy blieb heute am See in der Tasche. Herrlich.'],
        ['name' => 'Crowd Stadtgarten', 'meta' => 'vor 1 Std.', 'text' => 'Samstag Setzling-Tausch im Hof. Wer bringt Tomaten mit?'],
    ];
@endphp

<section {{ $attributes->class(['border-t border-line bg-subtle' => $tinted]) }}>
    <div class="wrap section grid gap-12 lg:grid-cols-[minmax(0,7fr)_minmax(0,5fr)] lg:items-center lg:gap-16">
        <div>
            <h2 class="h-section">{{ $heading }}</h2>
            <p class="lead mt-4">Ein Netzwerk, das Ihnen Zeit zurückgibt: Beiträge erscheinen der Reihe nach, und irgendwann sind Sie durch.</p>
            <ul class="checks mt-6">
                @foreach ($facts as $fact)
                    <li><x-icon name="check" /><span>{{ $fact }}</span></li>
                @endforeach
            </ul>
            <p class="mt-6 text-soft">Noch vor dem Start: Ich suche Tester ab 18 Jahren, die Teilnahme ist kostenlos.</p>
            <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:flex-wrap">
                <a href="{{ $links['join'] }}" target="_blank" rel="noopener" class="btn btn-primary">Beim Test mitmachen</a>
                <a href="{{ $links['url'] }}" target="_blank" rel="noopener" class="btn btn-secondary">Mildcrowd ansehen</a>
            </div>
        </div>

        <figure class="w-full max-w-xs justify-self-center">
            <div data-nosnippet role="img" aria-label="Beispiel der App Mildcrowd: zwei Beiträge der Reihe nach und darunter der Hinweis, dass man auf dem neuesten Stand ist" class="mild rounded-[2.5rem] border-8 border-[#1b1e33] p-4 shadow-2xl shadow-black/25">
                <p class="flex items-center gap-2 text-base font-extrabold tracking-tight">
                    <x-mildcrowd-logo class="size-7" /> mildcrowd
                </p>
                <p class="mt-3 text-xl font-extrabold">Start</p>
                <p class="mt-2 flex gap-1 text-xs font-bold">
                    <span class="mild-current rounded-full px-3 py-1">Gefolgt</span>
                    <span class="mild-soft px-3 py-1">Crowds</span>
                    <span class="mild-soft px-3 py-1">Neu</span>
                </p>
                <ul class="mt-3 grid gap-2">
                    @foreach ($posts as $post)
                        <li class="mild-card rounded-2xl p-3">
                            <p class="text-xs font-extrabold">{{ $post['name'] }} <span class="mild-soft font-medium">{{ $post['meta'] }}</span></p>
                            <p class="mt-1 text-[0.8125rem] leading-snug">{{ $post['text'] }}</p>
                        </li>
                    @endforeach
                </ul>
                <p class="mild-soft mt-4 px-2 pb-1 text-center text-xs font-bold">
                    <x-icon name="check" class="mx-auto mb-1 size-5" />
                    Du bist auf dem neuesten Stand. Zeit zum Durchatmen.
                </p>
            </div>
            <figcaption class="mt-4 text-center text-sm text-soft">Beispielansicht mit erfundenen Beiträgen.</figcaption>
        </figure>
    </div>
</section>
