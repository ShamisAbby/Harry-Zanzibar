@props(['tour'])

@php
    // No dedicated "icon" column on tours, so infer a fitting glyph from the
    // title/category as a light visual touch on the circular badge.
    $t = mb_strtolower($tour->title.' '.($tour->excerpt ?? ''));
    $icon = 'palm';
    if (str_contains($t, 'schnorchel') || str_contains($t, 'tauch') || str_contains($t, 'riff')) {
        $icon = 'snorkel';
    } elseif (str_contains($t, 'stone town') || str_contains($t, 'kultur') || str_contains($t, 'stadt') || str_contains($t, 'gewürz')) {
        $icon = 'building';
    } elseif (str_contains($t, 'dhow') || str_contains($t, 'boot') || str_contains($t, 'segel') || str_contains($t, 'sunset') || str_contains($t, 'safari blue')) {
        $icon = 'boat';
    }
@endphp

<a href="{{ route('tours.show', $tour->slug) }}" class="group flex h-full flex-col overflow-hidden rounded-2xl border border-black/10 bg-white transition-shadow hover:shadow-xl hover:shadow-black/10">
    <div class="relative aspect-[4/3] overflow-hidden bg-[#0E7C86]/10">
        <img src="{{ $tour->featured_image_url }}" alt="{{ $tour->title }}" loading="lazy" class="size-full object-cover transition-transform duration-500 group-hover:scale-105">

        <span class="absolute left-3 top-3 flex size-9 items-center justify-center rounded-full text-white shadow-md" style="background-color:var(--zanzibar-primary);">
            @if ($icon === 'boat')
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 18h18l-2 3H5l-2-3Zm2-2 1-8h1l3 8M12 8V3m0 0 5 3-5 2Z"/></svg>
            @elseif ($icon === 'snorkel')
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 12c3-6 15-6 18 0M7 12a5 5 0 0 0 10 0M4 18c2 1 4 1 6 0s4-1 6 0 4 1 4 0"/></svg>
            @elseif ($icon === 'building')
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 21V9l8-6 8 6v12M9 21v-6h6v6M4 21h16"/></svg>
            @else
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22V10M12 10c-3-1-5-4-5-7 3 0 6 2 7 5m-2-5c1 3 4 5 7 5 0 3-2 6-5 7"/></svg>
            @endif
        </span>

        @if ($tour->is_featured)
            <span class="absolute right-3 top-3 rounded-full px-3 py-1 text-xs font-semibold text-white" style="background-color:var(--zanzibar-secondary);">Beliebt</span>
        @endif
    </div>

    <div class="flex flex-1 flex-col p-5">
        <h3 class="font-heading text-lg font-semibold transition-colors group-hover:opacity-80" style="color:var(--zanzibar-accent);">{{ $tour->title }}</h3>
        <p class="mt-2 line-clamp-2 flex-1 text-sm text-[#0B3D4C]/70">{{ $tour->excerpt }}</p>

        <div class="mt-4 flex items-center justify-between border-t border-black/10 pt-4">
            <span class="flex items-center gap-1.5 text-xs text-[#0B3D4C]/60">
                <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                {{ $tour->duration_label }}
            </span>
            @if ($tour->price_hidden)
                <span class="font-heading text-sm font-semibold" style="color:var(--zanzibar-primary);">Preis auf Anfrage</span>
            @else
                <span class="font-heading text-sm font-semibold" style="color:var(--zanzibar-primary);">ab {{ number_format((float) $tour->price_from, 0, ',', '.') }} {{ $tour->currency === 'EUR' ? '€' : $tour->currency }} p.P.</span>
            @endif
        </div>
    </div>
</a>
