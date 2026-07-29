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

@push('head')
<style>
    /* Slide-counter (top-left) and vertical scroll-line (bottom-left) —
       desktop-only decorative chrome mirroring Safari Mit Harry's hero. */
    .zw-hero-slide-counter { position: absolute; top: 108px; left: 40px; z-index: 20; }
    .zw-hero-scroll-line { position: absolute; left: 40px; bottom: 40px; z-index: 20; display: flex; flex-direction: column; align-items: center; gap: 10px; }
    .zw-hero-scroll-line span { writing-mode: vertical-rl; font-size: 9px; font-weight: 600; letter-spacing: 3px; text-transform: uppercase; color: rgba(255,255,255,.5); }
    .zw-hero-scroll-line::after { content: ''; width: 1px; height: 50px; background: linear-gradient(to bottom, var(--zanzibar-secondary), transparent); }

    /* Hero slide crossfade (only engages if 2+ slides exist) */
    .zw-hero-slide { position: absolute; inset: 0; opacity: 0; transition: opacity 1.2s ease-in-out; }
    .zw-hero-slide.is-active { opacity: 1; }
    .zw-hero-slide img { transform: scale(1.08); transition: transform 6s ease-out; }
    .zw-hero-slide.is-active img { transform: scale(1); }
</style>
@endpush

@section('content')

