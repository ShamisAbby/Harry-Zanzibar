@extends('layouts.frontend')

@php
    $title = null;
    $description = 'Individuelle Sansibar Touren, Safari Blue Bootsausflüge und Insel-Erlebnisse mit einem deutschsprachigen, ortsansässigen Reiseleiter. Persönlich geplant, auf Deutsch begleitet.';
    $keywords = 'Sansibar Touren, Zanzibar Tours, Sansibar Safari, Safari Blue, Zanzibar Safari, deutschsprachiger Reiseleiter Sansibar, lokaler Tourguide Zanzibar, Sansibar Ausflüge, Sansibar Reiseleiter Deutsch, Tansania Safari kombinieren';

    /*
     * Single source of truth for the homepage FAQ.
     *
     * Used BOTH by the visible accordion and by the FAQPage structured data
     * below. They were previously two separate arrays, so the schema kept
     * serving the old wording after the visible text was corrected — Google
     * would have read claims the page no longer made.
     *
     * It is also defined as a variable rather than inline in the component
     * attribute: an answer containing double quotes used to close the HTML
     * attribute early, which stopped the component compiling and printed the
     * raw PHP array onto the page.
     */
    $homeFaqs = [
        [
            'question' => 'Sprechen die Reiseleiter wirklich Deutsch?',
            'answer'   => 'Ja. Harry und sein deutschsprachiges Team begleiten die Touren auf Deutsch – ohne Übersetzung und ohne Missverständnisse.',
        ],
        [
            'question' => 'Bietet Harry auch Safari-Touren an?',
            'answer'   => 'Auf Sansibar selbst ist die beliebteste Bootstour Safari Blue. Für eine klassische Safari auf dem tansanischen Festland arbeiten wir mit unserem erfahrenen Partnerteam in Arusha zusammen.',
        ],
        [
            'question' => 'Wie läuft die Buchung und Bezahlung ab?',
            'answer'   => 'Sie können uns über das Buchungsformular oder WhatsApp kontaktieren. Nach der persönlichen Bestätigung erhalten Sie alle weiteren Informationen zur Buchung und Bezahlung.',
        ],
        [
            'question' => 'Sind die Touren auch für Familien mit Kindern geeignet?',
            'answer'   => 'Ja. Viele unserer Touren sind auch für Familien geeignet. Das Programm und Tempo können wir gerne an die Kinder anpassen.',
        ],
    ];
@endphp

@push('schema')
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => collect($homeFaqs)->map(fn ($f) => [
        '@type' => 'Question',
        'name' => $f['question'],
        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['answer']],
    ])->values(),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@endpush

