@extends('layouts.frontend')

@php
    $title = null;
    $description = 'Individuelle Sansibar Touren, Safari Blue Bootsausflüge und Insel-Erlebnisse mit einem deutschsprachigen, ortsansässigen Reiseleiter. Persönlich geplant, auf Deutsch begleitet.';
    $keywords = 'Sansibar Touren, Zanzibar Tours, Sansibar Safari, Safari Blue, Zanzibar Safari, deutschsprachiger Reiseleiter Sansibar, lokaler Tourguide Zanzibar, Sansibar Ausflüge, Sansibar Reiseleiter Deutsch, Tansania Safari kombinieren';
@endphp

@push('schema')
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => collect([
        ['q' => 'Sprechen die Reiseleiter wirklich Deutsch?', 'a' => 'Ja. Harry und sein Team führen alle Sansibar Touren persönlich auf Deutsch durch – keine Übersetzung, keine Missverständnisse, sondern echte Kommunikation auf Augenhöhe.'],
        ['q' => 'Bietet Harry auch Safari-Touren an?', 'a' => 'Auf Sansibar selbst ist die beliebteste "Safari" die Bootstour Safari Blue. Für eine klassische Tansania-Safari auf dem Festland vermitteln wir Sie an unsere vertrauten Partner und verbinden das gerne mit Ihrem Sansibar-Aufenthalt.'],
        ['q' => 'Wie läuft die Buchung und Bezahlung ab?', 'a' => 'Sie stellen eine Anfrage über das Buchungsformular oder WhatsApp, erhalten eine persönliche Bestätigung mit allen Details und bezahlen bequem vor Ort oder per Überweisung.'],
        ['q' => 'Sind die Touren auch für Familien mit Kindern geeignet?', 'a' => 'Absolut. Viele unserer Ausflüge, etwa Safari Blue oder Prison Island, sind bei Familien besonders beliebt. Wir passen Tempo und Programm gerne an Kinder an.'],
    ])->map(fn ($f) => [
        '@type' => 'Question',
        'name' => $f['q'],
        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']],
    ])->values(),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@endpush

@section('content')

