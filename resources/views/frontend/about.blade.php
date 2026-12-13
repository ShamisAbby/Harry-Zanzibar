@extends('layouts.frontend')

@php
    $title = 'Über Harry – Ihr deutschsprachiger Reiseleiter auf Sansibar';
    $description = 'Harry ist auf Sansibar geboren und aufgewachsen und begleitet seit vielen Jahren deutschsprachige Gäste auf seiner Heimatinsel.';

    $aboutImage = \App\Models\Setting::get('about_image');
    $waNumber   = \App\Models\Setting::get('whatsapp_number', '255628256724');
    $waUrl      = 'https://wa.me/'.$waNumber.'?text='.rawurlencode(
        'Hallo Harry, wir interessieren uns für eine private Tour auf Sansibar. '
        .'Unser Hotel ist … und wir sind … Personen.'
    );
@endphp

@push('head')
<style>
    /* Page-specific styles. Written out rather than composed from Tailwind
       utilities because the build purges classes nothing previously used. */
    /* The two-column story grid and the portrait aspect ratio are written out
       here on purpose. `lg:grid-cols-[1.05fr_1fr]`, `aspect-[4/5]` and
       `shadow-black/10` are all ARBITRARY Tailwind values that nothing else on
       the site used, so the production build purged them: the grid collapsed to
       one column at every width and the image box had no height, which is what
       produced the stacked layout and the large empty area. */
    .zw-ab-grid {
        display: grid;
        grid-template-columns: 1fr;
        align-items: center;
        gap: 3rem;
    }
    @media (min-width: 1024px) {
        .zw-ab-grid { grid-template-columns: 1.05fr 1fr; gap: 4rem; }
    }
    .zw-ab-portrait {
        position: relative;
        aspect-ratio: 4 / 5;
        overflow: hidden;
        border-radius: 1.5rem;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, .18);
    }
    .zw-ab-portrait img,
    .zw-ab-portrait > div { width: 100%; height: 100%; object-fit: cover; }

    /* The responsive section spacing and the 75%-opacity body colour are
       likewise absent from the production build. */
    .zw-ab-sec { margin-top: 5rem; }
    @media (min-width: 640px) { .zw-ab-sec { margin-top: 6rem; } }
    .zw-ab-body { color: rgba(15, 23, 42, .75); }

    .zw-ab-quote {
        position: relative;
        padding: clamp(2.5rem, 6vw, 4rem) clamp(1.5rem, 5vw, 4rem);
        border-radius: 1.5rem;
        background: linear-gradient(135deg, var(--zanzibar-accent),
                    color-mix(in srgb, var(--zanzibar-accent) 72%, var(--zanzibar-primary)));
        color: #fff;
        overflow: hidden;
    }
    .zw-ab-quote::before {
        content: '“';
        position: absolute;
        top: -2.2rem; left: 1.2rem;
        font-family: Georgia, 'Times New Roman', serif;
        font-size: 11rem; line-height: 1;
        color: var(--zanzibar-secondary);
        opacity: .18;
        pointer-events: none;
    }
    .zw-ab-quote-text {
        position: relative;
        font-family: 'Cormorant Garamond', Georgia, serif;
        font-size: clamp(1.35rem, 3vw, 2rem);
        line-height: 1.45;
        font-style: italic;
        max-width: 46rem;
    }
    .zw-ab-quote-by {
        position: relative;
        margin-top: 1.25rem;
        font-size: .75rem; font-weight: 700;
        letter-spacing: .2em; text-transform: uppercase;
        color: var(--zanzibar-secondary);
    }

    /* Facts rail — plain statements, deliberately NOT styled as numbers.
       The previous version rendered words like "Sansibar" and "Langjährig" at
       counter size in gold, which read as a broken statistics widget. */
    .zw-ab-facts {
        display: grid;
        grid-template-columns: 1fr;
        gap: 1px;
        background: rgba(0,0,0,.08);
        border: 1px solid rgba(0,0,0,.08);
        border-radius: 1.25rem;
        overflow: hidden;
    }
    @media (min-width: 640px)  { .zw-ab-facts { grid-template-columns: repeat(2, 1fr); } }
    @media (min-width: 1024px) { .zw-ab-facts { grid-template-columns: repeat(4, 1fr); } }
    .zw-ab-fact {
        background: #fff;
        padding: 1.6rem 1.4rem;
        display: flex; gap: .85rem; align-items: flex-start;
    }
    .zw-ab-fact svg { flex: none; color: var(--zanzibar-primary); margin-top: .15rem; }
    .zw-ab-fact-t { font-weight: 700; font-size: .95rem; color: var(--zanzibar-accent); }
    .zw-ab-fact-d { margin-top: .25rem; font-size: .83rem; line-height: 1.55; color: rgba(15,23,42,.62); }

    .zw-ab-cta {
        border-radius: 1.5rem;
        padding: clamp(2.25rem, 5vw, 3.5rem);
        text-align: center;
        background: color-mix(in srgb, var(--zanzibar-primary) 8%, white);
        border: 1px solid color-mix(in srgb, var(--zanzibar-primary) 18%, white);
    }
    .zw-ab-btn {
        display: inline-flex; align-items: center; justify-content: center; gap: .5rem;
        min-height: 2.9rem; padding: .8rem 1.6rem;
        border-radius: 9999px;
        font-size: .78rem; font-weight: 700;
        letter-spacing: .1em; text-transform: uppercase;
        line-height: 1.25; text-align: center;
    }