{{-- ============ HERO ============ --}}
<section class="zw-hero relative flex items-center justify-center overflow-hidden" style="height:100vh; height:100dvh;">
    <div class="absolute inset-0" id="zw-hero-slides">
        @forelse ($heroSlides as $i => $slide)
            <div class="zw-hero-slide {{ $i === 0 ? 'is-active' : '' }}">
                <img src="{{ $slide->image_url }}" alt="Harry mit Gästen am Strand von Sansibar" class="size-full object-cover">
            </div>
        @empty
            <picture>
                <source srcset="{{ asset('images/hero-harry-guests.webp') }}" type="image/webp">
                <img src="{{ asset('images/hero-harry-guests.png') }}" alt="Harry mit Gästen am Strand von Sansibar" class="size-full scale-110 object-cover">
            </picture>
        @endforelse
    </div>
    <div class="absolute inset-0" style="background:linear-gradient(to bottom, rgba(0,0,0,.45) 0%, rgba(0,0,0,0) 30%), linear-gradient(to top, rgba(0,0,0,.75) 0%, rgba(0,0,0,.12) 55%);"></div>

    {{-- Slide counter (desktop) --}}
    <div class="zw-hero-slide-counter hidden lg:block">
        <div class="font-heading text-5xl font-light text-white/60" id="zw-hero-slide-num">01</div>
        <div class="mt-1 max-w-[160px] truncate text-[10px] font-semibold uppercase tracking-[0.25em] text-white/45">Sansibar &middot; Nungwi</div>
    </div>

    <div class="relative mx-auto max-w-5xl px-4 pb-16 pt-16 text-center sm:px-6 sm:pb-10 sm:pt-20 lg:px-8">
        <p data-reveal class="mb-5 inline-flex items-center gap-2.5 text-[11px] font-semibold uppercase tracking-[0.3em]" style="color:var(--zanzibar-secondary);">
            <span class="h-px w-7 opacity-70" style="background-color:var(--zanzibar-secondary);"></span>
            Ihr deutschsprachiger Guide seit über 12 Jahren
            <span class="h-px w-7 opacity-70" style="background-color:var(--zanzibar-secondary);"></span>
        </p>

        <h1 data-reveal class="text-balance font-heading text-4xl font-semibold leading-[1.08] text-white drop-shadow-sm sm:text-6xl lg:text-7xl" style="transition-delay:.08s; letter-spacing:-1px;">
            Sansibar. Auf Deutsch.<br>
            <em class="font-normal not-italic" style="font-style:italic; color:var(--zanzibar-secondary);">Persönlich erlebt.</em>
        </h1>

        <p data-reveal class="mx-auto mt-5 max-w-2xl text-balance text-base font-light text-white/85 sm:mt-6 sm:text-lg" style="transition-delay:.16s;">
            {{ \App\Models\Setting::get('home_intro_text', 'Harry ist Ihr deutschsprachiger, ortsansässiger Reiseleiter auf Sansibar – von Safari Blue und Schnorcheltouren an traumhaften Riffen bis zu individuell geplanten Mehrtagesreisen entlang der schönsten Strände der Insel.') }}
        </p>

        <div data-reveal class="mt-7 flex flex-col items-center justify-center gap-4 sm:mt-9 sm:flex-row lg:mt-10" style="transition-delay:.24s;">
            <a href="{{ route('tours.index') }}" class="zw-btn inline-flex h-12 items-center justify-center rounded-full px-8 text-xs font-bold uppercase tracking-widest text-white shadow-lg" style="background-color:var(--zanzibar-secondary); color:var(--zanzibar-accent);">
                Touren entdecken
            </a>
            <a href="{{ route('contact') }}" class="zw-btn inline-flex h-12 items-center justify-center gap-2 rounded-full border-2 border-white/70 px-8 text-xs font-bold uppercase tracking-widest text-white">
                Direkt anfragen
            </a>
        </div>

        {{-- Quick inquiry widget (desktop) — builds a prefilled WhatsApp message, no backend needed --}}
        <form id="zw-quick-inquiry" data-whatsapp="{{ \App\Models\Setting::get('whatsapp_number', '255628256724') }}" data-reveal class="mx-auto mt-8 hidden max-w-2xl items-stretch gap-0 overflow-hidden rounded-2xl border border-white/20 bg-white/10 backdrop-blur-xl lg:flex" style="transition-delay:.4s;">
            <div class="flex flex-1 flex-col justify-center border-r border-white/15 px-5 py-3 text-left">
                <span class="text-[9px] font-bold uppercase tracking-[0.2em]" style="color:var(--zanzibar-secondary);">Erwachsene</span>
                <div class="mt-1 flex items-center gap-3">
                    <button type="button" data-qty-btn="-" data-target="qty_adults" class="flex size-6 items-center justify-center rounded-full border border-white/40 text-sm font-semibold text-white" aria-label="Erwachsene verringern">&minus;</button>
                    <input type="hidden" id="qty_adults" value="2">
                    <span id="qty_adults_label" class="w-4 text-center text-sm font-semibold text-white">2</span>
                    <button type="button" data-qty-btn="+" data-target="qty_adults" class="flex size-6 items-center justify-center rounded-full border border-white/40 text-sm font-semibold text-white" aria-label="Erwachsene erhöhen">+</button>
                </div>
            </div>
            <div class="flex flex-1 flex-col justify-center border-r border-white/15 px-5 py-3 text-left">
                <span class="text-[9px] font-bold uppercase tracking-[0.2em]" style="color:var(--zanzibar-secondary);">Kinder</span>
                <div class="mt-1 flex items-center gap-3">
                    <button type="button" data-qty-btn="-" data-target="qty_children" class="flex size-6 items-center justify-center rounded-full border border-white/40 text-sm font-semibold text-white" aria-label="Kinder verringern">&minus;</button>
                    <input type="hidden" id="qty_children" value="0">
                    <span id="qty_children_label" class="w-4 text-center text-sm font-semibold text-white">0</span>
                    <button type="button" data-qty-btn="+" data-target="qty_children" class="flex size-6 items-center justify-center rounded-full border border-white/40 text-sm font-semibold text-white" aria-label="Kinder erhöhen">+</button>
                </div>
            </div>
            <div class="flex flex-1 flex-col justify-center border-r border-white/15 px-5 py-3 text-left">
                <span class="text-[9px] font-bold uppercase tracking-[0.2em]" style="color:var(--zanzibar-secondary);">Reisedatum</span>
                <input type="date" id="qty_date" class="mt-1 w-full bg-transparent text-sm font-semibold text-white focus:outline-none" style="color-scheme:dark;">
            </div>
            <button type="submit" class="shrink-0 px-8 text-xs font-bold uppercase tracking-widest text-[color:var(--zanzibar-accent)] transition-colors" style="background-color:var(--zanzibar-secondary);">Anfragen</button>
        </form>
    </div>

    {{-- Scroll line (desktop) --}}
    <div class="zw-hero-scroll-line hidden lg:flex">
        <span>Scrollen</span>
    </div>
</section>

