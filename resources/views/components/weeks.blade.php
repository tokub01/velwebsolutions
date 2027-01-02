{{-- The duration of a package on a scale of three months, one field per week. The text next to it says the same, so screen readers skip it. --}}
@props(['from', 'to', 'max' => 13])

<span {{ $attributes->merge(['class' => 'weeks']) }} style="--weeks: {{ $max }}; --sure: {{ round($from / $max * 100, 3) }}%; --span: {{ round(($to - $from) / $max * 100, 3) }}%" aria-hidden="true"><span></span><span></span></span>
