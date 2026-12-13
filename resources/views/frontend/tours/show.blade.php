@extends('layouts.frontend')

@php
    $title = $tour->meta_title ?: $tour->title;
    $description = $tour->meta_description ?: $tour->excerpt;
    $ogImage = $tour->featured_image_url;
    $dayLabels = ['mon' => 'Mo', 'tue' => 'Di', 'wed' => 'Mi', 'thu' => 'Do', 'fri' => 'Fr', 'sat' => 'Sa', 'sun' => 'So'];
    $availableDays = $tour->available_days ?? [];
@endphp

@push('schema')
@php
    $seoUrl = \App\Support\Seo::canonical(route('tours.show', $tour->slug));
    $hasOffer = ! $tour->price_hidden && (float) $tour->price_from > 0;
    $hasRating = $tour->review_count_cache > 0;
    $tourImages = collect([$tour->featured_image_url])
        ->merge($tour->gallery->take(5)->map(fn ($g) => asset('storage/'.$g->image_path)))
        ->reject(fn ($u) => str_contains($u, 'placeholder-'))->map(fn ($u) => \App\Support\Seo::absolute($u))->unique()->values()->all();
    $tourSchema = array_filter([
        '@context' => 'https://schema.org',
        // "Product" lets Google show the price and the star rating in results;
        // it is only valid when one of the two exists.
        '@type' => ($hasOffer || $hasRating) ? ['TouristTrip', 'Product'] : 'TouristTrip',
        '@id' => $seoUrl.'#tour',
        'name' => $tour->title,
        'description' => \App\Support\Seo::plain($tour->excerpt ?: $tour->description, 500),
        'url' => $seoUrl,
        'image' => $tourImages ?: null,
        'touristType' => ['Leisure', 'Deutschsprachige Reisende'],
        'availableLanguage' => ['de', 'en'],
        'provider' => ['@id' => \App\Support\Seo::base().'/#organization'],
        'brand' => ($hasOffer || $hasRating) ? ['@type' => 'Brand', 'name' => 'Harry Sansibar'] : null,
        'itinerary' => (\App\Models\Destination::ready() && $tour->destinations->isNotEmpty()) ? [
            '@type' => 'ItemList',
            'itemListElement' => $tour->destinations->values()->map(fn ($d, $i) => [
                '@type' => 'ListItem', 'position' => $i + 1,
                'item' => ['@type' => 'TouristDestination', 'name' => $d->name, 'url' => \App\Support\Seo::canonical(route('destinations.show', $d->slug))],
            ])->all(),
        ] : null,
        'offers' => $hasOffer ? [
            '@type' => 'Offer',
            'price' => number_format((float) $tour->price_from, 2, '.', ''),
            'priceCurrency' => $tour->currency ?: 'EUR',
            'availability' => 'https://schema.org/InStock',
            'url' => $seoUrl,
            'seller' => ['@id' => \App\Support\Seo::base().'/#organization'],
        ] : null,
        'aggregateRating' => $hasRating ? [
            '@type' => 'AggregateRating',
            'ratingValue' => (string) $tour->rating_cache,
            'reviewCount' => (int) $tour->review_count_cache,
            'bestRating' => '5',
            'worstRating' => '1',
        ] : null,
    ]);
