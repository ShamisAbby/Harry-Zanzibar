{{--
    Media Library picker – one modal for the whole admin.
    Opened by any [data-media-field] (see components/admin/media-field) or by
    script: window.zwMediaPicker.open({ multiple: true, onSelect: items => … }).
--}}
<div class="mp" id="zw-media-picker" hidden role="dialog" aria-modal="true" aria-labelledby="mp-title">
    <div class="mp-backdrop" data-mp-close></div>
    <div class="mp-panel">
        <div class="mp-head">
            <div>
                <h3 id="mp-title" class="text-base font-bold text-slate-800">Media Library</h3>
                <p class="text-xs text-slate-400" data-mp-hint>Click an image to select it.</p>
            </div>
            <button type="button" class="zw-icon-btn" style="width:2.3rem;height:2.3rem;" data-mp-close aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="mp-tools">
            <div class="zw-search" style="width:auto; flex:1; max-width:22rem;">
                <i class="fa-solid fa-magnifying-glass text-sm"></i>
                <input type="search" placeholder="Search images…" data-mp-search aria-label="Search images">
            </div>
            <label class="mf-btn mf-btn-primary" style="cursor:pointer;">
                <i class="fa-solid fa-cloud-arrow-up"></i> <span data-mp-upload-label>Upload new</span>
                <input type="file" accept="image/*" multiple class="hidden" data-mp-upload>
            </label>
        </div>
        <div class="mp-body" data-mp-body>
            <div class="mp-grid" data-mp-grid></div>
            <div class="mp-empty hidden" data-mp-empty><i class="fa-regular fa-image mb-2 block text-3xl"></i>No images found. Upload one to get started.</div>
            <div class="py-4 text-center"><button type="button" class="mf-btn hidden" data-mp-more>Load more</button></div>
        </div>
        <div class="mp-foot">
            <span class="text-sm text-slate-500" data-mp-count>Nothing selected</span>
            <div class="flex gap-2">
                <button type="button" class="mf-btn" data-mp-close>Cancel</button>
                <button type="button" class="rounded-lg bg-[var(--zanzibar-primary)] px-5 text-sm font-semibold text-white disabled:opacity-40" style="height:2.4rem;" data-mp-confirm disabled>Use image</button>
            </div>
        </div>
    </div>
</div>

