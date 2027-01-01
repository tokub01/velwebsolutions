{{--
    Closing call to action of a page, leading to the contact form.

    Usage: <x-cta heading="Sprechen wir über Ihr Vorhaben">Optional text</x-cta>
--}}
@props(['heading' => 'Sprechen wir über Ihr Vorhaben', 'button' => 'Projekt anfragen'])

<section class="wrap section">
    <div class="tile grid gap-8 bg-subtle lg:grid-cols-[1fr_auto] lg:items-center lg:gap-14 lg:p-12">
        <div>
            <h2 class="h-section">{{ $heading }}</h2>
            <p class="mt-4 max-w-2xl text-soft">
                @if ($slot->isNotEmpty())
                    {{ $slot }}
                @else
                    Das Erstgespräch ist kostenlos. Ich antworte {{ config('company.response_time') }}.
                @endif
            </p>
        </div>
        <div class="flex flex-col gap-3 sm:flex-row lg:flex-col">
            <a href="/kontakt" class="btn btn-primary">{{ $button }}</a>
            <a href="mailto:{{ config('company.email') }}" class="btn btn-secondary">E-Mail schreiben</a>
        </div>
    </div>
</section>