{{-- ============ HERO ============ --}}
<section class="zw-hero relative flex items-center justify-center overflow-hidden" style="height:100vh; height:100dvh;">
    <div class="absolute inset-0" data-parallax="0.06">
        @if ($heroSlides->isNotEmpty())
            <img src="{{ $heroSlides->first()->image_url }}" alt="Harry mit Gästen am Strand von Sansibar" class="size-full scale-110 object-cover">
        @else
            <picture>
                <source srcset="{{ asset('images/hero-harry-guests.webp') }}" type="image/webp">
                <img src="{{ asset('images/hero-harry-guests.png') }}" alt="Harry mit Gästen am Strand von Sansibar" class="size-full scale-110 object-cover">
            </picture>
        @endif
    </div>
    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-black/45"></div>
    <div class="absolute inset-0" style="background: radial-gradient(ellipse at center, transparent 40%, rgba(0,0,0,.35) 100%);"></div>

    {{-- Floating decorative tropical accents --}}
    <span class="zw-floating-slow zw-floating-delay pointer-events-none absolute right-[8%] top-[18%] hidden text-2xl opacity-70 drop-shadow sm:block lg:text-3xl" aria-hidden="true">🐚</span>
    <span class="zw-floating zw-floating-delay-2 pointer-events-none absolute left-[10%] bottom-[28%] hidden text-2xl opacity-60 drop-shadow md:block" aria-hidden="true">⛵</span>
    <span class="zw-floating-slow pointer-events-none absolute right-[6%] bottom-[24%] hidden text-2xl opacity-60 drop-shadow md:block" aria-hidden="true">🐠</span>

    <div class="relative mx-auto max-w-5xl px-4 pb-16 pt-16 text-center sm:px-6 sm:pb-10 sm:pt-20 lg:px-8">
        <p data-reveal class="mb-3 text-xs font-semibold uppercase tracking-[0.3em] text-white/60">Sansibar Touren &middot; Ihr Guide seit über 12 Jahren</p>

        <p data-reveal class="mb-4 inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-4 py-1.5 text-sm font-medium text-white backdrop-blur-sm sm:mb-5">
            <span aria-hidden="true">⭐</span>
            Deutschsprachiger, ortsansässiger Reiseleiter auf Sansibar
        </p>

        <h1 data-reveal class="text-balance font-heading text-4xl font-semibold leading-[1.1] text-white drop-shadow-sm sm:text-6xl lg:text-7xl" style="transition-delay:.08s;">
            Sansibar. Auf Deutsch.<br>
            <span class="font-script text-5xl font-normal sm:text-7xl lg:text-8xl" style="color:var(--zanzibar-secondary);">Persönlich erlebt.</span>
        </h1>

        <p data-reveal class="mx-auto mt-4 max-w-2xl text-balance text-base text-white/85 sm:mt-6 sm:text-lg" style="transition-delay:.16s;">
            {{ \App\Models\Setting::get('home_intro_text', 'Harry ist Ihr deutschsprachiger, ortsansässiger Reiseleiter auf Sansibar – von Safari Blue und Schnorcheltouren an traumhaften Riffen bis zu individuell geplanten Mehrtagesreisen entlang der schönsten Strände der Insel.') }}
        </p>

        <div data-reveal class="mt-7 flex flex-col items-center justify-center gap-4 sm:mt-9 sm:flex-row lg:mt-10" style="transition-delay:.24s;">
            <a href="{{ route('tours.index') }}" class="zw-btn inline-flex h-12 items-center justify-center rounded-full px-8 text-base font-semibold text-white shadow-lg" style="background-color:var(--zanzibar-primary);">
                Touren entdecken
            </a>
            <a href="{{ route('contact') }}" class="zw-btn inline-flex h-12 items-center justify-center gap-2 rounded-full bg-white px-8 text-base font-semibold shadow-lg" style="color:var(--zanzibar-accent);">
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5Z"/></svg>
                Direkt anfragen
            </a>
        </div>

        <div data-reveal class="mt-6 flex items-center justify-center gap-2 text-white/80 sm:mt-8 lg:mt-10" style="transition-delay:.32s;">
            <x-star-rating rating="4.9" />
            <span class="text-sm">4,9/5 aus über 500 Bewertungen</span>
        </div>

        {{-- Quick inquiry widget (desktop) — builds a prefilled WhatsApp message, no backend needed --}}
        <form id="zw-quick-inquiry" data-whatsapp="{{ \App\Models\Setting::get('whatsapp_number', '255628256724') }}" data-reveal class="mx-auto mt-8 hidden max-w-2xl items-stretch gap-2 rounded-2xl bg-white/95 p-2 shadow-2xl backdrop-blur-sm lg:flex" style="transition-delay:.4s;">
            <div class="flex flex-1 items-center justify-between gap-2 rounded-xl px-4 py-2">
                <span class="text-xs font-medium text-[#0F172A]/60">Erwachsene</span>
                <div class="flex items-center gap-2">
                    <button type="button" data-qty-btn="-" data-target="qty_adults" class="flex size-6 items-center justify-center rounded-full border border-black/10 text-sm font-semibold text-[#0F172A]/70" aria-label="Erwachsene verringern">&minus;</button>
                    <input type="hidden" id="qty_adults" value="2">
                    <span id="qty_adults_label" class="w-4 text-center text-sm font-semibold" style="color:var(--zanzibar-accent);">2</span>
                    <button type="button" data-qty-btn="+" data-target="qty_adults" class="flex size-6 items-center justify-center rounded-full border border-black/10 text-sm font-semibold text-[#0F172A]/70" aria-label="Erwachsene erhöhen">+</button>
                </div>
            </div>
            <div class="w-px shrink-0 bg-black/10"></div>
            <div class="flex flex-1 items-center justify-between gap-2 rounded-xl px-4 py-2">
                <span class="text-xs font-medium text-[#0F172A]/60">Kinder</span>
                <div class="flex items-center gap-2">
                    <button type="button" data-qty-btn="-" data-target="qty_children" class="flex size-6 items-center justify-center rounded-full border border-black/10 text-sm font-semibold text-[#0F172A]/70" aria-label="Kinder verringern">&minus;</button>
                    <input type="hidden" id="qty_children" value="0">
                    <span id="qty_children_label" class="w-4 text-center text-sm font-semibold" style="color:var(--zanzibar-accent);">0</span>
                    <button type="button" data-qty-btn="+" data-target="qty_children" class="flex size-6 items-center justify-center rounded-full border border-black/10 text-sm font-semibold text-[#0F172A]/70" aria-label="Kinder erhöhen">+</button>
                </div>
            </div>
            <div class="w-px shrink-0 bg-black/10"></div>
            <div class="flex flex-1 items-center gap-2 rounded-xl px-4 py-2">
                <span class="shrink-0 text-xs font-medium text-[#0F172A]/60">Reisedatum</span>
                <input type="date" id="qty_date" class="w-full bg-transparent text-sm font-semibold focus:outline-none" style="color:var(--zanzibar-accent);">
            </div>
            <button type="submit" class="zw-btn shrink-0 rounded-xl px-6 text-sm font-semibold text-white" style="background-color:var(--zanzibar-primary);">Anfragen</button>
        </form>
    </div>

    {{-- Scroll cue --}}
    <a href="#tours-anchor" aria-label="Nach unten scrollen" class="zw-bounce zw-hero-scroll-cue pointer-events-auto hidden flex-col items-center gap-1.5 text-white/70 transition-colors hover:text-white sm:flex">
        <span class="text-[10px] font-semibold uppercase tracking-widest">Entdecken</span>
        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"/></svg>
    </a>

    <x-brush-divider color="var(--zanzibar-bg)" class="absolute inset-x-0 bottom-0" />
</section>