@push('head')
<style>
    /* ───────────────────────────────────────────────────────────────
       Home page: hand-written responsive CSS.
       Deliberately not Tailwind utilities — these carry the layout's
       critical sizing/spacing and must render correctly even before a
       fresh asset build compiles newly-introduced utility classes.
       ─────────────────────────────────────────────────────────────── */

    /* Fluid type — scales smoothly between phone and desktop instead of
       jumping at breakpoints. */
    .zw-h1  { font-size: clamp(2.25rem, 7.5vw, 4.5rem);  line-height: 1.06; letter-spacing: -.02em; }
    .zw-h2  { font-size: clamp(1.75rem, 4.2vw, 3rem);    line-height: 1.15; }
    .zw-h3  { font-size: clamp(1.75rem, 5vw, 2.25rem);   line-height: 1.1; }
    .zw-lead{ font-size: clamp(.95rem, 1.6vw, 1.125rem); line-height: 1.75; }

    /* Consistent vertical rhythm across every section. */
    .zw-sec { padding-top: clamp(3.5rem, 8vw, 7.5rem); padding-bottom: clamp(3.5rem, 8vw, 7.5rem); }

    /* HERO — min-height (not fixed height) so it always fills at least one
       viewport but can grow rather than clip on short/landscape screens. */
    .zw-hero { position: relative; display: flex; align-items: center; justify-content: center; overflow: hidden;
               min-height: 100vh; min-height: 100dvh; }
    .zw-hero-slide-counter { position: absolute; top: 108px; left: 40px; z-index: 20; }
    .zw-hero-scroll-line { position: absolute; left: 40px; bottom: 40px; z-index: 20; display: flex; flex-direction: column; align-items: center; gap: 10px; }
    .zw-hero-scroll-line span { writing-mode: vertical-rl; font-size: 9px; font-weight: 600; letter-spacing: 3px; text-transform: uppercase; color: rgba(255,255,255,.5); }
    .zw-hero-scroll-line::after { content: ''; width: 1px; height: 50px; background: linear-gradient(to bottom, var(--zanzibar-secondary), transparent); }

    /* Hero slide crossfade (only engages if 2+ slides exist) */
    .zw-hero-slide { position: absolute; inset: 0; opacity: 0; transition: opacity 1.2s ease-in-out; }
    .zw-hero-slide.is-active { opacity: 1; }
    .zw-hero-slide img { transform: scale(1.08); transition: transform 6s ease-out; }
    .zw-hero-slide.is-active img { transform: scale(1); }

    /* Hero eyebrow: drop the flanking rules on phones so the label doesn't
       wrap into a broken three-line stack. */
    .zw-hero-rule { display: none; }
    @media (min-width: 640px) { .zw-hero-rule { display: block; } }

    /* QUICK-INQUIRY — stacked card on phones, single inline pill on desktop. */
    .zw-inquiry { display: grid; grid-template-columns: 1fr 1fr; gap: 1px;
                  background: rgba(255,255,255,.18); border: 1px solid rgba(255,255,255,.22);
                  border-radius: 1rem; overflow: hidden; }
    .zw-inquiry > * { background: rgba(255,255,255,.10); backdrop-filter: blur(18px); -webkit-backdrop-filter: blur(18px); }
    .zw-inquiry-date { grid-column: 1 / -1; }
    .zw-inquiry-submit { grid-column: 1 / -1; padding: .95rem 1.5rem; }
    @media (min-width: 1024px) {
        .zw-inquiry { grid-template-columns: 1fr 1fr 1.2fr auto; border-radius: 1rem; }
        .zw-inquiry-date, .zw-inquiry-submit { grid-column: auto; }
        .zw-inquiry-submit { padding: 0 2rem; }
    }

    /* TRUST BAR — hairline dividers via the 1px-gap trick, so they never
       orphan at the start of a wrapped row the way border-l does. */
    .zw-trust { display: grid; grid-template-columns: 1fr; gap: 1px; background: rgba(255,255,255,.09); }
    .zw-trust > div { background: var(--zanzibar-accent); }
    @media (min-width: 640px)  { .zw-trust { grid-template-columns: repeat(2, 1fr); } }
    @media (min-width: 1024px) { .zw-trust { grid-template-columns: repeat(4, 1fr); } }

    /* DESTINATION CARDS — full hand-written grid + scrim. The previous
       Tailwind arbitrary-value grid and /85 gradient opacities were not in
       the compiled stylesheet, which collapsed this to one full-bleed column
       with no dark scrim behind the captions. */
    .zw-dest-grid { display: grid; grid-template-columns: 1fr; }
    @media (min-width: 640px)  { .zw-dest-grid { grid-template-columns: repeat(2, 1fr); } }
    @media (min-width: 1024px) { .zw-dest-grid { grid-template-columns: 1.35fr 1fr 1fr; } }

    .zw-dest { position: relative; display: flex; align-items: flex-end; overflow: hidden;
               height: clamp(17rem, 38vw, 30rem); }
    /* Last card spans the full row when 3 items land in a 2-col layout. */
    @media (min-width: 640px) and (max-width: 1023px) {
        .zw-dest-grid > .zw-dest:last-child { grid-column: 1 / -1; height: clamp(15rem, 30vw, 20rem); }
    }

    .zw-dest img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover;
                   transition: transform .7s cubic-bezier(.16,1,.3,1); }
    .zw-dest:hover img, .zw-dest:focus-visible img { transform: scale(1.07); }

    /* Always-on legibility scrim — strong at the base where the caption sits. */
    .zw-dest-scrim { position: absolute; inset: 0;
                     background: linear-gradient(to top, rgba(0,0,0,.88) 0%, rgba(0,0,0,.55) 28%, rgba(0,0,0,.12) 55%, rgba(0,0,0,0) 100%); }
    .zw-dest-tint { position: absolute; inset: 0; opacity: 0; transition: opacity .5s ease;
                    background: linear-gradient(to top, var(--zanzibar-primary) 10%, transparent 75%); }
    .zw-dest:hover .zw-dest-tint, .zw-dest:focus-visible .zw-dest-tint { opacity: .85; }

    .zw-dest-body { position: relative; z-index: 2; width: 100%; padding: clamp(1.25rem, 3vw, 2rem); }
    .zw-dest-link { display: inline-flex; align-items: center; gap: .5rem; padding-bottom: 2px;
                    border-bottom: 1px solid rgba(255,255,255,.45); transition: border-color .3s ease, color .3s ease; }
    .zw-dest:hover .zw-dest-link { border-color: var(--zanzibar-secondary); color: var(--zanzibar-secondary); }

    /* TOURS CAROUSEL — 1 card on phones, 2 on tablets, 4 on desktop.
       Widths are set in JS from the measured viewport so the visible cards
       always fill the row exactly, whatever the breakpoint. */
    /* "Warum wir" portrait. Explicit CSS rather than Tailwind utilities,
       which the build purges when nothing previously used them. */
    .zw-about-polaroid {
        display: block;
        width: 100%;
        height: auto;              /* keep the artwork's own 1.80 ratio */
        border-radius: 1rem;
        box-shadow: 0 18px 44px rgba(0, 0, 0, .28);
    }
    @media (min-width: 1024px) {
        /* A touch larger on desktop so it balances the text column beside it. */
        .zw-about-figure { max-width: 30rem; }
    }

    .zw-carousel { position: relative; overflow: hidden; }
    .zw-carousel-track { display: flex; gap: 1.5rem; will-change: transform; }
    .zw-carousel-item { flex: 0 0 auto; display: flex; }
    .zw-carousel-item > * { width: 100%; }

    .zw-carousel-nav { display: flex; gap: .5rem; }
    .zw-carousel-btn { display: inline-flex; align-items: center; justify-content: center;
                       width: 2.5rem; height: 2.5rem; border-radius: 999px; flex: none;
                       border: 1.5px solid rgba(0,0,0,.14); background: #fff; color: var(--zanzibar-accent);
                       cursor: pointer; transition: background .25s ease, border-color .25s ease, color .25s ease; }
    .zw-carousel-btn:hover { background: var(--zanzibar-primary); border-color: var(--zanzibar-primary); color: #fff; }
    .zw-carousel-btn svg { width: 16px; height: 16px; }

    .zw-carousel-dots { display: flex; justify-content: center; gap: .4rem; margin-top: 1.75rem; }
    .zw-carousel-dot { width: 7px; height: 7px; border-radius: 999px; border: 0; padding: 0;
                       background: rgba(0,0,0,.18); cursor: pointer; transition: all .3s ease; }
    .zw-carousel-dot.is-active { width: 22px; background: var(--zanzibar-secondary); }

    /* FEATURE GRID (Warum wir) — hairline gaps, comfortable padding on phones. */
    .zw-feature-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1px;
                       background: rgba(255,255,255,.12); border-radius: 1rem; overflow: hidden; }
    @media (min-width: 1024px) { .zw-feature-grid { grid-template-columns: repeat(4, 1fr); } }
    .zw-feature { background: rgba(255,255,255,.04); padding: clamp(1.25rem, 3.5vw, 2rem) clamp(1rem, 2.5vw, 1.75rem);
                  text-align: center; transition: background .3s ease; }
    .zw-feature:hover { background: rgba(255,255,255,.09); }

    /* CTA SPLIT — taller touch targets and safe padding on small screens. */
    .zw-cta-block { position: relative; display: flex; flex-direction: column; align-items: center;
                    justify-content: center; overflow: hidden; text-align: center;
                    height: clamp(20rem, 42vw, 26.25rem); padding: 2rem 1.5rem; }
    @media (min-width: 640px) { .zw-cta-block { padding: 3rem 2.5rem; } }
    .zw-cta-block img { transition: transform .7s cubic-bezier(.16,1,.3,1); }
    /* Explicit CSS, not Tailwind utilities: the build purges classes nothing
       used before, and `h-11`, `min-h-11` and `whitespace-nowrap` are all
       absent from the compiled stylesheet. The label "Harry auf WhatsApp
       schreiben" is long in uppercase with wide tracking, so it is allowed to
       wrap to two lines on narrow screens rather than overflow the card. */
    .zw-cta-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: .5rem;
        min-height: 2.75rem;
        padding: .7rem 1.5rem;
        border-radius: 9999px;
        font-size: .75rem;
        font-weight: 700;
        line-height: 1.25;
        text-transform: uppercase;
        letter-spacing: .1em;
        text-align: center;
        max-width: 100%;
    }
    .zw-cta-btn svg { flex: none; }
    @media (max-width: 380px) {
        .zw-cta-btn { font-size: .68rem; letter-spacing: .06em; padding-left: 1.1rem; padding-right: 1.1rem; }
    }

    .zw-cta-block:hover img { transform: scale(1.05); }
