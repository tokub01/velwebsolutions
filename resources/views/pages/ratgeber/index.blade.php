@php
    $title = 'Ratgeber zu Websites und Software | VelWebSolutions';
    $description = 'Ratgeber für Betriebe: was eine Website kostet, welche laufenden Kosten dazukommen und wann sich Individualsoftware statt Standardsoftware lohnt.';

@endphp

<x-layouts.guest :title="$title" :description="$description">
    <x-page-intro crumb="Ratgeber" heading="Ratgeber: Websites und Software">
        <p class="lead">Antworten auf Fragen, die vor einem Auftrag kommen: was eine Website kostet und wann sich Individualsoftware lohnt.</p>
    </x-page-intro>

    <section class="wrap section grid gap-6 md:grid-cols-2">
        <x-guide-card href="/ratgeber/was-kostet-eine-website" title="Was kostet eine Website 2027?" motif="price">
            Wovon der Preis abhängt, was laufend dazukommt und wie Sie Angebote vergleichen.
        </x-guide-card>
        <x-guide-card href="/ratgeber/individualsoftware-oder-standardsoftware" title="Individualsoftware oder Standardsoftware?" motif="compare">
            Wann ein fertiges Programm reicht und wann sich eine eigene Lösung lohnt.
        </x-guide-card>
    </section>

    <x-cta />
</x-layouts.guest>
