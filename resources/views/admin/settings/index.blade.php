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
        'bing_webmaster_id' => ['Bing Webmaster', 'Code or the whole <meta> tag', 'fa-brands fa-microsoft'],
        'tiktok_pixel_id' => ['TikTok Pixel', 'CXXXXXXXXXXXXXXXXX', 'fa-brands fa-tiktok'],
        'pinterest_tag_id' => ['Pinterest Tag', '2612345678901', 'fa-brands fa-pinterest'],
        'google_site_verification' => ['Google Search Console', 'Code or the whole <meta> tag', 'fa-solid fa-magnifying-glass'],
    ];
    $trackingOn = collect(array_keys($tracking))->filter(fn ($k) => filled($settings[$k]))->count();
@endphp

@section('content')
@include('admin.partials.section-editor-styles')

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

                    @php
                        $seoBase = \App\Support\Seo::base();
                        $lastPing = \Illuminate\Support\Facades\Cache::get('seo.indexnow.last');
                    @endphp
                    <div class="mt-7 rounded-2xl border border-slate-200 p-5" id="seo-engines">
                        <div class="flex flex-wrap items-start gap-3">
                            <span class="grid h-10 w-10 flex-none place-items-center rounded-xl bg-sky-50 text-sky-600"><i class="fa-solid fa-earth-europe"></i></span>
                            <div class="min-w-0 flex-1">
                                <h3 class="text-sm font-extrabold text-slate-900">Search engines</h3>
                                <p class="mt-0.5 text-xs leading-relaxed text-slate-500">New and changed tours, blog posts and destinations are sent to Bing, Yandex and the other IndexNow search engines automatically. For Google, add the sitemap below once in Google Search Console.</p>
                            </div>
                        </div>
                        <div class="mt-4 grid gap-3 sm:grid-cols-2">
                            <div class="rounded-xl bg-slate-50 px-4 py-3">
                                <p class="text-[.7rem] font-bold uppercase tracking-wide text-slate-400">Sitemap</p>
                                <div class="mt-1 flex items-center gap-2">
                                    <a href="{{ $seoBase }}/sitemap.xml" target="_blank" rel="noopener" class="min-w-0 flex-1 truncate text-sm font-semibold text-sky-700 hover:underline">{{ $seoBase }}/sitemap.xml</a>
                                    <button type="button" class="st-btn st-btn-ghost text-xs" data-copy="{{ $seoBase }}/sitemap.xml" title="Copy"><i class="fa-regular fa-copy"></i></button>
                                </div>
                            </div>
                            <div class="rounded-xl bg-slate-50 px-4 py-3">
                                <p class="text-[.7rem] font-bold uppercase tracking-wide text-slate-400">Last sent to search engines</p>
                                <p class="mt-1 text-sm font-semibold text-slate-700" id="seo-last">
                                    @if ($lastPing)
                                        {{ \Illuminate\Support\Carbon::parse($lastPing['at'])->diffForHumans() }} · {{ $lastPing['count'] }} {{ \Illuminate\Support\Str::plural('page', $lastPing['count']) }}
                                        @if (in_array($lastPing['status'], [200, 202]))<span class="text-emerald-600">· accepted</span>@else<span class="text-amber-600">· status {{ $lastPing['status'] }}</span>@endif
                                    @else
                                        Not yet
                                    @endif
                                </p>
                            </div>
                        </div>
                        <div class="mt-4 flex flex-wrap items-center gap-2">
                            <button type="button" class="st-btn st-btn-primary text-sm" id="seo-indexnow"><i class="fa-solid fa-paper-plane"></i> Send all pages now</button>
                            <a href="https://search.google.com/search-console" target="_blank" rel="noopener" class="st-btn st-btn-ghost border border-slate-200 text-sm"><i class="fa-brands fa-google"></i> Search Console</a>
                            <a href="https://www.bing.com/webmasters" target="_blank" rel="noopener" class="st-btn st-btn-ghost border border-slate-200 text-sm"><i class="fa-brands fa-microsoft"></i> Bing Webmaster</a>
                        </div>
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
    document.getElementById('seo-indexnow')?.addEventListener('click', async e => {
        const btn = e.currentTarget; btn.disabled = true;
        try {
            const r = await fetch(@json(route('admin.settings.indexnow')), { method: 'POST', headers: { 'X-CSRF-TOKEN': form.querySelector('[name=_token]').value, 'Accept': 'application/json' } });
            const d = await r.json().catch(() => ({}));
            window.showToast?.(d.message || (r.ok ? 'Sent.' : 'Could not send. Please try again later.'), r.ok ? 'success' : 'error');
            if (r.ok) document.getElementById('seo-last').textContent = 'Just now · ' + d.count + ' pages';
        } catch (_) { window.showToast?.('Could not send. Please try again later.', 'error'); }
        btn.disabled = false;
    });
    form.querySelectorAll('[data-copy]').forEach(b => b.addEventListener('click', () => {
        navigator.clipboard?.writeText(b.dataset.copy); window.showToast?.('Copied', 'success');
    }));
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
