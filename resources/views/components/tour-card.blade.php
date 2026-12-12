@props(['tour'])

@php
    // No dedicated "category label" column on tours, so infer a fitting
    // label from the title/excerpt as a light editorial touch.
    $t = mb_strtolower($tour->title.' '.($tour->excerpt ?? ''));
    $label = 'Insel-Erlebnis';
    if (str_contains($t, 'schnorchel') || str_contains($t, 'tauch') || str_contains($t, 'riff')) {
        $label = 'Riff & Meer';
    } elseif (str_contains($t, 'stone town') || str_contains($t, 'kultur') || str_contains($t, 'stadt') || str_contains($t, 'gewürz')) {
        $label = 'Kultur';
    } elseif (str_contains($t, 'dhow') || str_contains($t, 'boot') || str_contains($t, 'segel') || str_contains($t, 'sunset') || str_contains($t, 'safari blue')) {
        $label = 'Bootsausflug';
    }

    $currency = $tour->currency === 'EUR' ? '€' : $tour->currency;
    $price = $tour->price_hidden ? null : number_format((float) $tour->price_from, 0, ',', '.');
    $fallbackImg = asset('images/harry-mit-gaesten.jpg');
@endphp

<article class="zw-tc">
    <div class="zw-tc-media">
        <a href="{{ route('tours.show', $tour->slug) }}" tabindex="-1" aria-hidden="true">
            <img src="{{ $tour->featured_image_url }}" alt="{{ $tour->title }}" loading="lazy"
                 onerror="this.onerror=null;this.src='{{ $fallbackImg }}';">
        </a>

        <span class="zw-tc-price-tag">
            @if ($price)
                ab <span>{{ $price }} {{ $currency }}</span>
            @else
                <span>Preis auf Anfrage</span>
            @endif
        </span>

        @if ($tour->is_featured)
            <span class="zw-tc-badge">Beliebt</span>
        @endif
    </div>

    <div class="zw-tc-body">
        <div class="zw-tc-meta">
            <span class="zw-tc-cat">{{ $label }}</span>
            <span class="zw-tc-dur">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                {{ $tour->duration_label }}
            </span>
        </div>

        <h3 class="zw-tc-title">
            <a href="{{ route('tours.show', $tour->slug) }}">{{ $tour->title }}</a>
        </h3>

        <p class="zw-tc-excerpt">{{ $tour->excerpt }}</p>

        <div class="zw-tc-foot">
            <div>
                {{-- "Ab pro Person" only makes sense next to an actual figure. --}}
                @if ($price)
                    <div class="zw-tc-from">Ab pro Person</div>
                    <div class="zw-tc-amount">{{ $price }}<small>{{ $currency }}</small></div>
                @else
                    <div class="zw-tc-from">Individuelles Angebot</div>
                    <div class="zw-tc-amount" style="font-size:1.05rem;">Preis auf Anfrage</div>
                @endif
            </div>
            <a href="{{ route('tours.show', $tour->slug) }}" class="zw-tc-btn">
                Entdecken
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </a>
        </div>
    </div>
</article>