</style>
@endpush

@section('content')

{{-- ============ HERO ============ --}}
<section class="zw-hero">
    <div class="absolute inset-0" id="zw-hero-slides">
        @forelse ($heroSlides as $i => $slide)
            <div class="zw-hero-slide {{ $i === 0 ? 'is-active' : '' }}">
                <img src="{{ $slide->image_url }}" alt="Harry mit Gästen am Strand von Sansibar" class="size-full object-cover">
            </div>
        @empty
            <picture>
                <source srcset="{{ asset('images/harry-mit-gaesten.webp') }}" type="image/webp">
                <img src="{{ asset('images/harry-mit-gaesten.jpg') }}" alt="Harry mit Gästen am Strand von Sansibar" class="size-full scale-110 object-cover">
            </picture>
        @endforelse
    </div>
    <div class="absolute inset-0" style="background:linear-gradient(to bottom, rgba(0,0,0,.45) 0%, rgba(0,0,0,0) 30%), linear-gradient(to top, rgba(0,0,0,.75) 0%, rgba(0,0,0,.12) 55%);"></div>

    {{-- Slide counter (desktop) --}}
    <div class="zw-hero-slide-counter hidden lg:block">
        <div class="font-heading text-5xl font-light text-white/60" id="zw-hero-slide-num">01</div>
        <div class="mt-1 max-w-[160px] truncate text-[10px] font-semibold uppercase tracking-[0.25em] text-white/45">Sansibar &middot; Nungwi</div>
    </div>

    <div class="relative mx-auto w-full max-w-5xl px-5 py-24 text-center sm:px-6 sm:py-28 lg:px-8">
        <p data-reveal class="mb-4 inline-flex items-center gap-2.5 text-[10px] font-semibold uppercase tracking-[0.25em] sm:mb-5 sm:text-[11px] sm:tracking-[0.3em]" style="color:var(--zanzibar-secondary);">
            <span class="zw-hero-rule h-px w-7 opacity-70" style="background-color:var(--zanzibar-secondary);"></span>
            Langjährige Erfahrung als deutschsprachiger Reiseleiter auf Sansibar
            <span class="zw-hero-rule h-px w-7 opacity-70" style="background-color:var(--zanzibar-secondary);"></span>
        </p>

        <h1 data-reveal class="zw-h1 text-balance font-heading font-semibold text-white drop-shadow-sm" style="transition-delay:.08s;">
            Deutschsprachige private Touren<br>
            <em class="font-normal not-italic" style="font-style:italic; color:var(--zanzibar-secondary);">auf Sansibar</em>
        </h1>

        <p data-reveal class="zw-lead mx-auto mt-5 max-w-2xl text-balance font-light text-white/85 sm:mt-6" style="transition-delay:.16s;">
            {{ \App\Models\Setting::get('home_intro_text', 'Private, deutschsprachige Touren und Ausflüge auf Sansibar – geplant von Harry, der auf der Insel geboren und aufgewachsen ist.') }}
        </p>

        <div data-reveal class="zw-cta-row mt-7 sm:mt-9" style="transition-delay:.24s;">
            <a href="{{ route('tours.index') }}" class="zw-cta zw-cta-gold">
                Touren entdecken
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </a>
            <a href="{{ route('contact') }}" class="zw-cta zw-cta-ghost">
                Direkt anfragen
            </a>
        </div>

        {{-- Quick inquiry — stacked card on phones, inline pill on desktop.
             Builds a prefilled WhatsApp message; no backend needed. --}}
        <form id="zw-quick-inquiry" data-whatsapp="{{ \App\Models\Setting::get('whatsapp_number', '255628256724') }}" data-reveal class="zw-inquiry mx-auto mt-8 max-w-2xl" style="transition-delay:.4s;">
            <div class="flex flex-col justify-center px-4 py-3 text-left sm:px-5">
                <span class="text-[9px] font-bold uppercase tracking-[0.2em]" style="color:var(--zanzibar-secondary);">Erwachsene</span>
                <div class="mt-1.5 flex items-center gap-3">
                    <button type="button" data-qty-btn="-" data-target="qty_adults" class="flex size-7 shrink-0 items-center justify-center rounded-full border border-white/40 text-sm font-semibold text-white transition-colors hover:bg-white/15" aria-label="Erwachsene verringern">&minus;</button>
                    <input type="hidden" id="qty_adults" value="2">
                    <span id="qty_adults_label" class="w-5 text-center text-sm font-semibold text-white">2</span>
                    <button type="button" data-qty-btn="+" data-target="qty_adults" class="flex size-7 shrink-0 items-center justify-center rounded-full border border-white/40 text-sm font-semibold text-white transition-colors hover:bg-white/15" aria-label="Erwachsene erhöhen">+</button>
                </div>
            </div>
            <div class="flex flex-col justify-center px-4 py-3 text-left sm:px-5">
                <span class="text-[9px] font-bold uppercase tracking-[0.2em]" style="color:var(--zanzibar-secondary);">Kinder</span>
                <div class="mt-1.5 flex items-center gap-3">
                    <button type="button" data-qty-btn="-" data-target="qty_children" class="flex size-7 shrink-0 items-center justify-center rounded-full border border-white/40 text-sm font-semibold text-white transition-colors hover:bg-white/15" aria-label="Kinder verringern">&minus;</button>
                    <input type="hidden" id="qty_children" value="0">
                    <span id="qty_children_label" class="w-5 text-center text-sm font-semibold text-white">0</span>
                    <button type="button" data-qty-btn="+" data-target="qty_children" class="flex size-7 shrink-0 items-center justify-center rounded-full border border-white/40 text-sm font-semibold text-white transition-colors hover:bg-white/15" aria-label="Kinder erhöhen">+</button>
                </div>
            </div>
            <div class="zw-inquiry-date flex flex-col justify-center px-4 py-3 text-left sm:px-5">
                <label for="qty_date" class="text-[9px] font-bold uppercase tracking-[0.2em]" style="color:var(--zanzibar-secondary);">Reisedatum</label>
                <input type="date" id="qty_date" min="{{ date('Y-m-d') }}" class="mt-1.5 w-full bg-transparent text-sm font-semibold text-white focus:outline-none" style="color-scheme:dark;">
            </div>
            <button type="submit" class="zw-inquiry-submit text-xs font-bold uppercase tracking-widest transition-opacity hover:opacity-90" style="background-color:var(--zanzibar-secondary); color:var(--zanzibar-accent);">Anfragen</button>
        </form>
    </div>

    {{-- Scroll line (desktop) --}}
    <div class="zw-hero-scroll-line hidden lg:flex">
        <span>Scrollen</span>
    </div>