<style>
        .mf-row { display: flex; flex-wrap: wrap; align-items: center; gap: 1rem; }
        .mf-preview { flex: none; width: 9.5rem; height: 6.5rem; overflow: hidden; border-radius: .8rem; border: 1px solid var(--zw-line); background: #f7fafe; }
        .mf-preview img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .mf-preview.is-empty span { display: flex; width: 100%; height: 100%; align-items: center; justify-content: center; color: #b6c4d4; font-size: 1.6rem; }
        .mf-btn { display: inline-flex; align-items: center; gap: .45rem; height: 2.4rem; padding: 0 .9rem; border-radius: .65rem; border: 1px solid #dbe5f0; background: #fff;
                  font-size: .82rem; font-weight: 600; color: #475569; cursor: pointer; transition: all .15s ease; }
        .mf-btn:hover { border-color: var(--zw-blue); color: var(--zw-blue-dark); }
        .mf-btn-primary { background: var(--zw-blue-soft); border-color: transparent; color: var(--zw-blue-dark); }
        .mf-btn-primary:hover { background: var(--zw-blue-mid); }
        .mf-btn-ghost { border-color: transparent; color: #94a3b8; }
        .mf-btn.hidden { display: none; }
        .mf-list { display: flex; flex-wrap: wrap; gap: .6rem; }
        .mf-list:empty { display: none; }
        .mf-chip { position: relative; width: 6.5rem; height: 4.6rem; border-radius: .6rem; overflow: hidden; border: 2px solid var(--zw-blue); }
        .mf-chip img { width: 100%; height: 100%; object-fit: cover; }
        .mf-chip button { position: absolute; top: .2rem; right: .2rem; display: flex; width: 1.3rem; height: 1.3rem; align-items: center; justify-content: center;
                          border-radius: 9999px; background: rgba(15,23,42,.75); color: #fff; font-size: .65rem; }
        .mf-chip small { position: absolute; left: 0; right: 0; bottom: 0; padding: .1rem .3rem; background: rgba(15,23,42,.6); color: #fff; font-size: .6rem; }
        [data-theme="dark"] .mf-btn { background: #182236; border-color: #2a3954; color: #cbd5e1; }
        [data-theme="dark"] .mf-btn-primary { background: #14263f; color: #9fd2ff; }
        [data-theme="dark"] .mf-preview { background: #0f1828; }
    
    .mp[hidden] { display: none; }
    .mp { position: fixed; inset: 0; z-index: 90; display: flex; align-items: center; justify-content: center; padding: 1rem; }
    .mp-backdrop { position: absolute; inset: 0; background: rgba(15,23,42,.45); backdrop-filter: blur(3px); }
    .mp-panel { position: relative; display: flex; flex-direction: column; width: min(64rem, 100%); max-height: min(46rem, calc(100vh - 2rem)); border-radius: 1.2rem; background: #fff; box-shadow: 0 30px 70px -20px rgba(15,23,42,.5); overflow: hidden; }
    .mp-head, .mp-foot { display: flex; align-items: center; justify-content: space-between; gap: 1rem; padding: 1rem 1.25rem; }
    .mp-head { border-bottom: 1px solid var(--zw-line); }
    .mp-foot { border-top: 1px solid var(--zw-line); }
    .mp-tools { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: .75rem; padding: .9rem 1.25rem; }
    .mp-body { flex: 1; overflow-y: auto; padding: 0 1.25rem; }
    .mp-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .8rem; }
    @media (min-width: 640px) { .mp-grid { grid-template-columns: repeat(4, minmax(0, 1fr)); } }
    @media (min-width: 1024px) { .mp-grid { grid-template-columns: repeat(5, minmax(0, 1fr)); } }
    .mp-item { position: relative; display: block; width: 100%; padding: 0; overflow: hidden; border-radius: .8rem; border: 2px solid transparent; background: #f1f5f9; text-align: left; cursor: pointer; transition: border-color .15s ease, transform .15s ease; }
    .mp-item:hover { transform: translateY(-2px); }
    .mp-item img { display: block; width: 100%; aspect-ratio: 1; object-fit: cover; }
    .mp-item .mp-cap { display: block; padding: .35rem .5rem; font-size: .68rem; color: #475569; background: #fff; overflow: hidden; white-space: nowrap; text-overflow: ellipsis; }
    .mp-item .mp-tick { position: absolute; top: .4rem; right: .4rem; display: none; width: 1.6rem; height: 1.6rem; align-items: center; justify-content: center; border-radius: 9999px; background: var(--zw-blue); color: #fff; font-size: .7rem; font-weight: 700; }
    .mp-item.is-on { border-color: var(--zw-blue); box-shadow: 0 0 0 3px rgba(59,157,243,.25); }
    .mp-item.is-on .mp-tick { display: flex; }
    .mp-empty { padding: 3rem 1rem; text-align: center; color: #94a3b8; font-size: .9rem; }
    [data-theme="dark"] .mp-panel { background: #131c2e; }
    [data-theme="dark"] .mp-item { background: #0f1828; }
    [data-theme="dark"] .mp-item .mp-cap { background: #182236; color: #cbd5e1; }
</style>

<script>
(function () {
    const root = document.getElementById('zw-media-picker');
    if (!root) return;
    const csrf = @json(csrf_token());
    const browseUrl = @json(route('admin.media.browse'));
    const uploadUrl = @json(route('admin.media.upload'));
    const q = s => root.querySelector(s);
    const grid = q('[data-mp-grid]'), more = q('[data-mp-more]'), empty = q('[data-mp-empty]');
    const confirmBtn = q('[data-mp-confirm]'), count = q('[data-mp-count]'), search = q('[data-mp-search]');
    const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

    let opts = {}, page = 1, items = new Map(), selected = [], loading = false, timer;

    function render(list, prepend) {
        const html = list.map(m => {
            items.set(String(m.id), m);
            const on = selected.includes(String(m.id));
            return `<button type="button" class="mp-item ${on ? 'is-on' : ''}" data-id="${m.id}" title="${esc(m.name)}${m.dimensions ? ' · ' + esc(m.dimensions) : ''}">
                <img src="${esc(m.url)}" alt="" loading="lazy"><span class="mp-tick">${on ? (opts.multiple ? selected.indexOf(String(m.id)) + 1 : '✓') : ''}</span>
                <span class="mp-cap">${esc(m.name)}</span></button>`;
        }).join('');
        grid.insertAdjacentHTML(prepend ? 'afterbegin' : 'beforeend', html);
        empty.classList.toggle('hidden', grid.children.length > 0);
    }

    async function load(reset) {
        if (loading) return; loading = true;
        if (reset) { page = 1; grid.innerHTML = ''; }
        try {
            const url = new URL(browseUrl, location.href);
            url.searchParams.set('page', page);
            if (search.value.trim()) url.searchParams.set('search', search.value.trim());
            const res = await fetch(url, { headers: { Accept: 'application/json' } });
            const json = await res.json();
            render(json.data || []);
            more.classList.toggle('hidden', !json.next_page);
            page = json.next_page || page;
        } catch (e) { showToast('Could not load the media library.', 'error'); }
        loading = false;
    }

    function sync() {
        grid.querySelectorAll('.mp-item').forEach(el => {
            const i = selected.indexOf(el.dataset.id);
            el.classList.toggle('is-on', i > -1);
            el.querySelector('.mp-tick').textContent = i > -1 ? (opts.multiple ? i + 1 : '✓') : '';
        });
        confirmBtn.disabled = !selected.length;
        count.textContent = selected.length ? selected.length + ' selected' : 'Nothing selected';
        confirmBtn.textContent = opts.multiple ? (selected.length > 1 ? 'Add ' + selected.length + ' images' : 'Add image') : 'Use image';
    }

    grid.addEventListener('click', e => {
        const el = e.target.closest('.mp-item'); if (!el) return;
        const id = el.dataset.id;
        if (opts.multiple) {
            selected = selected.includes(id) ? selected.filter(x => x !== id) : [...selected, id];
        } else {
            selected = selected[0] === id ? [] : [id];
        }
        sync();
    });
    grid.addEventListener('dblclick', e => { if (!opts.multiple && e.target.closest('.mp-item')) finish(); });
    more.addEventListener('click', () => load(false));
    search.addEventListener('input', () => { clearTimeout(timer); timer = setTimeout(() => load(true), 300); });

    q('[data-mp-upload]').addEventListener('change', async e => {
        const files = Array.from(e.target.files || []); if (!files.length) return;
        const label = q('[data-mp-upload-label]'); label.textContent = 'Uploading…';
        const fd = new FormData(); files.forEach(f => fd.append('files[]', f));
        try {
            const res = await fetch(uploadUrl, { method: 'POST', body: fd, headers: { 'X-CSRF-TOKEN': csrf, Accept: 'application/json' } });
            const json = await res.json();
            if (!res.ok) throw new Error(Object.values(json.errors || {}).flat()[0] || json.message);
            const uploaded = (json.files || []).filter(f => f.is_image);
            render(uploaded, true);
            uploaded.forEach(f => { const id = String(f.id); if (opts.multiple) { if (!selected.includes(id)) selected.push(id); } else selected = [id]; });
            sync();
            showToast(uploaded.length + ' image' + (uploaded.length === 1 ? '' : 's') + ' uploaded to the library.', 'success');
        } catch (err) { showToast(esc(err.message || 'Upload failed.'), 'error'); }
        label.textContent = 'Upload new'; e.target.value = '';
    });

    function finish() {
        const picked = selected.map(id => items.get(id)).filter(Boolean);
        close();
        if (picked.length && typeof opts.onSelect === 'function') opts.onSelect(picked);
    }
    confirmBtn.addEventListener('click', finish);
    root.querySelectorAll('[data-mp-close]').forEach(b => b.addEventListener('click', close));
    document.addEventListener('keydown', e => { if (e.key === 'Escape' && !root.hidden) close(); });

    function open(o) {
        opts = o || {}; selected = []; items = new Map(); search.value = '';
        q('[data-mp-hint]').textContent = opts.multiple ? 'Click images to select several – the number shows the order.' : 'Click an image to select it (double-click to use it right away).';
        root.hidden = false; document.body.style.overflow = 'hidden';
        sync(); load(true);
        setTimeout(() => search.focus(), 50);
    }
    function close() { root.hidden = true; document.body.style.overflow = ''; }

    window.zwMediaPicker = { open };

    /* ── Wire up every media field (data-media-field) on the page ───── */
    document.querySelectorAll('[data-media-field]').forEach(field => {
        const multiple = field.hasAttribute('data-multiple');
        const name = field.dataset.name;
        const file = field.querySelector('[data-mf-file]');
        const status = field.querySelector('[data-mf-status]');

        if (!multiple) {
            const preview = field.querySelector('[data-mf-preview]');
            const value = field.querySelector('[data-mf-value]');
            const reset = field.querySelector('[data-mf-reset]');
            const original = field.querySelector('[data-mf-original]').innerHTML;
            const originalStatus = status.textContent;
            const show = (src, text) => { preview.classList.remove('is-empty'); preview.innerHTML = `<img src="${esc(src)}" alt="">`; status.textContent = text; reset.classList.remove('hidden'); };

            field.querySelector('[data-mf-pick]').addEventListener('click', () => open({
                multiple: false,
                onSelect: ([m]) => { value.value = m.id; file.value = ''; show(m.url, 'Selected from library: ' + m.name); field.dispatchEvent(new Event('change', { bubbles: true })); },
            }));
            file.addEventListener('change', () => {
                const f = file.files[0]; if (!f) return;
                value.value = ''; show(URL.createObjectURL(f), 'New upload: ' + f.name + ' (saved to the library when you save)');
            });
            reset.addEventListener('click', () => {
                value.value = ''; file.value = ''; preview.innerHTML = original; field.dispatchEvent(new Event('change', { bubbles: true }));
                preview.classList.toggle('is-empty', !preview.querySelector('img'));
                status.textContent = originalStatus; reset.classList.add('hidden');
            });
        } else {
            const list = field.querySelector('[data-mf-list]');
            const addChip = (src, label, hiddenId) => {
                const chip = document.createElement('div');
                chip.className = 'mf-chip';
                chip.innerHTML = `<img src="${esc(src)}" alt=""><small>${esc(label)}</small>` + (hiddenId ? `<input type="hidden" name="${esc(name)}_media[]" value="${esc(hiddenId)}"><button type="button" aria-label="Remove">✕</button>` : '');
                chip.querySelector('button')?.addEventListener('click', () => chip.remove());
                list.appendChild(chip);
            };
            field.querySelector('[data-mf-pick]').addEventListener('click', () => open({
                multiple: true,
                onSelect: picked => picked.forEach(m => addChip(m.url, 'Library', m.id)),
            }));
            file.addEventListener('change', () => {
                list.querySelectorAll('.mf-chip.is-upload').forEach(c => c.remove());
                Array.from(file.files).forEach(f => { addChip(URL.createObjectURL(f), 'New upload'); list.lastChild.classList.add('is-upload'); });
            });
        }
    });
})();
</script>
