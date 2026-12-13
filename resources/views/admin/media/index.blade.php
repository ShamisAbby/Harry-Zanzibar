@extends('layouts.admin')

@section('title', 'Media Library')
@section('page-title', 'Media Library')

@push('head')
<style>
    .ml-stats { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 1rem; margin-bottom: 1.25rem; }
    @media (min-width: 1024px) { .ml-stats { grid-template-columns: repeat(4, minmax(0, 1fr)); } }
    .ml-stat { display: flex; align-items: center; gap: .9rem; padding: 1rem 1.2rem; border-radius: 1.1rem; background: #fff; border: 1px solid var(--zw-line); box-shadow: 0 1px 2px rgba(15,23,42,.03); }
    .ml-stat i { display: flex; align-items: center; justify-content: center; width: 2.6rem; height: 2.6rem; border-radius: .8rem; background: var(--zw-blue-soft); color: var(--zw-blue); }
    .ml-stat b { display: block; font-size: 1.35rem; font-weight: 800; color: var(--zw-ink); line-height: 1.1; }
    .ml-stat span { font-size: .78rem; color: #64748b; }

    .ml-drop { display: none; margin-bottom: 1.25rem; padding: 2.2rem 1.5rem; border: 2px dashed #b9d6f2; border-radius: 1.1rem; background: #f7fbff; text-align: center; transition: all .2s ease; }
    .ml-drop.is-open { display: block; }
    .ml-drop.is-over { border-color: var(--zw-blue); background: var(--zw-blue-soft); }
    .ml-drop .ml-drop-ico { display: inline-flex; width: 3.4rem; height: 3.4rem; align-items: center; justify-content: center; border-radius: 1rem; background: #fff; color: var(--zw-blue); font-size: 1.3rem; box-shadow: 0 8px 20px -12px rgba(59,157,243,.6); }
    .ml-progress { max-width: 34rem; margin: 1rem auto 0; text-align: left; }
    .ml-progress-row { display: flex; align-items: center; gap: .75rem; padding: .45rem 0; font-size: .8rem; color: #475569; }
    .ml-bar { flex: 1; height: .4rem; border-radius: 9999px; background: #e2ecf7; overflow: hidden; }
    .ml-bar > span { display: block; height: 100%; width: 0; background: var(--zw-blue); transition: width .2s ease; }

    .ml-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 1rem; }
    @media (min-width: 640px) { .ml-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
    @media (min-width: 1024px) { .ml-grid { grid-template-columns: repeat(4, minmax(0, 1fr)); } }
    @media (min-width: 1440px) { .ml-grid { grid-template-columns: repeat(6, minmax(0, 1fr)); } }
    .ml-card { position: relative; overflow: hidden; border-radius: 1rem; border: 1px solid var(--zw-line); background: #fff; cursor: pointer; transition: transform .15s ease, box-shadow .15s ease, border-color .15s ease; }
    .ml-card:hover { transform: translateY(-2px); box-shadow: 0 14px 28px -18px rgba(15,23,42,.35); }
    .ml-card.is-active { border-color: var(--zw-blue); box-shadow: 0 0 0 3px rgba(59,157,243,.25); }
    .ml-thumb { position: relative; aspect-ratio: 1; background: repeating-conic-gradient(#f1f5f9 0 25%, #fff 0 50%) 0 0 / 18px 18px; }
    .ml-thumb img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .ml-thumb .ml-doc { position: absolute; inset: 0; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: .4rem; background: #f8fafc; color: #94a3b8; font-size: 2rem; }
    .ml-thumb .ml-doc small { font-size: .7rem; font-weight: 700; letter-spacing: .08em; }
    .ml-check { position: absolute; top: .55rem; left: .55rem; z-index: 2; display: flex; padding: .3rem; border-radius: .45rem; background: rgba(255,255,255,.92); opacity: 0; transition: opacity .15s ease; }
    .ml-card:hover .ml-check, .ml-check:has(input:checked), .ml-grid.has-selection .ml-check { opacity: 1; }
    .ml-badge { position: absolute; top: .55rem; right: .55rem; z-index: 2; padding: .15rem .5rem; border-radius: 9999px; font-size: .64rem; font-weight: 700; }
    .ml-badge.used { background: #dcfce7; color: #15803d; }
    .ml-badge.unused { background: rgba(255,255,255,.92); color: #64748b; }
    .ml-meta { padding: .6rem .75rem .7rem; }
    .ml-meta p { overflow: hidden; white-space: nowrap; text-overflow: ellipsis; }
    .ml-card.bd-selected { border-color: var(--zw-blue); }

    /* Details drawer */
    .ml-drawer { position: fixed; top: 0; right: 0; bottom: 0; z-index: 80; width: min(26rem, 100vw); display: flex; flex-direction: column; background: #fff;
                 box-shadow: -20px 0 50px -20px rgba(15,23,42,.35); transform: translateX(100%); transition: transform .25s ease; }
    .ml-drawer.is-open { transform: translateX(0); }
    .ml-drawer-preview { display: flex; align-items: center; justify-content: center; height: 15rem; background: repeating-conic-gradient(#f1f5f9 0 25%, #fff 0 50%) 0 0 / 20px 20px; }
    .ml-drawer-preview img { max-width: 100%; max-height: 100%; object-fit: contain; }
    .ml-dl { display: grid; grid-template-columns: auto 1fr; gap: .45rem 1rem; font-size: .82rem; }
    .ml-dl dt { color: #94a3b8; }
    .ml-dl dd { color: #334155; font-weight: 500; overflow-wrap: anywhere; }
    .ml-backdrop { position: fixed; inset: 0; z-index: 79; background: rgba(15,23,42,.25); display: none; }
    .ml-backdrop.is-open { display: block; }
    [data-theme="dark"] .ml-stat { background: #131c2e; }
    [data-theme="dark"] .ml-stat i { background: #14263f; }
    [data-theme="dark"] .ml-check { background: #0f1828; }
    [data-theme="dark"] .ml-card, [data-theme="dark"] .ml-drawer { background: #131c2e; }
    [data-theme="dark"] .ml-drop { background: #101a2c; border-color: #26324a; }
    [data-theme="dark"] .ml-thumb, [data-theme="dark"] .ml-drawer-preview { background: #0f1828; }
    [data-theme="dark"] .ml-dl dd { color: #e2e8f0; }
</style>
@endpush

@section('content')
@php
    $fmtBytes = function (int $b) { return $b >= 1073741824 ? round($b / 1073741824, 2).' GB' : ($b >= 1048576 ? round($b / 1048576, 1).' MB' : round($b / 1024).' KB'); };
@endphp

{{-- Stats --}}
<div class="ml-stats">
    <div class="ml-stat"><i class="fa-regular fa-folder-open"></i><div><b>{{ number_format($stats['total']) }}</b><span>Files</span></div></div>
    <div class="ml-stat"><i class="fa-regular fa-image"></i><div><b>{{ number_format($stats['images']) }}</b><span>Images</span></div></div>
    <div class="ml-stat"><i class="fa-solid fa-hard-drive"></i><div><b>{{ $fmtBytes($stats['size']) }}</b><span>Storage used</span></div></div>
    <a href="{{ route('admin.media.index', ['usage' => 'unused']) }}" class="ml-stat" style="text-decoration:none;"><i class="fa-solid fa-broom"></i><div><b>{{ number_format($stats['unused']) }}</b><span>Not used anywhere</span></div></a>
</div>

{{-- Toolbar --}}
<div class="mb-4 flex flex-wrap items-center justify-between gap-3">
    <form method="GET" class="flex flex-wrap gap-2">
        <input type="search" name="search" value="{{ request('search') }}" placeholder="Search by file name…" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <select name="type" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">All types</option>
            <option value="image" @selected(request('type') === 'image')>Images</option>
            <option value="document" @selected(request('type') === 'document')>Documents</option>
        </select>
        <select name="usage" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">Used &amp; unused</option>
            <option value="unused" @selected(request('usage') === 'unused')>Not used anywhere</option>
        </select>
        <select name="sort" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="newest" @selected(request('sort', 'newest') === 'newest')>Newest first</option>
            <option value="oldest" @selected(request('sort') === 'oldest')>Oldest first</option>
            <option value="name" @selected(request('sort') === 'name')>Name A–Z</option>
            <option value="largest" @selected(request('sort') === 'largest')>Largest first</option>
        </select>
        <button type="submit" class="rounded-lg bg-slate-200 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-300">Filter</button>
        @if (request()->hasAny(['search', 'type', 'usage', 'sort']))
            <a href="{{ route('admin.media.index') }}" class="self-center px-2 text-sm font-medium text-slate-500 hover:text-slate-700">Reset</a>
        @endif
    </form>

    <div class="flex items-center gap-2">
        <form method="POST" action="{{ route('admin.media.import') }}">
            @csrf
            <button type="submit" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-50" title="Add images already on the website (tours, blog, hero slides) to the library">
                <i class="fa-solid fa-arrows-rotate mr-1"></i> Find existing images
            </button>
        </form>
        <button type="button" id="ml-upload-btn" class="rounded-lg bg-[var(--zanzibar-primary)] px-4 py-2 text-sm font-semibold text-white hover:opacity-90">
            <i class="fa-solid fa-cloud-arrow-up mr-1"></i> Upload files
        </button>
    </div>
</div>

{{-- Drop zone --}}
<div id="ml-drop" class="ml-drop {{ $files->isEmpty() && ! request()->hasAny(['search', 'type', 'usage']) ? 'is-open' : '' }}">
    <span class="ml-drop-ico"><i class="fa-solid fa-cloud-arrow-up"></i></span>
    <p class="mt-3 text-sm font-semibold text-slate-700">Drag &amp; drop files here, or <button type="button" id="ml-browse" class="font-semibold text-[var(--zanzibar-primary)] underline underline-offset-2">browse your computer</button></p>
    <p class="mt-1 text-xs text-slate-400">JPG, PNG, WebP, GIF, SVG or PDF · up to 10 MB each · max 30 files at once</p>
    <input type="file" id="ml-file-input" multiple accept=".jpg,.jpeg,.png,.webp,.gif,.svg,.pdf" class="hidden">
    <div id="ml-progress" class="ml-progress"></div>
</div>

@include('admin.partials.bulk-delete', ['action' => route('admin.media.bulk-destroy'), 'noun' => 'files'])

{{-- Grid --}}
@if ($files->isNotEmpty())
    <label class="mb-3 inline-flex items-center gap-2 text-xs font-medium text-slate-500">
        <input type="checkbox" class="bd-check" data-bulk-all> Select all on this page
    </label>
@endif
<div class="ml-grid" id="ml-grid">
    @forelse ($files as $file)
        @php
            $uses = $usage[$file->file_path] ?? [];
            $dims = $file->dimensions;
            $payload = [
                'id' => $file->id, 'name' => $file->name, 'url' => $file->url, 'path' => $file->file_path,
                'is_image' => $file->is_image, 'type' => $file->mime_type, 'ext' => $file->extension,
                'size' => $file->formatted_size, 'dimensions' => $dims ? $dims[0].' × '.$dims[1].' px' : null,
                'uploaded' => $file->created_at?->locale('en')->isoFormat('D MMM YYYY, HH:mm'),
                'uses' => $uses,
                'update_url' => route('admin.media.update', $file), 'delete_url' => route('admin.media.destroy', $file),
            ];
        @endphp
        <div class="ml-card" data-media='@json($payload)' tabindex="0" role="button" aria-label="Details for {{ $file->name }}">
            <label class="ml-check" onclick="event.stopPropagation()">
                <input type="checkbox" class="bd-check" data-bulk-item name="ids[]" value="{{ $file->id }}" form="bulk-delete-form" aria-label="Select {{ $file->name }}">
            </label>
            <span class="ml-badge {{ $uses ? 'used' : 'unused' }}">{{ $uses ? 'In use' : 'Unused' }}</span>
            <div class="ml-thumb">
                @if ($file->is_image)
                    <img src="{{ $file->url }}" alt="{{ $file->name }}" loading="lazy">
                @else
                    <div class="ml-doc"><i class="fa-regular fa-file-pdf"></i><small>{{ $file->extension }}</small></div>
                @endif
            </div>
            <div class="ml-meta">
                <p class="text-xs font-semibold text-slate-700" title="{{ $file->name }}">{{ $file->name }}</p>
                <p class="mt-0.5 text-[11px] text-slate-400">{{ $dims ? $dims[0].'×'.$dims[1].' · ' : '' }}{{ $file->formatted_size }}</p>
            </div>
        </div>
    @empty
        <div class="col-span-full rounded-xl bg-white p-8 text-center text-slate-400 shadow-sm">No files found.</div>
    @endforelse
</div>

<div class="mt-5">{{ $files->links() }}</div>

{{-- Details drawer --}}
<div class="ml-backdrop" id="ml-backdrop"></div>
<aside class="ml-drawer" id="ml-drawer" aria-hidden="true" aria-label="File details">
    <div class="flex items-center justify-between border-b px-5 py-3.5" style="border-color:var(--zw-line);">
        <h3 class="text-sm font-bold text-slate-800">File details</h3>
        <button type="button" data-ml-close class="zw-icon-btn" style="width:2.2rem;height:2.2rem;" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <div class="ml-drawer-preview" id="ml-d-preview"></div>
    <div class="flex-1 space-y-5 overflow-y-auto p-5">
        <form id="ml-rename" class="flex gap-2">
            <input type="text" id="ml-d-name" class="min-w-0 flex-1 rounded-lg border border-slate-300 px-3 py-2 text-sm" aria-label="File name">
            <button type="submit" class="rounded-lg bg-slate-200 px-3 text-sm font-semibold">Rename</button>
        </form>
        <dl class="ml-dl">
            <dt>Type</dt><dd id="ml-d-type"></dd>
            <dt>Dimensions</dt><dd id="ml-d-dims"></dd>
            <dt>File size</dt><dd id="ml-d-size"></dd>
            <dt>Uploaded</dt><dd id="ml-d-date"></dd>
            <dt>Path</dt><dd id="ml-d-path"></dd>
        </dl>
        <div>
            <label class="mb-1 block text-xs font-semibold text-slate-500">File URL</label>
            <div class="flex gap-2">
                <input type="text" id="ml-d-url" readonly class="min-w-0 flex-1 rounded-lg border border-slate-300 px-3 py-2 text-xs">
                <button type="button" id="ml-copy" class="rounded-lg bg-slate-200 px-3 text-sm font-semibold"><i class="fa-regular fa-copy"></i></button>
            </div>
        </div>
        <div>
            <p class="mb-2 text-xs font-semibold text-slate-500">Used on the website</p>
            <ul id="ml-d-uses" class="space-y-1.5 text-sm"></ul>
        </div>
    </div>
    <div class="flex gap-2 border-t p-4" style="border-color:var(--zw-line);">
        <a id="ml-d-open" target="_blank" rel="noopener" class="flex-1 rounded-lg border border-slate-300 px-3 py-2 text-center text-sm font-semibold text-slate-600"><i class="fa-solid fa-arrow-up-right-from-square mr-1 text-xs"></i> Open</a>
        <a id="ml-d-download" download class="flex-1 rounded-lg border border-slate-300 px-3 py-2 text-center text-sm font-semibold text-slate-600"><i class="fa-solid fa-download mr-1 text-xs"></i> Download</a>
        <form id="ml-d-delete" method="POST" class="flex-1" data-confirm-title="Delete file?" data-confirm="The file will be permanently deleted from the media library.">
            @csrf @method('DELETE')
            <button type="submit" class="w-full rounded-lg bg-red-50 px-3 py-2 text-sm font-semibold text-red-600 hover:bg-red-100 disabled:cursor-not-allowed disabled:opacity-50"><i class="fa-solid fa-trash mr-1 text-xs"></i> Delete</button>
        </form>
    </div>
</aside>
@endsection

@push('scripts')
<script>
(function () {
    const csrf = document.querySelector('#ml-rename') ? @json(csrf_token()) : '';
    const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

    /* ── Upload: drag & drop + file picker, with per-file progress ───── */
    const drop = document.getElementById('ml-drop');
    const input = document.getElementById('ml-file-input');
    const progress = document.getElementById('ml-progress');
    document.getElementById('ml-upload-btn').addEventListener('click', () => { drop.classList.add('is-open'); input.click(); });
    document.getElementById('ml-browse').addEventListener('click', () => input.click());
    input.addEventListener('change', () => upload(input.files));

    let dragDepth = 0;
    window.addEventListener('dragenter', e => { if (!e.dataTransfer?.types?.includes('Files')) return; dragDepth++; drop.classList.add('is-open', 'is-over'); });
    window.addEventListener('dragleave', () => { if (--dragDepth <= 0) { dragDepth = 0; drop.classList.remove('is-over'); } });
    window.addEventListener('dragover', e => { if (e.dataTransfer?.types?.includes('Files')) e.preventDefault(); });
    window.addEventListener('drop', e => {
        if (!e.dataTransfer?.files?.length) return;
        e.preventDefault(); dragDepth = 0; drop.classList.remove('is-over');
        upload(e.dataTransfer.files);
    });

    function upload(fileList) {
        const files = Array.from(fileList || []);
        if (!files.length) return;
        const tooBig = files.filter(f => f.size > 10 * 1024 * 1024);
        if (tooBig.length) { showToast(tooBig.map(f => esc(f.name)).join(', ') + ' is larger than 10 MB.', 'error'); return; }

        progress.innerHTML = files.map((f, i) => `<div class="ml-progress-row"><span class="w-40 truncate">${esc(f.name)}</span><div class="ml-bar"><span id="ml-p-${i}"></span></div></div>`).join('');
        const fd = new FormData();
        files.forEach(f => fd.append('files[]', f));
        const xhr = new XMLHttpRequest();
        xhr.open('POST', @json(route('admin.media.upload')));
        xhr.setRequestHeader('X-CSRF-TOKEN', csrf);
        xhr.setRequestHeader('Accept', 'application/json');
        xhr.upload.onprogress = e => { if (e.lengthComputable) files.forEach((_, i) => { const b = document.getElementById('ml-p-' + i); if (b) b.style.width = (e.loaded / e.total * 100) + '%'; }); };
        xhr.onload = () => {
            if (xhr.status >= 200 && xhr.status < 300) {
                const n = (JSON.parse(xhr.responseText).files || []).length;
                sessionStorage.setItem('ml-flash', n + ' file' + (n === 1 ? '' : 's') + ' uploaded.');
                window.location = @json(route('admin.media.index'));
            } else {
                let msg = 'Upload failed.';
                try { const j = JSON.parse(xhr.responseText); msg = Object.values(j.errors || {}).flat()[0] || j.message || msg; } catch (e) {}
                progress.innerHTML = ''; showToast(esc(msg), 'error');
            }
        };
        xhr.onerror = () => { progress.innerHTML = ''; showToast('Upload failed – check your connection.', 'error'); };
        xhr.send(fd);
    }
    const flash = sessionStorage.getItem('ml-flash');
    if (flash) { sessionStorage.removeItem('ml-flash'); document.addEventListener('DOMContentLoaded', () => showToast(esc(flash), 'success')); }

    /* ── Details drawer ─────────────────────────────────────────────── */
    const drawer = document.getElementById('ml-drawer'), backdrop = document.getElementById('ml-backdrop');
    const grid = document.getElementById('ml-grid');
    let current = null, currentCard = null;
    const $ = id => document.getElementById(id);

    function open(card) {
        current = JSON.parse(card.dataset.media);
        currentCard?.classList.remove('is-active');
        currentCard = card; card.classList.add('is-active');
        $('ml-d-preview').innerHTML = current.is_image ? `<img src="${esc(current.url)}" alt="">` : `<i class="fa-regular fa-file-pdf text-6xl text-slate-300"></i>`;
        $('ml-d-name').value = current.name;
        $('ml-d-type').textContent = current.ext + ' · ' + current.type;
        $('ml-d-dims').textContent = current.dimensions || '—';
        $('ml-d-size').textContent = current.size;
        $('ml-d-date').textContent = current.uploaded || '—';
        $('ml-d-path').textContent = current.path;
        $('ml-d-url').value = current.url;
        $('ml-d-open').href = current.url;
        $('ml-d-download').href = current.url;
        $('ml-d-download').setAttribute('download', current.name);
        $('ml-d-uses').innerHTML = current.uses.length
            ? current.uses.map(u => `<li class="flex items-start gap-2"><i class="fa-solid fa-circle-check mt-1 text-xs text-emerald-500"></i>${u.url ? `<a href="${esc(u.url)}" class="text-slate-700 hover:underline">${esc(u.label)}</a>` : esc(u.label)}</li>`).join('')
            : '<li class="text-slate-400">Not used anywhere – safe to delete.</li>';
        const del = $('ml-d-delete');
        del.action = current.delete_url;
        del.querySelector('button').disabled = current.uses.length > 0;
        del.querySelector('button').title = current.uses.length ? 'Still used on the website – replace it there first' : '';
        drawer.classList.add('is-open'); backdrop.classList.add('is-open'); drawer.setAttribute('aria-hidden', 'false');
    }
    function close() { drawer.classList.remove('is-open'); backdrop.classList.remove('is-open'); drawer.setAttribute('aria-hidden', 'true'); currentCard?.classList.remove('is-active'); }

    grid.addEventListener('click', e => { const c = e.target.closest('.ml-card'); if (c && !e.target.closest('.ml-check')) open(c); });
    grid.addEventListener('keydown', e => { if ((e.key === 'Enter' || e.key === ' ') && e.target.classList.contains('ml-card')) { e.preventDefault(); open(e.target); } });
    grid.addEventListener('change', () => grid.classList.toggle('has-selection', !!grid.querySelector('[data-bulk-item]:checked')));
    backdrop.addEventListener('click', close);
    drawer.querySelector('[data-ml-close]').addEventListener('click', close);
    document.addEventListener('keydown', e => { if (e.key === 'Escape') close(); });

    $('ml-copy').addEventListener('click', async () => {
        try { await navigator.clipboard.writeText(current.url); } catch (e) { $('ml-d-url').select(); document.execCommand('copy'); }
        showToast('URL copied to clipboard.', 'success');
    });

    $('ml-rename').addEventListener('submit', async e => {
        e.preventDefault();
        const name = $('ml-d-name').value.trim(); if (!name || !current) return;
        const res = await fetch(current.update_url, { method: 'PATCH', headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json', 'Content-Type': 'application/json' }, body: JSON.stringify({ name }) });
        if (!res.ok) { showToast('Could not rename the file.', 'error'); return; }
        current.name = name;
        currentCard.dataset.media = JSON.stringify(current);
        currentCard.querySelector('.ml-meta p').textContent = name;
        showToast('File renamed.', 'success');
    });
})();
</script>
@endpush
