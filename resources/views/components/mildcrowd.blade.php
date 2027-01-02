{{--
    Mildcrowd, my own product (config/company.php), presented as such: what it is, what it looks like and how to join
    its test. A page that already shows the screenshots further up leaves them out with :pictures="false".

    Usage: <x-mildcrowd /> or <x-mildcrowd heading="…" :tinted="false" />
--}}
@props(['heading' => 'Mildcrowd: mein soziales Netzwerk ohne Werbung', 'tinted' => true, 'pictures' => true])

@php
    $links = config('company.mildcrowd');

    $facts = [
        'Keine Werbung, finanziert durch Mitgliedsbeiträge',
        'Kein Algorithmus, der Sie festhalten will',
        'Im Browser am PC, als App für iPhone und Android',
        'Chats mit Ende-zu-Ende-Verschlüsselung',
        'Komplett selbst entwickelt, vom Server bis zur Oberfläche',
    ];
@endphp

<section {{ $attributes->class(['border-t border-line bg-subtle' => $tinted]) }}>
    <div class="wrap section">
        <div class="grid gap-8 lg:grid-cols-2 lg:gap-16">
            <div>
                <h2 class="h-section">{{ $heading }}</h2>
                <p class="lead mt-4">Ein Netzwerk, das Ihnen Zeit zurückgibt: Beiträge erscheinen der Reihe nach, und irgendwann sind Sie durch.</p>
            </div>
            <ul class="checks self-end">
                @foreach ($facts as $fact)
                    <li><x-icon name="check" /><span>{{ $fact }}</span></li>
                @endforeach
            </ul>
        </div>

        @if ($pictures)
            <x-mildcrowd-shots class="mt-10 md:mt-14">Echte Screenshots aus Mildcrowd: am PC, auf dem iPhone und unter Android. Die Profile und Beiträge darin sind Beispiele.</x-mildcrowd-shots>
        @endif

        <div class="mt-10 flex flex-col gap-4 border-t border-line pt-8 md:flex-row md:items-center md:justify-between">
            <p class="text-soft">Noch vor dem Start: Ich suche Tester ab 18 Jahren, die Teilnahme ist kostenlos.</p>
            <div class="flex flex-col gap-3 sm:flex-row sm:flex-wrap">
                <a href="{{ $links['join'] }}" target="_blank" rel="noopener" class="btn btn-primary">Beim Test mitmachen</a>
                <a href="{{ $links['url'] }}" target="_blank" rel="noopener" class="btn btn-secondary">Mildcrowd ansehen</a>
            </div>
        </div>
    </div>
</section>
