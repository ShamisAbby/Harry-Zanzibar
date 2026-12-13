@extends('layouts.admin')

@section('title', 'Gallery')
@section('page-title', 'Gallery')

@section('content')
<style>
    .ga-bar { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: .75rem; margin-bottom: 1.25rem; }
    .ga-note { display: flex; gap: .65rem; margin-bottom: 1.25rem; padding: .85rem 1rem; border-radius: .9rem; background: var(--zw-blue-soft); font-size: .84rem; color: #334155; }
    .ga-note i { margin-top: .15rem; color: var(--zw-blue-dark); }
    .ga-grid { display: grid; gap: 1rem; grid-template-columns: repeat(auto-fill, minmax(13.5rem, 1fr)); align-items: start; }
    .ga-card { position: relative; display: flex; flex-direction: column; border-radius: 1rem; background: #fff; border: 1px solid var(--zw-line); overflow: hidden; transition: box-shadow .2s, transform .2s, opacity .2s; }
    .ga-card:hover { box-shadow: 0 18px 36px -24px rgba(15,23,42,.45); }
    .ga-card.is-drag { opacity: .4; }
    .ga-card.is-over { outline: 3px dashed var(--zw-blue); outline-offset: 2px; }
    .ga-thumb { position: relative; aspect-ratio: 4 / 3; overflow: hidden; background: #eef4fb; cursor: grab; }
    .ga-thumb img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; pointer-events: none; }
    .ga-thumb .ga-no { position: absolute; top: .55rem; left: .55rem; display: grid; place-items: center; min-width: 1.75rem; height: 1.75rem; padding: 0 .4rem; border-radius: 99px;
                       background: rgba(15,23,42,.7); color: #fff; font-size: .72rem; font-weight: 700; }
    .ga-thumb .ga-missing { position: absolute; inset: 0; display: grid; place-items: center; background: #fef2f2; color: #b91c1c; font-size: .8rem; font-weight: 600; }
    .ga-tools { position: absolute; top: .45rem; right: .45rem; display: flex; gap: .3rem; opacity: 0; transition: opacity .15s; }
    .ga-card:hover .ga-tools, .ga-card:focus-within .ga-tools { opacity: 1; }
    @media (hover: none) { .ga-tools { opacity: 1; } }
    .ga-tool { display: grid; place-items: center; width: 2rem; height: 2rem; border-radius: 99px; background: rgba(255,255,255,.95); color: #334155; font-size: .75rem; box-shadow: 0 4px 12px -4px rgba(0,0,0,.3); }
    .ga-tool:hover { background: #fff; color: #0f172a; }
    .ga-tool.is-danger:hover { color: #dc2626; }
    .ga-tool[disabled] { opacity: .35; pointer-events: none; }
    .ga-body { display: grid; gap: .5rem; padding: .7rem; }
    .ga-body input, .ga-body select { width: 100%; height: 2.3rem; padding: 0 .65rem; border: 1px solid #dbe5f0; border-radius: .6rem; background: #fbfdff; font-size: .8rem; color: #0f172a; }
    .ga-body input:focus, .ga-body select:focus { outline: none; border-color: var(--zw-blue); box-shadow: 0 0 0 3px rgba(59,157,243,.14); }
    .ga-add { align-self: stretch; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: .6rem; min-height: 15rem; border: 2px dashed #c9d8ea; border-radius: 1rem;
              color: var(--zw-blue-dark); font-size: .88rem; font-weight: 700; transition: background .15s, border-color .15s; }
    .ga-add:hover { background: var(--zw-blue-soft); border-color: var(--zw-blue); }
    .ga-add i { font-size: 1.6rem; }
    .ga-empty { grid-column: 1 / -1; padding: 3rem 1rem; text-align: center; color: #94a3b8; }
    [data-theme="dark"] .ga-card { background: #131c2e; border-color: #23314a; }
    [data-theme="dark"] .ga-body input, [data-theme="dark"] .ga-body select { background: #0f172a; border-color: #23314a; color: #e2e8f0; }
</style>

@include('admin.partials.section-editor-styles')

<form method="POST" action="{{ route('admin.gallery.save') }}" id="ga-form">
    @csrf
    @method('PUT')

    @unless ($isCustom)
        <p class="ga-note"><i class="fa-solid fa-circle-info"></i><span>These are the photos the gallery shows right now (taken automatically from your tours). Add, remove or reorder them and click <b>Save gallery</b> – from then on the website shows exactly this list.</span></p>
    @endunless

    <div class="ga-bar">
        <p class="text-sm text-slate-500"><b class="text-slate-800" id="ga-count">{{ $items->count() }}</b> photos · drag to reorder · the first photos appear at the top of the page</p>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('gallery') }}" target="_blank" rel="noopener" class="st-btn st-btn-ghost border border-slate-200 bg-white"><i class="fa-solid fa-arrow-up-right-from-square"></i> View gallery</a>
            <button type="button" class="st-btn st-btn-primary" data-ga-add><i class="fa-solid fa-plus"></i> Add photos</button>
        </div>
    </div>

    <div class="ga-grid" id="ga-grid">
        @foreach ($items as $i => $item)
            @include('admin.gallery._card', ['i' => $i, 'item' => $item])
        @endforeach
        <button type="button" class="ga-add" data-ga-add id="ga-add-tile"><i class="fa-regular fa-images"></i> Add photos<span class="text-xs font-medium text-slate-400">from the Media Library or upload</span></button>
    </div>

    <template id="ga-tpl">
        @include('admin.gallery._card', ['i' => '__I__', 'item' => ['path' => '', 'url' => '', 'caption' => '', 'tour_id' => null, 'missing' => false]])
    </template>

    <div class="st-save" id="st-save">
        <p class="st-save-msg"><i class="fa-solid fa-circle-check" id="st-save-ico"></i><span id="st-save-text">{{ $isCustom ? 'All changes saved' : 'Not saved yet – the website uses the automatic list' }}</span></p>
        <button type="submit" class="st-btn st-btn-primary ml-auto"><i class="fa-solid fa-floppy-disk"></i> Save gallery</button>
    </div>
</form>

<script>
(function () {
    const form = document.getElementById('ga-form'), grid = document.getElementById('ga-grid');
    const tpl = document.getElementById('ga-tpl'), addTile = document.getElementById('ga-add-tile');
    let initial = null, submitting = false;
    const cards = () => [...grid.querySelectorAll('[data-ga-card]')];

    function renumber() {
        const list = cards();
        list.forEach((c, i) => {
            c.querySelector('.ga-no').textContent = i + 1;
            c.querySelectorAll('[name]').forEach(el => { el.name = el.name.replace(/items\[[^\]]*\]/, 'items[' + i + ']'); });
            c.querySelector('[data-up]').disabled = i === 0;
            c.querySelector('[data-down]').disabled = i === list.length - 1;
        });
        document.getElementById('ga-count').textContent = list.length;
        dirty();
    }

    function addPhotos(picked) {
        const have = new Set(cards().map(c => c.querySelector('[name$="[path]"]').value));
        picked.forEach(m => {
            if (!m.path || have.has(m.path)) return;
            const wrap = document.createElement('div'); wrap.innerHTML = tpl.innerHTML.trim();
            const card = wrap.firstElementChild;
            card.querySelector('img').src = m.url;
            card.querySelector('[name$="[path]"]').value = m.path;
            addTile.before(card);
            have.add(m.path);
        });
        renumber();
    }
    document.querySelectorAll('[data-ga-add]').forEach(b => b.addEventListener('click', () => {
        window.zwMediaPicker.open({ multiple: true, onSelect: addPhotos });
    }));

    grid.addEventListener('click', e => {
        const card = e.target.closest('[data-ga-card]'); if (!card) return;
        if (e.target.closest('[data-del]')) { card.remove(); renumber(); }
        else if (e.target.closest('[data-up]') && card.previousElementSibling) { card.previousElementSibling.before(card); renumber(); }
        else if (e.target.closest('[data-down]')) { const n = card.nextElementSibling; if (n && n !== addTile) { n.after(card); renumber(); } }
    });

    /* drag & drop reorder (desktop) */
    let dragged = null;
    grid.addEventListener('dragstart', e => { dragged = e.target.closest('[data-ga-card]'); if (!dragged) return; dragged.classList.add('is-drag'); e.dataTransfer.effectAllowed = 'move'; });
    grid.addEventListener('dragend', () => { dragged?.classList.remove('is-drag'); cards().forEach(c => c.classList.remove('is-over')); dragged = null; renumber(); });
    grid.addEventListener('dragover', e => {
        const over = e.target.closest('[data-ga-card]'); if (!dragged || !over || over === dragged) return;
        e.preventDefault();
        cards().forEach(c => c.classList.toggle('is-over', c === over));
        const r = over.getBoundingClientRect();
        (e.clientX - r.left < r.width / 2) ? over.before(dragged) : over.after(dragged);
    });
    grid.addEventListener('drop', e => e.preventDefault());

    /* unsaved changes */
    const isCustom = @json($isCustom);
    const snapshot = () => [...new FormData(form).entries()].filter(([k]) => k.startsWith('items')).map(([k, v]) => k + '=' + v).join('&');
    function dirty() {
        if (initial === null) return;
        const changed = snapshot() !== initial;
        document.getElementById('st-save').classList.toggle('is-dirty', changed || !isCustom);
        document.getElementById('st-save-text').textContent = changed ? 'You have unsaved changes' : (isCustom ? 'All changes saved' : 'Not saved yet – the website uses the automatic list');
        document.getElementById('st-save-ico').className = changed || !isCustom ? 'fa-solid fa-circle-exclamation' : 'fa-solid fa-circle-check';
    }
    form.addEventListener('input', dirty); form.addEventListener('change', dirty);
    form.addEventListener('submit', () => { submitting = true; });
    window.addEventListener('beforeunload', e => { if (!submitting && snapshot() !== initial) { e.preventDefault(); e.returnValue = ''; } });
    initial = snapshot();
    renumber();
})();
</script>
@endsection
