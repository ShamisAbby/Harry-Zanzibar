@props(['destinations', 'interval' => 3000])
{{--
    Curved destinations carousel: tall photo cards on a concave strip, the
    centre card in focus. Slides by itself every $interval ms; pauses while
    hovered, focused, dragged or when the tab is hidden. Swipe / drag, arrow
    buttons and keyboard arrows work too. With reduced motion it doesn't
    auto-play.
--}}
@php
    $items = collect($destinations)->values();
    // The loop needs enough cards to fill both sides: repeat the list if short.
    $loopItems = $items;
    while ($items->isNotEmpty() && $loopItems->count() < 9) {
        $loopItems = $loopItems->concat($items);
    }
    $uid = 'dc'.substr(md5(spl_object_id($items).microtime()), 0, 6);
@endphp

@if ($items->isNotEmpty())
@once
@push('head')
<style>
    .dc { --dc-bg: color-mix(in srgb, var(--lg-teal) 13%, #eef4f4); --dc-w: clamp(11.5rem, 60vw, 15rem); --dc-h: 23rem; --dc-gap: 1rem;
          position: relative; background: var(--dc-bg); padding: clamp(3.5rem, 7vw, 5.5rem) 0 clamp(3rem, 6vw, 4.5rem); overflow: hidden; }
    @media (min-width: 768px)  { .dc { --dc-w: clamp(14rem, 20vw, 17rem); --dc-h: 28rem; --dc-gap: 1.25rem; } }
    @media (min-width: 1280px) { .dc { --dc-w: 17.5rem; --dc-h: 31rem; } }
    .dc-head { position: relative; z-index: 3; text-align: center; padding: 0 1rem; }
    .dc-stage { position: relative; height: var(--dc-h); margin-top: clamp(1.8rem, 4vw, 2.75rem); perspective: 1500px; perspective-origin: 50% 50%;
                touch-action: pan-y; user-select: none; -webkit-user-select: none; cursor: grab; }
    .dc-stage.is-drag { cursor: grabbing; }
    /* the section colour curves over the top and bottom of the strip */
    .dc-stage::before, .dc-stage::after { content: ''; position: absolute; left: -15%; right: -15%; height: 22%; z-index: 4; background: var(--dc-bg); pointer-events: none; }
    .dc-stage::before { top: -14%; border-radius: 0 0 50% 50% / 0 0 100% 100%; }
    .dc-stage::after  { bottom: -14%; border-radius: 50% 50% 0 0 / 100% 100% 0 0; }
    .dc-track { position: absolute; inset: 0; transform-style: preserve-3d; }
    .dc-card { position: absolute; top: 0; left: 50%; width: var(--dc-w); height: 100%; margin-left: calc(var(--dc-w) / -2);
               border-radius: .9rem; overflow: hidden; color: #fff; text-decoration: none; isolation: isolate; backface-visibility: hidden;
               transition: transform .9s cubic-bezier(.22,.8,.25,1), opacity .6s ease, filter .6s ease; will-change: transform; -webkit-user-drag: none; }
    .dc-card.no-anim { transition: none; }
    .dc-card img { position: absolute; inset: 0; z-index: -2; width: 100%; height: 100%; object-fit: cover; pointer-events: none; transition: transform 1.2s ease; }
    .dc-card::after { content: ''; position: absolute; inset: 0; z-index: -1; background: linear-gradient(to top, rgba(var(--lg-teal-rgb),.85) 0%, rgba(var(--lg-teal-rgb),.15) 38%, transparent 60%); }
    .dc-card.is-center img { transform: scale(1.05); }
    .dc-card:not(.is-center) { filter: saturate(.85) brightness(.92); }
    .dc-label { position: absolute; left: 0; right: 0; bottom: calc(var(--dc-h) * .13); padding: 0 1rem; text-align: center; }
    .dc-label b { display: block; font-family: 'Gloock', Georgia, serif; font-weight: 400; font-size: 1.35rem; line-height: 1.15; text-shadow: 0 2px 12px rgba(0,0,0,.25); }
    .dc-label small { display: block; max-height: 0; margin-top: .3rem; overflow: hidden; opacity: 0; font-size: .78rem; color: rgba(255,255,255,.88); transition: max-height .5s ease, opacity .5s ease; }
    .dc-card.is-center .dc-label small { max-height: 3rem; opacity: 1; }
    .dc-count { display: inline-flex; margin-top: .55rem; padding: .2rem .65rem; border-radius: 99px; background: var(--lg-lime); color: var(--lg-teal); font-size: .7rem; font-weight: 700;
                opacity: 0; transform: translateY(6px); transition: opacity .5s ease, transform .5s ease; }
    .dc-card.is-center .dc-count { opacity: 1; transform: none; }
    .dc-arrow { position: absolute; top: 50%; z-index: 5; display: grid; place-items: center; width: 3rem; height: 3rem; margin-top: -1.5rem; border-radius: 99px; border: 0;
                background: rgba(20, 24, 28, .78); color: #fff; cursor: pointer; box-shadow: 0 10px 24px -10px rgba(0,0,0,.5); transition: background .2s, transform .2s; backdrop-filter: blur(4px); }
    .dc-arrow:hover { background: var(--lg-teal); transform: scale(1.06); }
    .dc-arrow:focus-visible { outline: 3px solid var(--lg-lime); outline-offset: 2px; }
    .dc-arrow svg { width: 1.15rem; height: 1.15rem; }
    .dc-prev { left: calc(50% - var(--dc-w) / 2 - 1.5rem); }
    .dc-next { right: calc(50% - var(--dc-w) / 2 - 1.5rem); }
    .dc-dots { position: relative; z-index: 5; display: flex; justify-content: center; gap: .45rem; margin-top: 1.4rem; }
    .dc-dots button { width: .55rem; height: .55rem; padding: 0; border: 0; border-radius: 99px; background: rgba(var(--lg-teal-rgb), .25); cursor: pointer; transition: width .3s ease, background .3s ease; }
    .dc-dots button.is-on { width: 1.6rem; background: var(--lg-teal); }
    .dc-foot { position: relative; z-index: 5; margin-top: 1.8rem; text-align: center; }
    @media (prefers-reduced-motion: reduce) { .dc-card { transition: opacity .3s ease; } }
</style>
@endpush
@endonce

<div class="dc" id="{{ $uid }}" data-interval="{{ (int) $interval }}" data-real="{{ $items->count() }}" aria-roledescription="carousel" {{ $attributes }}>
    <div class="dc-head" data-reveal>{{ $head ?? '' }}</div>

    <div class="dc-stage" data-dc-stage>
        <div class="dc-track" data-dc-track>
            @foreach ($loopItems as $i => $d)
                <a href="{{ route('destinations.show', $d->slug) }}" class="dc-card" data-dc-card data-real-index="{{ $i % $items->count() }}" draggable="false"
                   aria-roledescription="slide" aria-label="{{ $d->name }}" @if ($i >= $items->count()) aria-hidden="true" tabindex="-1" @endif>
                    <img src="{{ $d->image_url }}" alt="" loading="{{ $i < 5 ? 'eager' : 'lazy' }}" decoding="async" draggable="false"
                         onerror="this.onerror=null;this.src='{{ asset('images/harry-mit-gaesten.jpg') }}';">
                    <span class="dc-label">
                        <b>{{ $d->name }}</b>
                        @if ($d->tagline)<small>{{ $d->tagline }}</small>@endif
                        @if (! empty($d->tours_count))<span class="dc-count">{{ $d->tours_count }} {{ $d->tours_count === 1 ? 'Tour' : 'Touren' }}</span>@endif
                    </span>
                </a>
            @endforeach
        </div>
        <button type="button" class="dc-arrow dc-prev" data-dc-prev aria-label="Vorheriges Reiseziel"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M19 12H5M11 6l-6 6 6 6"/></svg></button>
        <button type="button" class="dc-arrow dc-next" data-dc-next aria-label="Nächstes Reiseziel"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></button>
    </div>

    @if ($items->count() > 1)
        <div class="dc-dots" role="tablist" aria-label="Reiseziele">
            @foreach ($items as $i => $d)
                <button type="button" role="tab" data-dc-dot="{{ $i }}" aria-label="{{ $d->name }}"></button>
            @endforeach
        </div>
    @endif

    @isset($foot)<div class="dc-foot">{{ $foot }}</div>@endisset
</div>

<script>
(function () {
    const root = document.getElementById(@json($uid));
    if (!root) return;
    const stage = root.querySelector('[data-dc-stage]');
    const cards = Array.from(root.querySelectorAll('[data-dc-card]'));
    const dots = Array.from(root.querySelectorAll('[data-dc-dot]'));
    const n = cards.length, real = +root.dataset.real, interval = +root.dataset.interval || 3000;
    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    let pos = 0;                 // fractional index of the card in the centre
    const lastD = new Array(n).fill(null);

    const wrap = d => { d = ((d % n) + n) % n; return d > n / 2 ? d - n : d; };

    function layout() {
        const w = cards[0].offsetWidth;
        const gap = parseFloat(getComputedStyle(root).getPropertyValue('--dc-gap')) * 16 || 16;
        const narrow = window.innerWidth < 768;
        const visible = narrow ? 1.8 : 3.2;
        const centre = Math.round(pos);
        // Cards sit on the inside of a cylinder (concave strip). Each card is placed
        // at an angle on the circle and turned to face the centre, so the gap between
        // neighbours follows the curve and stays even all the way out.
        const R = w * (narrow ? 2.6 : 3.1);          // radius: bigger = flatter curve
        const step = (w + gap) / R;                  // angle between card centres
        cards.forEach((card, i) => {
            const d = wrap(i - pos);
            const a = Math.abs(d);
            const theta = d * step;
            const x = R * Math.sin(theta);
            const z = R * (1 - Math.cos(theta));     // side cards come towards the viewer
            // a card jumping from one end to the other must not fly across the strip
            const jump = lastD[i] !== null && Math.abs(d - lastD[i]) > n / 2;
            card.classList.toggle('no-anim', jump || dragging);
            card.style.transform = `translateX(${x.toFixed(1)}px) translateZ(${z.toFixed(1)}px) rotateY(${(-theta * 180 / Math.PI).toFixed(2)}deg)`;
            card.style.opacity = a > visible ? 0 : 1;
            card.style.zIndex = String(100 - Math.round(a * 10));
            card.style.pointerEvents = a > visible ? 'none' : '';
            card.classList.toggle('is-center', wrap(i - centre) === 0);
            lastD[i] = d;
        });
        const realIdx = ((Math.round(pos) % real) + real) % real;
        dots.forEach((dot, i) => { dot.classList.toggle('is-on', i === realIdx); dot.setAttribute('aria-selected', i === realIdx); });
    }

    function go(to) { pos = to; layout(); }
    const next = () => go(Math.round(pos) + 1);
    const prev = () => go(Math.round(pos) - 1);

    /* autoplay every 3 s, paused while the visitor interacts or the tab is hidden */
    let timer = null, hold = false;
    const stop = () => { clearInterval(timer); timer = null; };
    const start = () => { stop(); if (!reduce && !hold && !document.hidden) timer = setInterval(next, interval); };
    root.addEventListener('mouseenter', () => { hold = true; stop(); });
    root.addEventListener('mouseleave', () => { hold = false; start(); });
    root.addEventListener('focusin', () => { hold = true; stop(); });
    root.addEventListener('focusout', () => { hold = false; start(); });
    document.addEventListener('visibilitychange', start);

    root.querySelector('[data-dc-next]').addEventListener('click', () => { next(); });
    root.querySelector('[data-dc-prev]').addEventListener('click', () => { prev(); });
    dots.forEach(dot => dot.addEventListener('click', () => {
        const target = +dot.dataset.dcDot, cur = Math.round(pos);
        const curReal = ((cur % real) + real) % real;
        let delta = target - curReal; if (delta > real / 2) delta -= real; if (delta < -real / 2) delta += real;
        go(cur + delta);
    }));
    root.addEventListener('keydown', e => {
        if (e.key === 'ArrowRight') { e.preventDefault(); next(); }
        if (e.key === 'ArrowLeft') { e.preventDefault(); prev(); }
    });

    /* a click on a side card brings it to the centre; the centre card opens its page */
    cards.forEach((card, i) => card.addEventListener('click', e => {
        if (moved) { e.preventDefault(); return; }
        const d = Math.round(wrap(i - pos));
        if (d !== 0) { e.preventDefault(); go(Math.round(pos) + d); }
    }));

    /* drag / swipe */
    let dragging = false, moved = false, startX = 0, startPos = 0;
    stage.addEventListener('pointerdown', e => {
        if (e.button !== 0 || e.target.closest('.dc-arrow')) return;
        dragging = true; moved = false; startX = e.clientX; startPos = pos; stop();
        stage.classList.add('is-drag');
    });
    window.addEventListener('pointermove', e => {
        if (!dragging) return;
        const dx = e.clientX - startX;
        if (Math.abs(dx) > 6) moved = true;
        if (moved) { pos = startPos - dx / (cards[0].offsetWidth * 1.05); layout(); }
    });
    window.addEventListener('pointerup', () => {
        if (!dragging) return;
        dragging = false; stage.classList.remove('is-drag');
        go(Math.round(pos));
        setTimeout(() => { moved = false; }, 0);
        if (!hold) start();
    });

    window.addEventListener('resize', layout);
    layout();
    // start sliding once the carousel is on screen
    if ('IntersectionObserver' in window) {
        new IntersectionObserver(es => es.forEach(en => { if (en.isIntersecting) start(); else stop(); }), { threshold: .25 }).observe(root);
    } else { start(); }
})();
</script>
@endif