{{-- ============ TRUST BAR (dark, full-width) ============ --}}
<div class="relative z-10 py-5" style="background-color:var(--zanzibar-accent);">
    <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-center gap-x-2 gap-y-4 px-4 sm:px-6 lg:px-8">
        @php
            $trustItems = [
                ['kind' => 'rating', 'score' => '4,9', 'label' => 'TripAdvisor &amp; Google &middot; 500+ Bewertungen'],
                ['kind' => 'text', 'icon' => 'M12 2 4 5v6c0 5 3.4 9.4 8 11 4.6-1.6 8-6 8-11V5l-8-3Zm-1.5 12.5L7 11l1.4-1.4 2.1 2.1 4.6-4.6L16.5 8.5l-6 6Z', 'title' => 'Lizenziert &amp; Versichert', 'label' => 'Zertifizierter Reiseanbieter'],
                ['kind' => 'text', 'icon' => 'M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.97-4.03 9-9 9-1.5 0-2.9-.37-4.14-1.02L3 21l1.02-3.86A8.96 8.96 0 0 1 3 12c0-4.97 4.03-9 9-9s9 4.03 9 9Z', 'title' => '100% Deutschsprachig', 'label' => 'Von der Anfrage bis zur Heimkehr'],
                ['kind' => 'text', 'icon' => 'M12 22s7-6.5 7-12a7 7 0 1 0-14 0c0 5.5 7 12 7 12Zm0-9a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z', 'title' => 'Nachhaltig &amp; Fair', 'label' => 'Verantwortungsvoller Tourismus'],
            ];
        @endphp
        @foreach ($trustItems as $i => $item)
            <div class="flex items-center gap-3 px-6 py-1 {{ $i > 0 ? 'border-l border-white/10' : '' }}">
                @if ($item['kind'] === 'rating')
                    <x-star-rating rating="4.9" size="size-3.5" />
                    <div>
                        <div class="font-heading text-lg font-bold leading-none text-white">{{ $item['score'] }}<span class="text-xs font-normal text-white/50">/5</span></div>
                        <div class="mt-0.5 text-[10px] leading-tight text-white/45">{!! $item['label'] !!}</div>
                    </div>
                @else
                    <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="color:var(--zanzibar-secondary);"><path d="{{ $item['icon'] }}"/></svg>
                    <div>
                        <div class="text-xs font-bold leading-tight text-white">{!! $item['title'] !!}</div>
                        <div class="mt-0.5 text-[10px] leading-tight text-white/45">{{ $item['label'] }}</div>
                    </div>
                @endif
            </div>
        @endforeach
    </div>
</div>

{{-- ============ 3 DESTINATION CARDS ============ --}}
<div class="grid grid-cols-1 lg:grid-cols-[1.4fr_1fr_1fr]" id="tours-anchor">
    @php
        $destinations = [
            ['tag' => 'Strandparadies', 'title' => 'Nungwi', 'text' => 'Weiße Strände &middot; Sonnenuntergänge &middot; Dhau-Boote', 'image' => \App\Models\Setting::get('hero_image_1', 'tours/safari-blue.jpg'), 'href' => route('tours.index')],
            ['tag' => 'Weltkulturerbe', 'title' => 'Stone Town', 'text' => 'Gewürzmärkte &middot; Altstadtgassen &middot; Geschichte', 'image' => \App\Models\Setting::get('about_image', 'tours/stone-town.jpg'), 'href' => route('tours.index')],
            ['tag' => 'Riff &amp; Meer', 'title' => 'Mnemba', 'text' => 'Schnorcheln &middot; Korallenriff &middot; Klares Wasser', 'image' => \App\Models\Setting::get('hero_image_2', 'tours/mnemba.jpg'), 'href' => route('tours.index')],
        ];
    @endphp
    @foreach ($destinations as $dest)
        <a href="{{ $dest['href'] }}" data-reveal class="group relative flex h-[340px] items-end overflow-hidden lg:h-[520px]">
            <img src="{{ asset('storage/'.$dest['image']) }}" alt="{{ $dest['title'] }}" loading="lazy" class="absolute inset-0 size-full object-cover transition-transform duration-700" style="transform:scale(1);" onmouseover="this.style.transform='scale(1.07)'" onmouseout="this.style.transform='scale(1)'">
            <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/10 to-transparent"></div>
            <div class="absolute inset-0 opacity-0 transition-opacity duration-500 group-hover:opacity-80" style="background:linear-gradient(to top, var(--zanzibar-primary), transparent 70%);"></div>
            <div class="relative p-8 text-white">
                <span class="text-[10px] font-bold uppercase tracking-[0.25em]" style="color:var(--zanzibar-secondary);">{!! $dest['tag'] !!}</span>
                <h3 class="font-heading mt-2 text-4xl font-bold leading-none">{{ $dest['title'] }}</h3>
                <p class="mt-2.5 text-xs text-white/70">{!! $dest['text'] !!}</p>
                <span class="zw-link-sweep mt-5 inline-flex items-center gap-2 border-b pb-0.5 text-[11px] font-bold uppercase tracking-[0.2em]" style="color:white; border-color:rgba(255,255,255,.4);" onmouseover="this.style.borderColor='var(--zanzibar-secondary)';" onmouseout="this.style.borderColor='rgba(255,255,255,.4)';">
                    Entdecken
                    <svg class="size-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                </span>
            </div>
        </a>
    @endforeach
</div>

{{-- ============ INTRO STATEMENT ============ --}}
<section class="bg-white py-20 sm:py-28">
    <div data-reveal class="mx-auto max-w-3xl px-4 text-center sm:px-6 lg:px-8">
        <span class="zw-eyebrow mx-auto inline-block text-sm font-semibold uppercase tracking-widest" style="color:var(--zanzibar-primary);">Ihr Sansibar-Partner</span>
        <h2 class="mt-6 text-balance font-heading text-3xl font-semibold leading-tight sm:text-4xl lg:text-5xl" style="color:var(--zanzibar-accent);">
            Ihr maßgeschneidertes Sansibar-Erlebnis &ndash; <em class="not-italic" style="font-style:italic; color:var(--zanzibar-primary);">persönlich geplant auf Deutsch</em>
        </h2>
        <p class="mx-auto mt-6 max-w-2xl text-base leading-loose text-[#0F172A]/60">
            Harry kennt Sansibar wie seine Westentasche. Vom Sonnenaufgang am Strand von Nungwi über die Safari-Blue-Bootstour im türkisfarbenen Riff bis zu den Gewürzgärten von Stone Town &ndash; jede Tour wird persönlich auf Sie zugeschnitten. Keine Pauschalreisen, keine Kompromisse.
        </p>
    </div>
</section>

{{-- ============ FEATURED TOURS ============ --}}
<section class="pb-24 pt-4 sm:pb-32" style="background-color:var(--zanzibar-bg);">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col items-start justify-between gap-6 sm:flex-row sm:items-end">
            <div>
                <span class="zw-eyebrow inline-block text-sm font-semibold uppercase tracking-widest" style="color:var(--zanzibar-primary);">Beliebte Reisen</span>
                <h2 class="mt-6 font-heading text-3xl font-semibold sm:text-4xl" style="color:var(--zanzibar-accent);">Unsere meistgebuchten <em class="not-italic" style="font-style:italic; color:var(--zanzibar-primary);">Touren</em></h2>
            </div>
            <a href="{{ route('tours.index') }}" class="zw-link-sweep hidden items-center gap-2 border-b border-black/20 pb-0.5 text-xs font-bold uppercase tracking-widest sm:inline-flex" style="color:var(--zanzibar-accent);">
                Alle Reisen
                <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </a>
        </div>

        <div class="mt-12 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @forelse ($featuredTours as $tour)
                <div data-reveal><x-tour-card :tour="$tour" /></div>
            @empty
                <p class="col-span-full text-center text-[#0F172A]/60">Bald finden Sie hier unsere Touren.</p>
            @endforelse
        </div>

        <div class="mt-14 flex flex-wrap items-center justify-center gap-4">
            <a href="{{ route('tours.index') }}" class="zw-btn inline-flex items-center gap-2 rounded-full px-8 py-3.5 text-xs font-bold uppercase tracking-widest text-white shadow-lg" style="background-color:var(--zanzibar-primary);">
                Alle Sansibar Touren ansehen
            </a>
            <a href="{{ route('safaris.redirect') }}" class="zw-btn inline-flex items-center gap-2 rounded-full border-2 px-8 py-3.5 text-xs font-bold uppercase tracking-widest" style="border-color:var(--zanzibar-accent); color:var(--zanzibar-accent);">
                Tansania Safaris
            </a>
        </div>
    </div>
</section>

{{-- ============ WARUM WIR (bio + 4-icon feature grid) ============ --}}
<section class="relative overflow-hidden py-20 text-white sm:py-28" style="background-color:var(--zanzibar-primary);">
    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 items-center gap-14 lg:grid-cols-2">
            <div data-reveal="left">
                <span class="zw-eyebrow inline-block text-sm font-semibold uppercase tracking-widest text-white/60">Warum wir</span>
                <h2 class="mt-6 font-heading text-3xl font-semibold leading-tight sm:text-4xl lg:text-5xl">
                    Der Unterschied,<br>den Sie <em class="not-italic" style="font-style:italic; color:var(--zanzibar-secondary);">spüren werden</em>
                </h2>
                <p class="mt-5 max-w-lg leading-loose text-white/70">
                    Jambo! Ich bin Harry, Ihr deutschsprachiger, ortsansässiger Reiseleiter auf Sansibar. Wir sind kein Massentourismusbüro &ndash; jede Tour, die wir planen, ist einzigartig und abgestimmt auf Ihre Wünsche, Ihr Budget und Ihre Vorstellung vom perfekten Inselurlaub.
                </p>
                <div class="mt-8">
                    <a href="{{ route('about') }}" class="zw-btn inline-flex items-center gap-2 rounded-full px-7 py-3 text-xs font-bold uppercase tracking-widest" style="background-color:var(--zanzibar-secondary); color:var(--zanzibar-accent);">
                        Mehr über Harry
                        <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </a>
                </div>
            </div>

            <div data-reveal="right" class="mx-auto max-w-md">
                <picture>
                    <source srcset="{{ asset('images/about-harry-polaroid.webp') }}" type="image/webp">
                    <img src="{{ asset('images/about-harry-polaroid.png') }}" alt="Harry an einem Strand auf Sansibar" class="h-[340px] w-full rounded-2xl object-cover shadow-2xl">
                </picture>
            </div>
        </div>

        <div data-reveal="zoom" class="mt-16 grid grid-cols-2 gap-px overflow-hidden rounded-2xl bg-white/10 lg:mt-20 lg:grid-cols-4">
            @foreach ([
                ['icon' => 'M5 8h14M5 8a2 2 0 0 1-2-2V5a1 1 0 0 1 1-1h16a1 1 0 0 1 1 1v1a2 2 0 0 1-2 2M5 8v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8M9 12h6', 'title' => 'Deutschsprachig', 'text' => 'Persönliche Betreuung auf Deutsch &ndash; von der ersten Anfrage bis zur sicheren Heimkehr.'],
                ['icon' => 'M4 21v-6a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v6M8 13V7a4 4 0 1 1 8 0v6', 'title' => 'Maßgeschneidert', 'text' => 'Individuelle Sansibar Touren statt Pauschalprogramm &ndash; abgestimmt auf Ihre Wünsche.'],
                ['icon' => 'M12 2 4 5v6c0 5 3.4 9.4 8 11 4.6-1.6 8-6 8-11V5l-8-3Zm-1.5 12.5L7 11l1.4-1.4 2.1 2.1 4.6-4.6L16.5 8.5l-6 6Z', 'title' => 'Sicher &amp; Zuverlässig', 'text' => 'Ortsansässig, erfahren und mit über 12 Jahren Praxis auf Sansibar.'],
                ['icon' => 'M12 22s7-6.5 7-12a7 7 0 1 0-14 0c0 5.5 7 12 7 12Zm0-9a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z', 'title' => 'Nachhaltig', 'text' => 'Wir schützen, was wir zeigen &ndash; verantwortungsvoller Tourismus für die Insel von morgen.'],
            ] as $f)
                <div class="p-8 text-center transition-colors hover:bg-white/5" style="background-color:rgba(255,255,255,.04);">
                    <div class="mx-auto flex size-14 items-center justify-center rounded-2xl" style="background-color:rgba(212,160,23,.15);">
                        <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="color:var(--zanzibar-secondary);"><path d="{{ $f['icon'] }}"/></svg>
                    </div>
                    <h4 class="font-heading mt-4 text-lg font-bold text-white">{!! $f['title'] !!}</h4>
                    <p class="mt-2 text-xs leading-relaxed text-white/60">{!! $f['text'] !!}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ GALLERY TEASER ============ --}}
<section class="bg-white py-24 sm:py-32">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col items-start justify-between gap-6 sm:flex-row sm:items-end">
            <div>
                <span class="zw-eyebrow inline-block text-sm font-semibold uppercase tracking-widest" style="color:var(--zanzibar-primary);">Impressionen</span>
                <h2 class="mt-6 font-heading text-3xl font-semibold sm:text-4xl" style="color:var(--zanzibar-accent);">Sansibar in Bildern</h2>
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
<section class="py-24 sm:py-32" style="background-color:var(--zanzibar-sand);">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col items-start justify-between gap-6 sm:flex-row sm:items-end">
            <div>
                <span class="zw-eyebrow inline-block text-sm font-semibold uppercase tracking-widest" style="color:var(--zanzibar-primary);">Echte Gäste &middot; Echte Erlebnisse</span>
                <h2 class="mt-6 font-heading text-3xl font-semibold sm:text-4xl" style="color:var(--zanzibar-accent);">Was unsere Gäste <em class="not-italic" style="font-style:italic; color:var(--zanzibar-primary);">berichten</em></h2>
            </div>
            <div class="text-left sm:text-right">
                <div class="flex items-center gap-2 sm:justify-end">
                    <x-star-rating rating="4.9" size="size-4" />
                    <span class="font-heading text-2xl font-bold" style="color:var(--zanzibar-accent);">4,9/5</span>
                </div>
                <div class="mt-0.5 text-xs text-[#0F172A]/50">Basierend auf 800+ Bewertungen</div>
            </div>
        </div>

        <div class="mt-14 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @php
                $testimonials = [
                    ['name' => 'Sabine & Markus', 'origin' => 'Österreich', 'quote' => 'Harry hat uns Sansibar auf Deutsch so nahegebracht, wie es kein Reiseführer könnte. Safari Blue war der Höhepunkt unserer Flitterwochen.', 'rating' => 5, 'tour' => 'Safari Blue & Nord-Sansibar Kombireise'],
                    ['name' => 'Familie Weber', 'origin' => 'Deutschland', 'quote' => 'Mit zwei Kindern war uns wichtig, dass alles reibungslos läuft. Harry hat jedes Detail durchdacht – von der Abholung bis zum letzten Sonnenuntergang.', 'rating' => 5, 'tour' => 'Jozani Forest & Gewürztour'],
                    ['name' => 'Thomas Keller', 'origin' => 'Schweiz', 'quote' => 'Persönlicher, authentischer und professioneller geht es nicht. Die Mnemba-Tour war eines der eindrücklichsten Erlebnisse meines Lebens.', 'rating' => 5, 'tour' => 'Mnemba Island Schnorcheltour'],
                ];
            @endphp
            @foreach ($testimonials as $i => $t)
                <figure data-reveal style="transition-delay:{{ $i * 0.08 }}s;" class="zw-card-lift relative flex h-full flex-col gap-4 rounded-2xl bg-white p-8 shadow-[0_2px_20px_rgba(0,0,0,0.05)]">
                    <span class="font-heading pointer-events-none absolute right-6 top-4 text-7xl font-bold leading-none opacity-15" style="color:var(--zanzibar-secondary);">&rdquo;</span>
                    <x-star-rating :rating="$t['rating']" size="size-3.5" />
                    <blockquote class="flex-1 text-balance text-sm italic leading-relaxed text-[#0F172A]/70">&bdquo;{{ $t['quote'] }}&ldquo;</blockquote>
                    <p class="text-[11px] font-semibold uppercase tracking-wide" style="color:var(--zanzibar-primary);">{{ $t['tour'] }}</p>
                    <figcaption class="flex items-center gap-3 border-t border-black/10 pt-4">
                        <span class="flex size-11 shrink-0 items-center justify-center rounded-full font-heading text-lg font-bold text-white" style="background-color:var(--zanzibar-primary);">{{ mb_strtoupper(mb_substr($t['name'], 0, 1)) }}</span>
                        <span class="flex-1">
                            <p class="font-heading font-bold leading-none" style="color:var(--zanzibar-accent);">{{ $t['name'] }}</p>
                            <p class="mt-1 text-xs text-[#0F172A]/50">{{ $t['origin'] }}</p>
                        </span>
                        <span class="rounded-full px-2.5 py-1 text-[10px] font-bold" style="background-color:{{ $i % 2 === 0 ? '#f8f9fa' : '#f8f9fa' }}; color:{{ $i % 2 === 0 ? '#4285f4' : '#00a680' }}; border:1px solid #e8e8e8;">{{ $i % 2 === 0 ? 'Google' : 'TripAdvisor' }}</span>
                    </figcaption>
                </figure>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ COUNTERS ============ --}}
<section class="border-y border-black/[.06] bg-white">
    <div class="mx-auto grid max-w-7xl grid-cols-2 lg:grid-cols-4">
        @php
            $counters = [
                ['icon' => 'M9 20l-5.447-2.724A1 1 0 0 1 3 16.382V5.618a1 1 0 0 1 1.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0 0 21 18.382V7.618a1 1 0 0 0-.553-.894L15 4m0 13V4m0 0L9 7', 'value' => '25+', 'label' => 'Sansibar Touren'],
                ['icon' => 'M9 12a3 3 0 1 0 0-6 3 3 0 0 0 0 6Zm0 2c-3 0-6 1.5-6 4v2h12v-2c0-2.5-3-4-6-4Zm7-6.5a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Zm0 1.5c-1 0-2.2.3-3.1.9 1.3.9 2.1 2.2 2.1 3.6v2h5v-2c0-2.2-2-4.5-4-4.5Z', 'value' => '4.800+', 'label' => 'Zufriedene Gäste'],
                ['icon' => 'M12 8v4l3 2M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20Z', 'value' => '12+', 'label' => 'Jahre Erfahrung'],
                ['icon' => 'M12 22s7-6.5 7-12a7 7 0 1 0-14 0c0 5.5 7 12 7 12Zm0-9a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z', 'value' => '20+', 'label' => 'Herkunftsländer'],
            ];
        @endphp
        @foreach ($counters as $i => $c)
            <div data-reveal style="transition-delay:{{ $i * 0.06 }}s;" class="border-b border-black/[.06] px-6 py-12 text-center transition-colors hover:bg-[color:var(--zanzibar-sand)]/40 lg:border-b-0 lg:border-r lg:last:border-r-0 {{ $i % 2 === 0 ? 'border-r' : '' }}">
                <svg class="mx-auto size-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" style="color:var(--zanzibar-secondary);"><path d="{{ $c['icon'] }}"/></svg>
                <div class="font-heading mt-3 text-5xl font-bold" style="color:var(--zanzibar-primary);">{{ $c['value'] }}</div>
                <p class="mt-2 text-xs font-semibold uppercase tracking-widest text-[#0F172A]/45">{{ $c['label'] }}</p>
            </div>
        @endforeach
    </div>
</section>

{{-- ============ LATEST BLOG ============ --}}
@if ($latestPosts->isNotEmpty())
<section class="py-24 sm:py-32" style="background-color:var(--zanzibar-bg);">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col items-start justify-between gap-6 sm:flex-row sm:items-end">
            <div>
                <span class="zw-eyebrow inline-block text-sm font-semibold uppercase tracking-widest" style="color:var(--zanzibar-primary);">Vom Blog</span>
                <h2 class="mt-6 font-heading text-3xl font-semibold sm:text-4xl" style="color:var(--zanzibar-accent);">Reisetipps &amp; Insider-Wissen</h2>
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
            <h2 class="mt-6 font-heading text-3xl font-semibold sm:text-4xl" style="color:var(--zanzibar-accent);">Gut zu wissen</h2>
        </div>

        <x-faq-accordion :faqs="[
            ['question' => 'Sprechen die Reiseleiter wirklich Deutsch?', 'answer' => 'Ja. Harry und sein Team führen alle Sansibar Touren persönlich auf Deutsch durch – keine Übersetzung, keine Missverständnisse, sondern echte Kommunikation auf Augenhöhe.'],
            ['question' => 'Bietet Harry auch Safari-Touren an?', 'answer' => 'Auf Sansibar selbst ist die beliebteste "Safari" die Bootstour Safari Blue. Für eine klassische Tansania-Safari auf dem Festland vermitteln wir Sie an unsere vertrauten Partner über unsere Schwesterseite Safari Mit Harry und verbinden das gerne mit Ihrem Sansibar-Aufenthalt.'],
            ['question' => 'Wie läuft die Buchung und Bezahlung ab?', 'answer' => 'Sie stellen eine Anfrage über das Buchungsformular oder WhatsApp, erhalten eine persönliche Bestätigung mit allen Details und bezahlen bequem vor Ort oder per Überweisung.'],
            ['question' => 'Sind die Touren auch für Familien mit Kindern geeignet?', 'answer' => 'Absolut. Viele unserer Ausflüge, etwa Safari Blue oder Prison Island, sind bei Familien besonders beliebt. Wir passen Tempo und Programm gerne an Kinder an.'],
        ]" />
    </div>
</section>