</section>

{{-- ============ TRUST BAR (dark, full-width) ============ --}}
<div class="relative z-10" style="background-color:var(--zanzibar-accent);">
    @php
        $trustItems = [
            // Review totals are deliberately not shown: the 500+/800+ figures
            // on the old site matched no verifiable source. Licence/insurance
            // and "100% Deutschsprachig" claims removed for the same reason.
            ['kind' => 'text', 'icon' => 'M12 17.3 6.2 20.6l1.6-6.6L2.7 9.6l6.7-.6L12 2.8l2.6 6.2 6.7.6-5.1 4.4 1.6 6.6Z', 'title' => 'Bewertungen unserer Gäste', 'label' => 'auf Google &amp; TripAdvisor'],
            ['kind' => 'text', 'icon' => 'M12 2 4 5v6c0 5 3.4 9.4 8 11 4.6-1.6 8-6 8-11V5l-8-3Zm-1.5 12.5L7 11l1.4-1.4 2.1 2.1 4.6-4.6L16.5 8.5l-6 6Z', 'title' => 'Erfahren &amp; zuverlässig', 'label' => 'Persönliche Organisation und lokale Erfahrung auf Sansibar'],
            ['kind' => 'text', 'icon' => 'M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.97-4.03 9-9 9-1.5 0-2.9-.37-4.14-1.02L3 21l1.02-3.86A8.96 8.96 0 0 1 3 12c0-4.97 4.03-9 9-9s9 4.03 9 9Z', 'title' => 'Deutschsprachige Betreuung', 'label' => 'Harry und sein deutschsprachiges Team'],
            ['kind' => 'text', 'icon' => 'M12 22s7-6.5 7-12a7 7 0 1 0-14 0c0 5.5 7 12 7 12Zm0-9a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z', 'title' => 'Lokal &amp; respektvoll', 'label' => 'Lokale Guides und Fahrer, respektvoller Umgang vor Ort'],
        ];
    @endphp
    <div class="zw-trust mx-auto max-w-7xl">
        @foreach ($trustItems as $item)
            <div class="flex items-center justify-center gap-3 px-5 py-4 sm:px-6">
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
<div class="zw-dest-grid" id="tours-anchor">
    @php
        /*
         * Destination cards.
         *
         * Two things were wrong here:
         *   - the Nungwi card pointed at `tours/safari-blue.jpg`, which is a
         *     mangrove-boardwalk photo: neither Nungwi nor Safari Blue. It now
         *     uses the Nungwi turtle-sanctuary photo, which is genuinely there.
         *   - a missing or unreadable file left a blank card showing only the
         *     alt text. `$destImg` falls back to the hero beach photo, so a
         *     card always renders something.
         *
         * NOTE: comments inside a PHP block must use PHP syntax. Laravel pulls
         * these blocks out of the template before it strips Blade comments, so
         * a Blade-style comment here survives into the compiled PHP and fatals
         * the whole page with a parse error.
         */
        $destImg = function (string $key, string $fallback) {
            $value = trim((string) \App\Models\Setting::get($key, ''));
            $path  = $value !== '' ? $value : $fallback;

            if (str_starts_with($path, 'http')) {
                return $path;
            }

            // Settings may hold a path relative to storage/ or to public/.
            $disk = public_path('storage/'.ltrim($path, '/'));

            return is_file($disk) ? asset('storage/'.ltrim($path, '/')) : asset($path);
        };

        $destinations = [
            ['tag' => 'Strandparadies', 'title' => 'Nungwi', 'text' => 'Weiße Strände &middot; Sonnenuntergänge &middot; Dhau-Boote', 'image' => $destImg('hero_image_1', 'tours/nord-sansibar.jpg'), 'href' => route('tours.index')],
            ['tag' => 'Weltkulturerbe', 'title' => 'Stone Town', 'text' => 'Gewürzmärkte &middot; Altstadtgassen &middot; Geschichte', 'image' => $destImg('about_image', 'tours/stone-town.jpg'), 'href' => route('tours.index')],
            ['tag' => 'Riff &amp; Meer', 'title' => 'Mnemba', 'text' => 'Schnorcheln &middot; Korallenriff &middot; Klares Wasser', 'image' => $destImg('hero_image_2', 'tours/mnemba.jpg'), 'href' => route('tours.index')],
        ];
    @endphp
    @foreach ($destinations as $dest)
        <a href="{{ $dest['href'] }}" data-reveal style="transition-delay:{{ $loop->index * 0.08 }}s;" class="zw-dest">
            <img src="{{ $dest['image'] }}" alt="{{ $dest['title'] }} auf Sansibar" loading="lazy" decoding="async"
                 onerror="this.onerror=null;this.src='{{ asset('images/harry-mit-gaesten.jpg') }}';">
            <div class="zw-dest-scrim"></div>
            <div class="zw-dest-tint"></div>
            <div class="zw-dest-body text-white">
                <span class="text-[10px] font-bold uppercase tracking-[0.25em] drop-shadow" style="color:var(--zanzibar-secondary);">{!! $dest['tag'] !!}</span>
                <h3 class="zw-h3 font-heading mt-2 font-bold drop-shadow-md">{{ $dest['title'] }}</h3>
                <p class="mt-2 text-xs text-white/80 drop-shadow sm:text-[13px]">{!! $dest['text'] !!}</p>
                <span class="zw-dest-link mt-5 text-[11px] font-bold uppercase tracking-[0.2em] text-white">
                    Entdecken
                    <svg class="size-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                </span>
            </div>
        </a>
    @endforeach
</div>

{{-- ============ INTRO STATEMENT ============ --}}
<section class="zw-sec bg-white">
    <div data-reveal class="mx-auto max-w-3xl px-5 text-center sm:px-6 lg:px-8">
        <span class="zw-eyebrow mx-auto inline-block text-xs font-semibold uppercase tracking-widest sm:text-sm" style="color:var(--zanzibar-primary);">Ihr Sansibar-Partner</span>
        <h2 class="zw-h2 mt-6 text-balance font-heading font-semibold" style="color:var(--zanzibar-accent);">
            Ihr maßgeschneidertes Sansibar-Erlebnis &ndash; <em class="not-italic" style="font-style:italic; color:var(--zanzibar-primary);">persönlich geplant auf Deutsch</em>
        </h2>
        <p class="zw-lead mx-auto mt-6 max-w-2xl text-[#0F172A]/60">
            Harry kennt Sansibar wie seine Westentasche. Vom Sonnenaufgang am Strand von Nungwi über die Safari-Blue-Bootstour bis zu den historischen Gassen Stone Towns und den Gewürzfarmen Sansibars &ndash; jede Tour wird auf Sie zugeschnitten. Keine Pauschalreisen, keine Kompromisse.
        </p>
    </div>
