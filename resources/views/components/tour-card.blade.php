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

<div class="zw-card-lift group flex h-full flex-col overflow-hidden rounded-2xl bg-white shadow-[0_2px_20px_rgba(0,0,0,0.08)]">
    <div class="relative h-60 overflow-hidden" style="background-color:color-mix(in srgb, var(--zanzibar-primary) 8%, white);">
        <a href="{{ route('tours.show', $tour->slug) }}" class="block size-full">
            <img src="{{ $tour->featured_image_url }}" alt="{{ $tour->title }}" loading="lazy" class="size-full object-cover transition-transform duration-500 group-hover:scale-105">
        </a>

        <span class="pointer-events-none absolute left-3.5 top-3.5 rounded-full px-3.5 py-1.5 text-xs font-bold text-white backdrop-blur-sm" style="background-color:var(--zanzibar-accent);">
            @if ($tour->price_hidden)
                Preis auf Anfrage
            @else
                ab <span style="color:var(--zanzibar-secondary-light, var(--zanzibar-secondary));">{{ number_format((float) $tour->price_from, 0, ',', '.') }} {{ $tour->currency === 'EUR' ? '€' : $tour->currency }}</span>
            @endif
        </span>

        @if ($tour->is_featured)
            <span class="pointer-events-none absolute right-3.5 top-3.5 rounded-full px-3 py-1 text-xs font-bold text-white shadow-md" style="background-color:var(--zanzibar-secondary); color:var(--zanzibar-accent);">Beliebt</span>
        @endif
    </div>

    <div class="flex flex-1 flex-col p-6">
        <div class="mb-2.5 flex items-center gap-3.5">
            <span class="text-[10px] font-bold uppercase tracking-[0.18em]" style="color:var(--zanzibar-primary);">
                @if ($icon === 'boat') Bootsausflug
                @elseif ($icon === 'snorkel') Riff &amp; Meer
                @elseif ($icon === 'building') Kultur
                @else Insel-Erlebnis
                @endif
            </span>
            <span class="inline-flex items-center gap-1 text-[11px] text-[#0F172A]/50">
                <svg class="size-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                {{ $tour->duration_label }}
            </span>
        </div>

        <h3 class="font-heading flex-none text-xl font-bold leading-snug" style="color:var(--zanzibar-accent);">
            <a href="{{ route('tours.show', $tour->slug) }}" class="transition-colors hover:opacity-75">{{ $tour->title }}</a>
        </h3>
        <p class="mt-2.5 line-clamp-2 text-[13px] leading-relaxed text-[#0F172A]/55">{{ $tour->excerpt }}</p>

        <div class="mt-5 flex items-center justify-between border-t border-black/[.06] pt-4">
            <div>
                <div class="text-[10px] uppercase tracking-wide text-[#0F172A]/45">Ab pro Person</div>
                @if ($tour->price_hidden)
                    <div class="font-heading text-base font-bold" style="color:var(--zanzibar-primary);">Auf Anfrage</div>
                @else
                    <div class="font-heading text-2xl font-bold leading-none" style="color:var(--zanzibar-primary);">{{ number_format((float) $tour->price_from, 0, ',', '.') }} <span class="text-xs font-normal text-[#0F172A]/45">{{ $tour->currency === 'EUR' ? '€' : $tour->currency }}</span></div>
                @endif
            </div>
            <a href="{{ route('tours.show', $tour->slug) }}" class="inline-flex items-center gap-1.5 rounded-full border border-black/10 px-4 py-2 text-[11px] font-bold uppercase tracking-wide transition-colors" style="color:var(--zanzibar-accent);" onmouseover="this.style.background='var(--zanzibar-primary)';this.style.borderColor='var(--zanzibar-primary)';this.style.color='#fff';" onmouseout="this.style.background='';this.style.borderColor='';this.style.color='var(--zanzibar-accent)';">
                Entdecken
                <svg class="size-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </a>
        </div>
    </div>
</div>
