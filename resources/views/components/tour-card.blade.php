@props(['tour'])

<a href="{{ route('tours.show', $tour->slug) }}" class="group flex h-full flex-col overflow-hidden rounded-2xl border border-black/10 bg-white transition-shadow hover:shadow-xl hover:shadow-black/10">
    <div class="relative aspect-[4/3] overflow-hidden bg-[#0E7C86]/10">
        <img src="{{ $tour->featured_image_url }}" alt="{{ $tour->title }}" loading="lazy" class="size-full object-cover transition-transform duration-500 group-hover:scale-105">
        <span class="absolute left-3 top-3 rounded-full bg-white/90 px-3 py-1 text-xs font-semibold" style="color:var(--zanzibar-accent);">
            {{ optional($tour->category)->type === 'multi-day' ? 'Mehrtagestour' : 'Tagesausflug' }}
        </span>
        @if ($tour->is_featured)
            <span class="absolute right-3 top-3 rounded-full px-3 py-1 text-xs font-semibold text-white" style="background-color:var(--zanzibar-secondary);">Beliebt</span>
        @endif
    </div>

    <div class="flex flex-1 flex-col p-5">
        <x-star-rating :rating="$tour->rating_cache" :count="$tour->review_count_cache" size="size-3.5" />

        <h3 class="mt-3 font-heading text-lg font-semibold transition-colors group-hover:opacity-80">{{ $tour->title }}</h3>
        <p class="mt-2 line-clamp-2 flex-1 text-sm text-[#0B3D4C]/70">{{ $tour->excerpt }}</p>

        <div class="mt-4 flex items-center justify-between border-t border-black/10 pt-4">
            <span class="flex items-center gap-1.5 text-xs text-[#0B3D4C]/60">
                <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                {{ $tour->duration_label }}
            </span>
            @if ($tour->price_hidden)
                <span class="font-heading text-sm font-semibold" style="color:var(--zanzibar-primary);">Preis auf Anfrage</span>
            @else
                <span class="font-heading text-lg font-semibold" style="color:var(--zanzibar-primary);">ab {{ number_format((float) $tour->price_from, 0, ',', '.') }} {{ $tour->currency }}</span>
            @endif
        </div>
    </div>
</a>
