@extends('layouts.frontend')

@php
    $title = null;
    $description = 'Individuelle Sansibar Touren, Safari Blue Bootsausflüge und Insel-Erlebnisse mit einem deutschsprachigen, ortsansässigen Reiseleiter. Persönlich geplant, auf Deutsch begleitet.';
    $keywords = 'Sansibar Touren, Zanzibar Tours, Sansibar Safari, Safari Blue, Zanzibar Safari, deutschsprachiger Reiseleiter Sansibar, lokaler Tourguide Zanzibar, Sansibar Ausflüge, Sansibar Reiseleiter Deutsch, Tansania Safari kombinieren';

    /*
     * Single source of truth for the homepage FAQ: used by the visible
     * accordion AND the FAQPage structured data, so the two never drift.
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

    /*
     * Resolve an image from a Settings key with a fallback path. Settings may
     * hold a storage-relative path, a public-relative path or a full URL.
     * NOTE: comments inside a PHP block must use PHP syntax (Blade comments
     * here would survive into the compiled PHP and break the page).
     */
    $img = function (?string $key, string $fallback) {
        $value = $key ? trim((string) \App\Models\Setting::get($key, '')) : '';
        $path  = $value !== '' ? $value : $fallback;
        if (str_starts_with($path, 'http')) {
            return $path;
        }
        $disk = public_path('storage/'.ltrim($path, '/'));

        return is_file($disk) ? asset('storage/'.ltrim($path, '/')) : asset($path);
    };
    $fallbackImg = asset('images/harry-mit-gaesten.jpg');
    $whatsapp = \App\Models\Setting::get('whatsapp_number', '255628256724');
    $waText = rawurlencode('Hallo Harry, wir interessieren uns für eine private Tour auf Sansibar. Unser Hotel ist … und wir sind … Personen.');
    $heroThumbs = $featuredTours->take(3);
    $bentoTours = $featuredTours->take(6);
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
    /* ─── HERO ───────────────────────────────────────────────────── */
    .hm-hero { position: relative; display: flex; flex-direction: column; min-height: 100vh; min-height: 100dvh; overflow: hidden; isolation: isolate; color: #fff; }
    .hm-slide { position: absolute; inset: 0; z-index: -2; opacity: 0; transition: opacity 1.2s ease-in-out; }
    .hm-slide.is-active { opacity: 1; }
    .hm-slide img { width: 100%; height: 100%; object-fit: cover; transform: scale(1.08); transition: transform 7s ease-out; }
    .hm-slide.is-active img { transform: scale(1); }
    .hm-hero::after { content: ''; position: absolute; inset: 0; z-index: -1;
        background: linear-gradient(180deg, rgba(var(--lg-teal-rgb),.72) 0%, rgba(var(--lg-teal-rgb),.35) 38%, rgba(var(--lg-teal-rgb),.45) 70%, rgba(var(--lg-teal-rgb),.85) 100%); }
    .hm-hero-body { flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; padding-top: 9.5rem; padding-bottom: 3rem; }
    .hm-hero h1 { font-family: 'Gloock', Georgia, serif; font-weight: 400; font-size: clamp(2.5rem, 6.6vw, 4.8rem); line-height: 1.06; letter-spacing: -.015em; max-width: 15ch; margin: 1rem auto 0; text-shadow: 0 2px 30px rgba(0,0,0,.25); }
    .hm-hero-lead { max-width: 38rem; margin: 1.3rem auto 0; font-size: clamp(.95rem, 1.5vw, 1.08rem); line-height: 1.75; color: rgba(255,255,255,.88); }
    .hm-thumbs { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: .8rem; width: min(100%, 31rem); margin: 2rem auto 0; }
    .hm-thumbs a { display: block; aspect-ratio: 1.45; overflow: hidden; border-radius: .7rem; border: 3px solid rgba(255,255,255,.9); box-shadow: 0 14px 30px -12px rgba(0,0,0,.5); }
    .hm-thumbs img { width: 100%; height: 100%; object-fit: cover; transition: transform .6s ease; }
    .hm-thumbs a:hover img { transform: scale(1.08); }
    .hm-tabs { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .75rem; padding-bottom: 2.25rem; }
    @media (min-width: 900px) { .hm-tabs { grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 1rem; padding-bottom: 2.75rem; } }
    .hm-tab { display: flex; align-items: center; justify-content: center; gap: .5rem; min-height: 3.4rem; padding: .7rem 1rem; border-radius: 6px 6px 22px 6px;
              background: rgba(255,255,255,.14); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,.18);
              font-family: 'Gloock', Georgia, serif; font-size: clamp(.95rem, 1.6vw, 1.12rem); color: #fff; text-decoration: none; transition: background-color .25s ease, color .25s ease; }
    @media (max-width: 899px) { .hm-tab { min-height: 3rem; padding: .55rem .6rem; font-size: .9rem; line-height: 1.2; text-align: center; } }
    .hm-tab:hover, .hm-tab.is-on { background: var(--lg-lime); border-color: var(--lg-lime); color: var(--lg-teal); }

    /* ─── QUICK INQUIRY (overlaps the hero edge) ─────────────────── */
    .hm-inq { position: relative; z-index: 5; margin-top: -1.75rem; }
    .hm-inq form { display: grid; grid-template-columns: 1fr 1fr; gap: 1px; overflow: hidden; border-radius: 1rem; background: var(--lg-line);
                   box-shadow: 0 24px 50px -24px rgba(var(--lg-teal-rgb),.45); }
    .hm-inq form > * { background: #fff; }
    .hm-inq .hm-inq-date, .hm-inq .hm-inq-go, .hm-inq .hm-inq-cell:first-child { grid-column: 1 / -1; }
    @media (min-width: 900px) { .hm-inq form { grid-template-columns: 1.1fr 1fr 1fr 1.25fr auto; } .hm-inq .hm-inq-date, .hm-inq .hm-inq-go, .hm-inq .hm-inq-cell:first-child { grid-column: auto; } }
    .hm-inq-cell { display: flex; flex-direction: column; justify-content: center; padding: .9rem 1.3rem; }
    .hm-inq-label { font-size: .68rem; font-weight: 700; letter-spacing: .14em; text-transform: uppercase; color: #3f7d8f; }
    .hm-qty { display: inline-flex; align-items: center; justify-content: center; width: 1.8rem; height: 1.8rem; border-radius: 999px; border: 1.5px solid var(--lg-line); color: var(--lg-teal); font-weight: 600; }
    .hm-qty:hover { background: var(--lg-sky); }
    .hm-inq-go { display: flex; align-items: center; justify-content: center; gap: .5rem; padding: 1rem 2rem; background: var(--lg-lime) !important; color: var(--lg-teal); font-weight: 700; font-size: .95rem; }
    .hm-inq-go:hover { background: var(--lg-lime-d) !important; }

    /* ─── ABOUT ─────────────────────────────────────────────────── */
    .hm-about { display: grid; grid-template-columns: 1fr; gap: 3rem; align-items: center; }
    @media (min-width: 1024px) { .hm-about { grid-template-columns: .95fr 1.05fr; gap: 4.5rem; } }
    .hm-about-media { position: relative; }
    .hm-about-media img { display: block; width: 100%; border-radius: 1.25rem; box-shadow: 0 30px 60px -30px rgba(var(--lg-teal-rgb),.55); }
    .hm-stamp { position: absolute; width: 7.5rem; height: 7.5rem; top: -1.5rem; left: -1rem; color: var(--lg-teal); background: #fff; border-radius: 999px; box-shadow: 0 10px 30px -10px rgba(var(--lg-teal-rgb),.4); }
    .hm-stamp svg.ring { animation: lg-spin 22s linear infinite; }
    @media (min-width: 1024px) { .hm-stamp { left: -2.5rem; } }
    .hm-feats { display: grid; grid-template-columns: 1fr; gap: 1.6rem 2rem; margin-top: 2rem; }
    @media (min-width: 560px) { .hm-feats { grid-template-columns: 1fr 1fr; } }
    .hm-feat-ico { width: 2.9rem; height: 2.9rem; color: var(--lg-teal); }
    .hm-feat h3 { margin-top: .7rem; font-family: 'Gloock', Georgia, serif; font-size: 1.22rem; color: var(--lg-teal); }
    .hm-feat p { margin-top: .35rem; font-size: .9rem; line-height: 1.65; color: var(--lg-text); }

    /* ─── DESTINATIONS ──────────────────────────────────────────── */
    .hm-dest-grid { display: grid; grid-template-columns: 1fr; gap: 1.25rem; margin-top: 2.75rem; }
    @media (min-width: 640px) { .hm-dest-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } .hm-dest { aspect-ratio: .9; } }
    @media (min-width: 1024px) { .hm-dest { aspect-ratio: .82; } }
    @media (min-width: 1024px) { .hm-dest-grid { grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 1.5rem; } }
    .hm-dest { position: relative; display: block; aspect-ratio: 1.25; overflow: hidden; border-radius: 1rem; color: #fff; text-decoration: none; }
    .hm-dest img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; transition: transform .8s cubic-bezier(.16,1,.3,1); }
    .hm-dest:hover img { transform: scale(1.07); }
    .hm-dest::after { content: ''; position: absolute; inset: 0; background: linear-gradient(to top, rgba(var(--lg-teal-rgb),.88) 0%, rgba(var(--lg-teal-rgb),.25) 45%, rgba(var(--lg-teal-rgb),0) 70%); }
    .hm-dest-body { position: absolute; left: 0; right: 0; bottom: 0; z-index: 2; padding: 1.4rem 1.5rem; }
    .hm-dest h3 { font-family: 'Gloock', Georgia, serif; font-size: 1.6rem; line-height: 1.15; }
    .hm-dest p { margin-top: .35rem; font-size: .85rem; color: rgba(255,255,255,.85); }
    .hm-dest-go { position: absolute; top: 1rem; right: 1rem; z-index: 2; display: inline-flex; width: 2.5rem; height: 2.5rem; align-items: center; justify-content: center; border-radius: 6px 6px 16px 6px;
                  background: var(--lg-lime); color: var(--lg-teal); opacity: 0; transform: translateY(-6px); transition: all .3s ease; }
    .hm-dest:hover .hm-dest-go { opacity: 1; transform: translateY(0); }

    /* ─── SERVICES + PROMO ─────────────────────────────────────── */
    .hm-serv { display: grid; grid-template-columns: 1fr; gap: 2.5rem; }
    @media (min-width: 1024px) { .hm-serv { grid-template-columns: 1.05fr .95fr; gap: 3rem; align-items: stretch; } }
    .hm-serv-grid { display: grid; grid-template-columns: 1fr; gap: 1rem; margin-top: 2rem; }
    @media (min-width: 560px) { .hm-serv-grid { grid-template-columns: 1fr 1fr; } }
    .hm-serv-card { padding: 1.6rem 1.5rem; border-radius: .9rem; background: var(--lg-teal); color: #fff; transition: transform .35s cubic-bezier(.16,1,.3,1), background-color .3s ease; }
    .hm-serv-card:hover { transform: translateY(-4px); background: var(--lg-teal-2); }
    .hm-serv-card svg { width: 2.6rem; height: 2.6rem; color: var(--lg-lime); }
    .hm-serv-card h3 { margin-top: .9rem; font-family: 'Gloock', Georgia, serif; font-size: 1.18rem; }
    .hm-serv-card p { margin-top: .4rem; font-size: .86rem; line-height: 1.6; color: rgba(255,255,255,.75); }
    .hm-promo { position: relative; display: flex; flex-direction: column; justify-content: space-between; min-height: 28rem; overflow: hidden; padding: 2.5rem 2rem;
                border-radius: 1.1rem 1.1rem 4.5rem 1.1rem; color: #fff; text-align: center; isolation: isolate; }
    .hm-promo > img { position: absolute; inset: 0; z-index: -2; width: 100%; height: 100%; object-fit: cover; }
    .hm-promo::after { content: ''; position: absolute; inset: 0; z-index: -1; background: linear-gradient(180deg, rgba(var(--lg-teal-rgb),.75) 0%, rgba(var(--lg-teal-rgb),.15) 45%, rgba(var(--lg-teal-rgb),.8) 100%); }
    .hm-promo-big { font-family: 'Gloock', Georgia, serif; font-size: clamp(2.6rem, 5.5vw, 4rem); line-height: 1; }
    .hm-promo-badge { display: inline-flex; flex-direction: column; align-items: center; justify-content: center; width: 6.5rem; height: 6.5rem; margin: 1.4rem auto 0; border-radius: 999px;
                      background: #fff; color: var(--lg-teal); font-family: 'Gloock', Georgia, serif; font-size: 1.05rem; line-height: 1.1; transform: rotate(-10deg); box-shadow: 0 12px 30px -10px rgba(0,0,0,.45); }

    /* ─── TOURS BENTO ───────────────────────────────────────────── */
    .hm-bento { display: grid; grid-template-columns: 1fr; gap: 1.25rem; margin-top: 2.75rem; }
    @media (min-width: 640px) { .hm-bento { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (min-width: 1024px) {
        .hm-bento { grid-template-columns: repeat(4, minmax(0, 1fr)); grid-auto-rows: 16.5rem; gap: 1.5rem; }
        .hm-bento > :nth-child(1) { grid-column: span 2; grid-row: span 2; }
        /* Six tours: big card top-left, big card bottom-right, four small ones around them */
        .hm-bento--6 > :nth-child(4) { grid-area: 3 / 1 / 4 / 2; }
        .hm-bento--6 > :nth-child(5) { grid-area: 3 / 2 / 4 / 3; }
        .hm-bento--6 > :nth-child(6) { grid-area: 2 / 3 / 4 / 5; }
        .hm-bento--6 > :nth-child(6) h3 { font-size: clamp(1.5rem, 2.4vw, 2rem); }
        /* Other counts: a wide closing card keeps the grid tidy */
        .hm-bento--3 > :nth-child(3), .hm-bento--5 > :nth-child(5) { grid-column: span 2; grid-row: span 2; }
        .hm-bento--4 > :nth-child(4) { grid-column: span 2; }
    }
    .hm-tour { position: relative; display: block; min-height: 18rem; overflow: hidden; border-radius: 1rem; color: #fff; text-decoration: none; isolation: isolate; }
    @media (min-width: 1024px) { .hm-tour { min-height: 0; } }
    .hm-tour img { position: absolute; inset: 0; z-index: -2; width: 100%; height: 100%; object-fit: cover; transition: transform .8s cubic-bezier(.16,1,.3,1); }
    .hm-tour:hover img { transform: scale(1.06); }
    .hm-tour::after { content: ''; position: absolute; inset: 0; z-index: -1; background: linear-gradient(to top, rgba(var(--lg-teal-rgb),.92) 0%, rgba(var(--lg-teal-rgb),.35) 50%, rgba(var(--lg-teal-rgb),.05) 80%); }
    .hm-tour-body { position: absolute; left: 0; right: 0; bottom: 0; padding: 1.4rem 1.5rem; }
    .hm-tour h3 { font-family: 'Gloock', Georgia, serif; font-size: 1.35rem; line-height: 1.2; }
    .hm-bento > :nth-child(1) h3 { font-size: clamp(1.5rem, 2.4vw, 2rem); }
    .hm-tour ul { margin-top: .7rem; display: grid; gap: .35rem; font-size: .84rem; color: rgba(255,255,255,.9); }
    .hm-tour li { display: flex; align-items: center; gap: .5rem; }
    .hm-tour li svg { width: 15px; height: 15px; flex: none; opacity: .9; }
    .hm-tour-tag { position: absolute; top: 1rem; left: 1rem; padding: .3rem .7rem; border-radius: 5px 5px 14px 5px; background: var(--lg-lime); color: var(--lg-teal); font-size: .72rem; font-weight: 700; }

    /* ─── REVIEWS ───────────────────────────────────────────────── */
    .hm-rev { position: relative; overflow: hidden; isolation: isolate; color: #fff; }
    .hm-rev > img.bg { position: absolute; inset: 0; z-index: -2; width: 100%; height: 100%; object-fit: cover; }
    .hm-rev::after { content: ''; position: absolute; inset: 0; z-index: -1; background: rgba(var(--lg-teal-rgb),.9); }
    .hm-rev-grid { display: grid; grid-template-columns: 1fr; gap: 2.5rem; align-items: center; margin-top: 3rem; }
    @media (min-width: 1024px) { .hm-rev-grid { grid-template-columns: .9fr 1.1fr; gap: 3.5rem; } }
    .hm-rev-photo { position: relative; }
    .hm-rev-photo img { display: block; width: 100%; aspect-ratio: 1.05; object-fit: cover; border-radius: 1.2rem 1.2rem 5rem 1.2rem; }
    .hm-rev-tabs { display: flex; flex-wrap: wrap; gap: .6rem; }
    .hm-rev-tab { display: inline-flex; align-items: center; gap: .4rem; padding: .55rem 1rem; border-radius: 6px 6px 18px 6px; border: 1px solid rgba(255,255,255,.55);
                  background: transparent; color: #fff; font-size: .85rem; font-weight: 500; cursor: pointer; transition: all .2s ease; }
    .hm-rev-tab:hover, .hm-rev-tab.is-on { background: var(--lg-lime); border-color: var(--lg-lime); color: var(--lg-teal); }
    .hm-rev-panel { display: none; margin-top: 1.8rem; }
    .hm-rev-panel.is-on { display: block; animation: hm-fade .5s ease; }
    @keyframes hm-fade { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: none; } }
    .hm-rev-panel h3 { margin-top: .9rem; font-family: 'Gloock', Georgia, serif; font-size: clamp(1.4rem, 2.4vw, 1.85rem); line-height: 1.2; }
    .hm-rev-panel blockquote { margin-top: .9rem; font-size: 1rem; line-height: 1.8; color: rgba(255,255,255,.82); }
    .hm-rev-ava { display: inline-flex; align-items: center; justify-content: center; width: 3.2rem; height: 3.2rem; border-radius: 999px; background: var(--lg-lime); color: var(--lg-teal);
                  font-family: 'Gloock', Georgia, serif; font-size: 1.3rem; border: 3px solid rgba(255,255,255,.25); }

    /* ─── FAQ + CTA ─────────────────────────────────────────────── */
    .hm-faq { display: grid; grid-template-columns: 1fr; gap: 2.5rem; }
    @media (min-width: 1024px) { .hm-faq { grid-template-columns: .85fr 1.15fr; gap: 4rem; align-items: start; } }
    .hm-faq details { border-radius: .85rem; background: #fff; border: 1px solid var(--lg-line); }
    .hm-faq details + details { margin-top: .8rem; }
    .hm-faq summary { list-style: none; display: flex; align-items: center; justify-content: space-between; gap: 1rem; padding: 1.15rem 1.35rem; cursor: pointer;
                      font-family: 'Gloock', Georgia, serif; font-size: 1.08rem; color: var(--lg-teal); }
    .hm-faq summary::-webkit-details-marker { display: none; }
    .hm-faq summary .pm { flex: none; display: inline-flex; width: 2rem; height: 2rem; align-items: center; justify-content: center; border-radius: 6px 6px 14px 6px;
                          background: var(--lg-sky); transition: transform .3s ease, background-color .3s ease; }
    .hm-faq details[open] summary .pm { transform: rotate(45deg); background: var(--lg-lime); }
    .hm-faq details p { padding: 0 1.35rem 1.25rem; font-size: .93rem; line-height: 1.75; color: var(--lg-text); }

    .hm-cta { position: relative; display: grid; grid-template-columns: 1fr; gap: 2rem; align-items: center; overflow: hidden; padding: clamp(2rem, 5vw, 3.5rem);
              border-radius: 1.4rem 1.4rem 5rem 1.4rem; background: var(--lg-teal); color: #fff; }
    @media (min-width: 1024px) { .hm-cta { grid-template-columns: 1.2fr .8fr; } }
    .hm-cta-imgs { display: grid; grid-template-columns: 1fr 1fr; gap: .8rem; }
    .hm-cta-imgs img { width: 100%; aspect-ratio: .85; object-fit: cover; border-radius: .9rem; }
    .hm-cta-imgs img:nth-child(2) { margin-top: 2rem; }
</style>
@endpush

@section('content')

{{-- ═══════════════ HERO ═══════════════ --}}
<section class="hm-hero">
    @forelse ($heroSlides as $i => $slide)
        <div class="hm-slide {{ $i === 0 ? 'is-active' : '' }}">
            <img src="{{ $slide->image_url }}" alt="{{ $slide->title ?? 'Harry mit Gästen auf Sansibar' }}" {{ $i === 0 ? 'fetchpriority=high' : 'loading=lazy' }} onerror="this.onerror=null;this.src='{{ $fallbackImg }}';">
        </div>
    @empty
        <div class="hm-slide is-active">
            <picture>
                <source srcset="{{ asset('images/harry-mit-gaesten.webp') }}" type="image/webp">
                <img src="{{ $fallbackImg }}" alt="Harry mit Gästen am Strand von Sansibar" fetchpriority="high">
            </picture>
        </div>
    @endforelse

    <div class="hm-hero-body lg-wrap">
        <span data-reveal class="lg-eyebrow" style="color:rgba(255,255,255,.9);">Ihr deutschsprachiger Reiseleiter auf Sansibar</span>
        <h1 data-reveal style="transition-delay:.08s;">Deutschsprachige private Touren auf Sansibar</h1>
        <p data-reveal class="hm-hero-lead" style="transition-delay:.16s;">
            {{ \App\Models\Setting::get('home_intro_text', 'Private, deutschsprachige Touren und Ausflüge auf Sansibar – geplant von Harry, der auf der Insel geboren und aufgewachsen ist.') }}
        </p>

        @if ($heroThumbs->count() === 3)
            <div data-reveal class="hm-thumbs" style="transition-delay:.24s;">
                @foreach ($heroThumbs as $thumb)
                    <a href="{{ route('tours.show', $thumb->slug) }}" aria-label="{{ $thumb->title }}">
                        <img src="{{ $thumb->featured_image_url }}" alt="{{ $thumb->title }}" loading="lazy" onerror="this.onerror=null;this.src='{{ $fallbackImg }}';">
                    </a>
                @endforeach
            </div>
        @endif

        <div data-reveal class="zw-cta-row mt-8" style="transition-delay:.32s;">
            <a href="{{ route('tours.index') }}" class="lg-btn lg-btn-lime">
                Touren entdecken
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </a>
            <a href="{{ route('contact') }}" class="lg-btn lg-btn-ghost" data-zw-track="enquiry_click" data-zw-label="home-hero">Direkt anfragen</a>
        </div>
    </div>

    <div class="lg-wrap">
        <nav class="hm-tabs" aria-label="Reisearten">
            <a href="{{ route('tours.dayTrips') }}" class="hm-tab is-on">01. Tagesausflüge</a>
            <a href="{{ route('tours.multiDay') }}" class="hm-tab">02. Mehrtagestouren</a>
            <a href="{{ route('safaris.redirect') }}" class="hm-tab">03. Tansania Safaris</a>
            <a href="{{ route('contact') }}" class="hm-tab">04. Individuelle Tour</a>
        </nav>
    </div>
</section>

{{-- ═══════════════ QUICK INQUIRY ═══════════════ --}}
<div class="hm-inq">
    <div class="lg-wrap">
        <form id="zw-quick-inquiry" data-whatsapp="{{ $whatsapp }}" aria-label="Schnellanfrage per WhatsApp">
            <div class="hm-inq-cell">
                <span class="hm-inq-label">Ihre Schnellanfrage</span>
                <span class="mt-1 text-sm" style="color:var(--lg-text);">Antwort direkt von Harry per WhatsApp</span>
            </div>
            <div class="hm-inq-cell">
                <span class="hm-inq-label">Erwachsene</span>
                <div class="mt-1.5 flex items-center gap-3">
                    <button type="button" data-qty-btn="-" data-target="qty_adults" class="hm-qty" aria-label="Erwachsene verringern">&minus;</button>
                    <input type="hidden" id="qty_adults" value="2">
                    <span id="qty_adults_label" class="w-5 text-center font-semibold">2</span>
                    <button type="button" data-qty-btn="+" data-target="qty_adults" class="hm-qty" aria-label="Erwachsene erhöhen">+</button>
                </div>
            </div>
            <div class="hm-inq-cell">
                <span class="hm-inq-label">Kinder</span>
                <div class="mt-1.5 flex items-center gap-3">
                    <button type="button" data-qty-btn="-" data-target="qty_children" class="hm-qty" aria-label="Kinder verringern">&minus;</button>
                    <input type="hidden" id="qty_children" value="0">
                    <span id="qty_children_label" class="w-5 text-center font-semibold">0</span>
                    <button type="button" data-qty-btn="+" data-target="qty_children" class="hm-qty" aria-label="Kinder erhöhen">+</button>
                </div>
            </div>
            <div class="hm-inq-cell hm-inq-date">
                <label for="qty_date" class="hm-inq-label">Reisedatum</label>
                <input type="date" id="qty_date" min="{{ date('Y-m-d') }}" class="mt-1 w-full bg-transparent text-[15px] font-semibold focus:outline-none" style="border:0; padding:0; color:var(--lg-teal);">
            </div>
            <button type="submit" class="hm-inq-go">
                <svg class="size-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.6 15L2 22l5.2-1.4A10 10 0 1 0 12 2Z"/></svg>
                Anfragen
            </button>
        </form>
    </div>
</div>

{{-- ═══════════════ ABOUT / WHY HARRY ═══════════════ --}}
<section class="lg-sec">
    <div class="lg-wrap hm-about">
        <div data-reveal="left" class="hm-about-media">
            <picture>
                <source srcset="{{ asset('images/about-harry-polaroid.webp') }}" type="image/webp">
                <img src="{{ asset('images/about-harry-polaroid.png') }}" alt="Harry, deutschsprachiger Reiseleiter, an einem Strand auf Sansibar" width="483" height="269" loading="lazy" decoding="async">
            </picture>
            <div class="hm-stamp" aria-hidden="true">
                <svg class="ring absolute inset-0" viewBox="0 0 120 120">
                    <defs><path id="hm-circle" d="M60,60 m-46,0 a46,46 0 1,1 92,0 a46,46 0 1,1 -92,0"/></defs>
                    <text font-size="10.5" font-weight="600" letter-spacing="2.6" fill="currentColor" font-family="Plus Jakarta Sans, sans-serif">
                        <textPath href="#hm-circle">KARIBU SANSIBAR · POLE POLE · KARIBU ·</textPath>
                    </text>
                </svg>
                <svg class="absolute left-1/2 top-1/2 size-9 -translate-x-1/2 -translate-y-1/2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M12 22s7-6.5 7-12a7 7 0 1 0-14 0c0 5.5 7 12 7 12Z"/><circle cx="12" cy="10" r="2.5"/></svg>
            </div>
        </div>

        <div data-reveal="right">
            <span class="lg-eyebrow">Ihr Sansibar-Partner</span>
            <h2 class="lg-title">Ihr maßgeschneidertes Sansibar-Erlebnis &ndash; persönlich geplant auf Deutsch</h2>
            <p class="lg-lead mt-4">Jambo! Ich bin Harry, auf Sansibar geboren und aufgewachsen. Gemeinsam mit meinem Team organisiere ich private, deutschsprachige Touren und zeige Ihnen nicht nur die bekannten Sehenswürdigkeiten, sondern auch das Leben, die Kultur und die Menschen unserer Insel.</p>

            <div class="hm-feats">
                @foreach ([
                    ['t' => 'Deutschsprachig', 'd' => 'Persönliche Beratung und Begleitung auf Deutsch durch Harry und sein Team.', 'i' => '<path d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.97-4.03 9-9 9-1.5 0-2.9-.37-4.14-1.02L3 21l1.02-3.86A8.96 8.96 0 0 1 3 12c0-4.97 4.03-9 9-9s9 4.03 9 9Z"/>'],
                    ['t' => 'Maßgeschneidert', 'd' => 'Individuelle Touren statt Pauschalprogramm – abgestimmt auf Ihre Wünsche.', 'i' => '<path d="M9 18V5l12-2v13"/><circle cx="6" cy="18" r="3"/><circle cx="18" cy="16" r="3"/>'],
                    ['t' => 'Sicher & zuverlässig', 'd' => 'Lokale Erfahrung, persönliche Betreuung und sorgfältige Organisation.', 'i' => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/><path d="m9 12 2 2 4-4"/>'],
                    ['t' => 'Lokal & respektvoll', 'd' => 'Lokale Guides und Fahrer, respektvoller Umgang mit Natur und Menschen.', 'i' => '<path d="M12 22s7-6.5 7-12a7 7 0 1 0-14 0c0 5.5 7 12 7 12Z"/><circle cx="12" cy="10" r="2.5"/>'],
                ] as $f)
                    <div class="hm-feat">
                        <svg class="hm-feat-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $f['i'] !!}</svg>
                        <h3>{{ $f['t'] }}</h3>
                        <p>{{ $f['d'] }}</p>
                    </div>
                @endforeach
            </div>

            <div class="mt-9 flex flex-wrap items-center gap-6 border-t pt-7" style="border-color:var(--lg-line);">
                <a href="{{ route('about') }}" class="lg-btn lg-btn-lime">Mehr über Harry</a>
                <div class="flex items-center gap-3">
                    <x-star-rating rating="5" size="size-4" />
                    <span class="text-sm" style="color:var(--lg-text);">Bewertungen unserer Gäste<br>auf Google &amp; TripAdvisor</span>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════ DESTINATIONS ═══════════════ --}}
<section class="lg-sec lg-sky" id="tours-anchor">
    <div class="lg-wrap">
        <div class="lg-head-c" data-reveal>
            <span class="lg-eyebrow">Orte, die Sie erleben werden</span>
            <h2 class="lg-title">Sansibars schönste Orte entdecken</h2>
        </div>
        @php
            $destinations = [
                ['title' => 'Nungwi', 'text' => 'Weiße Strände · Sonnenuntergänge · Dhau-Boote', 'image' => $img('hero_image_1', 'tours/nord-sansibar.jpg')],
                ['title' => 'Stone Town', 'text' => 'Gewürzmärkte · Altstadtgassen · Geschichte', 'image' => $img('about_image', 'tours/stone-town.jpg')],
                ['title' => 'Mnemba', 'text' => 'Schnorcheln · Korallenriff · Klares Wasser', 'image' => $img('hero_image_2', 'tours/mnemba.jpg')],
                ['title' => 'Jozani Forest', 'text' => 'Regenwald · Rote Stummelaffen · Mangroven', 'image' => $img(null, 'tours/jozani.jpg')],
            ];
        @endphp
        <div class="hm-dest-grid">
            @foreach ($destinations as $dest)
                <a href="{{ route('tours.index') }}" class="hm-dest" data-reveal style="transition-delay:{{ $loop->index * .08 }}s;">
                    <img src="{{ $dest['image'] }}" alt="{{ $dest['title'] }} auf Sansibar" loading="lazy" decoding="async" onerror="this.onerror=null;this.src='{{ $fallbackImg }}';">
                    <span class="hm-dest-go" aria-hidden="true"><svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 17 17 7M9 7h8v8"/></svg></span>
                    <div class="hm-dest-body">
                        <h3>{{ $dest['title'] }}</h3>
                        <p>{{ $dest['text'] }}</p>
                    </div>
                </a>
            @endforeach
        </div>
        <div class="mt-11 text-center">
            <a href="{{ route('tours.index') }}" class="lg-btn lg-btn-teal">Alle Touren ansehen</a>
        </div>
    </div>
</section>

{{-- ═══════════════ SERVICES + PROMO ═══════════════ --}}
<section class="lg-sec">
    <div class="lg-wrap hm-serv">
        <div data-reveal="left">
            <span class="lg-eyebrow">Für eine entspannte Reise</span>
            <h2 class="lg-title">Rundum gut betreut auf Sansibar</h2>
            <div class="hm-serv-grid">
                @foreach ([
                    ['t' => 'Abholung vom Hotel', 'd' => 'Wir holen Sie direkt an Ihrer Unterkunft ab und bringen Sie wieder zurück.', 'i' => '<path d="M5 17h14M6 17V9.5L8.5 5h7L18 9.5V17M6 17v2M18 17v2M6 12h12"/><circle cx="8.5" cy="14.5" r=".8"/><circle cx="15.5" cy="14.5" r=".8"/>'],
                    ['t' => 'Deutschsprachige Begleitung', 'd' => 'Harry oder ein deutschsprachiges Teammitglied ist den ganzen Tag dabei.', 'i' => '<circle cx="12" cy="8" r="4"/><path d="M4 21v-1a7 7 0 0 1 14 0v1"/><path d="M19 3.5c1.2.9 2 2.3 2 4s-.8 3.1-2 4"/>'],
                    ['t' => 'Private Touren', 'd' => 'Keine großen Gruppen – Ihr eigenes Tempo, Ihre eigenen Pausen.', 'i' => '<circle cx="9" cy="8" r="3.5"/><circle cx="17" cy="9.5" r="2.5"/><path d="M3 20v-.5A6 6 0 0 1 15 19.5V20M15 15.5A4.5 4.5 0 0 1 21.5 19.5V20"/>'],
                    ['t' => 'Flexible Planung', 'd' => 'Programm, Dauer und Startzeit planen wir gemeinsam nach Ihren Wünschen.', 'i' => '<rect x="3" y="4.5" width="18" height="16" rx="2"/><path d="M3 9.5h18M8 2.5v4M16 2.5v4"/><path d="m9 15 2 2 4-4"/>'],
                    ['t' => 'Beratung per WhatsApp', 'd' => 'Schnelle, persönliche Antworten – vor und während Ihrer Reise.', 'i' => '<path d="M21 11.5a8.5 8.5 0 0 1-12.6 7.4L3 20.5l1.6-5.2A8.5 8.5 0 1 1 21 11.5Z"/><path d="M8.5 10h7M8.5 13.5h4.5"/>'],
                    ['t' => 'Lokale Partner', 'd' => 'Wir arbeiten mit Fahrern, Bootsleuten und Guides von der Insel.', 'i' => '<path d="M3 20h18M5 20V10l7-6 7 6v10"/><path d="M10 20v-5h4v5"/>'],
                ] as $s)
                    <div class="hm-serv-card">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $s['i'] !!}</svg>
                        <h3>{{ $s['t'] }}</h3>
                        <p>{{ $s['d'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        <div data-reveal="right" class="hm-promo">
            <img src="{{ $img('cta_image', 'tours/jozani.jpg') }}" alt="" loading="lazy" decoding="async" onerror="this.onerror=null;this.src='{{ $fallbackImg }}';">
            <div>
                <span class="lg-eyebrow" style="color:rgba(255,255,255,.85);">Ganz nach Ihren Wünschen</span>
                <div class="hm-promo-big mt-3">Ihre Tour,<br>Ihr Tempo</div>
                <div class="hm-promo-badge">Unver&shy;bindlich<br><span style="font-size:.8rem; font-family:'Plus Jakarta Sans',sans-serif; font-weight:600;">anfragen</span></div>
            </div>
            <div>
                <p class="mx-auto max-w-xs text-sm leading-relaxed text-white/85">Kein Standardprogramm: Wir planen Ihren Tag auf Sansibar gemeinsam mit Ihnen &ndash; kostenlos und unverbindlich.</p>
                <a href="{{ route('contact') }}" class="lg-btn lg-btn-lime mt-5" data-zw-track="enquiry_click" data-zw-label="home-promo">Tour planen</a>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════ MOST BOOKED TOURS (bento) ═══════════════ --}}
<section class="lg-sec" style="padding-top:0;">
    <div class="lg-wrap">
        <div class="lg-head-c" data-reveal>
            <span class="lg-eyebrow">Beliebte Reisen</span>
            <h2 class="lg-title">Unsere meistgebuchten Touren</h2>
        </div>

        @if ($bentoTours->isNotEmpty())
            <div class="hm-bento hm-bento--{{ $bentoTours->count() }}">
                @foreach ($bentoTours as $tour)
                    @php
                        $price = $tour->price_hidden ? null : number_format((float) $tour->price_from, 0, ',', '.');
                        $cur = $tour->currency === 'EUR' ? '€' : $tour->currency;
                    @endphp
                    <a href="{{ route('tours.show', $tour->slug) }}" class="hm-tour" data-reveal style="transition-delay:{{ min($loop->index, 5) * .06 }}s;">
                        <img src="{{ $tour->featured_image_url }}" alt="{{ $tour->title }}" loading="lazy" decoding="async" onerror="this.onerror=null;this.src='{{ $fallbackImg }}';">
                        @if ($tour->is_featured)<span class="hm-tour-tag">Beliebt</span>@endif
                        <div class="hm-tour-body">
                            <h3>{{ $tour->title }}</h3>
                            <ul>
                                <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="3" width="16" height="18" rx="2"/><path d="M8 8h8M8 12h8M8 16h5"/></svg>{{ $price ? 'Ab '.$price.' '.$cur.' p. P.' : 'Preis auf Anfrage' }}</li>
                                @if ($tour->duration_label)<li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>{{ $tour->duration_label }}</li>@endif
                                @if ($tour->category)<li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4.5" width="18" height="16" rx="2"/><path d="M3 9.5h18M8 2.5v4M16 2.5v4"/></svg>{{ $tour->category->name }}</li>@endif
                            </ul>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <p class="mt-10 text-center" style="color:var(--lg-text);">Bald finden Sie hier unsere Touren.</p>
        @endif

        <div class="zw-cta-row mt-11">
            <a href="{{ route('tours.index') }}" class="lg-btn lg-btn-teal">Alle Sansibar Touren ansehen</a>
            <a href="{{ route('safaris.redirect') }}" class="lg-btn lg-btn-line">Tansania Safaris</a>
        </div>
    </div>
</section>

{{-- ═══════════════ GUEST REVIEWS ═══════════════ --}}
@php
    $testimonials = [
        ['name' => 'Sabine & Markus', 'origin' => 'Österreich', 'tab' => 'Safari Blue', 'quote' => 'Harry hat uns Sansibar auf Deutsch so nahegebracht, wie es kein Reiseführer könnte. Safari Blue war der Höhepunkt unserer Flitterwochen.', 'tour' => 'Safari Blue & Nord-Sansibar Kombireise', 'source' => 'Google'],
        ['name' => 'Familie Weber', 'origin' => 'Deutschland', 'tab' => 'Familie', 'quote' => 'Mit zwei Kindern war uns wichtig, dass alles reibungslos läuft. Harry hat jedes Detail durchdacht – von der Abholung bis zum letzten Sonnenuntergang.', 'tour' => 'Jozani Forest & Gewürztour', 'source' => 'TripAdvisor'],
        ['name' => 'Thomas Keller', 'origin' => 'Schweiz', 'tab' => 'Schnorcheln', 'quote' => 'Persönlicher, authentischer und professioneller geht es nicht. Die Mnemba-Tour war eines der eindrücklichsten Erlebnisse meines Lebens.', 'tour' => 'Mnemba Island Schnorcheltour', 'source' => 'Google'],
    ];
@endphp
<section class="hm-rev lg-sec">
    <img class="bg" src="{{ $img('hero_image_3', 'tours/nord-sansibar.jpg') }}" alt="" aria-hidden="true" loading="lazy" onerror="this.onerror=null;this.src='{{ $fallbackImg }}';">
    <div class="lg-wrap">
        <div class="lg-head-c" data-reveal>
            <span class="lg-eyebrow" style="color:rgba(255,255,255,.8);">Echte Gäste &middot; Echte Erlebnisse</span>
            <h2 class="lg-title" style="color:#fff;">Was unsere Gäste berichten</h2>
        </div>

        <div class="hm-rev-grid">
            <div class="hm-rev-photo" data-reveal="left">
                <picture>
                    <source srcset="{{ asset('images/harry-mit-gaesten.webp') }}" type="image/webp">
                    <img src="{{ $fallbackImg }}" alt="Harry mit Gästen am Strand" loading="lazy">
                </picture>
            </div>

            <div data-reveal="right" id="hm-reviews">
                <div class="hm-rev-tabs" role="tablist">
                    @foreach ($testimonials as $i => $t)
                        <button type="button" role="tab" class="hm-rev-tab {{ $i === 0 ? 'is-on' : '' }}" data-rev="{{ $i }}" aria-selected="{{ $i === 0 ? 'true' : 'false' }}">
                            {{ $t['tab'] }}
                            <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 17 17 7M9 7h8v8"/></svg>
                        </button>
                    @endforeach
                </div>
                @foreach ($testimonials as $i => $t)
                    <div class="hm-rev-panel {{ $i === 0 ? 'is-on' : '' }}" data-rev-panel="{{ $i }}" role="tabpanel">
                        <x-star-rating rating="5" size="size-4" />
                        <h3>{{ $t['tour'] }}</h3>
                        <blockquote>&bdquo;{{ $t['quote'] }}&ldquo;</blockquote>
                        <div class="mt-7 flex items-center gap-4">
                            <span class="hm-rev-ava">{{ mb_strtoupper(mb_substr($t['name'], 0, 1)) }}</span>
                            <div>
                                <div class="text-lg" style="font-family:'Gloock',Georgia,serif;">{{ $t['name'] }}</div>
                                <div class="text-sm text-white/70">{{ $t['origin'] }} &middot; via {{ $t['source'] }}</div>
                            </div>
                        </div>
                    </div>
                @endforeach
                <a href="{{ route('reviews.index') }}" class="lg-btn lg-btn-lime mt-9">Alle Bewertungen lesen</a>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════ BLOG ═══════════════ --}}
@if ($latestPosts->isNotEmpty())
<section class="lg-sec">
    <div class="lg-wrap">
        <div class="grid grid-cols-1 items-end gap-5 lg:grid-cols-2" data-reveal>
            <div>
                <span class="lg-eyebrow">Vom Reiseblog</span>
                <h2 class="lg-title">Reisetipps &amp; Insider-Wissen</h2>
            </div>
            <div class="lg:pl-10">
                <p class="lg-lead">Visum, beste Reisezeit, die schönsten Strände: Harry teilt, was Sie vor und während Ihrer Sansibar-Reise wissen sollten.</p>
                <a href="{{ route('blog.index') }}" class="mt-2 inline-block font-semibold underline underline-offset-4" style="color:var(--lg-teal);">Alle Artikel ansehen</a>
            </div>
        </div>
        <div class="mt-11 grid grid-cols-1 gap-7 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($latestPosts as $post)
                <div data-reveal style="transition-delay:{{ min($loop->index, 2) * .07 }}s;"><x-blog-card :post="$post" /></div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ═══════════════ FAQ ═══════════════ --}}
<section id="faq" class="lg-sec lg-sky scroll-mt-24">
    <div class="lg-wrap hm-faq">
        <div data-reveal="left">
            <span class="lg-eyebrow">Häufige Fragen</span>
            <h2 class="lg-title">Gut zu wissen vor Ihrer Reise</h2>
            <p class="lg-lead mt-4">Ihre Frage ist nicht dabei? Harry antwortet Ihnen persönlich &ndash; meist noch am selben Tag.</p>
            <div class="mt-7 flex flex-wrap gap-3">
                <a href="{{ route('contact') }}" class="lg-btn lg-btn-teal">Frage stellen</a>
                <a href="https://wa.me/{{ $whatsapp }}?text={{ $waText }}" target="_blank" rel="noopener noreferrer" class="lg-btn lg-btn-line" data-zw-track="whatsapp_click" data-zw-label="home-faq">WhatsApp</a>
            </div>
        </div>
        <div data-reveal="right">
            @foreach ($homeFaqs as $faq)
                <details {{ $loop->first ? 'open' : '' }}>
                    <summary>{{ $faq['question'] }}<span class="pm" aria-hidden="true"><svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg></span></summary>
                    <p>{{ $faq['answer'] }}</p>
                </details>
            @endforeach
        </div>
    </div>
</section>

{{-- ═══════════════ FINAL CTA ═══════════════ --}}
<section class="lg-sec">
    <div class="lg-wrap">
        <div class="hm-cta" data-reveal="zoom">
            <div>
                <span class="lg-eyebrow" style="color:var(--lg-lime);">Bereit für Sansibar?</span>
                <h2 class="lg-title" style="color:#fff;">Planen Sie jetzt Ihre private Tour &ndash; persönlich mit Harry</h2>
                <p class="mt-4 max-w-xl text-white/80">Erzählen Sie uns, wann Sie auf der Insel sind und was Sie erleben möchten. Wir melden uns mit einem individuellen Vorschlag &ndash; unverbindlich und kostenlos.</p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('contact') }}" class="lg-btn lg-btn-lime" data-zw-track="enquiry_click" data-zw-label="home-cta">Unverbindlich anfragen</a>
                    <a href="https://wa.me/{{ $whatsapp }}?text={{ $waText }}" target="_blank" rel="noopener noreferrer" class="lg-btn lg-btn-ghost" data-zw-track="whatsapp_click" data-zw-label="home-cta">Harry auf WhatsApp schreiben</a>
                </div>
            </div>
            <div class="hm-cta-imgs" aria-hidden="true">
                <img src="{{ $img('hero_image_2', 'tours/mnemba.jpg') }}" alt="" loading="lazy" onerror="this.onerror=null;this.src='{{ $fallbackImg }}';">
                <img src="{{ $img('about_image', 'tours/stone-town.jpg') }}" alt="" loading="lazy" onerror="this.onerror=null;this.src='{{ $fallbackImg }}';">
            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
(function () {
    /* Quick inquiry → prefilled WhatsApp message */
    var form = document.getElementById('zw-quick-inquiry');
    if (form) {
        form.querySelectorAll('[data-qty-btn]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var id = btn.getAttribute('data-target');
                var input = document.getElementById(id), label = document.getElementById(id + '_label');
                if (!input || !label) return;
                var min = id === 'qty_adults' ? 1 : 0;
                var val = parseInt(input.value, 10) || min;
                val = btn.getAttribute('data-qty-btn') === '+' ? val + 1 : Math.max(min, val - 1);
                input.value = val; label.textContent = val;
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
            window.open('https://wa.me/' + form.getAttribute('data-whatsapp') + '?text=' + encodeURIComponent(lines.join(' ')), '_blank', 'noopener');
        });
    }

    /* Hero crossfade (2+ slides) */
    var slides = Array.prototype.slice.call(document.querySelectorAll('.hm-slide'));
    if (slides.length > 1 && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        var cur = 0;
        setInterval(function () {
            slides[cur].classList.remove('is-active');
            cur = (cur + 1) % slides.length;
            slides[cur].classList.add('is-active');
        }, 6000);
    }

    /* Review tabs */
    var rev = document.getElementById('hm-reviews');
    if (rev) {
        rev.addEventListener('click', function (e) {
            var tab = e.target.closest('[data-rev]'); if (!tab) return;
            var i = tab.getAttribute('data-rev');
            rev.querySelectorAll('[data-rev]').forEach(function (t) { var on = t === tab; t.classList.toggle('is-on', on); t.setAttribute('aria-selected', on ? 'true' : 'false'); });
            rev.querySelectorAll('[data-rev-panel]').forEach(function (p) { p.classList.toggle('is-on', p.getAttribute('data-rev-panel') === i); });
        });
    }
})();
</script>
@endpush