</style>
@endpush

@section('content')
{{-- Single H1 for the page lives in the hero. The subtitle deliberately does
     NOT repeat "auf Sansibar geboren und aufgewachsen": that sentence used to
     appear four times on this page (hero, story, about_intro_text and a
     "Mein Weg" block that restated the story almost word for word), which is
     what made the page feel repetitive. It is now stated once, in the story. --}}
<x-page-hero
    eyebrow="Über Harry"
    title="Harry – Ihr Gastgeber auf Sansibar"
    subtitle="Lernen Sie den Menschen hinter den Touren kennen."
    setting="about_hero_image"
    image="images/harry-mit-gaesten.jpg" />

<div class="pb-24 pt-16 sm:pt-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        {{-- ── Story ──────────────────────────────────────────────────── --}}
        <div class="zw-ab-grid">
            <div data-reveal="left">
                <span class="zw-eyebrow text-sm font-semibold uppercase tracking-widest" style="color:var(--zanzibar-primary);">Meine Geschichte</span>
                <h2 class="mt-4 text-balance font-heading text-3xl font-semibold sm:text-4xl" style="color:var(--zanzibar-accent);">
                    Sansibar ist nicht mein Arbeitsplatz &ndash;<br class="hidden sm:block"> es ist meine Heimat
                </h2>

                <p class="mt-6 text-lg leading-relaxed zw-ab-body">
                    Mein Name ist Harry. Ich bin auf Sansibar geboren und aufgewachsen und begleite seit vielen
                    Jahren Gäste aus Deutschland, Österreich und der Schweiz über meine Insel.
                </p>
                <p class="mt-4 leading-relaxed text-[#0F172A]/70">
                    Mir ist wichtig, dass unsere Gäste Sansibar entspannt, sicher und persönlich erleben. Deshalb
                    arbeiten wir ohne große Gruppen und passen unsere Touren an die Wünsche unserer Gäste an.
                </p>
                <p class="mt-4 leading-relaxed text-[#0F172A]/70">
                    Gemeinsam mit meinem Team aus lokalen Guides und Fahrern organisiere ich private Tagesausflüge,
                    Inselrundfahrten, Transfers und Safaris auf dem tansanischen Festland.
                </p>
            </div>

            <div data-reveal="right" style="transition-delay:.1s;" class="zw-media-zoom zw-ab-portrait">
                @if ($aboutImage)
                    <img data-parallax="0.08" src="{{ asset('storage/'.$aboutImage) }}"
                         alt="Harry mit Gästen in Stone Town, Sansibar"
                         class="size-full scale-110 object-cover" loading="lazy" decoding="async"
                         onerror="this.onerror=null;this.src='{{ asset('images/harry-mit-gaesten.jpg') }}';">
                @else
                    <div class="size-full" style="background: linear-gradient(135deg, var(--zanzibar-primary), var(--zanzibar-accent));"></div>
                @endif
            </div>
        </div>

        {{-- ── Pull quote (visual break between two text-heavy blocks) ─── --}}
        <div data-reveal="zoom" class="zw-ab-quote zw-ab-sec">
            <p class="zw-ab-quote-text">
                Wir zeigen Ihnen nicht nur die bekannten Sehenswürdigkeiten, sondern auch das Leben,
                die Kultur und die Menschen unserer Insel.
            </p>
            <p class="zw-ab-quote-by">Harry</p>
        </div>

        {{-- ── How we work ────────────────────────────────────────────── --}}
        <div class="zw-ab-sec">
            <div class="max-w-2xl">
                <span class="zw-eyebrow text-sm font-semibold uppercase tracking-widest" style="color:var(--zanzibar-primary);">So arbeiten wir</span>
                <h2 data-reveal class="mt-4 font-heading text-3xl font-semibold" style="color:var(--zanzibar-accent);">
                    Was Sie von uns erwarten können
                </h2>
            </div>

            <div class="zw-ab-facts mt-10">
                @foreach ([
                    ['t' => 'Persönliche Planung',  'd' => 'Ihre Anfrage beantworte ich persönlich und stimme die Tour mit Ihnen ab.',                 'i' => 'M8 12h.01M12 12h.01M16 12h.01M21 12a9 9 0 0 1-13.1 8L3 21l1-4.9A9 9 0 1 1 21 12Z'],
                    ['t' => 'Private Touren',       'd' => 'Wir fahren ohne große Reisegruppen – im eigenen Tempo und nach Ihren Wünschen.',            'i' => 'M4 21v-6a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v6M8 13V7a4 4 0 1 1 8 0v6'],
                    ['t' => 'Deutschsprachig vor Ort','d' => 'Harry oder ein deutschsprachiger Guide aus seinem Team begleitet die Tour.',             'i' => 'M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20ZM2 12h20M12 2a15 15 0 0 1 0 20a15 15 0 0 1 0-20Z'],
                    ['t' => 'Klare Absprachen',     'd' => 'Leistungen, Zahlungs- und Stornobedingungen klären wir vor der verbindlichen Buchung.',    'i' => 'M9 12l2 2 4-4M12 3l7 4v5c0 5-3.4 9.4-7 11-3.6-1.6-7-6-7-11V7l7-4Z'],
                ] as $i => $f)
                    <div data-reveal style="transition-delay:{{ $i * 0.06 }}s;" class="zw-ab-fact">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="{{ $f['i'] }}"/></svg>
                        <div>
                            <div class="zw-ab-fact-t">{{ $f['t'] }}</div>
                            <p class="zw-ab-fact-d">{{ $f['d'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- ── Closing CTA. The page previously ended on a paragraph with no
             next step at all, which is a conversion dead end. ─────────── --}}
        <div data-reveal class="zw-ab-cta zw-ab-sec">
            <h2 class="font-heading text-2xl font-semibold sm:text-3xl" style="color:var(--zanzibar-accent);">
                Planen wir Ihre Tour gemeinsam
            </h2>
            <p class="mx-auto mt-3 max-w-xl leading-relaxed text-[#0F172A]/70">
                Erzählen Sie mir, was Sie auf Sansibar erleben möchten – ich melde mich persönlich bei Ihnen.
                Ihre Anfrage ist unverbindlich und kostenlos.
            </p>

            <div class="mt-7 flex flex-col items-center justify-center gap-3 sm:flex-row">
                <a href="{{ route('contact') }}"
                   data-zw-track="enquiry_click" data-zw-label="ueber-harry"
                   class="zw-btn zw-ab-btn text-white"
                   style="background-color:var(--zanzibar-primary);">
                    Unverbindlich anfragen
                </a>
                <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer"
                   data-zw-track="whatsapp_click" data-zw-label="ueber-harry"
                   class="zw-btn zw-ab-btn text-white"
                   style="background-color:#25D366;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.6 15L2 22l5.2-1.4A10 10 0 1 0 12 2Z"/></svg>
                    Harry auf WhatsApp schreiben
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
