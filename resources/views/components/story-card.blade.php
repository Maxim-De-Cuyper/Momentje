@props([
    'question' => null,
    'dynamic' => false,
    'showButton' => true,
])

<div
    class="relative overflow-hidden rounded-t-2xl border border-blush
           bg-white px-6 py-8 text-center shadow-lg sm:px-8 sm:py-10"
>
    {{-- Decorative top line --}}
    <div
        class="absolute inset-x-0 top-0 h-1 bg-terracotta"
        aria-hidden="true"
    ></div>

    <div class="flex flex-col items-center gap-4">
        <span
            class="rounded-full px-3 py-1
                   text-xs font-bold uppercase tracking-widest text-earth self-start mb-4"
        >
            Een vraag voor jullie
        </span>

        @if ($dynamic)
            <p
                class="font-serif text-xl font-bold leading-snug
                       text-navy sm:text-2xl"
                x-text="question"
                aria-live="polite"
            ></p>
        @else
            <p
                class="font-serif text-xl font-bold leading-snug
                       text-navy sm:text-2xl"
            >
                “{{ $question }}”
            </p>
        @endif

        <img
            src="{{ asset('lemniscaat - Blauw.svg') }}"
            alt=""
            class="w-12 h-fit object-contain"
        >
    </div>
</div>
