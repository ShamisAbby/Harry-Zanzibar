@extends('layouts.frontend')

@php
    $title = 'Galerie';
    $description = 'Impressionen von Sansibar: Strände, Dhau-Boote, Korallenriffe und die Farben der Gewürzinsel – echte Fotos aus Harrys Touren.';
    $whatsapp = preg_replace('/\D/', '', (string) \App\Models\Setting::get('whatsapp_number', '255628256724'));
    $heroImage = $images->first()['url'] ?? 'images/harry-mit-gaesten.jpg';
    $lightboxData = $images->map(fn ($i) => ['url' => $i['url'], 'caption' => $i['caption'], 'href' => $i['slug'] ? route('tours.show', $i['slug']) : null])->values();
@endphp

@push('head')
<style>
    /* filter chips */
    .gl-filters { display: flex; gap: .5rem; overflow-x: auto; padding: .25rem 0 .5rem; scrollbar-width: none; -webkit-mask-image: linear-gradient(90deg, #000 92%, transparent); mask-image: linear-gradient(90deg, #000 92%, transparent); }
    .gl-filters::-webkit-scrollbar { display: none; }
    @media (min-width: 768px) { .gl-filters { flex-wrap: wrap; overflow: visible; -webkit-mask-image: none; mask-image: none; } }
    .gl-chip { display: inline-flex; flex: none; align-items: center; gap: .45rem; padding: .55rem 1rem; border-radius: 6px 6px 18px 6px; border: 1px solid var(--lg-line);
               background: #fff; color: var(--lg-teal); font-size: .86rem; font-weight: 600; cursor: pointer; transition: background .2s, border-color .2s, color .2s; }
    .gl-chip em { font-style: normal; font-size: .72rem; font-weight: 700; opacity: .55; }
    .gl-chip:hover { border-color: var(--lg-teal); }
    .gl-chip.is-on { background: var(--lg-teal); border-color: var(--lg-teal); color: #fff; }
    .gl-chip.is-on em { opacity: .75; }

    /* masonry: every photo keeps its own shape */
    .gl-grid { columns: 2; column-gap: .75rem; margin-top: 1.75rem; }
    @media (min-width: 768px) { .gl-grid { columns: 3; column-gap: 1rem; } }
    @media (min-width: 1280px) { .gl-grid { columns: 4; column-gap: 1.1rem; } }
    .gl-item { position: relative; display: block; width: 100%; margin: 0 0 .75rem; padding: 0; border: 0; break-inside: avoid; overflow: hidden; border-radius: .9rem;
               background: var(--lg-sky); cursor: zoom-in; isolation: isolate; }
    @media (min-width: 768px) { .gl-item { margin-bottom: 1rem; } }
    @media (min-width: 1280px) { .gl-item { margin-bottom: 1.1rem; } }
    .gl-item img { display: block; width: 100%; height: auto; transition: transform .8s cubic-bezier(.16,1,.3,1); }
    .gl-item::after { content: ''; position: absolute; inset: 0; background: linear-gradient(to top, rgba(var(--lg-teal-rgb),.8) 0%, transparent 45%); opacity: 0; transition: opacity .35s ease; }
    .gl-item:hover img, .gl-item:focus-visible img { transform: scale(1.06); }
    .gl-item:hover::after, .gl-item:focus-visible::after { opacity: 1; }
    .gl-item:focus-visible { outline: 3px solid var(--lg-lime); outline-offset: 3px; }
    .gl-cap { position: absolute; left: .9rem; right: .9rem; bottom: .8rem; z-index: 2; display: flex; align-items: center; justify-content: space-between; gap: .5rem;
              color: #fff; font-size: .8rem; font-weight: 600; text-align: left; opacity: 0; transform: translateY(6px); transition: opacity .35s ease, transform .35s ease; }
    .gl-cap svg { width: 1.9rem; height: 1.9rem; flex: none; padding: .45rem; border-radius: 99px; background: var(--lg-lime); color: var(--lg-teal); }
    .gl-item:hover .gl-cap, .gl-item:focus-visible .gl-cap { opacity: 1; transform: none; }
    @media (hover: none) { .gl-item::after { opacity: .9; background: linear-gradient(to top, rgba(var(--lg-teal-rgb),.7) 0%, transparent 30%); } .gl-cap { opacity: 1; transform: none; font-size: .72rem; } .gl-cap svg { display: none; } }
    .gl-item.is-hidden { display: none; }

    /* lightbox */
    .gl-lb { position: fixed; inset: 0; z-index: 200; display: grid; grid-template-rows: auto 1fr auto; background: rgba(7, 20, 26, .96); color: #fff;
             opacity: 0; visibility: hidden; transition: opacity .25s ease, visibility .25s; touch-action: pan-y; }
    .gl-lb.is-open { opacity: 1; visibility: visible; }
    .gl-lb-top { display: flex; align-items: center; justify-content: space-between; gap: 1rem; padding: 1rem 1.1rem; font-size: .85rem; }
    .gl-lb-count { font-variant-numeric: tabular-nums; opacity: .75; }
    .gl-lb-btn { display: grid; place-items: center; width: 2.9rem; height: 2.9rem; border-radius: 99px; border: 0; background: rgba(255,255,255,.1); color: #fff; cursor: pointer; transition: background .2s; }
    .gl-lb-btn:hover { background: rgba(255,255,255,.22); }
    .gl-lb-btn:focus-visible { outline: 3px solid var(--lg-lime); outline-offset: 2px; }
    .gl-lb-btn svg { width: 1.25rem; height: 1.25rem; }
    .gl-lb-stage { position: relative; display: flex; align-items: center; justify-content: center; min-height: 0; padding: 0 1rem; }
    .gl-lb-stage img { max-width: 100%; max-height: 100%; object-fit: contain; border-radius: .6rem; box-shadow: 0 30px 80px -30px rgba(0,0,0,.8); user-select: none; -webkit-user-drag: none;
                       transition: opacity .25s ease, transform .25s ease; }
    .gl-lb-stage img.is-loading { opacity: 0; transform: scale(.98); }
    .gl-lb-prev, .gl-lb-next { position: absolute; top: 50%; margin-top: -1.45rem; }
    .gl-lb-prev { left: 1rem; } .gl-lb-next { right: 1rem; }
    @media (max-width: 767px) { .gl-lb-prev, .gl-lb-next { display: none; } }
    .gl-lb-foot { display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: .75rem 1.25rem; padding: 1rem 1.1rem 1.4rem; text-align: center; }
    .gl-lb-foot b { font-family: 'Gloock', Georgia, serif; font-weight: 400; font-size: 1.15rem; }
    .gl-lb-foot a { display: inline-flex; align-items: center; gap: .4rem; padding: .5rem 1rem; border-radius: 6px 6px 16px 6px; background: var(--lg-lime); color: var(--lg-teal); font-size: .82rem; font-weight: 700; text-decoration: none; }
    body.gl-locked { overflow: hidden; }
    .gl-lb-foot a[hidden] { display: none; }
    @media (min-width: 1024px) { .hm-cta-lite { grid-template-columns: minmax(0, 1fr) auto; } }
</style>
@endpush

@section('content')
<x-page-hero eyebrow="Galerie" title="Sansibar in Bildern"
             subtitle="Ein Vorgeschmack auf die Farben, Strände und Momente, die Sie auf Ihrer Sansibar-Reise erwarten – direkt aus unseren Touren."
             :image="$heroImage" />

<section class="lg-sec" style="padding-top:3rem;">
    <div class="lg-wrap">
        @if ($images->isEmpty())
            <p class="py-12 text-center" style="color:var(--lg-text);">Bald finden Sie hier weitere Impressionen unserer Touren.</p>
        @else
            <div class="flex flex-wrap items-end justify-between gap-3" data-reveal>
                <div>
                    <span class="lg-eyebrow">{{ $images->count() }} Fotos @if ($filters->count())aus {{ $filters->count() }} {{ $filters->count() === 1 ? 'Tour' : 'Touren' }}@endif</span>
                    <h2 class="lg-title" style="font-size:clamp(1.6rem, 3vw, 2.3rem);">Momente unserer Gäste</h2>
                </div>
            </div>

            @if ($filters->count() > 1)
                <div class="gl-filters mt-6" role="tablist" aria-label="Fotos nach Tour filtern" data-reveal>
                    <button type="button" class="gl-chip is-on" data-filter="all" role="tab" aria-selected="true">Alle <em>{{ $images->count() }}</em></button>
                    @foreach ($filters as $f)
                        <button type="button" class="gl-chip" data-filter="{{ $f['id'] }}" role="tab" aria-selected="false">{{ $f['title'] }} <em>{{ $f['count'] }}</em></button>
                    @endforeach
                </div>
            @endif

            <div class="gl-grid" id="gl-grid">
                @foreach ($images as $i => $img)
                    <button type="button" class="gl-item" data-gl="{{ $i }}" data-tour="{{ $img['tour_id'] ?? '' }}" aria-label="Foto vergrößern: {{ $img['caption'] }}">
                        <img src="{{ $img['url'] }}" width="{{ $img['w'] }}" height="{{ $img['h'] }}" alt="{{ $img['caption'] }} – Sansibar" loading="{{ $i < 8 ? 'eager' : 'lazy' }}" decoding="async">
                        <span class="gl-cap"><span>{{ $img['caption'] }}</span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 3h6v6M9 21H3v-6M21 3l-7 7M3 21l7-7"/></svg></span>
                    </button>
                @endforeach
            </div>
        @endif
    </div>
</section>

<section class="lg-sec" style="padding-top:0;">
    <div class="lg-wrap">
        <div class="hm-cta-lite" data-reveal style="display:grid; gap:1.5rem; align-items:center; padding:clamp(1.75rem, 4vw, 3rem); border-radius:1.4rem 1.4rem 4rem 1.4rem; background:var(--lg-teal); color:#fff;">
            <div class="max-w-2xl">
                <span class="lg-eyebrow" style="color:var(--lg-lime);">Selbst erleben</span>
                <h2 class="lg-title" style="color:#fff; font-size:clamp(1.6rem, 3.2vw, 2.4rem);">Diese Momente warten auf Sie</h2>
                <p class="mt-3 text-white/80">Erzählen Sie Harry, was Sie auf Sansibar erleben möchten – er plant Ihre private Tour auf Deutsch.</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('tours.index') }}" class="lg-btn lg-btn-lime">Touren entdecken</a>
                <a href="https://wa.me/{{ $whatsapp }}?text={{ rawurlencode('Hallo Harry, ich habe Ihre Galerie gesehen und interessiere mich für eine Tour.') }}" target="_blank" rel="noopener noreferrer" class="lg-btn lg-btn-ghost" data-zw-track="whatsapp_click" data-zw-label="gallery">Per WhatsApp fragen</a>
            </div>
        </div>
    </div>
</section>

@if ($images->isNotEmpty())
{{-- Lightbox --}}
<div class="gl-lb" id="gl-lb" role="dialog" aria-modal="true" aria-label="Fotoansicht" aria-hidden="true">
    <div class="gl-lb-top">
        <span class="gl-lb-count" id="gl-lb-count"></span>
        <button type="button" class="gl-lb-btn" data-lb-close aria-label="Schließen"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18M6 6l12 12"/></svg></button>
    </div>
    <div class="gl-lb-stage" id="gl-lb-stage">
        <img id="gl-lb-img" alt="">
        <button type="button" class="gl-lb-btn gl-lb-prev" data-lb-prev aria-label="Vorheriges Foto"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 18l-6-6 6-6"/></svg></button>
        <button type="button" class="gl-lb-btn gl-lb-next" data-lb-next aria-label="Nächstes Foto"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18l6-6-6-6"/></svg></button>
    </div>
    <div class="gl-lb-foot">
        <b id="gl-lb-title"></b>
        <a id="gl-lb-link" href="#">Zur Tour <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
    </div>
</div>
@endif
@endsection

@push('scripts')
@if ($images->isNotEmpty())
<script>
(function () {
    const data = @json($lightboxData);
    const items = Array.from(document.querySelectorAll('.gl-item'));
    const lb = document.getElementById('gl-lb'), img = document.getElementById('gl-lb-img');
    const count = document.getElementById('gl-lb-count'), title = document.getElementById('gl-lb-title'), link = document.getElementById('gl-lb-link');
    let list = items, cur = 0, opener = null;

    /* filters */
    document.querySelectorAll('[data-filter]').forEach(chip => chip.addEventListener('click', () => {
        const f = chip.dataset.filter;
        document.querySelectorAll('[data-filter]').forEach(c => { const on = c === chip; c.classList.toggle('is-on', on); c.setAttribute('aria-selected', on); });
        items.forEach(it => it.classList.toggle('is-hidden', f !== 'all' && it.dataset.tour !== f));
        list = items.filter(it => !it.classList.contains('is-hidden'));
    }));

    /* lightbox */
    function show(i) {
        cur = (i + list.length) % list.length;
        const d = data[+list[cur].dataset.gl];
        img.classList.add('is-loading');
        const pre = new Image();
        pre.onload = pre.onerror = () => { img.src = d.url; img.alt = d.caption; img.classList.remove('is-loading'); };
        pre.src = d.url;
        count.textContent = (cur + 1) + ' / ' + list.length;
        title.textContent = d.caption;
        link.hidden = !d.href;
        if (d.href) link.href = d.href;
        // warm up the neighbours
        [cur + 1, cur - 1].forEach(n => { const it = list[(n + list.length) % list.length]; if (it) new Image().src = data[+it.dataset.gl].url; });
    }
    function open(i) {
        opener = document.activeElement;
        lb.classList.add('is-open'); lb.setAttribute('aria-hidden', 'false'); document.body.classList.add('gl-locked');
        show(i);
        lb.querySelector('[data-lb-close]').focus();
    }
    function close() {
        lb.classList.remove('is-open'); lb.setAttribute('aria-hidden', 'true'); document.body.classList.remove('gl-locked');
        opener?.focus();
    }
    items.forEach(it => it.addEventListener('click', () => open(list.indexOf(it))));
    lb.querySelector('[data-lb-close]').addEventListener('click', close);
    lb.querySelector('[data-lb-prev]').addEventListener('click', () => show(cur - 1));
    lb.querySelector('[data-lb-next]').addEventListener('click', () => show(cur + 1));
    lb.addEventListener('click', e => { if (e.target === lb || e.target.id === 'gl-lb-stage') close(); });
    document.addEventListener('keydown', e => {
        if (!lb.classList.contains('is-open')) return;
        if (e.key === 'Escape') close();
        else if (e.key === 'ArrowRight') show(cur + 1);
        else if (e.key === 'ArrowLeft') show(cur - 1);
        else if (e.key === 'Tab') {   // keep focus inside the dialog
            const f = [...lb.querySelectorAll('button, a')].filter(el => el.offsetParent !== null);
            if (e.shiftKey && document.activeElement === f[0]) { e.preventDefault(); f[f.length - 1].focus(); }
            else if (!e.shiftKey && document.activeElement === f[f.length - 1]) { e.preventDefault(); f[0].focus(); }
        }
    });
    /* swipe */
    let sx = null, sy = null;
    lb.addEventListener('touchstart', e => { sx = e.touches[0].clientX; sy = e.touches[0].clientY; }, { passive: true });
    lb.addEventListener('touchend', e => {
        if (sx === null) return;
        const dx = e.changedTouches[0].clientX - sx, dy = e.changedTouches[0].clientY - sy;
        if (Math.abs(dx) > 50 && Math.abs(dx) > Math.abs(dy)) show(cur + (dx < 0 ? 1 : -1));
        else if (dy > 90 && Math.abs(dy) > Math.abs(dx)) close();   // swipe down closes
        sx = sy = null;
    });
})();
</script>
@endif
@endpush
