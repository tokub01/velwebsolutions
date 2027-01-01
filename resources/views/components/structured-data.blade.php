{{--
    Structured data (schema.org) for search engines, added to the head of the page.

    Usage: <x-structured-data :data="[App\Seo::business()]" />
--}}
@props(['data'])

{{-- Built in PHP: Blade would read "@context" in the markup as its own directive. --}}
@php
    $document = ['@context' => 'https://schema.org', '@graph' => $data];
@endphp

@push('head')
    <script type="application/ld+json">{!! json_encode($document, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush
