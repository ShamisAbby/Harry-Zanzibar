@extends('layouts.admin')

@section('title', 'Settings')
@section('page-title', 'Settings')

@php
    $sections = [
        'general'  => ['icon' => 'fa-solid fa-sliders',     'title' => 'General',         'desc' => 'Site name and availability'],
        'contact'  => ['icon' => 'fa-solid fa-address-book','title' => 'Contact details', 'desc' => 'Email, phone, WhatsApp, address'],
        'social'   => ['icon' => 'fa-solid fa-share-nodes', 'title' => 'Social media',    'desc' => 'Profile links in the footer'],
        'colors'   => ['icon' => 'fa-solid fa-palette',     'title' => 'Colors',          'desc' => 'Website brand colours'],
        'tracking' => ['icon' => 'fa-solid fa-chart-line',  'title' => 'Tracking',        'desc' => 'Analytics and ad pixels'],
    ];
    // which section each field lives in (used to open the right tab on a validation error)
    $fieldTab = [
        'site_name' => 'general', 'maintenance_mode' => 'general',
        'contact_email' => 'contact', 'contact_phone' => 'contact', 'whatsapp_number' => 'contact', 'contact_address' => 'contact',
        'social_instagram' => 'social', 'social_facebook' => 'social', 'social_tripadvisor' => 'social',
        'theme_primary' => 'colors', 'theme_highlight' => 'colors', 'theme_background' => 'colors',
    ];
    $errorTab = null;
    foreach ($errors->keys() as $k) { $errorTab = $fieldTab[$k] ?? 'tracking'; break; }

    $colorFields = [
        'theme_primary'    => ['label' => 'Main colour',       'help' => 'Header, headings, dark sections and solid buttons.'],
        'theme_highlight'  => ['label' => 'Highlight colour',  'help' => 'Call-to-action buttons, badges and small accents.'],
        'theme_background' => ['label' => 'Background tint',   'help' => 'Soft background of light sections and hover states.'],
    ];
    $tracking = [
        'ga4_id' => ['Google Analytics 4', 'G-XXXXXXXXXX', 'fa-brands fa-google'],
        'gtm_id' => ['Google Tag Manager', 'GTM-XXXXXXX', 'fa-solid fa-tags'],
        'google_ads_id' => ['Google Ads', 'AW-XXXXXXXXX', 'fa-solid fa-bullhorn'],
        'meta_pixel_id' => ['Meta (Facebook) Pixel', '123456789012345', 'fa-brands fa-meta'],
        'ms_clarity_id' => ['Microsoft Clarity', 'abcd1234ef', 'fa-brands fa-microsoft'],
        'bing_webmaster_id' => ['Bing Webmaster', 'Verification code', 'fa-brands fa-microsoft'],
        'tiktok_pixel_id' => ['TikTok Pixel', 'CXXXXXXXXXXXXXXXXX', 'fa-brands fa-tiktok'],
        'pinterest_tag_id' => ['Pinterest Tag', '2612345678901', 'fa-brands fa-pinterest'],
        'google_site_verification' => ['Google Search Console', 'Verification code', 'fa-solid fa-magnifying-glass'],
    ];
    $trackingOn = collect(array_keys($tracking))->filter(fn ($k) => filled($settings[$k]))->count();
@endphp

