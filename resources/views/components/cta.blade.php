{{--
    Closing call to action of a page, leading to the contact form.

    Usage: <x-cta heading="Bereit für den Umbau?" button="Kontakt aufnehmen">Optional text</x-cta>
--}}
@props(['heading', 'button'])

<section class="bg-signal text-white">
    <div class="wrap section">
        <h2 class="max-w-3xl text-[clamp(2.25rem,10vw,4.5rem)] leading-none">{{ $heading }}</h2>
        @if ($slot->isNotEmpty())
            <p class="mt-5 max-w-2xl text-lg">{{ $slot }}</p>
        @endif
        <a href="/kontakt" class="btn btn-light mt-8 w-full sm:w-auto">{{ $button }}</a>
    </div>
</section>