</section>

{{-- ============ FEATURED TOURS ============ --}}
<section class="zw-sec" style="background-color:var(--zanzibar-bg);">
    <div class="mx-auto max-w-7xl px-5 sm:px-6 lg:px-8">
        <div class="flex flex-col items-start justify-between gap-5 sm:flex-row sm:items-end sm:gap-6">
            <div>
                <span class="zw-eyebrow inline-block text-xs font-semibold uppercase tracking-widest sm:text-sm" style="color:var(--zanzibar-primary);">Beliebte Reisen</span>
                <h2 class="zw-h2 mt-6 font-heading font-semibold" style="color:var(--zanzibar-accent);">Unsere meistgebuchten <em class="not-italic" style="font-style:italic; color:var(--zanzibar-primary);">Touren</em></h2>
            </div>
            <div class="flex shrink-0 items-center gap-4">
                <a href="{{ route('tours.index') }}" class="zw-link-sweep inline-flex items-center gap-2 border-b border-black/20 pb-0.5 text-xs font-bold uppercase tracking-widest" style="color:var(--zanzibar-accent);">
                    Alle Reisen
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                </a>
                <div class="zw-carousel-nav" id="zw-tours-nav" hidden>
                    <button type="button" class="zw-carousel-btn" data-tours-prev aria-label="Vorherige Touren">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M19 12H5M11 18l-6-6 6-6"/></svg>
                    </button>
                    <button type="button" class="zw-carousel-btn" data-tours-next aria-label="Nächste Touren">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </button>
                </div>
            </div>
        </div>

        @if ($featuredTours->isNotEmpty())
            <div data-reveal class="zw-carousel mt-10 sm:mt-12" id="zw-tours-carousel"
                 aria-roledescription="Karussell" aria-label="Beliebte Sansibar Touren">
                <div class="zw-carousel-track" id="zw-tours-track">
                    @foreach ($featuredTours as $tour)
                        <div class="zw-carousel-item"><x-tour-card :tour="$tour" /></div>
                    @endforeach
                </div>
            </div>
            <div class="zw-carousel-dots" id="zw-tours-dots" hidden></div>
        @else
            <p class="mt-12 text-center text-[#0F172A]/60">Bald finden Sie hier unsere Touren.</p>
        @endif

        <div class="zw-cta-row mt-12 sm:mt-14">
            <a href="{{ route('tours.index') }}" class="zw-cta zw-cta-solid">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M9 20l-5.4-2.7A1 1 0 0 1 3 16.4V5.6a1 1 0 0 1 1.4-.9L9 7m0 13 6-3m-6 3V7m6 10 4.6 2.3a1 1 0 0 0 1.4-.9V7.6a1 1 0 0 0-.6-.9L15 4m0 13V4m0 0L9 7"/></svg>
                Alle Sansibar Touren ansehen
            </a>
            <a href="{{ route('safaris.redirect') }}" class="zw-cta zw-cta-outline">
                Tansania Safaris
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </a>
        </div>
    </div>
</section>

{{-- ============ WARUM WIR (bio + 4-icon feature grid) ============ --}}
<section class="zw-sec relative overflow-hidden text-white" style="background-color:var(--zanzibar-primary);">
    <div class="relative mx-auto max-w-7xl px-5 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-2 lg:gap-14">
            <div data-reveal="left">
                <span class="zw-eyebrow inline-block text-xs font-semibold uppercase tracking-widest text-white/60 sm:text-sm">Warum wir</span>
                <h2 class="zw-h2 mt-6 font-heading font-semibold">
                    Der Unterschied,<br>den Sie <em class="not-italic" style="font-style:italic; color:var(--zanzibar-secondary);">spüren werden</em>
                </h2>
                <p class="zw-lead mt-5 max-w-lg text-white/70">
                    Jambo! Ich bin Harry, auf Sansibar geboren und aufgewachsen. Gemeinsam mit meinem Team organisiere ich private, deutschsprachige Touren und Ausflüge auf Sansibar. Wir zeigen Ihnen nicht nur die bekannten Sehenswürdigkeiten, sondern auch das Leben, die Kultur und die Menschen unserer Insel.
                </p>
                <div class="mt-8">
                    <a href="{{ route('about') }}" class="zw-btn inline-flex items-center gap-2 rounded-full px-7 py-3 text-xs font-bold uppercase tracking-widest" style="background-color:var(--zanzibar-secondary); color:var(--zanzibar-accent);">
                        Mehr über Harry
                        <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </a>
                </div>
            </div>

            {{--
                The artwork is a finished composition: a polaroid on a painted
                navy card with a "Zanzibar Pole Pole" stamp, 483x269 (ratio 1.80).

                It was previously given a fixed height with object-cover, which
                demanded a ratio of roughly 1.32 and therefore cropped the sides
                — slicing off the polaroid's white frame and cutting through the
                stamp. Letting the image keep its own aspect ratio shows the
                composition as it was designed.

                width/height are declared so the browser reserves the space
                before the file loads, which avoids a layout shift here.
            --}}
            <div data-reveal="right" class="zw-about-figure mx-auto w-full max-w-md">
                <picture>
                    <source srcset="{{ asset('images/about-harry-polaroid.webp') }}" type="image/webp">
                    <img src="{{ asset('images/about-harry-polaroid.png') }}"
                         alt="Harry, deutschsprachiger Reiseleiter, an einem Strand auf Sansibar"
                         width="483" height="269"
                         loading="lazy" decoding="async"
                         class="zw-about-polaroid">
                </picture>
            </div>
        </div>

        <div data-reveal="zoom" class="zw-feature-grid mt-14 lg:mt-20">
            @foreach ([
                ['icon' => 'M5 8h14M5 8a2 2 0 0 1-2-2V5a1 1 0 0 1 1-1h16a1 1 0 0 1 1 1v1a2 2 0 0 1-2 2M5 8v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8M9 12h6', 'title' => 'Deutschsprachig', 'text' => 'Persönliche Beratung und Betreuung auf Deutsch durch Harry und sein Team.'],
                ['icon' => 'M4 21v-6a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v6M8 13V7a4 4 0 1 1 8 0v6', 'title' => 'Maßgeschneidert', 'text' => 'Individuelle Sansibar Touren statt Pauschalprogramm &ndash; abgestimmt auf Ihre Wünsche.'],
                ['icon' => 'M12 2 4 5v6c0 5 3.4 9.4 8 11 4.6-1.6 8-6 8-11V5l-8-3Zm-1.5 12.5L7 11l1.4-1.4 2.1 2.1 4.6-4.6L16.5 8.5l-6 6Z', 'title' => 'Sicher &amp; Zuverlässig', 'text' => 'Lokale Erfahrung, persönliche Betreuung und eine sorgfältige Organisation Ihrer Tour.'],
                ['icon' => 'M12 22s7-6.5 7-12a7 7 0 1 0-14 0c0 5.5 7 12 7 12Zm0-9a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z', 'title' => 'Lokal &amp; respektvoll', 'text' => 'Wir arbeiten mit lokalen Guides und Fahrern und achten auf einen respektvollen Umgang mit Natur, Tieren und lokalen Gemeinschaften.'],
            ] as $f)
                <div class="zw-feature">
                    <div class="mx-auto flex size-12 items-center justify-center rounded-2xl sm:size-14" style="background-color:rgba(212,160,23,.15);">
                        <svg class="size-5 sm:size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="color:var(--zanzibar-secondary);"><path d="{{ $f['icon'] }}"/></svg>
                    </div>
                    <h4 class="font-heading mt-4 text-base font-bold text-white sm:text-lg">{!! $f['title'] !!}</h4>
                    <p class="mt-2 text-xs leading-relaxed text-white/60">{!! $f['text'] !!}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ GALLERY TEASER ============ --}}
