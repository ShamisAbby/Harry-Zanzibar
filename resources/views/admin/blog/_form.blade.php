@php
    $isEdit = $post->exists;
    $faqs = collect(old('faqs', $post->faqs ?? []))->values()->all();
    $published = (bool) old('is_published', $isEdit ? $post->is_published : false);
    $pubDate = old('published_at', optional($post->published_at)->format('Y-m-d'));
    $isScheduled = $published && $post->published_at && $post->published_at->isFuture();
@endphp

@include('admin.partials.section-editor-styles')
<style>
    .bf-grid { display: grid; gap: 1.5rem; grid-template-columns: minmax(0, 1fr); align-items: start; }
    @media (min-width: 1280px) { .bf-grid { grid-template-columns: minmax(0, 1fr) 21rem; } .bf-side { position: sticky; top: 5.75rem; } }
    .bf-card { border-radius: 1.2rem; background: #fff; border: 1px solid var(--zw-line); }
    .bf-card + .bf-card { margin-top: 1.25rem; }
    .bf-card-head { display: flex; align-items: center; gap: .6rem; padding: 1rem 1.25rem; border-bottom: 1px solid var(--zw-line); font-size: .9rem; font-weight: 800; color: #0f172a; }
    .bf-card-head i { color: var(--zw-blue-dark); }
    .bf-card-head small { margin-left: auto; font-size: .72rem; font-weight: 600; color: #94a3b8; }
    .bf-card-body { padding: 1.25rem; }
    .bf-title { width: 100%; border: 0; padding: 0; background: transparent; font-size: clamp(1.4rem, 2.4vw, 1.9rem); font-weight: 800; line-height: 1.25; color: #0f172a; resize: none; overflow: hidden; }
    .bf-title:focus { outline: none; }
    .bf-title::placeholder { color: #c2cdd9; }
    .bf-slug { display: flex; flex-wrap: wrap; align-items: center; gap: .35rem; margin-top: .5rem; font-size: .78rem; color: #94a3b8; }
    .bf-slug b { color: #475569; font-weight: 600; word-break: break-all; }
    .bf-excerpt { height: auto; padding-top: .7rem; padding-bottom: .7rem; line-height: 1.6; resize: vertical; }
    .bf-count { float: right; font-weight: 600; color: #94a3b8; }
    .bf-count.is-over { color: #dc2626; }
    /* rich text */
    .bf-rte { border: 1px solid #dbe5f0; border-radius: .9rem; background: #fff; }
    .bf-rte:focus-within { border-color: var(--zw-blue); box-shadow: 0 0 0 4px rgba(59,157,243,.14); }
    .bf-rte-bar { position: sticky; top: 4.6rem; z-index: 5; display: flex; flex-wrap: wrap; gap: .15rem; padding: .4rem; border-bottom: 1px solid var(--zw-line); background: #f8fbff; }
    .bf-rte-bar button { display: grid; place-items: center; min-width: 2.1rem; height: 2.1rem; padding: 0 .5rem; border-radius: .55rem; font-size: .8rem; font-weight: 700; color: #475569; }
    .bf-rte-bar button:hover, .bf-rte-bar button.is-on { background: #e6f0fb; color: #0f172a; }
    .bf-rte-bar .sep { width: 1px; margin: .3rem .25rem; background: var(--zw-line); }
    .bf-rte-area { min-height: 26rem; padding: 1.25rem 1.4rem; font-size: 1rem; line-height: 1.8; color: #1e293b; outline: none; }
    .bf-rte-area h2 { margin: 1.4rem 0 .5rem; font-size: 1.35rem; font-weight: 800; line-height: 1.3; }
    .bf-rte-area h3 { margin: 1.1rem 0 .4rem; font-size: 1.1rem; font-weight: 800; }
    .bf-rte-area p { margin: 0 0 .85rem; }
    .bf-rte-area ul, .bf-rte-area ol { margin: 0 0 .85rem 1.4rem; } .bf-rte-area ul { list-style: disc; } .bf-rte-area ol { list-style: decimal; }
    .bf-rte-area blockquote { margin: 0 0 .85rem; padding: .3rem 0 .3rem 1rem; border-left: 3px solid var(--zw-blue); color: #475569; font-style: italic; }
    .bf-rte-area a { color: var(--zw-blue-dark); text-decoration: underline; }
    .bf-rte-area img { max-width: 100%; height: auto; border-radius: .6rem; }
    .bf-rte-area:empty::before { content: attr(data-placeholder); color: #b6c2d1; }
    .bf-rte-html { display: none; width: 100%; min-height: 26rem; padding: 1rem; border: 0; font: .8rem/1.6 ui-monospace, Menlo, monospace; color: #0f172a; outline: none; resize: vertical; }
    .bf-rte.is-html .bf-rte-area { display: none; } .bf-rte.is-html .bf-rte-html { display: block; }
    .bf-rte-foot { display: flex; flex-wrap: wrap; justify-content: space-between; gap: .5rem; padding: .55rem .9rem; border-top: 1px solid var(--zw-line); background: #fbfdff; font-size: .75rem; color: #94a3b8; }
    .bf-rte-foot button { font-weight: 700; color: var(--zw-blue-dark); }
    /* faq */
    .bf-faq { border: 1px solid var(--zw-line); border-radius: 1rem; background: #fbfdff; }
    .bf-faq + .bf-faq { margin-top: .75rem; }
    .bf-faq-head { display: flex; align-items: center; gap: .4rem; padding: .5rem .5rem .5rem 1rem; border-bottom: 1px solid var(--zw-line); font-size: .78rem; font-weight: 700; color: #64748b; }
    .bf-faq-body { display: grid; gap: .6rem; padding: .9rem 1rem 1rem; }
    .bf-mini { display: grid; place-items: center; width: 2.1rem; height: 2.1rem; flex: none; border-radius: .6rem; color: #94a3b8; font-size: .78rem; }
    .bf-mini:hover { background: #eef4fb; color: #0f172a; }
    .bf-mini.is-danger:hover { background: #fef2f2; color: #dc2626; }
    .bf-mini[disabled] { opacity: .3; pointer-events: none; }
    .bf-add { display: flex; align-items: center; justify-content: center; gap: .5rem; width: 100%; margin-top: .75rem; padding: .7rem; border: 1.5px dashed #c9d8ea; border-radius: .9rem; font-size: .8rem; font-weight: 700; color: var(--zw-blue-dark); }
    .bf-add:hover { background: var(--zw-blue-soft); border-color: var(--zw-blue); }
    /* publish box */
    .bf-status { display: flex; align-items: center; gap: .9rem; padding: .9rem 1rem; border: 1px solid var(--zw-line); border-radius: 1rem; background: #fbfdff; cursor: pointer; }
    .bf-status b { display: block; font-size: .86rem; color: #0f172a; }
    .bf-status small { display: block; font-size: .74rem; color: #94a3b8; }
    .bf-status .st-switch input:checked + span { background: #10b981; }
    /* media field in the narrow side column: stack preview and buttons */
    .bf-side .mf-row { flex-direction: column; align-items: stretch; }
    .bf-side .mf-preview { width: 100%; height: auto; aspect-ratio: 16 / 9; }
    .bf-side .mf-row > div:last-child > .flex { display: grid; grid-template-columns: 1fr 1fr; }
    .bf-side .mf-row > div:last-child > .flex .mf-btn { justify-content: center; white-space: nowrap; }
    .bf-side .mf-row > div:last-child > .flex .mf-btn-ghost { grid-column: 1 / -1; }
    .bf-pill { display: inline-flex; align-items: center; gap: .35rem; padding: .2rem .6rem; border-radius: 99px; font-size: .72rem; font-weight: 700; }
    .bf-serp { padding: 1rem 1.1rem; border: 1px solid var(--zw-line); border-radius: 1rem; background: #fff; font-family: arial, sans-serif; }
    .bf-serp small { color: #4d5156; font-size: .78rem; }
    .bf-serp b { display: block; margin: .2rem 0; color: #1a0dab; font-size: 1.12rem; font-weight: 400; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .bf-serp p { color: #4d5156; font-size: .84rem; line-height: 1.5; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
    [data-theme="dark"] .bf-card, [data-theme="dark"] .bf-rte, [data-theme="dark"] .bf-faq, [data-theme="dark"] .bf-status, [data-theme="dark"] .bf-serp { background: #131c2e; border-color: #23314a; }
    [data-theme="dark"] .bf-title, [data-theme="dark"] .bf-rte-area, [data-theme="dark"] .bf-rte-html, [data-theme="dark"] .bf-card-head, [data-theme="dark"] .bf-status b { color: #e2e8f0; }
    [data-theme="dark"] .bf-rte-bar, [data-theme="dark"] .bf-rte-foot { background: #0f172a; border-color: #23314a; }
    [data-theme="dark"] .bf-rte-html { background: #0f172a; }
</style>

<form method="POST" action="{{ $isEdit ? route('admin.blog.update', $post) : route('admin.blog.store') }}" enctype="multipart/form-data" id="st-form" novalidate>
    @csrf
    @if ($isEdit) @method('PUT') @endif
    <input type="hidden" name="faqs_present" value="1">

    <div class="bf-grid">
        {{-- ── Main column ── --}}
        <div class="min-w-0">
            <div class="bf-card">
                <div class="bf-card-body">
                    <textarea name="title" id="b-title" rows="1" required class="bf-title @error('title') is-invalid @enderror" placeholder="Post title">{{ old('title', $post->title) }}</textarea>
                    @error('title')<p class="st-error">{{ $message }}</p>@enderror
                    <div class="bf-slug"><i class="fa-solid fa-link"></i>
                        @if ($isEdit)
                            <span>/blog/<b>{{ $post->slug }}</b></span><span>· changes if you change the title</span>
                        @else
                            <span>Web address is created from the title</span>
                        @endif
                    </div>

                    <label class="st-label mt-6" for="b-excerpt">Intro (short description) * <span class="bf-count" data-count-for="b-excerpt" data-max="500"></span></label>
                    <textarea id="b-excerpt" name="excerpt" rows="3" required class="st-input bf-excerpt @error('excerpt') is-invalid @enderror" placeholder="One or two sentences shown on blog cards and at the top of the post.">{{ old('excerpt', $post->excerpt) }}</textarea>
                    @error('excerpt')<p class="st-error">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="bf-card">
                <div class="bf-card-head"><i class="fa-solid fa-pen-nib"></i> Article <small id="b-stats"></small></div>
                <div class="bf-card-body" style="padding:0;">
                    <div class="bf-rte" id="b-rte" style="border:0; border-radius:0 0 1.2rem 1.2rem;">
                        <div class="bf-rte-bar" role="toolbar" aria-label="Text formatting">
                            <button type="button" data-cmd="formatBlock" data-val="h2" title="Heading">H2</button>
                            <button type="button" data-cmd="formatBlock" data-val="h3" title="Sub-heading">H3</button>
                            <button type="button" data-cmd="formatBlock" data-val="p" title="Paragraph"><i class="fa-solid fa-paragraph"></i></button>
                            <button type="button" data-cmd="formatBlock" data-val="blockquote" title="Quote"><i class="fa-solid fa-quote-left"></i></button>
                            <span class="sep"></span>
                            <button type="button" data-cmd="bold" title="Bold"><i class="fa-solid fa-bold"></i></button>
                            <button type="button" data-cmd="italic" title="Italic"><i class="fa-solid fa-italic"></i></button>
                            <span class="sep"></span>
                            <button type="button" data-cmd="insertUnorderedList" title="Bullet list"><i class="fa-solid fa-list-ul"></i></button>
                            <button type="button" data-cmd="insertOrderedList" title="Numbered list"><i class="fa-solid fa-list-ol"></i></button>
                            <button type="button" data-cmd="createLink" title="Link"><i class="fa-solid fa-link"></i></button>
                            <button type="button" data-image title="Insert a photo from the Media Library"><i class="fa-regular fa-image"></i></button>
                            <button type="button" data-cmd="removeFormat" title="Clear formatting"><i class="fa-solid fa-text-slash"></i></button>
                            <span class="sep"></span>
                            <button type="button" data-cmd="undo" title="Undo"><i class="fa-solid fa-rotate-left"></i></button>
                            <button type="button" data-cmd="redo" title="Redo"><i class="fa-solid fa-rotate-right"></i></button>
                            <button type="button" data-html title="Edit the HTML code" class="ml-auto"><i class="fa-solid fa-code mr-1"></i> HTML</button>
                        </div>
                        <div class="bf-rte-area" contenteditable="true" role="textbox" aria-multiline="true" aria-label="Article text" data-placeholder="Start writing your article…"></div>
                        <textarea class="bf-rte-html" name="content" id="b-content" spellcheck="false">{{ old('content', $post->content) }}</textarea>
                        <div class="bf-rte-foot">
                            <span>Tip: use H2 headings to split the article into sections. Pasted text is cleaned of foreign styles.</span>
                        </div>
                    </div>
                </div>
            </div>
            @error('content')<p class="st-error">{{ $message }}</p>@enderror

            <div class="bf-card">
                <div class="bf-card-head"><i class="fa-solid fa-circle-question"></i> FAQ <small>Optional · also given to Google as FAQ data</small></div>
                <div class="bf-card-body">
                    <div id="b-faqs">
                        @foreach ($faqs as $i => $faq)
                            <div class="bf-faq" data-faq>
                                <div class="bf-faq-head">
                                    <span class="flex-1">Question <span data-faq-no>{{ $i + 1 }}</span></span>
                                    <button type="button" class="bf-mini" data-up title="Move up"><i class="fa-solid fa-arrow-up"></i></button>
                                    <button type="button" class="bf-mini" data-down title="Move down"><i class="fa-solid fa-arrow-down"></i></button>
                                    <button type="button" class="bf-mini is-danger" data-del title="Remove"><i class="fa-regular fa-trash-can"></i></button>
                                </div>
                                <div class="bf-faq-body">
                                    <input type="text" name="faqs[{{ $i }}][question]" value="{{ $faq['question'] ?? '' }}" class="st-input" placeholder="Question">
                                    <textarea name="faqs[{{ $i }}][answer]" rows="3" class="st-input bf-excerpt" placeholder="Answer">{{ $faq['answer'] ?? '' }}</textarea>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <p class="text-sm text-slate-400 {{ count($faqs) ? 'hidden' : '' }}" id="b-faq-empty">No questions yet.</p>
                    <button type="button" class="bf-add" id="b-faq-add"><i class="fa-solid fa-plus"></i> Add question</button>
                    <template id="b-faq-tpl">
                        <div class="bf-faq" data-faq>
                            <div class="bf-faq-head">
                                <span class="flex-1">Question <span data-faq-no></span></span>
                                <button type="button" class="bf-mini" data-up title="Move up"><i class="fa-solid fa-arrow-up"></i></button>
                                <button type="button" class="bf-mini" data-down title="Move down"><i class="fa-solid fa-arrow-down"></i></button>
                                <button type="button" class="bf-mini is-danger" data-del title="Remove"><i class="fa-regular fa-trash-can"></i></button>
                            </div>
                            <div class="bf-faq-body">
                                <input type="text" name="faqs[__I__][question]" class="st-input" placeholder="Question">
                                <textarea name="faqs[__I__][answer]" rows="3" class="st-input bf-excerpt" placeholder="Answer"></textarea>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <div class="bf-card">
                <div class="bf-card-head"><i class="fa-solid fa-magnifying-glass"></i> Google (SEO) <small>Optional</small></div>
                <div class="bf-card-body">
                    <label class="st-label" for="b-mt">Page title <span class="bf-count" data-count-for="b-mt" data-max="60"></span></label>
                    <input id="b-mt" type="text" name="meta_title" value="{{ old('meta_title', $post->meta_title) }}" class="st-input @error('meta_title') is-invalid @enderror" placeholder="Uses the post title">
                    @error('meta_title')<p class="st-error">{{ $message }}</p>@enderror
                    <label class="st-label mt-5" for="b-md">Meta description <span class="bf-count" data-count-for="b-md" data-max="160"></span></label>
                    <textarea id="b-md" name="meta_description" rows="2" maxlength="255" class="st-input bf-excerpt @error('meta_description') is-invalid @enderror" placeholder="Uses the intro">{{ old('meta_description', $post->meta_description) }}</textarea>
                    @error('meta_description')<p class="st-error">{{ $message }}</p>@enderror
                    <p class="st-label mt-5">Preview in Google</p>
                    <div class="bf-serp">
                        <small>harrydeutscherreiseleiter.com › blog</small>
                        <b id="b-serp-title"></b>
                        <p id="b-serp-desc"></p>
                    </div>
                </div>
            </div>
        </div>

        {{-- ── Side column ── --}}
        <aside class="bf-side min-w-0">
            <div class="bf-card">
                <div class="bf-card-head"><i class="fa-solid fa-paper-plane"></i> Publish
                    <small>
                        @if (! $isEdit) <span class="bf-pill bg-slate-100 text-slate-500">New</span>
                        @elseif ($isScheduled) <span class="bf-pill bg-amber-50 text-amber-700">Scheduled</span>
                        @elseif ($post->is_published) <span class="bf-pill bg-emerald-50 text-emerald-700">Published</span>
                        @else <span class="bf-pill bg-slate-100 text-slate-500">Draft</span> @endif
                    </small>
                </div>
                <div class="bf-card-body">
                    <label class="bf-status">
                        <span class="min-w-0"><b>Published</b><small id="b-status-help">{{ $published ? 'Visible on the website' : 'Draft – only you can see it' }}</small></span>
                        <span class="st-switch ml-auto"><input type="checkbox" name="is_published" value="1" id="b-pub" @checked($published) aria-label="Published"><span></span></span>
                    </label>
                    <label class="st-label mt-4" for="b-date">Publish date</label>
                    <input id="b-date" type="date" name="published_at" value="{{ $pubDate }}" class="st-input">
                    <p class="st-help">Empty = today. A future date schedules the post.</p>

                    <div class="mt-5 flex flex-col gap-2">
                        <button type="submit" class="st-btn st-btn-primary w-full"><i class="fa-solid fa-floppy-disk"></i> {{ $isEdit ? 'Save changes' : 'Create post' }}</button>
                        @if ($isEdit && $post->is_published)
                            <a href="{{ route('blog.show', $post->slug) }}" target="_blank" rel="noopener" class="st-btn st-btn-ghost w-full border border-slate-200"><i class="fa-solid fa-arrow-up-right-from-square"></i> View post</a>
                        @endif
                    </div>
                </div>
            </div>

            <div class="bf-card">
                <div class="bf-card-head"><i class="fa-regular fa-image"></i> Cover photo</div>
                <div class="bf-card-body">
                    <x-admin.media-field name="featured_image" label="Cover photo" :value="$isEdit ? $post->featured_image : null" help="Shown on blog cards and at the top of the post. Landscape, at least 1200 px wide." />
                    @error('featured_image')<p class="st-error">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="bf-card">
                <div class="bf-card-head"><i class="fa-solid fa-folder-open"></i> Details</div>
                <div class="bf-card-body">
                    <label class="st-label" for="b-cat">Category</label>
                    <select id="b-cat" name="blog_category_id" class="st-input">
                        <option value="">– None –</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('blog_category_id', $post->blog_category_id) == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    <label class="st-label mt-4" for="b-rm">Reading time (minutes)</label>
                    <div class="flex items-center gap-2">
                        <input id="b-rm" type="number" name="reading_minutes" min="1" value="{{ old('reading_minutes', $post->reading_minutes ?? 5) }}" class="st-input" style="max-width:7rem;">
                        <button type="button" id="b-rm-auto" class="st-btn st-btn-ghost text-xs" title="Use the estimate from the article length"></button>
                    </div>
                </div>
            </div>
        </aside>
    </div>

    <div class="st-save" id="st-save">
        <p class="st-save-msg"><i class="fa-solid fa-circle-check" id="st-save-ico"></i><span id="st-save-text">{{ $isEdit ? 'All changes saved' : 'New post' }}</span></p>
        <a href="{{ route('admin.blog.index') }}" class="st-btn st-btn-ghost ml-auto">Cancel</a>
        <button type="submit" class="st-btn st-btn-primary"><i class="fa-solid fa-floppy-disk"></i> {{ $isEdit ? 'Save changes' : 'Create post' }}</button>
    </div>
</form>

<script>
(function () {
    let initial = null, submitting = false;
    const form = document.getElementById('st-form');
    const $ = (s, r = form) => r.querySelector(s), $$ = (s, r = form) => [...r.querySelectorAll(s)];

    /* title grows with its text */
    const title = $('#b-title');
    const grow = () => { title.style.height = 'auto'; title.style.height = title.scrollHeight + 'px'; };
    title.addEventListener('input', grow); title.addEventListener('keydown', e => { if (e.key === 'Enter') e.preventDefault(); }); grow();

    /* counters */
    $$('[data-count-for]').forEach(c => {
        const f = document.getElementById(c.dataset.countFor), max = +c.dataset.max;
        const upd = () => { c.textContent = f.value.length + ' / ' + max; c.classList.toggle('is-over', f.value.length > max); };
        f.addEventListener('input', upd); upd();
    });

    /* publish status text */
    const pub = $('#b-pub'), date = $('#b-date');
    const pubText = () => {
        const future = date.value && new Date(date.value) > new Date();
        document.getElementById('b-status-help').textContent = !pub.checked ? 'Draft – only you can see it' : (future ? 'Scheduled for ' + new Date(date.value).toLocaleDateString('de-DE') : 'Visible on the website');
    };
    pub.addEventListener('change', pubText); date.addEventListener('input', pubText); pubText();

    /* rich text editor */
    const rte = $('#b-rte'), area = $('.bf-rte-area', rte), html = $('#b-content');
    area.innerHTML = html.value;
    area.addEventListener('focus', () => { try { document.execCommand('defaultParagraphSeparator', false, 'p'); } catch (_) {} });
    let edited = false;   // keep stored HTML byte-for-byte unless the text is actually edited
    const sync = () => { if (edited && !rte.classList.contains('is-html')) html.value = area.innerHTML.trim() === '<br>' ? '' : area.innerHTML; };
    const stats = () => {
        const text = (rte.classList.contains('is-html') ? html.value.replace(/<[^>]*>/g, ' ') : area.innerText).trim();
        const words = text ? text.split(/\s+/).length : 0, mins = Math.max(1, Math.round(words / 200));
        document.getElementById('b-stats').textContent = words + ' words · about ' + mins + ' min read';
        const btn = document.getElementById('b-rm-auto');
        btn.textContent = 'Use ' + mins + ' min'; btn.dataset.mins = mins;
        btn.hidden = +$('#b-rm').value === mins;
    };
    document.getElementById('b-rm-auto').addEventListener('click', e => { $('#b-rm').value = e.currentTarget.dataset.mins; stats(); dirty(); });
    $('#b-rm').addEventListener('input', stats);
    area.addEventListener('input', () => { edited = true; sync(); stats(); dirty(); });
    html.addEventListener('input', stats);
    $$('.bf-rte-bar [data-cmd]', rte).forEach(b => b.addEventListener('mousedown', e => {
        e.preventDefault();
        if (rte.classList.contains('is-html')) return;
        let val = b.dataset.val || null;
        if (b.dataset.cmd === 'createLink') { val = prompt('Link address (https://…)', 'https://'); if (!val) return; }
        document.execCommand(b.dataset.cmd, false, val);
        edited = true; sync(); stats(); dirty();
    }));
    // insert a photo from the Media Library at the cursor
    let savedRange = null;
    area.addEventListener('blur', () => { const s = window.getSelection(); if (s.rangeCount) savedRange = s.getRangeAt(0); });
    $('[data-image]', rte).addEventListener('mousedown', e => {
        e.preventDefault();
        if (rte.classList.contains('is-html') || !window.zwMediaPicker) return;
        const s = window.getSelection(); if (s.rangeCount && area.contains(s.anchorNode)) savedRange = s.getRangeAt(0);
        window.zwMediaPicker.open({ multiple: false, onSelect: ([m]) => {
            area.focus();
            if (savedRange) { const sel = window.getSelection(); sel.removeAllRanges(); sel.addRange(savedRange); }
            document.execCommand('insertHTML', false, '<p><img src="' + m.url + '" alt=""></p>');
            edited = true; sync(); stats(); dirty();
        } });
    });
    $('[data-html]', rte).addEventListener('click', e => {
        const toHtml = !rte.classList.contains('is-html');
        if (toHtml) sync(); else { area.innerHTML = html.value; edited = false; }
        rte.classList.toggle('is-html', toHtml);
        e.currentTarget.classList.toggle('is-on', toHtml);
    });
    area.addEventListener('paste', e => {
        e.preventDefault();
        const text = (e.clipboardData || window.clipboardData).getData('text/plain');
        // keep paragraphs: blank lines become new paragraphs
        const parts = text.split(/\r?\n\s*\r?\n/).map(p => p.trim()).filter(Boolean);
        if (parts.length > 1) document.execCommand('insertHTML', false, parts.map(p => '<p>' + p.replace(/[&<>]/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;' }[c])).replace(/\r?\n/g, '<br>') + '</p>').join(''));
        else document.execCommand('insertText', false, text);
    });
    stats();

    /* FAQ */
    const faqs = $('#b-faqs');
    const faqRefresh = () => {
        const items = $$('[data-faq]', faqs);
        items.forEach((f, i) => {
            f.querySelector('[data-faq-no]').textContent = i + 1;
            f.querySelectorAll('[name]').forEach(el => { el.name = el.name.replace(/faqs\[[^\]]*\]/, 'faqs[' + i + ']'); });
            f.querySelector('[data-up]').disabled = i === 0; f.querySelector('[data-down]').disabled = i === items.length - 1;
        });
        $('#b-faq-empty').classList.toggle('hidden', items.length > 0);
        dirty();
    };
    $('#b-faq-add').addEventListener('click', () => { faqs.insertAdjacentHTML('beforeend', $('#b-faq-tpl').innerHTML); faqRefresh(); faqs.lastElementChild.querySelector('input').focus(); });
    faqs.addEventListener('click', e => {
        const f = e.target.closest('[data-faq]'); if (!f) return;
        if (e.target.closest('[data-del]')) { f.remove(); faqRefresh(); }
        else if (e.target.closest('[data-up]') && f.previousElementSibling) { f.previousElementSibling.before(f); faqRefresh(); }
        else if (e.target.closest('[data-down]') && f.nextElementSibling) { f.nextElementSibling.after(f); faqRefresh(); }
    });

    /* Google preview */
    const serp = () => {
        $('#b-serp-title').textContent = ($('#b-mt').value || title.value || 'Post title') + ' | Harry Deutscher Reiseleiter Zanzibar';
        $('#b-serp-desc').textContent = $('#b-md').value || $('#b-excerpt').value || 'Intro of the post…';
    };
    ['#b-mt', '#b-md', '#b-title', '#b-excerpt'].forEach(s => $(s).addEventListener('input', serp)); serp();

    /* unsaved changes + required checks */
    const bar = document.getElementById('st-save');
    const snapshot = () => { sync(); const o = []; for (const [k, v] of new FormData(form).entries()) o.push(k + '=' + (v instanceof File ? v.name : v)); return o.join('&'); };
    function dirty() {
        if (initial === null) return;
        const changed = snapshot() !== initial;
        bar.classList.toggle('is-dirty', changed);
        document.getElementById('st-save-text').textContent = changed ? 'You have unsaved changes' : @json($isEdit ? 'All changes saved' : 'New post');
        document.getElementById('st-save-ico').className = changed ? 'fa-solid fa-circle-exclamation' : 'fa-solid fa-circle-check';
    }
    form.addEventListener('input', dirty); form.addEventListener('change', dirty);
    form.addEventListener('submit', e => {
        sync();
        const missing = !title.value.trim() ? title : (!$('#b-excerpt').value.trim() ? $('#b-excerpt') : null);
        const empty = !html.value.replace(/<(?!img)[^>]*>|&nbsp;|\s/g, '');
        if (missing || empty) {
            e.preventDefault();
            const t = missing || area;
            t.classList?.add('is-invalid'); t.scrollIntoView({ block: 'center', behavior: 'smooth' }); setTimeout(() => t.focus(), 300);
            window.showToast?.(missing === title ? 'Please give the post a title.' : (missing ? 'Please write a short intro.' : 'Please write the article.'), 'error');
            return;
        }
        submitting = true;
    });
    window.addEventListener('beforeunload', e => { if (!submitting && initial !== null && snapshot() !== initial) { e.preventDefault(); e.returnValue = ''; } });
    initial = snapshot();
})();
</script>