{{-- ============ CTA DOUBLE BLOCK (flush split images) ============ --}}
<div class="grid grid-cols-1 lg:grid-cols-2">
    <div data-reveal="left" class="group relative flex h-[360px] flex-col items-center justify-center overflow-hidden px-10 text-center lg:h-[420px]">
        <img src="{{ asset('storage/'.\App\Models\Setting::get('cta_image', 'tours/jozani.jpg')) }}" alt="" loading="lazy" class="absolute inset-0 size-full object-cover transition-transform duration-700 group-hover:scale-105">
        <div class="absolute inset-0" style="background:linear-gradient(135deg, color-mix(in srgb, var(--zanzibar-primary) 88%, transparent), rgba(26,26,26,.6));"></div>
        <div class="relative z-10 text-white">
            <span class="text-[10px] font-bold uppercase tracking-[0.3em]" style="color:var(--zanzibar-secondary);">Maßgeschneidert</span>
            <h2 class="mt-3 font-heading text-3xl font-bold leading-tight sm:text-4xl">Planen Sie Ihre<br><em class="not-italic" style="font-style:italic; color:var(--zanzibar-secondary);">individuelle Tour</em></h2>
            <p class="mx-auto mt-4 max-w-xs text-sm leading-relaxed text-white/75">Kein Standardprogramm. Wir gestalten Ihre Sansibar-Reise nach Ihren Wünschen &ndash; unverbindlich und kostenlos.</p>
            <a href="{{ route('contact') }}" class="zw-btn mt-7 inline-flex h-11 items-center justify-center gap-2 rounded-full px-7 text-xs font-bold uppercase tracking-widest" style="background-color:var(--zanzibar-secondary); color:var(--zanzibar-accent);">
                Kostenlose Anfrage
            </a>
        </div>
    </div>

    <div data-reveal="right" class="group relative flex h-[360px] flex-col items-center justify-center overflow-hidden px-10 text-center lg:h-[420px]">
        <img src="{{ asset('storage/'.\App\Models\Setting::get('hero_image_3', 'tours/nord-sansibar.jpg')) }}" alt="" loading="lazy" class="absolute inset-0 size-full object-cover transition-transform duration-700 group-hover:scale-105">
        <div class="absolute inset-0" style="background:linear-gradient(135deg, rgba(26,26,26,.82), color-mix(in srgb, var(--zanzibar-primary) 55%, transparent));"></div>
        <div class="relative z-10 text-white">
            <span class="text-[10px] font-bold uppercase tracking-[0.3em]" style="color:var(--zanzibar-secondary);">Direkt sprechen</span>
            <h2 class="mt-3 font-heading text-3xl font-bold leading-tight sm:text-4xl">Sprechen Sie mit<br><em class="not-italic" style="font-style:italic; color:var(--zanzibar-secondary);">Ihrem Guide</em></h2>
            <p class="mx-auto mt-4 max-w-xs text-sm leading-relaxed text-white/75">Harry und sein Team stehen Ihnen persönlich per WhatsApp, E-Mail oder Telefon zur Verfügung.</p>
            <a href="https://wa.me/{{ \App\Models\Setting::get('whatsapp_number', '255628256724') }}" target="_blank" rel="noopener noreferrer" class="zw-btn mt-7 inline-flex h-11 items-center justify-center gap-2 rounded-full px-7 text-xs font-bold uppercase tracking-widest text-white" style="background-color:#25D366;">
                <svg class="size-4" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 0 0-8.6 15L2 22l5.2-1.4A10 10 0 1 0 12 2Z"/></svg>
                WhatsApp schreiben
            </a>
        </div>
    </div>
</div>

{{-- ============ NEWSLETTER ============ --}}
@include('frontend.partials.newsletter')

@endsection

@push('scripts')
<script>
(function () {
    var form = document.getElementById('zw-quick-inquiry');
    if (form) {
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
    }

    /* Hero slide crossfade — only runs if 2+ slides are present */
    var slides = Array.prototype.slice.call(document.querySelectorAll('.zw-hero-slide'));
    if (slides.length > 1) {
        var current = 0;
        setInterval(function () {
            slides[current].classList.remove('is-active');
            current = (current + 1) % slides.length;
            slides[current].classList.add('is-active');
            var numEl = document.getElementById('zw-hero-slide-num');
            if (numEl) numEl.textContent = String(current + 1).padStart(2, '0');
        }, 5500);
    }
})();
</script>
@endpush
