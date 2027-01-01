{{--
    On phones: the way to an enquiry in reach of the thumb, on every page that sells something. It steps aside while
    a button or the form for it is on screen anyway (see resources/js/cta-bar.js).
--}}
@props(['href' => '/kontakt'])

<aside class="cta-bar md:hidden" aria-label="Schnell anfragen" data-cta-bar>
    <a href="{{ $href }}" class="btn btn-primary grow">Erstgespräch anfragen</a>
    <a href="mailto:{{ config('company.email') }}" class="icon-btn size-[3.125rem]!" aria-label="E-Mail schreiben"><x-icon name="mail" class="size-5" /></a>
</aside>