<section class="zw-sec bg-white">
    <div class="mx-auto max-w-7xl px-5 sm:px-6 lg:px-8">
        <div class="flex flex-col items-start justify-between gap-5 sm:flex-row sm:items-end sm:gap-6">
            <div>
                <span class="zw-eyebrow inline-block text-xs font-semibold uppercase tracking-widest sm:text-sm" style="color:var(--zanzibar-primary);">Impressionen</span>
                <h2 class="zw-h2 mt-6 font-heading font-semibold" style="color:var(--zanzibar-accent);">Sansibar in Bildern</h2>
            </div>
            <a href="{{ route('gallery') }}" class="zw-link-sweep shrink-0 text-sm font-semibold" style="color:var(--zanzibar-primary);">Ganze Galerie ansehen &rarr;</a>
        </div>

        {{-- 2 cols on phones, 4 on desktop; the lead image spans 2x2 so the
             grid stays perfectly filled at both sizes (no orphan gaps). --}}
        <div class="mt-10 grid grid-cols-2 gap-3 sm:mt-12 sm:gap-4 lg:grid-cols-4">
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
                <div data-reveal style="transition-delay:{{ min($i, 4) * 0.06 }}s;" class="zw-media-zoom overflow-hidden rounded-xl sm:rounded-2xl {{ $i === 0 ? 'col-span-2 row-span-2' : '' }}">
                    <img src="{{ asset('storage/'.$img['src']) }}" alt="{{ $img['label'] }} – Sansibar" loading="lazy" decoding="async" class="aspect-square size-full object-cover"
                         onerror="this.onerror=null;this.src='{{ asset('images/harry-mit-gaesten.jpg') }}';">
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ TESTIMONIALS ============ --}}
<section class="zw-sec" style="background-color:var(--zanzibar-sand);">
    <div class="mx-auto max-w-7xl px-5 sm:px-6 lg:px-8">
        <div class="flex flex-col items-start justify-between gap-5 sm:flex-row sm:items-end sm:gap-6">
            <div>
                <span class="zw-eyebrow inline-block text-xs font-semibold uppercase tracking-widest sm:text-sm" style="color:var(--zanzibar-primary);">Echte Gäste &middot; Echte Erlebnisse</span>
                <h2 class="zw-h2 mt-6 font-heading font-semibold" style="color:var(--zanzibar-accent);">Was unsere Gäste <em class="not-italic" style="font-style:italic; color:var(--zanzibar-primary);">berichten</em></h2>
            </div>
            <div class="shrink-0 text-left sm:text-right">
                <div class="flex items-center gap-2 sm:justify-end">
                    <x-star-rating rating="4.9" size="size-4" />
                    <span class="font-heading text-2xl font-bold" style="color:var(--zanzibar-accent);">4,9/5</span>
                </div>
                <div class="mt-0.5 text-xs text-[#0F172A]/50">Bewertungen unserer Gäste auf Google &amp; TripAdvisor</div>
            </div>
        </div>

        <div class="mt-10 grid grid-cols-1 gap-6 sm:mt-14 sm:grid-cols-2 lg:grid-cols-3">
            @php
                $testimonials = [
                    ['name' => 'Sabine & Markus', 'origin' => 'Österreich', 'quote' => 'Harry hat uns Sansibar auf Deutsch so nahegebracht, wie es kein Reiseführer könnte. Safari Blue war der Höhepunkt unserer Flitterwochen.', 'rating' => 5, 'tour' => 'Safari Blue & Nord-Sansibar Kombireise'],
                    ['name' => 'Familie Weber', 'origin' => 'Deutschland', 'quote' => 'Mit zwei Kindern war uns wichtig, dass alles reibungslos läuft. Harry hat jedes Detail durchdacht – von der Abholung bis zum letzten Sonnenuntergang.', 'rating' => 5, 'tour' => 'Jozani Forest & Gewürztour'],
                    ['name' => 'Thomas Keller', 'origin' => 'Schweiz', 'quote' => 'Persönlicher, authentischer und professioneller geht es nicht. Die Mnemba-Tour war eines der eindrücklichsten Erlebnisse meines Lebens.', 'rating' => 5, 'tour' => 'Mnemba Island Schnorcheltour'],
                ];
            @endphp
            @foreach ($testimonials as $i => $t)
                <figure data-reveal style="transition-delay:{{ $i * 0.08 }}s;" class="zw-card-lift relative flex h-full flex-col gap-4 rounded-2xl bg-white p-6 shadow-[0_2px_20px_rgba(0,0,0,0.05)] sm:p-8">
                    <span class="font-heading pointer-events-none absolute right-6 top-4 text-7xl font-bold leading-none opacity-15" style="color:var(--zanzibar-secondary);">&rdquo;</span>
                    <x-star-rating :rating="$t['rating']" size="size-3.5" />
                    <blockquote class="flex-1 text-balance text-sm italic leading-relaxed text-[#0F172A]/70">&bdquo;{{ $t['quote'] }}&ldquo;</blockquote>
                    <p class="text-[11px] font-semibold uppercase tracking-wide" style="color:var(--zanzibar-primary);">{{ $t['tour'] }}</p>
                    <figcaption class="flex items-center gap-3 border-t border-black/10 pt-4">
                        <span class="flex size-11 shrink-0 items-center justify-center rounded-full font-heading text-lg font-bold text-white" style="background-color:var(--zanzibar-primary);">{{ mb_strtoupper(mb_substr($t['name'], 0, 1)) }}</span>
                        <span class="min-w-0 flex-1">
                            <p class="font-heading truncate font-bold leading-none" style="color:var(--zanzibar-accent);">{{ $t['name'] }}</p>
                            <p class="mt-1 text-xs text-[#0F172A]/50">{{ $t['origin'] }}</p>
                        </span>
                        <span class="shrink-0 rounded-full border px-2.5 py-1 text-[10px] font-bold" style="background-color:#f8f9fa; border-color:#e8e8e8; color:{{ $i % 2 === 0 ? '#4285f4' : '#00a680' }};">{{ $i % 2 === 0 ? 'Google' : 'TripAdvisor' }}</span>
                    </figcaption>
                </figure>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ LATEST BLOG ============ --}}