@endphp
<script type="application/ld+json">
{!! json_encode($tourSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Sansibar Touren', 'item' => route('tours.index')],
        ['@type' => 'ListItem', 'position' => 3, 'name' => $tour->title, 'item' => route('tours.show', $tour->slug)],
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@if (!empty($tour->faqs))
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => collect($tour->faqs)->map(fn ($faq) => [
        '@type' => 'Question',
        'name' => $faq['question'] ?? '',
        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq['answer'] ?? ''],
    ])->all(),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@endif
@endpush


@push('head')
<style>
    .tg { display: grid; gap: .6rem; grid-template-columns: 1fr; }
    .tg-item { position: relative; overflow: hidden; border-radius: 1rem; aspect-ratio: 4 / 3; background: var(--lg-sky); }
    .tg-item img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }
    .tg-1 .tg-item { aspect-ratio: 16 / 8; }
    @media (min-width: 640px) {
        .tg { height: clamp(20rem, 42vw, 32rem); gap: .75rem; }
        .tg-item { aspect-ratio: auto; height: 100%; }
        .tg-1 { grid-template-columns: 1fr; }
        .tg-2 { grid-template-columns: 1fr 1fr; }
        .tg-3 { grid-template-columns: 2fr 1fr; grid-template-rows: 1fr 1fr; }
        .tg-3 .tg-item:first-child { grid-row: span 2; }
        .tg-4 { grid-template-columns: 2fr 1fr 1fr; grid-template-rows: 1fr 1fr; }
        .tg-4 .tg-item:first-child { grid-row: span 2; }
        .tg-4 .tg-item:nth-child(2) { grid-column: span 2; }
        .tg-5 { grid-template-columns: 2fr 1fr 1fr; grid-template-rows: 1fr 1fr; }
        .tg-5 .tg-item:first-child { grid-row: span 2; }
        .tg-item:first-child { border-radius: 1.1rem 1rem 1rem 1.1rem; }
    }
</style>
@endpush

