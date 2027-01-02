{{--
    The enquiry section at the end of a page: the short form, and what happens after it is sent.

    Usage: <x-enquiry topic="Website-Pflege" heading="Website-Pflege anfragen" />
--}}
@props(['topic' => null, 'heading' => 'Was soll Ihre Website leisten?'])

@php
    $company = config('company');

    $steps = [
        'Ich melde mich' => ucfirst($company['response_time']).'.',
        'Kostenloses Erstgespräch' => 'Online, ohne Anfahrt. Wir klären Ziele, Umfang und Paket.',
        'Verbindliches Angebot' => 'Mit Festpreis und Zeitplan. Bezahlt wird '.$company['payment_short'].'.',
    ];
@endphp

<section id="anfrage" class="border-t border-line bg-subtle" data-cta-cover>
    <div class="wrap section grid gap-x-16 gap-y-10 lg:grid-cols-[minmax(0,5fr)_minmax(0,6fr)] lg:grid-rows-[auto_1fr]">
        <div>
            <h2 class="h-section">{{ $heading }}</h2>
            <p class="lead mt-4">Das Erstgespräch ist kostenlos. Ich antworte {{ $company['response_time'] }}.</p>
        </div>

        <div class="rounded-2xl border border-line bg-surface p-5 sm:p-8 lg:col-start-2 lg:row-span-2 lg:row-start-1">
            <x-enquiry-form :topics="$company['topics']" :topic="$topic" />
        </div>

        <div class="lg:col-start-1">
            <h3 class="h-item">So geht es weiter</h3>
            <ol class="mt-5 grid gap-5">
                @foreach ($steps as $title => $text)
                    <li class="grid grid-cols-[2rem_1fr] gap-3">
                        <span class="grid size-8 place-items-center rounded-full bg-tape text-sm font-extrabold text-[#211a05]" aria-hidden="true">{{ $loop->iteration }}</span>
                        <div>
                            <p class="pt-1 font-bold leading-snug">{{ $title }}</p>
                            <p class="mt-1 text-[0.9375rem] text-soft">{{ $text }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
            <x-contact-person class="mt-8 border-t border-line-strong pt-6" />
        </div>
    </div>
</section>