@if ($latestPosts->isNotEmpty())
<section class="zw-sec" style="background-color:var(--zanzibar-bg);">
    <div class="mx-auto max-w-7xl px-5 sm:px-6 lg:px-8">
        <div class="flex flex-col items-start justify-between gap-5 sm:flex-row sm:items-end sm:gap-6">
            <div>
                <span class="zw-eyebrow inline-block text-xs font-semibold uppercase tracking-widest sm:text-sm" style="color:var(--zanzibar-primary);">Vom Blog</span>
                <h2 class="zw-h2 mt-6 font-heading font-semibold" style="color:var(--zanzibar-accent);">Reisetipps &amp; Insider-Wissen</h2>
            </div>
            <a href="{{ route('blog.index') }}" class="zw-link-sweep inline-flex shrink-0 items-center gap-1 text-sm font-semibold" style="color:var(--zanzibar-primary);">Alle Artikel &rarr;</a>
        </div>

        <div class="mt-10 grid grid-cols-1 gap-6 sm:mt-12 sm:grid-cols-2 sm:gap-8 lg:grid-cols-3">
            @foreach ($latestPosts as $post)
                <div data-reveal style="transition-delay:{{ min($loop->index, 2) * 0.07 }}s;"><x-blog-card :post="$post" /></div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ============ FAQ ============ --}}
<section id="faq" class="zw-sec scroll-mt-24 bg-white">
    <div class="mx-auto max-w-3xl px-5 sm:px-6 lg:px-8">
        <div class="text-center">
            <span class="zw-eyebrow mx-auto inline-block text-xs font-semibold uppercase tracking-widest sm:text-sm" style="color:var(--zanzibar-primary);">Häufige Fragen</span>
            <h2 class="zw-h2 mt-6 font-heading font-semibold" style="color:var(--zanzibar-accent);">Gut zu wissen</h2>
        </div>

        <x-faq-accordion :faqs="$homeFaqs" />
    </div>
</section>

