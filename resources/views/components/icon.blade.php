{{-- Lucide icon as inline SVG. The path data lives in config/icons.php; the attributes match lucide's defaults. --}}
@props(['name'])

<svg {{ $attributes->merge(['class' => 'lucide lucide-'.$name]) }} xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! config('icons.'.$name) !!}</svg>