{{-- ============ TRUST BADGES — floating card overlapping hero/tours boundary ============ --}}
<section id="tours-anchor" class="relative z-10" style="background-color:var(--zanzibar-bg);">
    <div class="mx-auto -mt-16 max-w-6xl px-4 sm:-mt-20 sm:px-6 lg:px-8">
        <div data-reveal="zoom" class="rounded-[28px] bg-white p-6 shadow-2xl shadow-black/10 sm:p-8">
            <div class="grid grid-cols-2 gap-8 sm:grid-cols-4">
                <div class="flex flex-col items-center gap-2 text-center">
                    <x-star-rating rating="4.9" size="size-4" />
                    <p class="text-xs font-medium leading-tight text-[#0F172A]/80 sm:text-sm">4,9/5 &middot; TripAdvisor &amp; Google<br>500+ Bewertungen</p>
                </div>
                @php
                    $trustBadges = [
                        ['text' => 'Lizenziert & Versichert', 'icon' => 'M12 2 4 5v6c0 5 3.4 9.4 8 11 4.6-1.6 8-6 8-11V5l-8-3Zm-1.5 12.5L7 11l1.4-1.4 2.1 2.1 4.6-4.6L16.5 8.5l-6 6Z'],
                        ['text' => '100% Deutschsprachig', 'icon' => 'M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm0 2c-4 0-8 2-8 5v1h16v-1c0-3-4-5-8-5Z'],
                        ['text' => 'Nachhaltig & Fair', 'icon' => 'M12 22s7-6.5 7-12a7 7 0 1 0-14 0c0 5.5 7 12 7 12Zm0-9a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z'],
                    ];
                @endphp
                @foreach ($trustBadges as $badge)
                    <div class="group flex flex-col items-center gap-2.5 text-center">
                        <div class="flex size-11 items-center justify-center rounded-full transition-transform duration-300 group-hover:scale-110" style="background-color:color-mix(in srgb, var(--zanzibar-primary) 10%, white); color:var(--zanzibar-primary);">
                            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="{{ $badge['icon'] }}"/></svg>
                        </div>
                        <p class="text-xs font-medium leading-tight text-[#0F172A]/80 sm:text-sm">{{ $badge['text'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- ============ EDITORIAL INTRO — asymmetric split with floating review card ============ --}}
<section class="py-24 sm:py-32" style="background-color:var(--zanzibar-bg);">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 items-center gap-16 lg:grid-cols-2">
            <div data-reveal="left" class="relative mx-auto w-full max-w-md lg:mx-0">
                <div class="zw-media-zoom overflow-hidden rounded-[32px] shadow-2xl shadow-black/10">
                    <img src="{{ asset('storage/'.\App\Models\Setting::get('about_image', 'tours/stone-town.jpg')) }}" alt="Harry führt Gäste durch Sansibar" loading="lazy" class="aspect-[4/5] w-full object-cover">
                </div>
                <div class="absolute -bottom-8 -right-4 max-w-[15rem] rounded-2xl bg-white p-5 shadow-xl shadow-black/10 sm:-right-8 sm:p-6">
                    <x-star-rating rating="5" size="size-3" />
                    <p class="mt-2 text-sm italic leading-snug text-[#0F172A]/80">&bdquo;Persönlicher &amp; authentischer geht es nicht.&ldquo;</p>
                    <p class="mt-2 text-xs font-semibold" style="color:var(--zanzibar-primary);">Thomas K., Zürich</p>
                </div>
            </div>

            <div data-reveal="right">
                <span class="zw-eyebrow inline-block text-sm font-semibold uppercase tracking-widest" style="color:var(--zanzibar-primary);">Ihr Sansibar-Partner</span>
                <h2 class="mt-4 text-balance font-heading text-3xl font-semibold leading-tight sm:text-4xl lg:text-5xl" style="color:var(--zanzibar-accent);">
                    Individuell geplant, persönlich begleitet
                </h2>
                <p class="mt-6 max-w-xl text-lg leading-relaxed text-[#0F172A]/70">
                    Harry kennt Sansibar wie seine Westentasche. Vom Sonnenaufgang am Strand von Nungwi über die Safari-Blue-Bootstour im türkisfarbenen Riff bis zu den Gewürzgärten von Stone Town – jede Sansibar Tour wird persönlich auf Sie zugeschnitten, ohne Pauschalprogramm und ohne Kompromisse.
                </p>

                <div class="mt-9 grid grid-cols-3 gap-6 border-t border-black/10 pt-8">
                    @foreach ([['value' => '12+', 'label' => 'Jahre vor Ort'], ['value' => '25+', 'label' => 'Touren im Angebot'], ['value' => '4.9', 'label' => 'Ø Bewertung']] as $mini)
                        <div>
                            <div class="font-heading text-2xl font-semibold sm:text-3xl" style="color:var(--zanzibar-primary);">{{ $mini['value'] }}</div>
                            <p class="mt-1 text-xs text-[#0F172A]/60 sm:text-sm">{{ $mini['label'] }}</p>
                        </div>
                    @endforeach
                </div>

                <a href="{{ route('about') }}" class="zw-link-sweep mt-8 inline-flex items-center gap-2 text-sm font-semibold" style="color:var(--zanzibar-primary);">
                    Mehr über Harry erfahren
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                </a>
            </div>
        </div>
    </div>
</section>

{{-- ============ DESTINATION HIGHLIGHTS — horizontal snap-scroll strip ============ --}}
<section class="py-4 sm:py-6" style="background-color:var(--zanzibar-bg);">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-end">
            <div class="max-w-xl">
                <span class="zw-eyebrow inline-block text-sm font-semibold uppercase tracking-widest" style="color:var(--zanzibar-primary);">Die Insel entdecken</span>
                <h2 class="mt-4 text-balance font-heading text-3xl font-semibold sm:text-4xl" style="color:var(--zanzibar-accent);">Sansibars schönste Ecken &ndash; und mehr</h2>
            </div>
            <p class="hidden text-sm text-[#0F172A]/60 sm:block">Zum Scrollen wischen &rarr;</p>
        </div>
    </div>

    <div class="zw-scrollbar-hide mt-12 flex snap-x snap-mandatory gap-6 overflow-x-auto px-4 pb-6 sm:px-6 lg:px-8">
        @php
            $destinations = [
                ['label' => 'Strandparadies', 'title' => 'Nungwi', 'text' => 'Weiße Strände · Sonnenuntergänge · Dhau-Boote', 'image' => \App\Models\Setting::get('hero_image_1', 'tours/safari-blue.jpg'), 'href' => route('tours.index')],
                ['label' => 'Bootsausflug', 'title' => 'Safari Blue', 'text' => 'Schnorcheln · Sandbank-Picknick · Delfine möglich', 'image' => \App\Models\Setting::get('hero_image_2', 'tours/mnemba.jpg'), 'href' => route('tours.index')],
                ['label' => 'Weltkulturerbe', 'title' => 'Stone Town', 'text' => 'Gewürzmärkte · Altstadtgassen · Geschichte', 'image' => \App\Models\Setting::get('about_image', 'tours/stone-town.jpg'), 'href' => route('tours.index')],
                ['label' => 'Riff & Meer', 'title' => 'Mnemba', 'text' => 'Schnorcheln · Korallenriff · Klares Wasser', 'image' => \App\Models\Setting::get('hero_image_3', 'tours/nord-sansibar.jpg'), 'href' => route('tours.index')],
                ['label' => 'Kombireise', 'title' => 'Sansibar & Safari', 'text' => 'Strandurlaub kombiniert mit einer Tansania-Safari', 'image' => \App\Models\Setting::get('cta_image', 'tours/jozani.jpg'), 'href' => route('contact')],
            ];
        @endphp
        @foreach ($destinations as $i => $dest)
            <a href="{{ $dest['href'] }}" data-reveal style="transition-delay:{{ min($i, 4) * 0.06 }}s;" class="zw-media-zoom group relative flex aspect-[3/4] w-[78vw] shrink-0 snap-start items-end overflow-hidden rounded-3xl shadow-xl shadow-black/10 sm:w-[45vw] lg:w-[23vw]">
                <img src="{{ asset('storage/'.$dest['image']) }}" alt="{{ $dest['title'] }}" loading="lazy" class="absolute inset-0 size-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/10 to-transparent"></div>
                <div class="relative p-6 text-white">
                    <span class="text-xs font-semibold uppercase tracking-widest opacity-80">{{ $dest['label'] }}</span>
                    <h3 class="mt-1 font-heading text-2xl font-semibold">{{ $dest['title'] }}</h3>
                    <p class="mt-1 text-sm text-white/80">{{ $dest['text'] }}</p>
                    <span class="zw-link-sweep mt-3 inline-flex items-center gap-1 text-sm font-semibold" style="color:var(--zanzibar-secondary);">
                        Entdecken
                        <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </span>
                </div>
            </a>
        @endforeach
    </div>
</section>

{{-- ============ FEATURED TOURS ============ --}}
<section class="py-20 sm:py-24" style="background-color:var(--zanzibar-bg);">
    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <span class="pointer-events-none absolute -left-2 bottom-8 text-3xl opacity-40 sm:text-4xl" aria-hidden="true">🐚</span>
        <span class="pointer-events-none absolute -right-2 top-16 text-3xl opacity-40 sm:text-4xl" aria-hidden="true">⭐</span>

        <div class="mx-auto max-w-2xl text-center">
            <span class="zw-eyebrow mx-auto inline-block text-sm font-semibold uppercase tracking-widest" style="color:var(--zanzibar-primary);">Sansibar Touren</span>
            <h2 class="mt-4 font-heading text-3xl font-semibold sm:text-4xl" style="color:var(--zanzibar-accent);">Beliebte Touren &amp; Ausflüge</h2>
            <p class="mt-4 text-[#0F172A]/70">Entdecken Sie die Highlights der Gewürzinsel mit unseren beliebtesten Sansibar Touren – von Tagesausflügen bis zur Safari-Blue-Bootstour.</p>
        </div>

        <div class="mx-auto mt-8 flex max-w-md items-center justify-center gap-3 text-sm font-semibold">
            <a href="{{ route('tours.dayTrips') }}" class="rounded-full border border-black/10 bg-white px-5 py-2 transition hover:border-[color:var(--zanzibar-primary)]" style="color:var(--zanzibar-accent);">Tagesausflüge</a>
            <a href="{{ route('tours.multiDay') }}" class="rounded-full border border-black/10 bg-white px-5 py-2 transition hover:border-[color:var(--zanzibar-primary)]" style="color:var(--zanzibar-accent);">Mehrtagestouren</a>
        </div>

        <div class="mt-12 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @forelse ($featuredTours as $tour)
                <div data-reveal><x-tour-card :tour="$tour" /></div>
            @empty
                <p class="col-span-full text-center text-[#0F172A]/60">Bald finden Sie hier unsere Touren.</p>
            @endforelse
        </div>

        <div class="mt-12 text-center">
            <a href="{{ route('tours.index') }}" class="zw-btn inline-flex items-center gap-2 rounded-full px-8 py-3 text-sm font-semibold text-white shadow-lg" style="background-color:var(--zanzibar-primary);">
                Alle Touren ansehen
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </a>
        </div>
    </div>
</section>

{{-- ============ WARUM WIR — photo feature grid ============ --}}
<section class="py-20 sm:py-28" style="background-color:var(--zanzibar-bg);">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-2xl text-center">
            <span class="zw-eyebrow mx-auto inline-block text-sm font-semibold uppercase tracking-widest" style="color:var(--zanzibar-primary);">Warum wir</span>
            <h2 class="mt-4 text-balance font-heading text-3xl font-semibold sm:text-4xl" style="color:var(--zanzibar-accent);">Der Unterschied, den Sie spüren werden</h2>
            <p class="mt-4 text-[#0F172A]/70">Wir sind kein Massentourismusbüro. Jede Sansibar Tour, die wir planen, ist einzigartig &ndash; abgestimmt auf Ihre Wünsche, Ihr Budget und Ihre Vorstellung vom perfekten Inselurlaub.</p>
        </div>

        <div class="mt-14 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @php
                $whyUs = [
                    ['label' => 'Deutschsprachig', 'text' => 'Persönliche Betreuung auf Deutsch – von der ersten Anfrage bis zur sicheren Heimkehr.', 'image' => \App\Models\Setting::get('hero_image_1', 'tours/safari-blue.jpg')],
                    ['label' => 'Maßgeschneidert', 'text' => 'Individuelle Sansibar Touren statt Pauschalprogramm – abgestimmt auf Ihre Wünsche.', 'image' => \App\Models\Setting::get('about_image', 'tours/stone-town.jpg')],
                    ['label' => 'Sicher & Zuverlässig', 'text' => 'Ortsansässig, erfahren und mit über 12 Jahren Praxis auf Sansibar.', 'image' => \App\Models\Setting::get('hero_image_3', 'tours/nord-sansibar.jpg')],
                    ['label' => 'Nachhaltig', 'text' => 'Wir schützen, was wir zeigen – verantwortungsvoller Tourismus für die Insel von morgen.', 'image' => \App\Models\Setting::get('cta_image', 'tours/jozani.jpg')],
                ];
            @endphp
            @foreach ($whyUs as $i => $item)
                <div data-reveal style="transition-delay:{{ $i * 0.07 }}s;" class="zw-card-lift overflow-hidden rounded-3xl border border-black/5 bg-white shadow-sm">
                    <div class="zw-media-zoom aspect-[4/3] overflow-hidden">
                        <img src="{{ asset('storage/'.$item['image']) }}" alt="{{ $item['label'] }}" loading="lazy" class="size-full object-cover">
                    </div>
                    <div class="p-5">
                        <h3 class="font-heading text-base font-semibold" style="color:var(--zanzibar-accent);">{{ $item['label'] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-[#0F172A]/70">{{ $item['text'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ STATS / PARALLAX BAND ============ --}}
<section class="relative overflow-hidden py-24 sm:py-32">
    <div class="absolute inset-0" data-parallax="0.08">
        <img src="{{ asset('storage/'.\App\Models\Setting::get('hero_image_2', 'tours/mnemba.jpg')) }}" alt="Türkisfarbenes Meer vor Sansibar" loading="lazy" class="size-full scale-110 object-cover">
    </div>
    <div class="absolute inset-0" style="background-color:color-mix(in srgb, var(--zanzibar-accent) 82%, transparent);"></div>

    <div class="relative mx-auto max-w-5xl px-4 text-center sm:px-6 lg:px-8">
        <span class="zw-eyebrow mx-auto inline-block text-sm font-semibold uppercase tracking-widest text-white/80">Zahlen, die für sich sprechen</span>
        <h2 data-reveal class="mx-auto mt-4 max-w-2xl text-balance font-heading text-3xl font-semibold text-white sm:text-4xl">Über ein Jahrzehnt Sansibar &ndash; auf Deutsch erklärt</h2>

        <div data-reveal="zoom" class="mx-auto mt-14 grid max-w-4xl grid-cols-2 gap-8 lg:grid-cols-4">
            @foreach ([
                ['value' => '25+', 'label' => 'Touren im Angebot'],
                ['value' => '4.800+', 'label' => 'Zufriedene Gäste'],
                ['value' => '12+', 'label' => 'Jahre Erfahrung'],
                ['value' => '4.9', 'label' => 'Ø Bewertung'],
            ] as $counter)
                <div class="text-center">
                    <div class="font-heading text-4xl font-semibold sm:text-5xl" style="color:var(--zanzibar-secondary);">{{ $counter['value'] }}</div>
                    <p class="mt-2 text-xs uppercase tracking-widest text-white/70 sm:text-sm">{{ $counter['label'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ ÜBER HARRY ============ --}}
<section class="relative overflow-hidden py-20 text-white sm:py-28" style="background-color:var(--zanzibar-accent);">
    <div class="relative mx-auto grid max-w-7xl grid-cols-1 items-center gap-14 px-4 pt-8 sm:px-6 lg:grid-cols-2 lg:px-8">
        <div data-reveal="left">
            <span class="zw-eyebrow inline-block text-sm font-semibold uppercase tracking-widest text-white/70">Ihr lokaler Guide</span>
            <h2 class="mt-4 flex items-center gap-3 font-heading text-3xl font-semibold sm:text-4xl">
                Über Harry
                <span aria-hidden="true" style="color:var(--zanzibar-secondary);">〜</span>
            </h2>
            <p class="mt-5 max-w-lg leading-relaxed text-white/80">
                Jambo! Ich bin Harry, Ihr deutschsprachiger, ortsansässiger Reiseleiter auf Sansibar. Mit Leidenschaft zeige ich Ihnen meine Heimat – echt, persönlich und mit vielen Geschichten, die Sie in keinem Reiseführer finden.
            </p>

            <ul class="mt-7 space-y-4">
                @foreach ([
                    ['text' => 'Über 10 Jahre Erfahrung als lokaler Guide', 'icon' => 'M12 8v4l3 2M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20Z'],
                    ['text' => 'Persönliche Betreuung auf Deutsch', 'icon' => 'M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm-7 8c0-3.3 3.1-6 7-6s7 2.7 7 6'],
                    ['text' => 'Maßgeschneiderte Sansibar Touren', 'icon' => 'M4 21v-6a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v6M8 13V7a4 4 0 1 1 8 0v6'],
                    ['text' => 'Kombireisen mit Tansania-Safari möglich', 'icon' => 'M4 21 8 7l4 6 3-4 5 12H4Z'],
                ] as $point)
                    <li class="flex items-center gap-3">
                        <span class="flex size-9 shrink-0 items-center justify-center rounded-full" style="background-color:rgba(255,255,255,.1); color:var(--zanzibar-secondary);">
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="{{ $point['icon'] }}"/></svg>
                        </span>
                        <span class="text-white/90">{{ $point['text'] }}</span>
                    </li>
                @endforeach
            </ul>

            <div class="mt-8 flex items-center gap-6">
                <a href="{{ route('about') }}" class="zw-btn inline-flex items-center gap-2 rounded-full px-7 py-3 text-sm font-semibold text-white shadow-lg" style="background-color:var(--zanzibar-primary);">
                    Mehr über mich
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                </a>
                <span class="font-script text-4xl" style="color:var(--zanzibar-secondary);">Harry</span>
            </div>
        </div>

        <div data-reveal="right" class="relative mx-auto max-w-md">
            <picture>
                <source srcset="{{ asset('images/about-harry-polaroid.webp') }}" type="image/webp">
                <img src="{{ asset('images/about-harry-polaroid.png') }}" alt="Harry an einem Strand auf Sansibar" class="w-full rounded-lg shadow-2xl">
            </picture>
        </div>
    </div>
</section>

{{-- ============ PROCESS — so einfach geht's ============ --}}
<section class="py-20 sm:py-28" style="background-color:var(--zanzibar-bg);">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-2xl text-center">
            <span class="zw-eyebrow mx-auto inline-block text-sm font-semibold uppercase tracking-widest" style="color:var(--zanzibar-primary);">So einfach geht&rsquo;s</span>
            <h2 class="mt-4 font-heading text-3xl font-semibold sm:text-4xl" style="color:var(--zanzibar-accent);">In drei Schritten zu Ihrer Sansibar-Reise</h2>
        </div>

        <div class="mt-14 grid grid-cols-1 gap-10 sm:grid-cols-3">
            @foreach ([
                ['n' => '01', 'title' => 'Anfrage stellen', 'text' => 'Wählen Sie eine Tour oder schreiben Sie uns direkt Ihre Wünsche &ndash; per Formular oder WhatsApp.'],
                ['n' => '02', 'title' => 'Persönliche Beratung', 'text' => 'Harry meldet sich persönlich auf Deutsch, bespricht Details und stellt Ihre individuelle Route zusammen.'],
                ['n' => '03', 'title' => 'Sansibar erleben', 'text' => 'Vom ersten Abholtermin bis zum letzten Sonnenuntergang &ndash; entspannt, sicher und unvergesslich.'],
            ] as $i => $step)
                <div data-reveal style="transition-delay:{{ $i * 0.08 }}s;" class="relative text-center sm:text-left">
                    <span class="font-heading text-5xl font-semibold opacity-15" style="color:var(--zanzibar-primary);">{{ $step['n'] }}</span>
                    <h3 class="mt-2 font-heading text-xl font-semibold" style="color:var(--zanzibar-accent);">{{ $step['title'] }}</h3>
                    <p class="mt-3 text-sm leading-relaxed text-[#0F172A]/70">{{ $step['text'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ GALLERY TEASER ============ --}}
<section class="py-24 sm:py-32" style="background-color:var(--zanzibar-bg);">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col items-start justify-between gap-6 sm:flex-row sm:items-end">
            <div>
                <span class="zw-eyebrow inline-block text-sm font-semibold uppercase tracking-widest" style="color:var(--zanzibar-primary);">Impressionen</span>
                <h2 class="mt-4 font-heading text-3xl font-semibold sm:text-4xl" style="color:var(--zanzibar-accent);">Sansibar in Bildern</h2>
            </div>
            <a href="{{ route('gallery') }}" class="zw-link-sweep text-sm font-semibold" style="color:var(--zanzibar-primary);">Ganze Galerie ansehen &rarr;</a>
        </div>

        <div class="mt-12 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-6">
            @php
                $teaserImages = [
                    ['label' => 'Kendwa Sandbank', 'src' => \App\Models\Setting::get('hero_image_1', 'tours/safari-blue.jpg')],
                    ['label' => 'Safari Blue Tour', 'src' => \App\Models\Setting::get('hero_image_2', 'tours/mnemba.jpg')],
                    ['label' => 'Nord-Sansibar', 'src' => \App\Models\Setting::get('hero_image_3', 'tours/nord-sansibar.jpg')],
                    ['label' => 'Stone Town', 'src' => \App\Models\Setting::get('about_image', 'tours/stone-town.jpg')],
                    ['label' => 'Jozani Regenwald', 'src' => \App\Models\Setting::get('cta_image', 'tours/jozani.jpg')],
                ];
            @endphp
            @foreach ($teaserImages as $i => $img)
                <div data-reveal class="zw-media-zoom overflow-hidden rounded-2xl {{ $i === 0 ? 'col-span-2 row-span-2' : '' }}">
                    <img src="{{ asset('storage/'.$img['src']) }}" alt="{{ $img['label'] }}" loading="lazy" class="aspect-square size-full object-cover">
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ TESTIMONIALS ============ --}}
<section class="py-24 sm:py-32" style="background-color:var(--zanzibar-bg);">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-2xl text-center">
            <span class="zw-eyebrow mx-auto inline-block text-sm font-semibold uppercase tracking-widest" style="color:var(--zanzibar-primary);">Stimmen unserer Gäste</span>
            <h2 class="mt-4 font-heading text-3xl font-semibold sm:text-4xl" style="color:var(--zanzibar-accent);">Was Reisende über uns sagen</h2>
        </div>

        <div class="mt-14 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @php
                $testimonials = [
                    ['name' => 'Sabine & Markus, Wien', 'origin' => 'Österreich', 'quote' => 'Harry hat uns Sansibar auf Deutsch so nahegebracht, wie es kein Reiseführer könnte. Safari Blue war der Höhepunkt unserer Flitterwochen.', 'rating' => 5, 'tour' => 'Safari Blue & Nord-Sansibar Kombireise'],
                    ['name' => 'Familie Weber, München', 'origin' => 'Deutschland', 'quote' => 'Mit zwei Kindern war uns wichtig, dass alles reibungslos läuft. Harry hat jedes Detail durchdacht – von der Abholung bis zum letzten Sonnenuntergang.', 'rating' => 5, 'tour' => 'Jozani Forest & Gewürztour'],
                    ['name' => 'Thomas Keller, Zürich', 'origin' => 'Schweiz', 'quote' => 'Persönlicher, authentischer und professioneller geht es nicht. Die Mnemba-Tour war eines der eindrücklichsten Erlebnisse meines Lebens.', 'rating' => 5, 'tour' => 'Mnemba Island Schnorcheltour'],
                ];
            @endphp
            @foreach ($testimonials as $t)
                <figure data-reveal class="zw-card-lift flex h-full flex-col rounded-3xl border border-black/5 bg-white p-8 shadow-sm">
                    <svg class="size-8" style="color:var(--zanzibar-primary); opacity:.3;" viewBox="0 0 24 24" fill="currentColor"><path d="M9 7H6a2 2 0 0 0-2 2v3a2 2 0 0 0 2 2h1v3H5v2h2a2 2 0 0 0 2-2v-8a2 2 0 0 0-2-2Zm10 0h-3a2 2 0 0 0-2 2v3a2 2 0 0 0 2 2h1v3h-2v2h2a2 2 0 0 0 2-2v-8a2 2 0 0 0-2-2Z"/></svg>
                    <x-star-rating :rating="$t['rating']" size="size-3.5" />
                    <blockquote class="mt-4 flex-1 text-balance text-sm leading-relaxed text-[#0F172A]/90">&bdquo;{{ $t['quote'] }}&ldquo;</blockquote>
                    <figcaption class="mt-6 border-t border-black/10 pt-4">
                        <p class="font-heading font-semibold" style="color:var(--zanzibar-accent);">{{ $t['name'] }}</p>
                        <p class="text-xs text-[#0F172A]/60">{{ $t['origin'] }} &middot; {{ $t['tour'] }}</p>
                    </figcaption>
                </figure>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ LATEST BLOG ============ --}}
@if ($latestPosts->isNotEmpty())
<section class="bg-white py-24 sm:py-32">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col items-start justify-between gap-6 sm:flex-row sm:items-end">
            <div>
                <span class="zw-eyebrow inline-block text-sm font-semibold uppercase tracking-widest" style="color:var(--zanzibar-primary);">Vom Blog</span>
                <h2 class="mt-4 font-heading text-3xl font-semibold sm:text-4xl" style="color:var(--zanzibar-accent);">Reisetipps &amp; Insider-Wissen</h2>
            </div>
            <a href="{{ route('blog.index') }}" class="zw-link-sweep inline-flex items-center gap-1 text-sm font-semibold" style="color:var(--zanzibar-primary);">Alle Artikel &rarr;</a>
        </div>

        <div class="mt-12 grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($latestPosts as $post)
                <x-blog-card :post="$post" />
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ============ FAQ ============ --}}
<section id="faq" class="scroll-mt-24 bg-white py-24 sm:py-32">
    <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <span class="zw-eyebrow mx-auto inline-block text-sm font-semibold uppercase tracking-widest" style="color:var(--zanzibar-primary);">Häufige Fragen</span>
            <h2 class="mt-4 font-heading text-3xl font-semibold sm:text-4xl" style="color:var(--zanzibar-accent);">Gut zu wissen</h2>
        </div>

        <x-faq-accordion :faqs="[
            ['question' => 'Sprechen die Reiseleiter wirklich Deutsch?', 'answer' => 'Ja. Harry und sein Team führen alle Sansibar Touren persönlich auf Deutsch durch – keine Übersetzung, keine Missverständnisse, sondern echte Kommunikation auf Augenhöhe.'],
            ['question' => 'Bietet Harry auch Safari-Touren an?', 'answer' => 'Auf Sansibar selbst ist die beliebteste "Safari" die Bootstour Safari Blue. Für eine klassische Tansania-Safari auf dem Festland vermitteln wir Sie an unsere vertrauten Partner über unsere Schwesterseite Safari Mit Harry und verbinden das gerne mit Ihrem Sansibar-Aufenthalt.'],
            ['question' => 'Wie läuft die Buchung und Bezahlung ab?', 'answer' => 'Sie stellen eine Anfrage über das Buchungsformular oder WhatsApp, erhalten eine persönliche Bestätigung mit allen Details und bezahlen bequem vor Ort oder per Überweisung.'],
            ['question' => 'Sind die Touren auch für Familien mit Kindern geeignet?', 'answer' => 'Absolut. Viele unserer Ausflüge, etwa Safari Blue oder Prison Island, sind bei Familien besonders beliebt. Wir passen Tempo und Programm gerne an Kinder an.'],
        ]" />
    </div>
</section>

{{-- ============ CTA: MASSGESCHNEIDERT / DIREKT SPRECHEN ============ --}}
<section class="py-20 sm:py-24" style="background-color:var(--zanzibar-bg);">
    <div class="mx-auto grid max-w-6xl grid-cols-1 gap-6 px-4 sm:px-6 lg:grid-cols-2 lg:px-8">
        <div data-reveal="left" class="zw-card-lift flex flex-col justify-between rounded-3xl p-10 text-white shadow-xl" style="background: linear-gradient(135deg, var(--zanzibar-primary), color-mix(in srgb, var(--zanzibar-primary) 70%, var(--zanzibar-accent)));">
            <div>
                <span class="text-xs font-semibold uppercase tracking-widest text-white/70">Maßgeschneidert</span>
                <h2 class="mt-3 font-heading text-2xl font-semibold sm:text-3xl">Planen Sie Ihre <span class="font-script text-3xl font-normal sm:text-4xl">individuelle Tour</span></h2>
                <p class="mt-3 text-white/85">Kein Standardprogramm. Wir gestalten Ihre Sansibar-Reise nach Ihren Wünschen &ndash; unverbindlich und kostenlos.</p>
            </div>
            <a href="{{ route('contact') }}" class="zw-btn mt-8 inline-flex h-12 w-fit items-center justify-center gap-2 rounded-full bg-white px-7 text-sm font-semibold" style="color:var(--zanzibar-primary);">
                Kostenlose Anfrage
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </a>
        </div>

        <div data-reveal="right" class="zw-card-lift flex flex-col justify-between rounded-3xl border border-black/10 bg-white p-10 shadow-xl">
            <div>
                <span class="text-xs font-semibold uppercase tracking-widest" style="color:var(--zanzibar-primary);">Direkt sprechen</span>
                <h2 class="mt-3 font-heading text-2xl font-semibold sm:text-3xl" style="color:var(--zanzibar-accent);">Sprechen Sie mit <span class="font-script text-3xl font-normal sm:text-4xl" style="color:var(--zanzibar-primary);">Ihrem Guide</span></h2>
                <p class="mt-3 text-[#0F172A]/70">Harry und sein Team stehen Ihnen persönlich per WhatsApp, E-Mail oder Telefon zur Verfügung.</p>
            </div>
            <a href="https://wa.me/{{ \App\Models\Setting::get('whatsapp_number', '255628256724') }}" target="_blank" rel="noopener noreferrer" class="zw-btn mt-8 inline-flex h-12 w-fit items-center justify-center gap-2 rounded-full px-7 text-sm font-semibold text-white" style="background-color:#25D366;">
                <svg class="size-4" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 0 0-8.6 15L2 22l5.2-1.4A10 10 0 1 0 12 2Z"/></svg>
                WhatsApp schreiben
            </a>
        </div>
    </div>
</section>

{{-- ============ NEWSLETTER ============ --}}
@include('frontend.partials.newsletter')

@endsection

@push('scripts')
<script>
(function () {
    var form = document.getElementById('zw-quick-inquiry');
    if (!form) return;

    form.querySelectorAll('[data-qty-btn]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var targetId = btn.getAttribute('data-target');
            var input = document.getElementById(targetId);
            var label = document.getElementById(targetId + '_label');
            if (!input || !label) return;
            var min = targetId === 'qty_adults' ? 1 : 0;
            var val = parseInt(input.value, 10) || min;
            val = btn.getAttribute('data-qty-btn') === '+' ? val + 1 : Math.max(min, val - 1);
            input.value = val;
            label.textContent = val;
        });
    });

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        var adults = document.getElementById('qty_adults').value || '2';
        var children = document.getElementById('qty_children').value || '0';
        var date = document.getElementById('qty_date').value;

        var lines = ['Hallo! Ich interessiere mich für eine Sansibar Tour.'];
        lines.push(adults + ' Erwachsene' + (parseInt(children, 10) > 0 ? ', ' + children + ' Kinder' : ''));
        if (date) lines.push('Reisedatum: ' + date);

        var text = encodeURIComponent(lines.join(' '));
        var number = form.getAttribute('data-whatsapp');
        window.open('https://wa.me/' + number + '?text=' + text, '_blank', 'noopener');
    });
})();
</script>
@endpush
