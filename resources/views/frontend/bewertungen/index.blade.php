@extends('layouts.frontend')

@php
    $title = 'Bewertungen';
    $description = 'Echte Bewertungen unserer Gäste – lesen Sie, wie andere Reisende ihre Sansibar-Touren mit Harry erlebt haben.';
    $reviewsCollection = $reviews instanceof \Illuminate\Contracts\Pagination\Paginator || $reviews instanceof \Illuminate\Pagination\LengthAwarePaginator ? $reviews->getCollection() : $reviews;
    $avgDisplay = $average ? number_format((float) $average, 1) : '4.9';
@endphp

@section('content')
<div class="relative overflow-hidden pb-28 pt-40" style="background:linear-gradient(180deg, color-mix(in srgb, var(--zanzibar-primary) 7%, white) 0%, white 55%);">
    <div class="pointer-events-none absolute -right-32 -top-32 size-96 rounded-full opacity-[.08] blur-3xl" style="background:var(--zanzibar-primary);" aria-hidden="true"></div>

    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div data-reveal class="max-w-2xl">
            <span class="zw-eyebrow text-sm font-semibold uppercase tracking-widest" style="color:var(--zanzibar-primary);">Bewertungen</span>
            <h1 class="mt-4 text-balance font-heading text-4xl font-semibold sm:text-5xl" style="color:var(--zanzibar-accent);">Was unsere Gäste sagen</h1>
            <div class="mt-5 flex items-center gap-2">
                <x-star-rating :rating="$avgDisplay" />
                <span class="font-heading text-lg font-semibold" style="color:var(--zanzibar-accent);">{{ $avgDisplay }}/5</span>
                <span class="text-sm text-[#0F172A]/60">({{ $reviews->total() }}+ Bewertungen)</span>
            </div>
        </div>

        @if ($reviewsCollection->isEmpty())
            <p class="mt-12 text-[#0F172A]/60">Bald finden Sie hier die ersten Gästebewertungen.</p>
        @else
            <div class="mt-14 columns-1 gap-6 sm:columns-2 lg:columns-3">
                @foreach ($reviewsCollection as $i => $review)
                    <figure data-reveal style="transition-delay:{{ min($i % 6, 5) * 0.06 }}s;" class="zw-card-lift mb-6 break-inside-avoid rounded-2xl border border-black/10 bg-white p-6 shadow-sm">
                        <svg class="size-6" style="color:var(--zanzibar-primary); opacity:.3;" viewBox="0 0 24 24" fill="currentColor"><path d="M9 7H6a2 2 0 0 0-2 2v3a2 2 0 0 0 2 2h1v3H5v2h2a2 2 0 0 0 2-2v-8a2 2 0 0 0-2-2Zm10 0h-3a2 2 0 0 0-2 2v3a2 2 0 0 0 2 2h1v3h-2v2h2a2 2 0 0 0 2-2v-8a2 2 0 0 0-2-2Z"/></svg>
                        <x-star-rating :rating="$review->rating" size="size-3.5" />
                        <blockquote class="mt-3 text-sm leading-relaxed text-[#0F172A]/90">&bdquo;{{ $review->comment }}&ldquo;</blockquote>
                        <figcaption class="mt-4 border-t border-black/10 pt-3 text-xs text-[#0F172A]/60">
                            <span class="font-semibold" style="color:var(--zanzibar-accent);">{{ $review->author_name }}</span>
                            @if ($review->author_origin) &middot; {{ $review->author_origin }} @endif
                            @if ($review->tour)
                                &middot; <a href="{{ route('tours.show', $review->tour->slug) }}" class="zw-link-sweep hover:text-[color:var(--zanzibar-primary)]">{{ $review->tour->title }}</a>
                            @endif
                        </figcaption>
                    </figure>
                @endforeach
            </div>

            <div class="mt-4">
                {{ $reviews->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
