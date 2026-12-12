@extends('layouts.frontend')

@php
    $title = 'Kontakt';
    $description = 'Kontaktieren Sie Harry direkt: per Formular, WhatsApp, Telefon oder E-Mail – für Fragen zu Touren, Buchungen oder individuellen Reiseplänen.';

    $waNumber = \App\Models\Setting::get('whatsapp_number', '255628256724');
    $phone    = \App\Models\Setting::get('contact_phone', '+255 628 256 724');
    $email    = \App\Models\Setting::get('contact_email', 'harrisonharuna7@gmail.com');
    $address  = \App\Models\Setting::get('contact_address', 'Sansibar, Tansania');

    $waUrl = 'https://wa.me/'.$waNumber.'?text='.rawurlencode(
        'Hallo Harry, wir interessieren uns für eine Tour auf Sansibar. '
        .'Unser Hotel ist … und wir sind … Personen.'
    );
@endphp

@push('head')
<style>
    /* Page-specific styles are written out rather than composed from Tailwind
       utilities: the production build purges any class nothing else on the
       site already used, so `py-3.5` and `text-[#0F172A]/45` silently did
       nothing here (squashed submit button, invisible hint text). */

    .zw-ct-wrap { padding-top: 3.5rem; padding-bottom: 6rem; }
    @media (min-width: 640px) { .zw-ct-wrap { padding-top: 4rem; } }
    .zw-ct-grid-top { margin-top: 2.5rem; }
    @media (min-width: 640px) { .zw-ct-grid-top { margin-top: 3rem; } }

    /* ── Quick-contact tiles ───────────────────────────────────────── */
    .zw-ct-quick {
        display: grid;
        grid-template-columns: 1fr;
        gap: 1rem;
    }
    @media (min-width: 640px) { .zw-ct-quick { grid-template-columns: repeat(3, 1fr); } }

    .zw-ct-tile {
        display: flex; align-items: center; gap: .9rem;
        padding: 1.15rem 1.25rem;
        border-radius: 1rem;
        background: #fff;
        border: 1px solid rgba(0,0,0,.08);
        box-shadow: 0 1px 2px rgba(0,0,0,.04);
        transition: transform .25s cubic-bezier(.16,1,.3,1), box-shadow .25s, border-color .25s;
    }
    .zw-ct-tile:hover {
        transform: translateY(-3px);
        box-shadow: 0 14px 30px -12px rgba(0,0,0,.18);
        border-color: color-mix(in srgb, var(--zanzibar-primary) 35%, white);
    }
    .zw-ct-tile-ico {
        flex: none;
        display: grid; place-items: center;
        width: 2.6rem; height: 2.6rem;
        border-radius: 9999px;
        background: color-mix(in srgb, var(--zanzibar-primary) 10%, white);
        color: var(--zanzibar-primary);
    }
    .zw-ct-tile--wa .zw-ct-tile-ico { background: rgba(37,211,102,.12); color: #128C7E; }
    /* Both must be block-level, or the label and the value run together on one
       line and the phone number wraps mid-number. */
    .zw-ct-tile-k { display: block; font-size: .7rem; font-weight: 700; letter-spacing: .14em;
                    text-transform: uppercase; color: rgba(15,23,42,.45); }
    .zw-ct-tile-v { display: block; margin-top: .2rem; font-weight: 600; font-size: .9rem;
                    color: var(--zanzibar-accent); overflow-wrap: anywhere; }

    /* ── Layout ────────────────────────────────────────────────────── */
    .zw-ct-grid { display: grid; grid-template-columns: 1fr; gap: 2.5rem; }
    @media (min-width: 1024px) { .zw-ct-grid { grid-template-columns: 1.8fr 1fr; gap: 3rem; } }

    .zw-ct-card {
        background: #fff;
        border: 1px solid rgba(0,0,0,.08);
        border-radius: 1.5rem;
        box-shadow: 0 1px 2px rgba(0,0,0,.04);
        padding: clamp(1.5rem, 4vw, 2.25rem);
    }

    /* ── Form ──────────────────────────────────────────────────────── */
    .zw-ct-legend {
        font-size: .7rem; font-weight: 700; letter-spacing: .16em;
        text-transform: uppercase; color: var(--zanzibar-primary);
    }
    .zw-ct-legend + .zw-ct-row,
    .zw-ct-legend + .zw-ct-field { margin-top: .85rem; }

    .zw-ct-row { display: grid; grid-template-columns: 1fr; gap: 1rem; }
    /* Order matters: the base rule must precede the media query, otherwise it
       overrides it at every width (same specificity, later wins). */
    .zw-ct-row--pax { grid-template-columns: 1fr 1fr; }
    .zw-ct-row--pax > :first-child { grid-column: 1 / -1; }
    @media (min-width: 640px) {
        .zw-ct-row--2   { grid-template-columns: 1fr 1fr; }
        .zw-ct-row--pax { grid-template-columns: 2fr 1fr 1fr; }
        .zw-ct-row--pax > :first-child { grid-column: auto; }
    }

    .zw-ct-label {
        display: block;
        font-size: .82rem; font-weight: 600;
        color: var(--zanzibar-accent);
    }
    .zw-ct-opt { font-weight: 400; color: rgba(15,23,42,.45); }
    .zw-ct-req { color: #B91C1C; }

    .zw-ct-input {
        margin-top: .4rem;
        width: 100%;
        border-radius: .7rem;
        border: 1px solid rgba(0,0,0,.14);
        background: #fff;
        padding: .7rem .85rem;
        font-size: .9rem;
        font-family: inherit;
        color: var(--zanzibar-accent);
        transition: border-color .18s, box-shadow .18s;
    }
    .zw-ct-input::placeholder { color: rgba(15,23,42,.38); }
    .zw-ct-input:focus {
        outline: none;
        border-color: var(--zanzibar-primary);
        box-shadow: 0 0 0 3px color-mix(in srgb, var(--zanzibar-primary) 18%, transparent);
    }
    textarea.zw-ct-input { min-height: 8rem; resize: vertical; }
    .zw-ct-err { margin-top: .3rem; font-size: .75rem; color: #B91C1C; }
    .zw-ct-input[aria-invalid="true"] { border-color: #B91C1C; }

    .zw-ct-submit {
        display: inline-flex; align-items: center; justify-content: center; gap: .5rem;
        width: 100%;
        min-height: 3rem;
        padding: .85rem 2rem;
        border-radius: 9999px;
        border: 0;
        background: var(--zanzibar-primary);
        color: #fff;
        font-family: inherit;
        font-size: .78rem; font-weight: 700;
        letter-spacing: .1em; text-transform: uppercase;
        cursor: pointer;
    }
    @media (min-width: 640px) { .zw-ct-submit { width: auto; } }

    .zw-ct-note { font-size: .76rem; line-height: 1.6; color: rgba(15,23,42,.55); }

    /* ── Sidebar ───────────────────────────────────────────────────── */
    .zw-ct-side { display: flex; flex-direction: column; gap: 1.25rem; }
    .zw-ct-side-h {
        display: flex; align-items: center; gap: .55rem;
        font-weight: 700; font-size: .95rem; color: var(--zanzibar-accent);
    }
    .zw-ct-side-h svg { color: var(--zanzibar-primary); flex: none; }
    .zw-ct-side-p { margin-top: .7rem; font-size: .86rem; line-height: 1.65; color: rgba(15,23,42,.68); }
    .zw-ct-map { overflow: hidden; border-radius: 1.5rem; border: 1px solid rgba(0,0,0,.08); }
    .zw-ct-map iframe { display: block; width: 100%; height: 15rem; border: 0; }

    /* ── Success state ─────────────────────────────────────────────── */
    .zw-ct-ok { text-align: center; padding: clamp(2rem, 6vw, 3.5rem); }
    .zw-ct-ok-ico {
        margin: 0 auto;
        display: grid; place-items: center;
        width: 3.5rem; height: 3.5rem;
        border-radius: 9999px;
        background: rgba(16,185,129,.12);
        color: #059669;
    }
</style>
@endpush

@section('content')
{{-- The site header is transparent with white text until the visitor scrolls,
     so a page that opened on a near-white background left the logo and nav
     invisible. The dark hero band fixes that and carries the page's only H1. --}}
<x-page-hero
    eyebrow="Kontakt"
    title="Sprechen Sie mit Harry"
    subtitle="Fragen zu einer Tour, ein individueller Reiseplan oder einfach eine erste Idee – schreiben Sie uns."
    setting="contact_hero_image"
    image="images/harry-mit-gaesten.jpg" />

<div class="zw-ct-wrap">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        {{-- Direct channels first: most visitors want to reach a person, not
             fill in a form. The form stays below for detailed enquiries. --}}
        <div data-reveal class="zw-ct-quick">
            <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer"
               data-zw-track="whatsapp_click" data-zw-label="kontakt"
               class="zw-ct-tile zw-ct-tile--wa">
                <span class="zw-ct-tile-ico">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.6 15L2 22l5.2-1.4A10 10 0 1 0 12 2Z"/></svg>
                </span>
                <span>
                    <span class="zw-ct-tile-k">WhatsApp</span>
                    <span class="zw-ct-tile-v">Direkt mit Harry chatten</span>
                </span>
            </a>

            <a href="tel:+{{ $waNumber }}"
               data-zw-track="call_click" data-zw-label="kontakt"
               class="zw-ct-tile">
                <span class="zw-ct-tile-ico">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.68 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.32 1.85.55 2.81.68A2 2 0 0 1 22 16.92Z"/></svg>
                </span>
                <span>
                    <span class="zw-ct-tile-k">Telefon</span>
                    <span class="zw-ct-tile-v">{{ $phone }}</span>
                </span>
            </a>

            <a href="mailto:{{ $email }}" class="zw-ct-tile">
                <span class="zw-ct-tile-ico">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 6-10 7L2 6"/></svg>
                </span>
                <span>
                    <span class="zw-ct-tile-k">E-Mail</span>
                    <span class="zw-ct-tile-v">{{ $email }}</span>
                </span>
            </a>
        </div>

        <div class="zw-ct-grid zw-ct-grid-top">

            {{-- ── Enquiry form ──────────────────────────────────────── --}}
            <div data-reveal="left">
                @if (session('success'))
                    <div class="zw-ct-card zw-ct-ok">
                        <span class="zw-ct-ok-ico">
                            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m9 12 2 2 4-4"/><circle cx="12" cy="12" r="10"/></svg>
                        </span>
                        <h2 class="mt-4 font-heading text-xl font-semibold" style="color:var(--zanzibar-accent);">Nachricht gesendet</h2>
                        <p class="zw-ct-side-p mx-auto max-w-md">{{ session('success') }}</p>
                    </div>
                @else
                    {{-- Fields match what Harry needs in order to answer with a
                         concrete proposal instead of a second round of e-mails:
                         who, how to reach them, pick-up point, date, party size
                         and which tour. --}}
                    <form action="{{ route('contact.store') }}" method="POST" class="zw-ct-card">
                        @csrf
                @include('partials.antispam')

                        {{-- Honeypot: hidden from people, irresistible to bots. --}}
                        <div class="hidden" aria-hidden="true">
                            <label for="website">Website</label>
                            <input id="website" name="website" type="text" tabindex="-1" autocomplete="off">
                        </div>

                        <h2 class="font-heading text-xl font-semibold" style="color:var(--zanzibar-accent);">
                            Unverbindlich anfragen
                        </h2>
                        <p class="zw-ct-note mt-2">
                            Felder mit <span class="zw-ct-req">*</span> benötigen wir, um Ihnen antworten zu können.
                            Alles Übrige hilft uns, die Tour gleich passend vorzuschlagen.
                        </p>

                        {{-- Kontakt --}}
                        <div class="mt-8">
                            <span class="zw-ct-legend">Ihre Kontaktdaten</span>
                            <div class="zw-ct-row zw-ct-row--2">
                                <div>
                                    <label class="zw-ct-label" for="name">Name <span class="zw-ct-req">*</span></label>
                                    <input id="name" name="name" type="text" required autocomplete="name"
                                           value="{{ old('name') }}" class="zw-ct-input"
                                           @error('name') aria-invalid="true" @enderror>
                                    @error('name')<p class="zw-ct-err">{{ $message }}</p>@enderror
                                </div>
                                <div>
                                    <label class="zw-ct-label" for="email">E-Mail <span class="zw-ct-req">*</span></label>
                                    <input id="email" name="email" type="email" required autocomplete="email"
                                           value="{{ old('email') }}" class="zw-ct-input"
                                           @error('email') aria-invalid="true" @enderror>
                                    @error('email')<p class="zw-ct-err">{{ $message }}</p>@enderror
                                </div>
                            </div>

                            <div class="zw-ct-row zw-ct-row--2 mt-4">
                                <div>
                                    <label class="zw-ct-label" for="phone">
                                        Telefon / WhatsApp <span class="zw-ct-opt">(optional)</span>
                                    </label>
                                    <input id="phone" name="phone" type="tel" autocomplete="tel"
                                           value="{{ old('phone') }}" class="zw-ct-input"
                                           @error('phone') aria-invalid="true" @enderror>
                                    @error('phone')<p class="zw-ct-err">{{ $message }}</p>@enderror
                                </div>
                                <div>
                                    <label class="zw-ct-label" for="pickup_location">
                                        Hotel / Abholort <span class="zw-ct-opt">(optional)</span>
                                    </label>
                                    <input id="pickup_location" name="pickup_location" type="text"
                                           placeholder="z. B. Nungwi, Paje, Stone Town"
                                           value="{{ old('pickup_location') }}" class="zw-ct-input"
                                           @error('pickup_location') aria-invalid="true" @enderror>
                                    @error('pickup_location')<p class="zw-ct-err">{{ $message }}</p>@enderror
                                </div>
                            </div>
                        </div>

                        {{-- Reise --}}
                        <div class="mt-8">
                            <span class="zw-ct-legend">Ihre Reise</span>
                            <div class="zw-ct-row zw-ct-row--pax">
                                <div>
                                    <label class="zw-ct-label" for="travel_date">
                                        Reisedatum <span class="zw-ct-opt">(optional)</span>
                                    </label>
                                    <input id="travel_date" name="travel_date" type="date"
                                           value="{{ old('travel_date') }}" class="zw-ct-input"
                                           @error('travel_date') aria-invalid="true" @enderror>
                                    @error('travel_date')<p class="zw-ct-err">{{ $message }}</p>@enderror
                                </div>
                                <div>
                                    <label class="zw-ct-label" for="adults">Erwachsene</label>
                                    <input id="adults" name="adults" type="number" min="1" max="50"
                                           value="{{ old('adults', 2) }}" class="zw-ct-input"
                                           @error('adults') aria-invalid="true" @enderror>
                                    @error('adults')<p class="zw-ct-err">{{ $message }}</p>@enderror
                                </div>
                                <div>
                                    <label class="zw-ct-label" for="children">Kinder</label>
                                    <input id="children" name="children" type="number" min="0" max="50"
                                           value="{{ old('children', 0) }}" class="zw-ct-input"
                                           @error('children') aria-invalid="true" @enderror>
                                    @error('children')<p class="zw-ct-err">{{ $message }}</p>@enderror
                                </div>
                            </div>

                            <div class="mt-4">
                                <label class="zw-ct-label" for="desired_tour">Gewünschte Tour</label>
                                <select id="desired_tour" name="desired_tour" class="zw-ct-input">
                                    <option value="">Noch unentschlossen – bitte beraten Sie uns</option>
                                    @foreach (($tours ?? collect()) as $t)
                                        <option value="{{ $t->title }}" @selected(old('desired_tour') === $t->title)>{{ $t->title }}</option>
                                    @endforeach
                                    <option value="Individuelle Tour" @selected(old('desired_tour') === 'Individuelle Tour')>Individuelle Tour / mehrere Ausflüge</option>
                                    <option value="Transfer" @selected(old('desired_tour') === 'Transfer')>Transfer</option>
                                    <option value="Safari Festland" @selected(old('desired_tour') === 'Safari Festland')>Safari auf dem Festland</option>
                                </select>
                                @error('desired_tour')<p class="zw-ct-err">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        {{-- Nachricht --}}
                        <div class="mt-8">
                            <span class="zw-ct-legend">Ihre Nachricht</span>
                            <div class="zw-ct-field">
                                <label class="zw-ct-label" for="message">Nachricht <span class="zw-ct-req">*</span></label>
                                <textarea id="message" name="message" rows="5" required class="zw-ct-input"
                                          placeholder="Erzählen Sie uns kurz, was Sie auf Sansibar erleben möchten."
                                          @error('message') aria-invalid="true" @enderror>{{ old('message') }}</textarea>
                                @error('message')<p class="zw-ct-err">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <div class="mt-7">
                            <button type="submit" class="zw-ct-submit"
                                    data-zw-track="enquiry_submit" data-zw-label="kontaktformular">
                                Unverbindlich anfragen
                            </button>
                            <p class="zw-ct-note mt-4">
                                Ihre Anfrage ist unverbindlich und kostenlos. Die Leistungen sowie die Zahlungs- und
                                Stornobedingungen teilen wir Ihnen vor einer verbindlichen Buchung schriftlich mit.
                                Hinweise zum Umgang mit Ihren Daten finden Sie in der
                                <a href="{{ route('legal.datenschutz') }}" class="zw-link-sweep" style="color:var(--zanzibar-primary);">Datenschutzerklärung</a>.
                            </p>
                        </div>
                    </form>
                @endif
            </div>

            {{-- ── Sidebar ───────────────────────────────────────────── --}}
            <aside data-reveal="right" class="zw-ct-side">
                <div class="zw-ct-card zw-card-lift">
                    <h2 class="zw-ct-side-h">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                        Erreichbarkeit
                    </h2>
                    <p class="zw-ct-side-p">
                        Täglich von 8:00 &ndash; 20:00 Uhr (ostafrikanische Zeit, MEZ +2&nbsp;Std.).<br>
                        Während einer laufenden Tour erreichen Sie uns jederzeit per WhatsApp.
                    </p>
                </div>

                <div class="zw-ct-card zw-card-lift">
                    <h2 class="zw-ct-side-h">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 22s7-6.5 7-12a7 7 0 1 0-14 0c0 5.5 7 12 7 12Z"/><circle cx="12" cy="10" r="2.5"/></svg>
                        Wo wir sind
                    </h2>
                    <p class="zw-ct-side-p">{{ $address }}</p>
                </div>

                <div class="zw-ct-map">
                    <iframe title="Sansibar, Tansania"
                            src="https://www.openstreetmap.org/export/embed.html?bbox=39.24,-5.76,39.32,-5.70&marker=-5.7269,39.2925&layer=mapnik"
                            loading="lazy"></iframe>
                </div>
            </aside>
        </div>
    </div>
</div>
@endsection