{{-- ============ CTA DOUBLE BLOCK (flush split images) ============ --}}
<div class="grid grid-cols-1 lg:grid-cols-2">
    <div data-reveal="left" class="zw-cta-block group">
        <img src="{{ asset('storage/'.\App\Models\Setting::get('cta_image', 'tours/jozani.jpg')) }}" alt="" loading="lazy" decoding="async" class="absolute inset-0 size-full object-cover"
             onerror="this.onerror=null;this.src='{{ asset('images/harry-mit-gaesten.jpg') }}';">
        <div class="absolute inset-0" style="background:linear-gradient(135deg, color-mix(in srgb, var(--zanzibar-primary) 88%, transparent), rgba(26,26,26,.6));"></div>
        <div class="relative z-10 text-white">
            <span class="text-[10px] font-bold uppercase tracking-[0.3em]" style="color:var(--zanzibar-secondary);">Maßgeschneidert</span>
            <h2 class="zw-h3 mt-3 font-heading font-bold">Planen Sie Ihre<br><em class="not-italic" style="font-style:italic; color:var(--zanzibar-secondary);">individuelle Tour</em></h2>
            <p class="mx-auto mt-4 max-w-xs text-sm leading-relaxed text-white/75">Kein Standardprogramm. Wir gestalten Ihre Sansibar-Reise nach Ihren Wünschen &ndash; unverbindlich und kostenlos.</p>
            {{-- Wording per the brief: "Unverbindlich anfragen" is the main CTA
                 site-wide. `px-6` + `whitespace-nowrap` keep the longer label on
                 one line; `min-h-11` lets it grow instead of clipping if a
                 translation gets longer still. --}}
            <a href="{{ route('contact') }}"
               data-zw-track="enquiry_click" data-zw-label="home-cta-block"
               class="zw-btn zw-cta-btn mt-7"
               style="background-color:var(--zanzibar-secondary); color:var(--zanzibar-accent);">
                Unverbindlich anfragen
            </a>
        </div>
    </div>

    <div data-reveal="right" class="zw-cta-block group">
        <img src="{{ asset('storage/'.\App\Models\Setting::get('hero_image_3', 'tours/nord-sansibar.jpg')) }}" alt="" loading="lazy" decoding="async" class="absolute inset-0 size-full object-cover"
             onerror="this.onerror=null;this.src='{{ asset('images/harry-mit-gaesten.jpg') }}';">
        <div class="absolute inset-0" style="background:linear-gradient(135deg, rgba(26,26,26,.82), color-mix(in srgb, var(--zanzibar-primary) 55%, transparent));"></div>
        <div class="relative z-10 text-white">
            <span class="text-[10px] font-bold uppercase tracking-[0.3em]" style="color:var(--zanzibar-secondary);">Direkt sprechen</span>
            <h2 class="zw-h3 mt-3 font-heading font-bold">Sprechen Sie mit<br><em class="not-italic" style="font-style:italic; color:var(--zanzibar-secondary);">Ihrem Guide</em></h2>
            <p class="mx-auto mt-4 max-w-xs text-sm leading-relaxed text-white/75">Harry und sein Team stehen Ihnen persönlich per WhatsApp, E-Mail oder Telefon zur Verfügung.</p>
            {{-- This was the only WhatsApp link on the site with no prefilled
                 message, so it opened an empty chat and the guest had to start
                 from scratch. Now matches the rest: WhatsApp green is kept
                 deliberately because people recognise it instantly. --}}
            <a data-zw-track="whatsapp_click" data-zw-label="home-cta-block"
               href="https://wa.me/{{ \App\Models\Setting::get('whatsapp_number', '255628256724') }}?text={{ rawurlencode('Hallo Harry, wir interessieren uns für eine private Tour auf Sansibar. Unser Hotel ist … und wir sind … Personen.') }}"
               target="_blank" rel="noopener noreferrer"
               class="zw-btn zw-cta-btn mt-7 text-white"
               style="background-color:#25D366;">
                <svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.6 15L2 22l5.2-1.4A10 10 0 1 0 12 2Z"/></svg>
                Harry auf WhatsApp schreiben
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

    /* ── TOURS CAROUSEL ───────────────────────────────────────────────
       Steps one card leftward, then rests. 4 cards visible on desktop,
       2 on tablet, 1 on phone. Loops seamlessly via a cloned second set. */
    (function () {
        var viewport = document.getElementById('zw-tours-carousel');
        var track    = document.getElementById('zw-tours-track');
        var nav      = document.getElementById('zw-tours-nav');
        var dotsWrap = document.getElementById('zw-tours-dots');
        if (!viewport || !track) return;

        var GAP = 24, DUR = 650, PAUSE = 1000;
        var originals = Array.prototype.slice.call(track.children);
        if (!originals.length) return;

        var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        var clones = [], perView = 3, cardW = 0, idx = 0, busy = false, timer = null;

        function getPerView() {
            /* Three cards on desktop, not four. At four the cards were narrow
               enough that titles and excerpts truncated ("Halbtägig (ca. 4 Stunc",
               "eines der..."). Three gives each card room to show its full
               heading and a usable excerpt. Tablet and phone are unchanged. */
            var w = window.innerWidth;
            return w >= 1024 ? 3 : (w >= 640 ? 2 : 1);
        }
        function loops() { return originals.length > perView; }
        function stepPx() { return cardW + GAP; }

        function buildDots() {
            if (!dotsWrap) return;
            dotsWrap.innerHTML = '';
            if (!loops()) { dotsWrap.hidden = true; return; }
            dotsWrap.hidden = false;
            originals.forEach(function (_, i) {
                var b = document.createElement('button');
                b.type = 'button';
                b.className = 'zw-carousel-dot' + (i === 0 ? ' is-active' : '');
                b.setAttribute('aria-label', 'Tour ' + (i + 1) + ' anzeigen');
                b.addEventListener('click', function () { stop(); goTo(i); start(); });
                dotsWrap.appendChild(b);
            });
        }
        function syncDots() {
            if (!dotsWrap || dotsWrap.hidden) return;
            var active = ((idx % originals.length) + originals.length) % originals.length;
            Array.prototype.forEach.call(dotsWrap.children, function (d, i) {
                d.classList.toggle('is-active', i === active);
            });
        }

        function setup() {
            clones.forEach(function (c) { if (c.parentNode) c.parentNode.removeChild(c); });
            clones = [];

            perView = getPerView();
            cardW = (viewport.clientWidth - GAP * (perView - 1)) / perView;
            originals.forEach(function (c) { c.style.width = cardW + 'px'; });

            if (loops()) {
                originals.forEach(function (c) {
                    var cl = c.cloneNode(true);
                    cl.setAttribute('aria-hidden', 'true');
                    cl.style.width = cardW + 'px';

                    /* Carousel clones duplicate every tour card so the loop can
                       wrap seamlessly. aria-hidden already hides them from
                       screen readers, but their links stayed in the tab order,
                       giving keyboard users 16 tab stops for 8 tours and
                       presenting each tour URL to the page twice.
                       Removing them from the tab order and from the
                       accessibility tree keeps the visual loop identical while
                       leaving exactly one reachable copy of each tour.
                       The server-rendered HTML is unaffected: crawlers already
                       receive 8 cards, since these clones are created in JS. */
                    cl.querySelectorAll('a, button').forEach(function (el) {
                        el.setAttribute('tabindex', '-1');
                        el.setAttribute('aria-hidden', 'true');
                    });

                    track.appendChild(cl);
                    clones.push(cl);
                });
            }

            if (nav) nav.hidden = !loops();
            idx = 0; busy = false;
            track.style.transition = 'none';
            track.style.transform = 'translateX(0)';
            buildDots();
        }

        function goTo(target) {
            if (busy || !loops()) return;
            busy = true;
            idx = target;
            track.style.transition = 'transform ' + DUR + 'ms cubic-bezier(.25,.46,.45,.94)';
            track.style.transform = 'translateX(' + (-idx * stepPx()) + 'px)';
            syncDots();
            setTimeout(function () {
                if (idx >= originals.length) {          // landed in clone territory
                    track.style.transition = 'none';
                    idx = 0;
                    track.style.transform = 'translateX(0)';
                }
                busy = false;
            }, DUR + 30);
        }

        function next() { if (!busy && loops()) goTo(idx + 1); }

        function prev() {
            if (busy || !loops()) return;
            if (idx === 0) {                            // jump to the clone set, then slide back
                track.style.transition = 'none';
                idx = originals.length;
                track.style.transform = 'translateX(' + (-idx * stepPx()) + 'px)';
                void track.offsetWidth;                 // force reflow so the next move animates
            }
            goTo(idx - 1);
        }

        function start() { if (reduceMotion || !loops()) return; stop(); timer = setInterval(next, DUR + PAUSE); }
        function stop()  { clearInterval(timer); timer = null; }

        if (nav) {
            var p = nav.querySelector('[data-tours-prev]');
            var n = nav.querySelector('[data-tours-next]');
            if (p) p.addEventListener('click', function () { stop(); prev(); start(); });
            if (n) n.addEventListener('click', function () { stop(); next(); start(); });
        }

        viewport.addEventListener('mouseenter', stop);
        viewport.addEventListener('mouseleave', start);
        viewport.addEventListener('focusin', stop);
        viewport.addEventListener('focusout', start);
        document.addEventListener('visibilitychange', function () {
            document.hidden ? stop() : start();
        });

        var rto;
        window.addEventListener('resize', function () {
            clearTimeout(rto);
            rto = setTimeout(function () { stop(); setup(); start(); }, 200);
        });

        setup();
        start();
    })();
})();
</script>
@endpush
