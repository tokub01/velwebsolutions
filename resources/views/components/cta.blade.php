{{--
    Closing call to action of a page, leading to the contact form.

    Usage: <x-cta heading="Sprechen wir über Ihre Website">Optional text</x-cta>
--}}
@props(['heading' => 'Was soll Ihre Website leisten?', 'button' => 'Erstgespräch anfragen'])

<section class="bg-accent text-white" data-cta-cover>
    <div class="wrap section grid gap-8 lg:grid-cols-[1fr_auto] lg:items-center lg:gap-16">
        <div>
            <h2 class="h-section">{{ $heading }}</h2>
            <p class="mt-4 max-w-2xl text-lg">
                @if ($slot->isNotEmpty())
                    {{ $slot }}
                @else
                    Das Erstgespräch ist kostenlos. Ich antworte {{ config('company.response_time') }}.
                @endif
            </p>
        </div>
        <div class="flex flex-col gap-3 sm:flex-row lg:flex-col">
            <a href="/kontakt" class="btn btn-light focus-visible:outline-white">{{ $button }}</a>
            <a href="mailto:{{ config('company.email') }}" class="btn border-white/60 text-white hover:border-white focus-visible:outline-white">E-Mail schreiben</a>
        </div>
    </div>
</section>
