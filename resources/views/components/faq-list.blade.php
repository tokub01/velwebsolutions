{{--
    A short list of questions as a native accordion: one answer open at a time.

    Usage: <x-faq-list :faqs="['Frage?' => 'Antwort.']" />
--}}
@props(['faqs', 'name' => 'faq-page'])

<div {{ $attributes->merge(['class' => 'accordion border-t border-line']) }}>
    @foreach ($faqs as $question => $answer)
        <details name="{{ $name }}" class="border-b border-line">
            <summary class="flex items-start justify-between gap-4 py-5">
                <h3 class="h-item">{{ $question }}</h3>
                <x-icon name="plus" class="accordion-icon mt-0.5 size-5 shrink-0 text-accent-text" />
            </summary>
            <p class="max-w-2xl pb-6 whitespace-pre-line text-soft">{{ $answer }}</p>
        </details>
    @endforeach
</div>