@section('content')
<div class="pb-24 pt-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <nav class="py-4 text-sm text-[#0F172A]/60">
            <a href="{{ route('tours.index') }}" class="hover:text-[color:var(--zanzibar-primary)]">Sansibar Touren</a>
            <span class="mx-2">/</span>
            <span class="text-[#0F172A]">{{ $tour->title }}</span>
        </nav>

        {{-- Gallery: the layout adapts to the number of photos so it never
             leaves empty cells (1 = full width, 2 = halves, 3–5 = mosaic). --}}
        @php
            $galleryImages = $tour->gallery->take(5);
            $gCount = max($galleryImages->count(), 1);
        @endphp
        <div data-reveal="zoom" class="tg tg-{{ $gCount }}">
            @if ($galleryImages->isNotEmpty())
                @foreach ($galleryImages as $i => $item)
                    <div class="zw-media-zoom tg-item">
                        <img src="{{ $item->image_url }}" alt="{{ $tour->title }}{{ $i ? ' – Bild '.($i + 1) : '' }}" {{ $i ? 'loading=lazy' : 'fetchpriority=high' }}>
                    </div>
                @endforeach
            @else
                <div class="zw-media-zoom tg-item">
                    <img src="{{ $tour->featured_image_url }}" alt="{{ $tour->title }}" fetchpriority="high">
                </div>
            @endif
        </div>
    </div>

    <div class="mx-auto mt-10 grid max-w-7xl grid-cols-1 gap-12 px-4 sm:px-6 lg:grid-cols-3 lg:px-8">
        {{-- Main content --}}
        <div data-reveal class="lg:col-span-2">
            <div class="flex flex-wrap items-center gap-3">
                <span class="rounded-full px-3 py-1 text-xs font-semibold text-white" style="background-color:var(--zanzibar-primary);">
                    {{ optional($tour->category)->type === 'multi-day' ? 'Mehrtagestour' : 'Tagesausflug' }}
                </span>
                @if ($tour->review_count_cache > 0)
                    <x-star-rating :rating="$tour->rating_cache" :count="$tour->review_count_cache" />
                @endif
            </div>

            <h1 class="mt-4 text-balance font-heading text-3xl font-semibold sm:text-4xl" style="color:var(--zanzibar-accent);">{{ $tour->title }}</h1>
            <p class="mt-3 text-lg leading-relaxed text-[#0F172A]/70">{{ $tour->excerpt }}</p>

            <div class="mt-6 flex flex-wrap gap-6 border-y border-black/10 py-5 text-sm">
                <span class="flex items-center gap-2">
                    <svg class="size-4" style="color:var(--zanzibar-primary);" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                    {{ $tour->duration_label }}
                </span>
                @if ($tour->location_name)
                    <span class="flex items-center gap-2">
                        <svg class="size-4" style="color:var(--zanzibar-primary);" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s7-6.5 7-12a7 7 0 1 0-14 0c0 5.5 7 12 7 12Z"/><circle cx="12" cy="10" r="2.5"/></svg>
                        {{ $tour->location_name }}
                    </span>
                @endif
            </div>

            @if (!empty($tour->highlights))
                <div class="mt-8">
                    <h2 class="font-heading text-xl font-semibold" style="color:var(--zanzibar-accent);">Highlights</h2>
                    <ul class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">
                        @foreach ($tour->highlights as $highlight)
                            <li class="flex items-start gap-2 text-sm">
                                <svg class="mt-0.5 size-4 shrink-0 text-emerald-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m5 13 4 4L19 7"/></svg>
                                {{ $highlight }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="mt-8">
                <h2 class="font-heading text-xl font-semibold" style="color:var(--zanzibar-accent);">Über diese Tour</h2>
                <div class="prose mt-4 max-w-none text-sm leading-relaxed">
                    {!! $tour->description !!}
                </div>
            </div>

            @if (!empty($tour->included) || !empty($tour->excluded))
                <div class="mt-8 grid grid-cols-1 gap-6 sm:grid-cols-2">
                    @if (!empty($tour->included))
                        <div>
                            <h3 class="font-heading font-semibold" style="color:var(--zanzibar-accent);">Inklusive</h3>
                            <ul class="mt-3 space-y-2 text-sm">
                                @foreach ($tour->included as $item)
                                    <li class="flex items-start gap-2">
                                        <svg class="mt-0.5 size-4 shrink-0 text-emerald-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m5 13 4 4L19 7"/></svg>
                                        {{ $item }}
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    @if (!empty($tour->excluded))
                        <div>
                            <h3 class="font-heading font-semibold" style="color:var(--zanzibar-accent);">Exklusive</h3>
                            <ul class="mt-3 space-y-2 text-sm text-[#0F172A]/60">
                                @foreach ($tour->excluded as $item)
                                    <li class="flex items-start gap-2">
                                        <svg class="mt-0.5 size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18M6 6l12 12"/></svg>
                                        {{ $item }}
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            @endif

            @if (!empty($availableDays))
                <div class="mt-8">
                    <h3 class="font-heading font-semibold" style="color:var(--zanzibar-accent);">Verfügbarkeit</h3>
                    <div class="mt-3 flex gap-2">
                        @foreach ($dayLabels as $key => $label)
                            <span class="flex size-9 items-center justify-center rounded-full text-xs font-medium {{ in_array($key, $availableDays) ? 'text-white' : 'bg-black/5 text-[#0F172A]/30' }}"
                                  @if(in_array($key, $availableDays)) style="background-color:var(--zanzibar-primary);" @endif>
                                {{ $label }}
                            </span>
                        @endforeach
                    </div>
                    @if ($tour->availability_note)
                        <p class="mt-3 text-sm text-[#0F172A]/60">{{ $tour->availability_note }}</p>
                    @endif
                </div>
            @endif

            @if ($tour->latitude && $tour->longitude)
                @php
                    $delta = 0.06;
                    $bbox = ($tour->longitude - $delta).','.($tour->latitude - $delta).','.($tour->longitude + $delta).','.($tour->latitude + $delta);
                    $mapSrc = "https://www.openstreetmap.org/export/embed.html?bbox={$bbox}&marker={$tour->latitude},{$tour->longitude}&layer=mapnik";
                @endphp
                <div class="mt-8">
                    <h2 class="font-heading text-xl font-semibold" style="color:var(--zanzibar-accent);">Lage</h2>
                    <div class="mt-4 overflow-hidden rounded-2xl border border-black/10">
                        @if ($tour->location_name)
                            <div class="flex items-center gap-2 border-b border-black/10 bg-white px-4 py-3 text-sm font-medium">
                                <svg class="size-4" style="color:var(--zanzibar-primary);" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s7-6.5 7-12a7 7 0 1 0-14 0c0 5.5 7 12 7 12Z"/><circle cx="12" cy="10" r="2.5"/></svg>
                                {{ $tour->location_name }}
                            </div>
                        @endif
                        <iframe title="Karte: {{ $tour->location_name ?? 'Tourstandort' }}" src="{{ $mapSrc }}" class="h-72 w-full" loading="lazy"></iframe>
                    </div>
                </div>
            @endif

            @if (!empty($tour->faqs))
                <div class="mt-8">
                    <h2 class="font-heading text-xl font-semibold" style="color:var(--zanzibar-accent);">Häufige Fragen</h2>
                    <x-faq-accordion :faqs="$tour->faqs" />
                </div>
            @endif

            {{-- Reviews --}}
            <div class="mt-8">
                <h2 class="font-heading text-xl font-semibold" style="color:var(--zanzibar-accent);">Bewertungen</h2>

                @if ($tour->approvedReviews->isNotEmpty())
                    <div class="mt-4 space-y-4">
                        @foreach ($tour->approvedReviews as $review)
                            <div class="rounded-xl border border-black/10 p-5">
                                <x-star-rating :rating="$review->rating" size="size-3.5" />
                                <p class="mt-2 text-sm">&bdquo;{{ $review->comment }}&ldquo;</p>
                                <p class="mt-3 text-xs font-medium text-[#0F172A]/60">
                                    {{ $review->author_name }}
                                    @if ($review->author_origin) &middot; {{ $review->author_origin }} @endif
                                </p>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="mt-4 text-sm text-[#0F172A]/60">Seien Sie der Erste, der diese Tour bewertet.</p>
                @endif

                @if (session('review_success'))
                    <div class="mt-6 rounded-xl bg-emerald-50 p-4 text-sm text-emerald-700">{{ session('review_success') }}</div>
                @endif

                <details class="mt-6 rounded-xl border border-black/10 p-5">
                    <summary class="cursor-pointer font-heading font-semibold" style="color:var(--zanzibar-accent);">Eigene Bewertung abgeben</summary>
                    <form action="{{ route('reviews.store', $tour->id) }}" method="POST" class="mt-4 space-y-4">
                        @csrf
                @include('partials.antispam')
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label class="text-sm font-medium">Name</label>
                                <input type="text" name="author_name" required class="mt-1.5 w-full rounded-lg border border-black/10 px-3 py-2 text-sm">
                            </div>
                            <div>
                                <label class="text-sm font-medium">Herkunft (optional)</label>
                                <input type="text" name="author_origin" class="mt-1.5 w-full rounded-lg border border-black/10 px-3 py-2 text-sm">
                            </div>
                        </div>
                        <div>
                            <label class="text-sm font-medium">Bewertung</label>
                            <select name="rating" required class="mt-1.5 w-full rounded-lg border border-black/10 px-3 py-2 text-sm">
                                <option value="5">5 - Ausgezeichnet</option>
                                <option value="4">4 - Sehr gut</option>
                                <option value="3">3 - Gut</option>
                                <option value="2">2 - Ausreichend</option>
                                <option value="1">1 - Mangelhaft</option>
                            </select>
                        </div>
                        <div>
                            <label class="text-sm font-medium">Ihr Erfahrungsbericht</label>
                            <textarea name="comment" rows="4" required class="mt-1.5 w-full rounded-lg border border-black/10 px-3 py-2 text-sm"></textarea>
                        </div>
                        <button type="submit" class="zw-btn rounded-full px-6 py-2.5 text-sm font-semibold text-white" style="background-color:var(--zanzibar-primary);">Bewertung senden</button>
                    </form>
                </details>
            </div>
        </div>

        {{-- Sidebar --}}
        <div data-reveal="right" class="lg:col-span-1">
            <div class="sticky top-28 space-y-6">
                <div class="rounded-3xl border border-black/10 bg-white p-6 shadow-sm">
                    @if ($tour->price_hidden)
                        <p class="text-sm text-[#0F172A]/60">Individuelles Angebot</p>
                        <p class="mt-1 font-heading text-2xl font-semibold" style="color:var(--zanzibar-primary);">Preis auf Anfrage</p>
                        <p class="mt-2 text-sm leading-relaxed text-[#0F172A]/60">
                            Der Preis hängt von der Personenzahl, dem Abholort und dem gewünschten Programm ab.
                        </p>
                    @else
                        <p class="text-sm text-[#0F172A]/60">Preis pro Person ab</p>
                        <p class="mt-1 font-heading text-3xl font-semibold" style="color:var(--zanzibar-primary);">{{ number_format((float) $tour->price_from, 0, ',', '.') }} {{ $tour->currency }}</p>
                    @endif
                </div>

                <div class="rounded-3xl border border-black/10 bg-white p-6 shadow-sm transition-shadow duration-300 hover:shadow-lg">
                    <h3 class="font-heading text-lg font-semibold" style="color:var(--zanzibar-accent);">
                        {{ $tour->price_hidden ? 'Unverbindlich anfragen' : 'Jetzt anfragen' }}
                    </h3>
                    <p class="mt-1 text-sm text-[#0F172A]/60">
                        Unverbindliche Anfrage für &bdquo;{{ $tour->title }}&ldquo; – Harry antwortet persönlich.
                    </p>
                    <a href="{{ $tour->price_hidden ? route('enquiry.create', $tour->slug) : route('booking.create', $tour->slug) }}"
                       class="zw-btn mt-5 flex w-full items-center justify-center rounded-full px-6 py-3 text-sm font-semibold text-white"
                       style="background-color:var(--zanzibar-primary);">
                        {{ $tour->price_hidden ? 'Unverbindlich anfragen' : 'Jetzt buchen' }}
                    </a>

                    <form method="POST" action="{{ route('wishlist.toggle', $tour->id) }}" class="mt-3" id="zw-wishlist-form">
                        @csrf
                        <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-full border border-black/10 px-6 py-2.5 text-sm font-semibold text-[#0F172A] transition-colors duration-300 hover:bg-black/5">
                            <svg class="size-4" viewBox="0 0 24 24" fill="{{ in_array($tour->id, session('wishlist', [])) ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.6l-1-1a5.5 5.5 0 1 0-7.8 7.8l1 1L12 21l7.8-7.8 1-1a5.5 5.5 0 0 0 0-7.6Z"/></svg>
                            {{ in_array($tour->id, session('wishlist', [])) ? 'Auf Wunschliste' : 'Zur Wunschliste' }}
                        </button>
                    </form>

                    <div class="mt-4 flex items-center gap-2 border-t border-black/10 pt-4 text-sm text-[#0F172A]/60">
                        <span>Lieber direkt schreiben?</span>
                        <a data-zw-track="whatsapp_click" data-zw-label="show.blade" href="https://wa.me/{{ \App\Models\Setting::get('whatsapp_number', '255628256724') }}?text={{ rawurlencode('Hallo Harry! Ich interessiere mich für "'.$tour->title.'".') }}" target="_blank" rel="noopener noreferrer" class="zw-link-sweep inline-flex items-center gap-1 font-semibold text-[#25D366]">
                            <svg class="size-4" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 0 0-8.6 15L2 22l5.2-1.4A10 10 0 1 0 12 2Z"/></svg>
                            WhatsApp
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if ($relatedTours->isNotEmpty())
        <div class="mx-auto mt-20 max-w-7xl px-4 sm:px-6 lg:px-8">
            <h2 data-reveal class="font-heading text-2xl font-semibold" style="color:var(--zanzibar-accent);">Das könnte Ihnen auch gefallen</h2>
            <div class="mt-6 grid grid-cols-1 gap-6 sm:grid-cols-3">
                @foreach ($relatedTours as $i => $related)
                    <div data-reveal style="transition-delay:{{ $i * 0.08 }}s;"><x-tour-card :tour="$related" /></div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
