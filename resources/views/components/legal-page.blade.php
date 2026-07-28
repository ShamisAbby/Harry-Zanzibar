@props(['title', 'updatedAt' => null])

<div class="pb-24 pt-32">
    <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
        <h1 data-reveal class="text-balance font-heading text-3xl font-semibold sm:text-4xl" style="color:var(--zanzibar-accent);">{{ $title }}</h1>
        @if ($updatedAt)
            <p class="mt-2 text-sm text-[#0F172A]/60">Stand: {{ $updatedAt }}</p>
        @endif
        <div data-reveal style="transition-delay:.08s;" class="prose mt-8 max-w-none text-sm leading-relaxed text-[#0F172A]/90">
            {{ $slot }}
        </div>
    </div>
</div>