@section('content')
<style>
    .st-shell { display: grid; gap: 1.5rem; grid-template-columns: minmax(0, 1fr); align-items: start; }
    @media (min-width: 1024px) { .st-shell { grid-template-columns: 16rem minmax(0, 1fr); } }

    /* section navigation */
    .st-nav { position: sticky; top: 5.75rem; display: flex; flex-direction: column; gap: .3rem; padding: .6rem; border-radius: 1.1rem; background: #fff; border: 1px solid var(--zw-line); }
    .st-tab { display: flex; align-items: center; gap: .75rem; width: 100%; padding: .7rem .75rem; border-radius: .8rem; text-align: left; color: #475569; transition: background .15s, color .15s; }
    .st-tab:hover { background: #f5f9fe; color: #0f172a; }
    .st-tab-ico { display: grid; place-items: center; width: 2.25rem; height: 2.25rem; flex: none; border-radius: .7rem; background: #f1f5f9; color: #64748b; font-size: .9rem; transition: inherit; }
    .st-tab b { display: block; font-size: .86rem; font-weight: 700; }
    .st-tab small { display: block; font-size: .72rem; color: #94a3b8; line-height: 1.3; }
    .st-tab.is-active { background: var(--zw-blue-soft); color: #0f172a; }
    .st-tab.is-active .st-tab-ico { background: var(--zw-blue); color: #fff; box-shadow: 0 8px 16px -8px rgba(59,157,243,.7); }
    .st-tab .st-dot { margin-left: auto; width: .5rem; height: .5rem; border-radius: 99px; background: #ef4444; }
    @media (max-width: 1023px) {
        .st-nav { top: 4.1rem; z-index: 20; flex-direction: row; overflow-x: auto; scrollbar-width: none; padding: .4rem; border-radius: .95rem; box-shadow: 0 8px 20px -18px rgba(15,23,42,.5); }
        .st-nav::-webkit-scrollbar { display: none; }
        .st-tab { width: auto; flex: none; padding: .5rem .8rem .5rem .5rem; gap: .5rem; }
        .st-tab small { display: none; }
        .st-tab-ico { width: 1.9rem; height: 1.9rem; font-size: .8rem; }
        .st-tab b { white-space: nowrap; font-size: .82rem; }
    }

    /* panels */
    .st-panel { display: none; border-radius: 1.25rem; background: #fff; border: 1px solid var(--zw-line); overflow: hidden; }
    .st-panel.is-active { display: block; animation: stIn .22s ease; }
    @keyframes stIn { from { opacity: 0; transform: translateY(6px); } to { opacity: 1; transform: none; } }
    .st-head { display: flex; align-items: center; gap: .9rem; padding: 1.25rem 1.5rem; border-bottom: 1px solid var(--zw-line); }
    .st-head-ico { display: grid; place-items: center; width: 2.75rem; height: 2.75rem; flex: none; border-radius: .9rem; background: var(--zw-blue-soft); color: var(--zw-blue-dark); }
    .st-head h2 { font-size: 1.05rem; font-weight: 800; color: #0f172a; }
    .st-head p { font-size: .8rem; color: #94a3b8; }
    .st-body { padding: 1.5rem; }
    .st-grid { display: grid; gap: 1.1rem 1.25rem; grid-template-columns: minmax(0, 1fr); }
    @media (min-width: 640px) { .st-grid-2 { grid-template-columns: repeat(2, minmax(0, 1fr)); } .st-span-2 { grid-column: span 2; } }
    .st-sub { margin: 1.75rem 0 1rem; padding-top: 1.5rem; border-top: 1px dashed var(--zw-line); font-size: .72rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: #94a3b8; }

    /* fields */
    .st-label { display: block; margin-bottom: .4rem; font-size: .8rem; font-weight: 700; color: #334155; }
    .st-help { margin-top: .35rem; font-size: .73rem; color: #94a3b8; }
    .st-error { margin-top: .35rem; font-size: .75rem; font-weight: 600; color: #dc2626; }
    .st-field { position: relative; }
    .st-field > i { position: absolute; left: .95rem; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: .9rem; pointer-events: none; width: 1rem; text-align: center; }
    .st-input { width: 100%; height: 2.85rem; padding: 0 .95rem; border: 1px solid #dbe5f0; border-radius: .8rem; background: #fbfdff; font-size: .88rem; color: #0f172a; transition: border-color .15s, box-shadow .15s, background .15s; }
    .st-field > i + .st-input { padding-left: 2.65rem; }
    .st-input:focus { outline: none; border-color: var(--zw-blue); background: #fff; box-shadow: 0 0 0 4px rgba(59,157,243,.14); }
    .st-input.is-invalid { border-color: #f87171; }
    .st-input::placeholder { color: #b6c2d1; }
    .st-field:focus-within > i { color: var(--zw-blue); }

    /* switch row */
    .st-switch-row { display: flex; align-items: center; gap: 1rem; padding: 1rem 1.1rem; border: 1px solid var(--zw-line); border-radius: 1rem; background: #fbfdff; cursor: pointer; transition: background .2s, border-color .2s; }
    .st-switch-row:has(input:checked) { background: #fff7ed; border-color: #fed7aa; }
    .st-switch-row b { display: block; font-size: .88rem; color: #0f172a; }
    .st-switch-row small { display: block; font-size: .76rem; color: #94a3b8; }
    .st-switch { position: relative; margin-left: auto; width: 2.9rem; height: 1.65rem; flex: none; }
    .st-switch input { position: absolute; opacity: 0; inset: 0; cursor: pointer; }
    .st-switch span { position: absolute; inset: 0; border-radius: 99px; background: #cbd5e1; transition: background .2s; pointer-events: none; }
    .st-switch span::after { content: ''; position: absolute; top: .2rem; left: .2rem; width: 1.25rem; height: 1.25rem; border-radius: 99px; background: #fff; box-shadow: 0 2px 4px rgba(15,23,42,.2); transition: transform .2s; }
    .st-switch input:checked + span { background: #f97316; }
    .st-switch input:checked + span::after { transform: translateX(1.25rem); }
    .st-switch input:focus-visible + span { box-shadow: 0 0 0 4px rgba(249,115,22,.25); }
    .st-badge { display: inline-flex; align-items: center; gap: .3rem; padding: .15rem .55rem; border-radius: 99px; font-size: .68rem; font-weight: 700; }

    /* colours */
    .st-presets { display: grid; gap: .6rem; grid-template-columns: repeat(auto-fill, minmax(9rem, 1fr)); }
    .st-preset { display: flex; align-items: center; gap: .6rem; padding: .55rem .7rem; border: 1px solid var(--zw-line); border-radius: .85rem; background: #fff; font-size: .78rem; font-weight: 600; color: #334155; text-align: left; transition: border-color .15s, box-shadow .15s; }
    .st-preset:hover { border-color: var(--zw-blue-mid); }
    .st-preset.is-on { border-color: var(--zw-blue); box-shadow: 0 0 0 3px rgba(59,157,243,.15); }
    .st-swatches { display: flex; flex: none; }
    .st-swatches i { width: 1.2rem; height: 1.2rem; border-radius: 99px; border: 2px solid #fff; box-shadow: 0 0 0 1px rgba(15,23,42,.08); }
    .st-swatches i + i { margin-left: -.4rem; }
    .st-color { display: flex; align-items: center; gap: .9rem; padding: .85rem; border: 1px solid var(--zw-line); border-radius: 1rem; }
    .st-color-pick { position: relative; width: 3.25rem; height: 3.25rem; flex: none; border-radius: .85rem; overflow: hidden; box-shadow: inset 0 0 0 1px rgba(15,23,42,.1); cursor: pointer; }
    .st-color-pick input { position: absolute; inset: -.5rem; width: calc(100% + 1rem); height: calc(100% + 1rem); border: 0; padding: 0; cursor: pointer; }
    .st-color .st-input { height: 2.4rem; font-family: ui-monospace, SFMono-Regular, Menlo, monospace; text-transform: lowercase; max-width: 9rem; }
    .st-color-txt { min-width: 0; flex: 1; }
    .st-color-txt b { display: block; font-size: .85rem; color: #0f172a; }
    .st-color-txt small { display: block; margin-bottom: .45rem; font-size: .73rem; color: #94a3b8; line-height: 1.35; }

    /* live preview (a tiny version of the public site) */
    .st-preview { --p: #0d3a48; --h: #d5e880; --b: #dcf7ff; border-radius: 1rem; overflow: hidden; border: 1px solid var(--zw-line); font-size: .72rem; background: #fff; }
    .st-pv-bar { display: flex; align-items: center; justify-content: space-between; padding: .6rem .85rem; background: var(--p); color: #fff; }
    .st-pv-bar b { font-family: Georgia, serif; font-size: .85rem; font-weight: 400; }
    .st-pv-bar span { display: flex; gap: .7rem; opacity: .8; }
    .st-pv-hero { padding: 1.3rem .95rem 1.1rem; background: var(--b); color: var(--p); }
    .st-pv-hero small { font-size: .58rem; font-weight: 700; letter-spacing: .18em; text-transform: uppercase; opacity: .75; }
    .st-pv-hero h4 { margin: .3rem 0 .75rem; font-family: Georgia, serif; font-size: 1.2rem; line-height: 1.15; }
    .st-pv-btns { display: flex; gap: .45rem; flex-wrap: wrap; }
    .st-pv-btn { padding: .38rem .75rem; border-radius: 99px; font-weight: 700; font-size: .66rem; border: 1px solid transparent; }
    .st-pv-cards { display: grid; grid-template-columns: 1fr 1fr; gap: .55rem; padding: .85rem .95rem 1rem; }
    .st-pv-card { border-radius: .6rem; overflow: hidden; border: 1px solid #eef2f6; }
    .st-pv-card div { height: 3rem; background: linear-gradient(135deg, var(--p), color-mix(in srgb, var(--p) 55%, #fff)); }
    .st-pv-card p { padding: .4rem .5rem; color: var(--p); font-weight: 700; }
    .st-pv-card em { display: inline-block; margin: 0 .5rem .5rem; padding: .1rem .4rem; border-radius: 99px; background: var(--h); color: var(--p); font-style: normal; font-size: .58rem; font-weight: 700; }
    .st-colors-grid { display: grid; gap: 1.5rem; grid-template-columns: minmax(0, 1fr); }
    @media (min-width: 1280px) { .st-colors-grid { grid-template-columns: minmax(0, 1fr) 18rem; } .st-preview-wrap { position: sticky; top: 6rem; } }

    /* save bar */
    .st-save { position: sticky; bottom: 1rem; z-index: 25; display: flex; align-items: center; gap: .75rem; margin-top: 1.25rem; padding: .7rem .7rem .7rem 1.1rem; border-radius: 1.1rem; background: #fff; border: 1px solid var(--zw-line); box-shadow: 0 18px 40px -22px rgba(15,23,42,.45); }
    .st-save-msg { display: flex; align-items: center; gap: .5rem; min-width: 0; font-size: .8rem; color: #94a3b8; }
    .st-save-msg i { color: #22c55e; }
    .st-save.is-dirty .st-save-msg { color: #b45309; font-weight: 600; }
    .st-save.is-dirty .st-save-msg i { color: #f59e0b; }
    .st-btn { display: inline-flex; align-items: center; justify-content: center; gap: .45rem; height: 2.6rem; padding: 0 1.2rem; border-radius: .8rem; font-size: .84rem; font-weight: 700; white-space: nowrap; transition: background .15s, opacity .15s; }
    .st-btn-primary { background: var(--zw-blue); color: #fff; box-shadow: 0 10px 20px -12px rgba(59,157,243,.9); }
    .st-btn-primary:hover { background: var(--zw-blue-dark); }
    .st-btn-ghost { color: #64748b; }
    .st-btn-ghost:hover { background: #f1f5f9; color: #0f172a; }
    .st-btn-ghost[disabled] { opacity: .4; pointer-events: none; }
    @media (max-width: 767px) {
        .st-head, .st-body { padding-left: 1rem; padding-right: 1rem; }
        .st-save { bottom: .6rem; padding-left: .9rem; }
        .st-save-msg span { display: none; }
        .st-save .st-btn-primary { flex: 1; }
        .st-color .st-input { max-width: none; }
    }

    [data-theme="dark"] .st-nav, [data-theme="dark"] .st-panel, [data-theme="dark"] .st-save, [data-theme="dark"] .st-preset { background: #131c2e; border-color: #23314a; }
    [data-theme="dark"] .st-head, [data-theme="dark"] .st-color, [data-theme="dark"] .st-switch-row { border-color: #23314a; }
    [data-theme="dark"] .st-input, [data-theme="dark"] .st-switch-row { background: #0f172a; border-color: #23314a; color: #e2e8f0; }
    [data-theme="dark"] .st-head h2, [data-theme="dark"] .st-label, [data-theme="dark"] .st-tab b, [data-theme="dark"] .st-color-txt b, [data-theme="dark"] .st-switch-row b { color: #e2e8f0; }
    [data-theme="dark"] .st-tab:hover, [data-theme="dark"] .st-tab.is-active { background: #1b2a44; }
    [data-theme="dark"] .st-tab-ico { background: #1b2a44; }
</style>

<form method="POST" action="{{ route('admin.settings.update') }}" id="st-form" novalidate>
    @csrf
    @method('PUT')
    <input type="hidden" name="_tab" id="st-tab-input" value="{{ $errorTab ?? 'general' }}">

    <div class="st-shell">
        {{-- Section navigation --}}
        <nav class="st-nav" role="tablist" aria-label="Settings sections">
            @foreach ($sections as $key => $sec)
                <button type="button" class="st-tab" role="tab" data-tab="{{ $key }}" aria-controls="panel-{{ $key }}">
                    <span class="st-tab-ico"><i class="{{ $sec['icon'] }}"></i></span>
                    <span><b>{{ $sec['title'] }}</b><small>{{ $sec['desc'] }}</small></span>
                    @if (collect($fieldTab)->filter(fn ($t) => $t === $key)->keys()->contains(fn ($f) => $errors->has($f)) || ($key === 'tracking' && $errorTab === 'tracking'))
                        <span class="st-dot" title="Has errors"></span>
                    @endif
                </button>
            @endforeach
        </nav>

        <div class="min-w-0">
            {{-- ── General ── --}}
            <section class="st-panel" id="panel-general" data-panel="general" role="tabpanel">
                <div class="st-head">
                    <span class="st-head-ico"><i class="fa-solid fa-sliders"></i></span>
                    <div><h2>General</h2><p>The basics that appear across the whole website.</p></div>
                </div>
                <div class="st-body">
                    <div class="st-grid">
                        <div>
                            <label class="st-label" for="site_name">Site name</label>
                            <div class="st-field"><i class="fa-solid fa-globe"></i>
                                <input id="site_name" type="text" name="site_name" required value="{{ old('site_name', $settings['site_name']) }}" class="st-input @error('site_name') is-invalid @enderror">
                            </div>
                            @error('site_name')<p class="st-error">{{ $message }}</p>@else<p class="st-help">Shown in the browser tab, the footer and emails.</p>@enderror
                        </div>
                    </div>

                    <h3 class="st-sub">Availability</h3>
                    <label class="st-switch-row">
                        <span class="grid h-10 w-10 flex-none place-items-center rounded-xl bg-orange-50 text-orange-500"><i class="fa-solid fa-person-digging"></i></span>
                        <span class="min-w-0">
                            <b>Maintenance mode
                                @if (old('maintenance_mode', $settings['maintenance_mode']))
                                    <span class="st-badge ml-1 bg-orange-100 text-orange-700">On</span>
                                @endif
                            </b>
                            <small>Visitors see a "back soon" page while you work. You can still use the admin.</small>
                        </span>
                        <span class="st-switch">
                            <input type="checkbox" name="maintenance_mode" value="1" @checked(old('maintenance_mode', $settings['maintenance_mode'])) aria-label="Maintenance mode">
                            <span></span>
                        </span>
                    </label>
                </div>
            </section>

            {{-- ── Contact ── --}}
            <section class="st-panel" id="panel-contact" data-panel="contact" role="tabpanel">
                <div class="st-head">
                    <span class="st-head-ico"><i class="fa-solid fa-address-book"></i></span>
                    <div><h2>Contact details</h2><p>How guests reach you: used on the contact page, footer and WhatsApp button.</p></div>
                </div>
                <div class="st-body">
                    <div class="st-grid st-grid-2">
                        @foreach ([
                            'contact_email' => ['Contact email', 'email', 'fa-regular fa-envelope', 'info@example.com', 'Booking and enquiry notifications are sent here.'],
                            'contact_phone' => ['Phone number', 'tel', 'fa-solid fa-phone', '+255 …', null],
                            'whatsapp_number' => ['WhatsApp number', 'tel', 'fa-brands fa-whatsapp', '255628256724', 'International format without + or spaces.'],
                            'contact_address' => ['Address', 'text', 'fa-solid fa-location-dot', 'Stone Town, Zanzibar', null],
                        ] as $key => [$label, $type, $icon, $ph, $help])
                            <div>
                                <label class="st-label" for="{{ $key }}">{{ $label }}</label>
                                <div class="st-field"><i class="{{ $icon }}"></i>
                                    <input id="{{ $key }}" type="{{ $type }}" name="{{ $key }}" placeholder="{{ $ph }}" value="{{ old($key, $settings[$key]) }}" class="st-input @error($key) is-invalid @enderror">
                                </div>
                                @error($key)<p class="st-error">{{ $message }}</p>@else @if ($help)<p class="st-help">{{ $help }}</p>@endif @enderror
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            {{-- ── Social ── --}}
            <section class="st-panel" id="panel-social" data-panel="social" role="tabpanel">
                <div class="st-head">
                    <span class="st-head-ico"><i class="fa-solid fa-share-nodes"></i></span>
                    <div><h2>Social media</h2><p>Leave a field empty to hide that icon on the website.</p></div>
                </div>
                <div class="st-body">
                    <div class="st-grid">
                        @foreach ([
                            'social_instagram' => ['Instagram', 'fa-brands fa-instagram', 'https://instagram.com/yourpage', '#e1306c'],
                            'social_facebook' => ['Facebook', 'fa-brands fa-facebook-f', 'https://facebook.com/yourpage', '#1877f2'],
                            'social_tripadvisor' => ['TripAdvisor', 'fa-brands fa-tripadvisor', 'https://www.tripadvisor.com/…', '#00af87'],
                        ] as $key => [$label, $icon, $ph, $brand])
                            <div>
                                <label class="st-label" for="{{ $key }}">{{ $label }}</label>
                                <div class="flex items-center gap-2">
                                    <span class="grid h-[2.85rem] w-[2.85rem] flex-none place-items-center rounded-xl text-white" style="background: {{ $brand }}"><i class="{{ $icon }}"></i></span>
                                    <input id="{{ $key }}" type="url" name="{{ $key }}" placeholder="{{ $ph }}" value="{{ old($key, $settings[$key]) }}" class="st-input @error($key) is-invalid @enderror">
                                    @if (filled($settings[$key]))
                                        <a href="{{ $settings[$key] }}" target="_blank" rel="noopener" class="st-btn st-btn-ghost flex-none px-3" title="Open link"><i class="fa-solid fa-arrow-up-right-from-square"></i></a>
                                    @endif
                                </div>
                                @error($key)<p class="st-error">{{ $message }}</p>@enderror
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            {{-- ── Colors ── --}}
            <section class="st-panel" id="panel-colors" data-panel="colors" role="tabpanel">
                <div class="st-head">
                    <span class="st-head-ico"><i class="fa-solid fa-palette"></i></span>
                    <div class="min-w-0 flex-1"><h2>Colors</h2><p>The brand colours of the public website. Every shade is worked out from these three.</p></div>
                    <button type="button" class="st-btn st-btn-ghost hidden sm:inline-flex" id="st-color-reset"><i class="fa-solid fa-rotate-left"></i> Reset</button>
                </div>
                <div class="st-body">
                    <div class="st-colors-grid">
                        <div class="min-w-0">
                            <p class="st-label">Ready-made palettes</p>
                            <div class="st-presets mb-6">
                                @foreach ($colorPresets as $name => [$p, $h, $b])
                                    <button type="button" class="st-preset" data-preset="{{ $p }},{{ $h }},{{ $b }}">
                                        <span class="st-swatches"><i style="background:{{ $p }}"></i><i style="background:{{ $h }}"></i><i style="background:{{ $b }}"></i></span>
                                        <span class="truncate">{{ $name }}</span>
                                    </button>
                                @endforeach
                            </div>

                            <p class="st-label">Custom colours</p>
                            <div class="space-y-3">
                                @foreach ($colorFields as $key => $f)
                                    @php $val = old($key, $colors[$key]); @endphp
                                    <div class="st-color">
                                        <label class="st-color-pick" style="background: {{ $val }}" title="Pick a colour">
                                            <input type="color" value="{{ preg_match('/^#[0-9a-fA-F]{6}$/', $val) ? $val : $colorDefaults[$key] }}" data-color-pick="{{ $key }}" aria-label="{{ $f['label'] }}">
                                        </label>
                                        <div class="st-color-txt">
                                            <b>{{ $f['label'] }}</b>
                                            <small>{{ $f['help'] }}</small>
                                            <input type="text" name="{{ $key }}" value="{{ $val }}" maxlength="7" spellcheck="false" autocomplete="off"
                                                   data-color-text="{{ $key }}" class="st-input @error($key) is-invalid @enderror" aria-label="{{ $f['label'] }} hex code">
                                            @error($key)<p class="st-error">{{ $message }}</p>@enderror
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <button type="button" class="st-btn st-btn-ghost mt-3 sm:hidden" data-color-reset><i class="fa-solid fa-rotate-left"></i> Reset to default colours</button>
                        </div>

                        <div class="st-preview-wrap">
                            <p class="st-label">Live preview</p>
                            <div class="st-preview" id="st-preview">
                                <div class="st-pv-bar"><b>Harry Zanzibar</b><span><em>Touren</em><em>Blog</em><em>Kontakt</em></span></div>
                                <div class="st-pv-hero">
                                    <small>Sansibar entdecken</small>
                                    <h4>Unvergessliche Touren mit Harry</h4>
                                    <div class="st-pv-btns">
                                        <span class="st-pv-btn" style="background:var(--h);color:var(--p)">Tour buchen</span>
                                        <span class="st-pv-btn" style="background:var(--p);color:#fff">Alle Touren</span>
                                        <span class="st-pv-btn" style="border-color:color-mix(in srgb, var(--p) 30%, transparent);color:var(--p)">Kontakt</span>
                                    </div>
                                </div>
                                <div class="st-pv-cards">
                                    <div class="st-pv-card"><div></div><p>Safari Blue</p><em>Beliebt</em></div>
                                    <div class="st-pv-card"><div></div><p>Stone Town</p><em>Ab 40 €</em></div>
                                </div>
                            </div>
                            <p class="st-help">The website updates as soon as you save.</p>
                        </div>
                    </div>
                </div>
            </section>

            {{-- ── Tracking ── --}}
            <section class="st-panel" id="panel-tracking" data-panel="tracking" role="tabpanel">
                <div class="st-head">
                    <span class="st-head-ico"><i class="fa-solid fa-chart-line"></i></span>
                    <div class="min-w-0 flex-1"><h2>Tracking &amp; analytics</h2><p>Paste only the ID. The tracking code is added to the website for you.</p></div>
                    <span class="st-badge flex-none {{ $trackingOn ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">{{ $trackingOn }} active</span>
                </div>
                <div class="st-body">
                    <div class="st-grid st-grid-2">
                        @foreach ($tracking as $key => [$label, $ph, $icon])
                            <div>
                                <label class="st-label" for="{{ $key }}">{{ $label }}
                                    @if (filled($settings[$key]))<span class="st-badge ml-1 bg-emerald-50 text-emerald-700"><i class="fa-solid fa-circle text-[.4rem]"></i> Active</span>@endif
                                </label>
                                <div class="st-field"><i class="{{ $icon }}"></i>
                                    <input id="{{ $key }}" type="text" name="{{ $key }}" placeholder="{{ $ph }}" value="{{ old($key, $settings[$key]) }}" class="st-input @error($key) is-invalid @enderror" spellcheck="false" autocomplete="off">
                                </div>
                                @error($key)<p class="st-error">{{ $message }}</p>@enderror
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            {{-- ── Save bar ── --}}
            <div class="st-save" id="st-save">
                <p class="st-save-msg"><i class="fa-solid fa-circle-check" id="st-save-ico"></i><span id="st-save-text">All changes saved</span></p>
                <button type="button" class="st-btn st-btn-ghost ml-auto" id="st-discard" disabled>Discard</button>
                <button type="submit" class="st-btn st-btn-primary"><i class="fa-solid fa-floppy-disk"></i> Save settings</button>
            </div>
        </div>
    </div>
</form>

<script>
(function () {
    const form = document.getElementById('st-form');
    const tabs = form.querySelectorAll('.st-tab');
    const panels = form.querySelectorAll('.st-panel');
    const tabInput = document.getElementById('st-tab-input');
    const valid = Object.fromEntries(Array.from(tabs).map(t => [t.dataset.tab, true]));

    function show(name, push) {
        if (!valid[name]) name = 'general';
        tabs.forEach(t => { const on = t.dataset.tab === name; t.classList.toggle('is-active', on); t.setAttribute('aria-selected', on); });
        panels.forEach(p => p.classList.toggle('is-active', p.dataset.panel === name));
        tabInput.value = name;
        if (push) history.replaceState(null, '', '#' + name);
        form.querySelector('.st-tab.is-active')?.scrollIntoView({ block: 'nearest', inline: 'center' });
    }
    tabs.forEach(t => t.addEventListener('click', () => show(t.dataset.tab, true)));
    show(@json($errorTab) || location.hash.slice(1) || 'general', false);
    window.addEventListener('hashchange', () => show(location.hash.slice(1), false));

    /* ── colours ── */
    const DEFAULTS = @json(array_values($colorDefaults));
    const KEYS = ['theme_primary', 'theme_highlight', 'theme_background'];
    const preview = document.getElementById('st-preview');
    const hexOk = v => /^#[0-9a-f]{6}$/i.test(v);
    const txt = k => form.querySelector(`[data-color-text="${k}"]`);
    const pick = k => form.querySelector(`[data-color-pick="${k}"]`);

    function paint() {
        const vals = KEYS.map(k => txt(k).value.trim().toLowerCase());
        ['--p', '--h', '--b'].forEach((v, i) => { if (hexOk(vals[i])) preview.style.setProperty(v, vals[i]); });
        KEYS.forEach((k, i) => {
            if (hexOk(vals[i])) { pick(k).value = vals[i]; pick(k).parentElement.style.background = vals[i]; }
            txt(k).classList.toggle('is-invalid', !hexOk(vals[i]));
        });
        form.querySelectorAll('.st-preset').forEach(b => b.classList.toggle('is-on', b.dataset.preset === vals.join(',')));
    }
    function setColors(list) { KEYS.forEach((k, i) => { txt(k).value = list[i]; }); paint(); dirty(); }

    KEYS.forEach(k => {
        pick(k).addEventListener('input', e => { txt(k).value = e.target.value; paint(); dirty(); });
        txt(k).addEventListener('input', e => {
            let v = e.target.value.trim();
            if (v && v[0] !== '#') { v = '#' + v; e.target.value = v; }
            paint(); dirty();
        });
    });
    form.querySelectorAll('.st-preset').forEach(b => b.addEventListener('click', () => setColors(b.dataset.preset.split(','))));
    form.querySelectorAll('#st-color-reset, [data-color-reset]').forEach(b => b.addEventListener('click', () => setColors(DEFAULTS)));
    paint();

    /* ── unsaved-changes bar ── */
    const bar = document.getElementById('st-save');
    const discard = document.getElementById('st-discard');
    const snapshot = () => new URLSearchParams(new FormData(form)).toString().replace(/(^|&)_tab=[^&]*/, '');
    const initial = snapshot();
    let submitting = false;
    function dirty() {
        const changed = snapshot() !== initial;
        bar.classList.toggle('is-dirty', changed);
        discard.disabled = !changed;
        document.getElementById('st-save-text').textContent = changed ? 'You have unsaved changes' : 'All changes saved';
        document.getElementById('st-save-ico').className = changed ? 'fa-solid fa-circle-exclamation' : 'fa-solid fa-circle-check';
    }
    form.addEventListener('input', dirty);
    form.addEventListener('change', dirty);
    discard.addEventListener('click', () => { form.reset(); paint(); dirty(); });
    form.addEventListener('submit', () => { submitting = true; });
    window.addEventListener('beforeunload', e => { if (!submitting && snapshot() !== initial) { e.preventDefault(); e.returnValue = ''; } });
})();
</script>
@endsection
