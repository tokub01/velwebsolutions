{{--
    The person behind the form, with photo: who reads the enquiry and answers it.

    Usage: <x-contact-person /> ; with :email="false" where the address is already on the page.
--}}
@props(['email' => true])

@php
    $company = config('company');
@endphp

<div {{ $attributes->merge(['class' => 'flex items-center gap-4']) }}>
    <span class="avatar">
        <x-portrait sizes="128px" alt="" />
    </span>
    <div class="min-w-0">
        <p class="font-bold leading-snug">{{ $company['owner'] }}</p>
        <p class="text-[0.9375rem] leading-snug text-soft">{{ $company['role'] }}, Ihr Ansprechpartner</p>
        @if ($email)
            <a href="mailto:{{ $company['email'] }}" class="link inline-flex min-h-8 items-center text-[0.9375rem] font-bold break-all">{{ $company['email'] }}</a>
        @endif
    </div>
</div>
