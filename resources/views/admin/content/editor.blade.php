@extends('layouts.admin')

@section('title', $pageTitle)
@section('page-title', 'Site Content · '.$pageTitle)

@php
    $firstTab = array_key_first($schema);
    // Defaults for "is this image customised?" checks and placeholders
    $defaultOf = function (array $field, $i = null, $k = null) {
        if ($i === null) return $field['default'] ?? '';
        return $field['default'][$i][$k] ?? '';
    };
@endphp

@section('content')
@include('admin.partials.section-editor-styles')
<style>
    .hc-textarea { height: auto; min-height: 2.85rem; padding-top: .7rem; padding-bottom: .7rem; line-height: 1.55; resize: vertical; }
    .hc-note { display: flex; gap: .65rem; margin-bottom: 1.25rem; padding: .8rem 1rem; border-radius: .9rem; background: var(--zw-blue-soft); font-size: .8rem; color: #334155; }
    .hc-note i { margin-top: .15rem; color: var(--zw-blue-dark); }
    .hc-note a { font-weight: 700; color: var(--zw-blue-dark); text-decoration: underline; text-underline-offset: 3px; }
    .hc-block { grid-column: 1 / -1; margin-top: .4rem; }
    .hc-block-head { display: flex; align-items: center; justify-content: space-between; gap: 1rem; margin-bottom: .75rem; }
    .hc-block-head h3 { font-size: .72rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: #94a3b8; }
    .hc-items { display: grid; gap: .85rem; grid-template-columns: minmax(0, 1fr); }
    @media (min-width: 1280px) { .hc-items.is-cols { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    .hc-item { border: 1px solid var(--zw-line); border-radius: 1rem; background: #fbfdff; }
    .hc-item-head { display: flex; align-items: center; gap: .5rem; padding: .6rem .6rem .6rem 1rem; border-bottom: 1px solid var(--zw-line); }
    .hc-item-head b { flex: 1; min-width: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; font-size: .8rem; color: #0f172a; }
    .hc-item-head b span { color: #94a3b8; font-weight: 600; }
    .hc-item-body { padding: 1rem; }
    .hc-mini { display: grid; place-items: center; width: 2rem; height: 2rem; border-radius: .6rem; color: #64748b; font-size: .8rem; }
    .hc-mini:hover { background: #eef4fb; color: #0f172a; }
    .hc-mini.is-danger:hover { background: #fef2f2; color: #dc2626; }
    .hc-add { display: flex; align-items: center; justify-content: center; gap: .5rem; width: 100%; margin-top: .85rem; padding: .8rem; border: 1.5px dashed #c9d8ea; border-radius: 1rem;
              font-size: .82rem; font-weight: 700; color: var(--zw-blue-dark); transition: background .15s, border-color .15s; }
    .hc-add:hover { background: var(--zw-blue-soft); border-color: var(--zw-blue); }
    .hc-add[disabled] { opacity: .45; pointer-events: none; }
    .hc-item .mf-preview { width: 6.5rem; height: 4.6rem; }
    /* logo fields: show the whole logo, white logos on a dark tile */
    .hc-preview-logo .mf-preview, .hc-preview-logo-dark .mf-preview { width: 9rem; padding: .5rem; background: #f8fafc; }
    .hc-preview-logo .mf-preview img, .hc-preview-logo-dark .mf-preview img { object-fit: contain; }
    .hc-preview-logo-dark .mf-preview { background: #0d3a48; }
    [data-theme="dark"] .hc-item { background: #0f172a; border-color: #23314a; }
    [data-theme="dark"] .hc-item-head { border-color: #23314a; }
    [data-theme="dark"] .hc-item-head b, [data-theme="dark"] .hc-note { color: #e2e8f0; }
    [data-theme="dark"] .hc-note { background: #14263f; }
</style>

<form method="POST" action="{{ $action }}" id="st-form" enctype="multipart/form-data" novalidate>
    @csrf
    <input type="hidden" name="_tab" id="st-tab-input" value="{{ $firstTab }}">

    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-slate-500">{{ $intro }} Leave a text empty to use the original wording shown in grey.</p>
        <a href="{{ $previewUrl }}" target="_blank" rel="noopener" class="st-btn st-btn-ghost border border-slate-200 bg-white"><i class="fa-solid fa-arrow-up-right-from-square"></i> Open website</a>
    </div>

    <div class="st-shell">
        <nav class="st-nav" role="tablist" aria-label="{{ $pageTitle }} sections">
            @foreach ($schema as $sKey => $section)
                <button type="button" class="st-tab" role="tab" data-tab="{{ $sKey }}" aria-controls="panel-{{ $sKey }}">
                    <span class="st-tab-ico"><i class="{{ $section['icon'] }}"></i></span>
                    <span><b>{{ $section['title'] }}</b><small>{{ $section['desc'] }}</small></span>
                </button>
            @endforeach
        </nav>

        <div class="min-w-0">
            @foreach ($schema as $sKey => $section)
                <section class="st-panel" id="panel-{{ $sKey }}" data-panel="{{ $sKey }}" role="tabpanel">
                    <div class="st-head">
                        <span class="st-head-ico"><i class="{{ $section['icon'] }}"></i></span>
                        <div class="min-w-0"><h2>{{ $section['title'] }}</h2><p>{{ $section['desc'] }}</p></div>
                        <span class="st-badge ml-auto flex-none bg-slate-100 text-slate-500">{{ $loop->iteration }} / {{ $loop->count }}</span>
                    </div>
                    <div class="st-body">
                        @if (! empty($section['note']))
                            <p class="hc-note"><i class="fa-solid fa-circle-info"></i><span>{!! $section['note'] !!}</span></p>
                        @endif

                        <div class="st-grid st-grid-2">
                            @foreach ($section['fields'] as $fKey => $field)
                                @if ($field['type'] === 'group')
                                    {{-- fixed number of items --}}
                                    <div class="hc-block">
                                        <div class="hc-block-head"><h3>{{ $field['label'] }}</h3></div>
                                        <div class="hc-items is-cols">
                                            @foreach ($content[$sKey][$fKey] as $i => $item)
                                                <div class="hc-item">
                                                    <div class="hc-item-head"><b>{{ $field['item'] }} {{ $i + 1 }} <span>· {{ \Illuminate\Support\Str::limit($item['title'] ?? $item['label'] ?? '', 40) }}</span></b></div>
                                                    <div class="hc-item-body st-grid {{ count($field['fields']) > 2 ? '' : '' }}">
                                                        @foreach ($field['fields'] as $k => $sub)
                                                            @include('admin.content._field', [
                                                                'field' => $sub,
                                                                'name' => "c[$sKey][$fKey][$i][$k]",
                                                                'id' => "f-$sKey-$fKey-$i-$k",
                                                                'value' => old("c.$sKey.$fKey.$i.$k", $item[$k] ?? ''),
                                                                'default' => $defaultOf($field, $i, $k),
                                                                'imageInput' => $store::imageInput($sKey, $fKey, $i, $k),
                                                            ])
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @elseif ($field['type'] === 'repeater')
                                    {{-- items can be added, removed and reordered --}}
                                    <div class="hc-block" data-repeater data-min="{{ $field['min'] ?? 0 }}" data-max="{{ $field['max'] ?? 20 }}" data-item="{{ $field['item'] }}">
                                        <div class="hc-block-head">
                                            <h3>{{ $field['label'] }} <span data-rep-count class="ml-1 normal-case tracking-normal">({{ count($content[$sKey][$fKey]) }})</span></h3>
                                        </div>
                                        <div class="hc-items" data-rep-list>
                                            @foreach ($content[$sKey][$fKey] as $i => $item)
                                                @include('admin.content._repeater-item', ['index' => $i, 'item' => $item])
                                            @endforeach
                                        </div>
                                        <template data-rep-template>
                                            @include('admin.content._repeater-item', ['index' => '__I__', 'item' => []])
                                        </template>
                                        <button type="button" class="hc-add" data-rep-add><i class="fa-solid fa-plus"></i> Add {{ strtolower($field['item']) }}</button>
                                    </div>
                                @else
                                    @include('admin.content._field', [
                                        'field' => $field,
                                        'name' => "c[$sKey][$fKey]",
                                        'id' => "f-$sKey-$fKey",
                                        'value' => old("c.$sKey.$fKey", $content[$sKey][$fKey]),
                                        'default' => $defaultOf($field),
                                        'imageInput' => $store::imageInput($sKey, $fKey),
                                    ])
                                @endif
                            @endforeach
                        </div>
                    </div>
                </section>
            @endforeach

            <div class="st-save" id="st-save">
                <p class="st-save-msg"><i class="fa-solid fa-circle-check" id="st-save-ico"></i><span id="st-save-text">All changes saved</span></p>
                <button type="button" class="st-btn st-btn-ghost ml-auto" id="st-discard" disabled>Discard</button>
                <button type="submit" class="st-btn st-btn-primary"><i class="fa-solid fa-floppy-disk"></i> {{ $saveLabel }}</button>
            </div>
        </div>
    </div>
</form>

<script>
(function () {
    let initial = null, submitting = false;   // declared first: repeaters call dirty() while setting up
    const form = document.getElementById('st-form');
    const tabs = form.querySelectorAll('.st-tab');
    const panels = form.querySelectorAll('.st-panel');
    const tabInput = document.getElementById('st-tab-input');
    const valid = Object.fromEntries(Array.from(tabs).map(t => [t.dataset.tab, true]));
    const first = @json($firstTab);

    function show(name, push) {
        if (!valid[name]) name = first;
        tabs.forEach(t => { const on = t.dataset.tab === name; t.classList.toggle('is-active', on); t.setAttribute('aria-selected', on); });
        panels.forEach(p => p.classList.toggle('is-active', p.dataset.panel === name));
        tabInput.value = name;
        if (push) history.replaceState(null, '', '#' + name);
        form.querySelector('.st-tab.is-active')?.scrollIntoView({ block: 'nearest', inline: 'center' });
    }
    tabs.forEach(t => t.addEventListener('click', () => { show(t.dataset.tab, true); window.scrollTo({ top: 0, behavior: 'smooth' }); }));
    const errPanel = form.querySelector('.st-error')?.closest('.st-panel')?.dataset.panel;
    show(errPanel || location.hash.slice(1) || first, false);
    window.addEventListener('hashchange', () => show(location.hash.slice(1), false));

    /* ── repeaters (testimonials, FAQ) ── */
    form.querySelectorAll('[data-repeater]').forEach(rep => {
        const list = rep.querySelector('[data-rep-list]');
        const tpl = rep.querySelector('[data-rep-template]');
        const add = rep.querySelector('[data-rep-add]');
        const min = +rep.dataset.min, max = +rep.dataset.max;

        function renumber() {
            const items = list.querySelectorAll('[data-rep-item]');
            items.forEach((el, i) => {
                el.querySelector('[data-rep-no]').textContent = i + 1;
                el.querySelectorAll('[name]').forEach(f => { f.name = f.name.replace(/\]\[(\d+|__I__)\]\[/, '][' + i + ']['); });
                el.querySelectorAll('[id]').forEach(f => { f.id = f.id.replace(/-(\d+|__I__)-(\w+)$/, '-' + i + '-$2'); });
                el.querySelector('[data-rep-up]').disabled = i === 0;
                el.querySelector('[data-rep-down]').disabled = i === items.length - 1;
                el.querySelector('[data-rep-del]').disabled = items.length <= min;
            });
            add.disabled = items.length >= max;
            rep.querySelector('[data-rep-count]').textContent = '(' + items.length + ')';
            dirty();
        }
        add.addEventListener('click', () => {
            list.insertAdjacentHTML('beforeend', tpl.innerHTML);
            renumber();
            list.lastElementChild.querySelector('input, textarea')?.focus();
        });
        list.addEventListener('click', e => {
            const item = e.target.closest('[data-rep-item]'); if (!item) return;
            if (e.target.closest('[data-rep-del]')) { item.remove(); renumber(); }
            else if (e.target.closest('[data-rep-up]') && item.previousElementSibling) { item.previousElementSibling.before(item); renumber(); }
            else if (e.target.closest('[data-rep-down]') && item.nextElementSibling) { item.nextElementSibling.after(item); renumber(); }
        });
        list.addEventListener('input', e => {
            const item = e.target.closest('[data-rep-item]');
            const t = item?.querySelector('[data-rep-title]');
            const src = item?.querySelector('input[type=text], textarea');
            if (t && src) t.textContent = src.value ? '· ' + src.value.slice(0, 50) : '';
        });
        renumber();
    });

    /* ── unsaved-changes bar ── */
    const bar = document.getElementById('st-save');
    const discard = document.getElementById('st-discard');
    const snapshot = () => {
        const fd = new FormData(form); const parts = [];
        for (const [k, v] of fd.entries()) { if (k !== '_tab') parts.push(k + '=' + (v instanceof File ? v.name : v)); }
        return parts.join('&');
    };
    function dirty() {
        if (initial === null) return;
        const changed = snapshot() !== initial;
        bar.classList.toggle('is-dirty', changed);
        discard.disabled = !changed;
        document.getElementById('st-save-text').textContent = changed ? 'You have unsaved changes' : 'All changes saved';
        document.getElementById('st-save-ico').className = changed ? 'fa-solid fa-circle-exclamation' : 'fa-solid fa-circle-check';
    }
    initial = snapshot();
    form.addEventListener('input', dirty);
    form.addEventListener('change', dirty);
    discard.addEventListener('click', () => { submitting = true; location.reload(); });
    form.addEventListener('submit', () => { submitting = true; });
    window.addEventListener('beforeunload', e => { if (!submitting && snapshot() !== initial) { e.preventDefault(); e.returnValue = ''; } });
})();
</script>
@endsection
