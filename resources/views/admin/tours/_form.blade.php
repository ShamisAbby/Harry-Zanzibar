@php
    $isEdit = $tour->exists;
    $weekdayLabels = ['mon' => 'Mon', 'tue' => 'Tue', 'wed' => 'Wed', 'thu' => 'Thu', 'fri' => 'Fri', 'sat' => 'Sat', 'sun' => 'Sun'];
    $selectedDays = old('available_days', $tour->available_days ?? []);
    $lists = [
        'highlights' => ['Highlights', 'What makes this tour special. Shown as a list near the top of the tour page.', 'fa-solid fa-star', 'e.g. Schnorcheln am Kwale-Riff'],
        'included' => ['Included', 'Everything the price covers.', 'fa-solid fa-circle-check', 'e.g. Abholung vom Hotel'],
        'excluded' => ['Not included', 'Costs the guest pays separately.', 'fa-solid fa-circle-xmark', 'e.g. Trinkgeld'],
    ];
    $listValues = [];
    foreach (array_keys($lists) as $k) {
        $listValues[$k] = array_values(array_filter((array) old($k, $tour->{$k} ?? []), fn ($v) => trim((string) $v) !== ''));
    }
    $faqs = collect(old('faqs', $tour->faqs ?? []))->values()->all();
    $tourDest = array_map('intval', old('destinations', $isEdit && $tour->relationLoaded('destinations') ? $tour->destinations->pluck('id')->all() : []));

    $sections = [
        'general' => ['fa-solid fa-route', 'General', 'Title, category, duration, status'],
        'price' => ['fa-solid fa-tag', 'Price', 'From-price and currency'],
        'description' => ['fa-solid fa-align-left', 'Description', 'Intro and full text'],
        'lists' => ['fa-solid fa-list-check', 'Highlights & inclusions', 'Highlights, included, not included'],
        'faq' => ['fa-solid fa-circle-question', 'FAQ', 'Questions and answers'],
        'availability' => ['fa-solid fa-calendar-days', 'Availability & map', 'Days, note, map location'],
        'photos' => ['fa-solid fa-images', 'Photos', 'Main photo and gallery'],
        'destinations' => ['fa-solid fa-map-location-dot', 'Destinations', 'Where this tour goes'],
        'seo' => ['fa-solid fa-magnifying-glass', 'Google (SEO)', 'Title and description in search'],
    ];
    // which section shows a field with a validation error
    $fieldSection = [
        'title' => 'general', 'tour_category_id' => 'general', 'location_name' => 'general', 'duration_label' => 'general', 'duration_days' => 'general', 'order' => 'general',
        'price_from' => 'price', 'currency' => 'price',
        'excerpt' => 'description', 'description' => 'description',
        'available_days' => 'availability', 'availability_note' => 'availability', 'latitude' => 'availability', 'longitude' => 'availability',
        'featured_image' => 'photos', 'gallery_images' => 'photos',
        'meta_title' => 'seo', 'meta_description' => 'seo',
    ];
    $errorSections = [];
    foreach ($errors->keys() as $key) {
        $base = explode('.', $key)[0];
        $errorSections[$fieldSection[$base] ?? (in_array($base, ['highlights', 'included', 'excluded']) ? 'lists' : ($base === 'faqs' ? 'faq' : 'general'))] = true;
    }
    $currencies = ['EUR' => '€ Euro', 'USD' => '$ US Dollar', 'TZS' => 'TSh Tanzanian Shilling', 'CHF' => 'CHF Swiss Franc', 'GBP' => '£ Pound'];
    $currentCurrency = strtoupper((string) old('currency', $tour->currency ?? 'EUR'));
@endphp

@include('admin.partials.section-editor-styles')
<style>
    .tf-textarea { height: auto; padding-top: .7rem; padding-bottom: .7rem; line-height: 1.6; resize: vertical; }
    .tf-count { float: right; font-weight: 600; color: #94a3b8; }
    .tf-count.is-over { color: #dc2626; }
    .tf-hero { display: flex; align-items: center; gap: 1rem; margin-bottom: 1.25rem; padding: .9rem; border-radius: 1.1rem; background: #fff; border: 1px solid var(--zw-line); }
    .tf-hero img, .tf-hero .tf-noimg { width: 5.5rem; height: 3.9rem; flex: none; border-radius: .75rem; object-fit: cover; background: #eef4fb; }
    .tf-hero .tf-noimg { display: grid; place-items: center; color: #b6c4d4; font-size: 1.3rem; }
    .tf-hero b { display: block; font-size: 1rem; color: #0f172a; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .tf-pill { display: inline-flex; align-items: center; gap: .3rem; padding: .15rem .55rem; border-radius: 99px; font-size: .7rem; font-weight: 700; }
    /* switch rows (status) */
    .tf-switches { display: grid; gap: .75rem; grid-template-columns: minmax(0, 1fr); }
    @media (min-width: 640px) { .tf-switches { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    .tf-switch-row { display: flex; align-items: center; gap: .9rem; padding: .9rem 1rem; border: 1px solid var(--zw-line); border-radius: 1rem; background: #fbfdff; cursor: pointer; }
    .tf-switch-row b { display: block; font-size: .86rem; color: #0f172a; }
    .tf-switch-row small { display: block; font-size: .74rem; color: #94a3b8; }
    .tf-switch-row .st-switch input:checked + span { background: var(--zw-blue); }
    .tf-switch-row.is-gold .st-switch input:checked + span { background: #f59e0b; }
    /* list editor */
    .tf-list { display: grid; gap: .5rem; }
    .tf-li { display: flex; align-items: center; gap: .5rem; }
    .tf-li .st-input { height: 2.6rem; }
    .tf-li-ico { width: 1.4rem; flex: none; text-align: center; font-size: .9rem; }
    .tf-mini { display: grid; place-items: center; width: 2.1rem; height: 2.1rem; flex: none; border-radius: .6rem; color: #94a3b8; font-size: .78rem; }
    .tf-mini:hover { background: #eef4fb; color: #0f172a; }
    .tf-mini.is-danger:hover { background: #fef2f2; color: #dc2626; }
    .tf-mini[disabled] { opacity: .3; pointer-events: none; }
    .tf-add { display: flex; align-items: center; justify-content: center; gap: .5rem; width: 100%; margin-top: .7rem; padding: .7rem; border: 1.5px dashed #c9d8ea; border-radius: .9rem;
              font-size: .8rem; font-weight: 700; color: var(--zw-blue-dark); }
    .tf-add:hover { background: var(--zw-blue-soft); border-color: var(--zw-blue); }
    .tf-block + .tf-block { margin-top: 1.75rem; padding-top: 1.5rem; border-top: 1px dashed var(--zw-line); }
    .tf-block-head { display: flex; align-items: center; gap: .6rem; margin-bottom: .2rem; font-size: .9rem; font-weight: 800; color: #0f172a; }
    .tf-faq { border: 1px solid var(--zw-line); border-radius: 1rem; background: #fbfdff; }
    .tf-faq + .tf-faq { margin-top: .75rem; }
    .tf-faq-head { display: flex; align-items: center; gap: .4rem; padding: .5rem .5rem .5rem 1rem; border-bottom: 1px solid var(--zw-line); font-size: .78rem; font-weight: 700; color: #64748b; }
    .tf-faq-body { display: grid; gap: .6rem; padding: .9rem 1rem 1rem; }
    /* weekday pills */
    .tf-days { display: flex; flex-wrap: wrap; gap: .5rem; }
    .tf-day { position: relative; }
    .tf-day input { position: absolute; opacity: 0; inset: 0; cursor: pointer; }
    .tf-day span { display: grid; place-items: center; min-width: 3.4rem; height: 2.6rem; padding: 0 .8rem; border-radius: .8rem; border: 1px solid #dbe5f0; background: #fff; font-size: .84rem; font-weight: 700; color: #64748b; transition: all .15s; }
    .tf-day input:checked + span { background: var(--zw-blue); border-color: var(--zw-blue); color: #fff; }
    .tf-day input:focus-visible + span { box-shadow: 0 0 0 4px rgba(59,157,243,.2); }
    .tf-map { width: 100%; height: 15rem; border: 0; border-radius: 1rem; background: #eef4fb; }
    /* rich text */
    .tf-rte { border: 1px solid #dbe5f0; border-radius: .9rem; overflow: hidden; background: #fff; }
    .tf-rte:focus-within { border-color: var(--zw-blue); box-shadow: 0 0 0 4px rgba(59,157,243,.14); }
    .tf-rte-bar { display: flex; flex-wrap: wrap; gap: .15rem; padding: .4rem; border-bottom: 1px solid var(--zw-line); background: #f8fbff; }
    .tf-rte-bar button { display: grid; place-items: center; min-width: 2.1rem; height: 2.1rem; padding: 0 .5rem; border-radius: .55rem; font-size: .8rem; font-weight: 700; color: #475569; }
    .tf-rte-bar button:hover, .tf-rte-bar button.is-on { background: #e6f0fb; color: #0f172a; }
    .tf-rte-bar .sep { width: 1px; margin: .3rem .25rem; background: var(--zw-line); }
    .tf-rte-area { min-height: 18rem; max-height: 34rem; overflow-y: auto; padding: 1rem 1.1rem; font-size: .92rem; line-height: 1.7; color: #1e293b; outline: none; }
    .tf-rte-area h2 { margin: 1rem 0 .4rem; font-size: 1.2rem; font-weight: 800; }
    .tf-rte-area h3 { margin: .9rem 0 .35rem; font-size: 1.02rem; font-weight: 800; }
    .tf-rte-area p { margin: 0 0 .7rem; }
    .tf-rte-area ul, .tf-rte-area ol { margin: 0 0 .7rem 1.3rem; } .tf-rte-area ul { list-style: disc; } .tf-rte-area ol { list-style: decimal; }
    .tf-rte-area a { color: var(--zw-blue-dark); text-decoration: underline; }
    .tf-rte-html { display: none; width: 100%; min-height: 18rem; padding: 1rem; border: 0; font: .78rem/1.6 ui-monospace, Menlo, monospace; color: #0f172a; outline: none; resize: vertical; }
    .tf-rte.is-html .tf-rte-area { display: none; } .tf-rte.is-html .tf-rte-html { display: block; }
    /* gallery */
    .tf-gallery { display: grid; grid-template-columns: repeat(auto-fill, minmax(8.5rem, 1fr)); gap: .75rem; }
    .tf-gallery figure { position: relative; overflow: hidden; aspect-ratio: 4 / 3; border-radius: .85rem; background: #eef4fb; }
    .tf-gallery img { width: 100%; height: 100%; object-fit: cover; }
    .tf-gallery button { position: absolute; top: .4rem; right: .4rem; display: grid; place-items: center; width: 1.9rem; height: 1.9rem; border-radius: 99px; background: rgba(15,23,42,.65); color: #fff; font-size: .75rem; opacity: 0; transition: opacity .15s; }
    .tf-gallery figure:hover button, .tf-gallery button:focus-visible { opacity: 1; }
    @media (hover: none) { .tf-gallery button { opacity: 1; } }
    /* google preview */
    .tf-serp { padding: 1rem 1.1rem; border: 1px solid var(--zw-line); border-radius: 1rem; background: #fff; font-family: arial, sans-serif; }
    .tf-serp small { color: #4d5156; font-size: .78rem; }
    .tf-serp b { display: block; margin: .2rem 0; color: #1a0dab; font-size: 1.15rem; font-weight: 400; line-height: 1.3; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .tf-serp p { color: #4d5156; font-size: .84rem; line-height: 1.5; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
    .tf-dest { display: inline-flex; cursor: pointer; align-items: center; gap: .5rem; padding: .55rem .9rem; border-radius: 99px; border: 1px solid #dbe5f0; font-size: .85rem; color: #475569; }
    .tf-dest:has(input:checked) { border-color: var(--zw-blue); background: var(--zw-blue-soft); color: #0f172a; }
    [data-theme="dark"] .tf-hero, [data-theme="dark"] .tf-switch-row, [data-theme="dark"] .tf-faq, [data-theme="dark"] .tf-rte, [data-theme="dark"] .tf-day span, [data-theme="dark"] .tf-serp { background: #0f172a; border-color: #23314a; }
    [data-theme="dark"] .tf-rte-bar { background: #131c2e; border-color: #23314a; }
    [data-theme="dark"] .tf-rte-area, [data-theme="dark"] .tf-rte-html, [data-theme="dark"] .tf-hero b, [data-theme="dark"] .tf-switch-row b, [data-theme="dark"] .tf-block-head { color: #e2e8f0; }
    [data-theme="dark"] .tf-rte-html { background: #0f172a; }
</style>

<form method="POST" action="{{ $isEdit ? route('admin.tours.update', $tour) : route('admin.tours.store') }}" enctype="multipart/form-data" id="st-form" novalidate>
    @csrf
    @if ($isEdit) @method('PUT') @endif
    @foreach (['highlights', 'included', 'excluded', 'faqs', 'destinations'] as $marker)
        <input type="hidden" name="{{ $marker }}_present" value="1">
    @endforeach

    {{-- Tour summary --}}
    <div class="tf-hero">
        @if ($isEdit && $tour->featured_image)
            <img src="{{ $tour->featured_image_url }}" alt="">
        @else
            <span class="tf-noimg"><i class="fa-regular fa-image"></i></span>
        @endif
        <div class="min-w-0 flex-1">
            <b id="tf-hero-title">{{ old('title', $tour->title) ?: 'New tour' }}</b>
            <div class="mt-1 flex flex-wrap items-center gap-1.5 text-xs text-slate-500">
                @if ($isEdit)
                    <span class="tf-pill {{ $tour->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">{{ $tour->is_active ? 'Active' : 'Inactive' }}</span>
                    @if ($tour->is_featured)<span class="tf-pill bg-amber-50 text-amber-700"><i class="fa-solid fa-star text-[.6rem]"></i> Highlight</span>@endif
                    <span class="truncate">/sansibar-touren/{{ $tour->slug }}</span>
                @else
                    <span>Fill in the sections and save to create the tour.</span>
                @endif
            </div>
        </div>
        @if ($isEdit)
            <a href="{{ route('tours.show', $tour->slug) }}" target="_blank" rel="noopener" class="st-btn st-btn-ghost hidden flex-none border border-slate-200 sm:inline-flex"><i class="fa-solid fa-arrow-up-right-from-square"></i> View tour</a>
        @endif
    </div>

    <div class="st-shell">
        <nav class="st-nav" role="tablist" aria-label="Tour sections">
            @foreach ($sections as $key => [$icon, $label, $desc])
                <button type="button" class="st-tab" role="tab" data-tab="{{ $key }}">
                    <span class="st-tab-ico"><i class="{{ $icon }}"></i></span>
                    <span><b>{{ $label }}</b><small>{{ $desc }}</small></span>
                    @isset($errorSections[$key])<span class="st-dot" title="Has errors"></span>@endisset
                </button>
            @endforeach
        </nav>

        <div class="min-w-0">
            {{-- ── General ── --}}
            <section class="st-panel" data-panel="general">
                <div class="st-head"><span class="st-head-ico"><i class="fa-solid fa-route"></i></span><div><h2>General</h2><p>The basics shown on tour cards and at the top of the tour page.</p></div></div>
                <div class="st-body">
                    <div class="st-grid st-grid-2">
                        <div class="st-span-2">
                            <label class="st-label" for="t-title">Title *</label>
                            <input id="t-title" type="text" name="title" value="{{ old('title', $tour->title) }}" required class="st-input @error('title') is-invalid @enderror" placeholder="e.g. Safari Blue">
                            @error('title')<p class="st-error">{{ $message }}</p>@enderror
                            @if ($isEdit)<p class="st-help">Changing the title also changes the page address.</p>@endif
                        </div>
                        <div>
                            <label class="st-label" for="t-cat">Category *</label>
                            <select id="t-cat" name="tour_category_id" required class="st-input @error('tour_category_id') is-invalid @enderror">
                                <option value="">– Select –</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected(old('tour_category_id', $tour->tour_category_id) == $category->id)>{{ $category->name }}</option>
                                @endforeach
                            </select>
                            @error('tour_category_id')<p class="st-error">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="st-label" for="t-loc">Location</label>
                            <div class="st-field"><i class="fa-solid fa-location-dot"></i>
                                <input id="t-loc" type="text" name="location_name" value="{{ old('location_name', $tour->location_name) }}" class="st-input" placeholder="e.g. Menai Bay, Sansibar">
                            </div>
                        </div>
                        <div>
                            <label class="st-label" for="t-dur">Duration *</label>
                            <div class="st-field"><i class="fa-regular fa-clock"></i>
                                <input id="t-dur" type="text" name="duration_label" value="{{ old('duration_label', $tour->duration_label) }}" required class="st-input @error('duration_label') is-invalid @enderror" placeholder="e.g. Ganztägig (ca. 8 Stunden)">
                            </div>
                            @error('duration_label')<p class="st-error">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="st-label" for="t-days">Number of days</label>
                            <input id="t-days" type="number" name="duration_days" min="1" value="{{ old('duration_days', $tour->duration_days) }}" class="st-input" placeholder="1">
                            <p class="st-help">Used for multi-day tours.</p>
                        </div>
                    </div>

                    <h3 class="st-sub">Status</h3>
                    <div class="tf-switches">
                        <label class="tf-switch-row">
                            <span class="min-w-0"><b>Active</b><small>Visible and bookable on the website.</small></span>
                            <span class="st-switch ml-auto"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $isEdit ? $tour->is_active : true)) aria-label="Active"><span></span></span>
                        </label>
                        <label class="tf-switch-row is-gold">
                            <span class="min-w-0"><b>Highlight</b><small>Featured on the home page and in menus.</small></span>
                            <span class="st-switch ml-auto"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $tour->is_featured)) aria-label="Highlight"><span></span></span>
                        </label>
                    </div>
                    <div class="mt-4 max-w-[12rem]">
                        <label class="st-label" for="t-order">Sort order</label>
                        <input id="t-order" type="number" name="order" min="0" value="{{ old('order', $tour->order ?? 0) }}" class="st-input">
                        <p class="st-help">Lower numbers come first.</p>
                    </div>
                </div>
            </section>

            {{-- ── Price ── --}}
            <section class="st-panel" data-panel="price">
                <div class="st-head"><span class="st-head-ico"><i class="fa-solid fa-tag"></i></span><div><h2>Price</h2><p>The "from" price per person shown on the website.</p></div></div>
                <div class="st-body">
                    <div class="st-grid st-grid-2">
                        <div>
                            <label class="st-label" for="t-price">Price from (per person) *</label>
                            <input id="t-price" type="number" step="0.01" min="0" name="price_from" value="{{ old('price_from', $tour->price_from) }}" required class="st-input @error('price_from') is-invalid @enderror">
                            @error('price_from')<p class="st-error">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="st-label" for="t-cur">Currency *</label>
                            <select id="t-cur" name="currency" class="st-input">
                                @foreach ($currencies + (isset($currencies[$currentCurrency]) ? [] : [$currentCurrency => $currentCurrency]) as $code => $label)
                                    <option value="{{ $code }}" @selected($currentCurrency === $code)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <label class="tf-switch-row mt-5">
                        <span class="grid h-10 w-10 flex-none place-items-center rounded-xl bg-slate-100 text-slate-500"><i class="fa-solid fa-eye-slash"></i></span>
                        <span class="min-w-0"><b>Hide the price</b><small>Shows "Preis auf Anfrage" (price on request) instead, so guests enquire first.</small></span>
                        <span class="st-switch ml-auto"><input type="checkbox" name="price_hidden" value="1" id="t-hide" @checked(old('price_hidden', $tour->price_hidden)) aria-label="Hide price"><span></span></span>
                    </label>
                    <p class="mt-4 text-sm text-slate-500">On the website: <b class="text-slate-800" id="t-price-preview"></b></p>
                </div>
            </section>

            {{-- ── Description ── --}}
            <section class="st-panel" data-panel="description">
                <div class="st-head"><span class="st-head-ico"><i class="fa-solid fa-align-left"></i></span><div><h2>Description</h2><p>The short intro on cards and the full text on the tour page.</p></div></div>
                <div class="st-body">
                    <label class="st-label" for="t-excerpt">Short description * <span class="tf-count" data-count-for="t-excerpt" data-max="500"></span></label>
                    <textarea id="t-excerpt" name="excerpt" rows="3" required class="st-input tf-textarea @error('excerpt') is-invalid @enderror">{{ old('excerpt', $tour->excerpt) }}</textarea>
                    @error('excerpt')<p class="st-error">{{ $message }}</p>@else<p class="st-help">One or two sentences shown on tour cards and in Google if no SEO description is set.</p>@enderror

                    <label class="st-label mt-6">Full description *</label>
                    <div class="tf-rte" id="t-rte">
                        <div class="tf-rte-bar" role="toolbar" aria-label="Text formatting">
                            <button type="button" data-cmd="formatBlock" data-val="h2" title="Heading">H2</button>
                            <button type="button" data-cmd="formatBlock" data-val="h3" title="Sub-heading">H3</button>
                            <button type="button" data-cmd="formatBlock" data-val="p" title="Paragraph"><i class="fa-solid fa-paragraph"></i></button>
                            <span class="sep"></span>
                            <button type="button" data-cmd="bold" title="Bold"><i class="fa-solid fa-bold"></i></button>
                            <button type="button" data-cmd="italic" title="Italic"><i class="fa-solid fa-italic"></i></button>
                            <span class="sep"></span>
                            <button type="button" data-cmd="insertUnorderedList" title="Bullet list"><i class="fa-solid fa-list-ul"></i></button>
                            <button type="button" data-cmd="insertOrderedList" title="Numbered list"><i class="fa-solid fa-list-ol"></i></button>
                            <button type="button" data-cmd="createLink" title="Link"><i class="fa-solid fa-link"></i></button>
                            <button type="button" data-cmd="removeFormat" title="Clear formatting"><i class="fa-solid fa-text-slash"></i></button>
                            <span class="sep"></span>
                            <button type="button" data-html title="Edit the HTML code" class="ml-auto"><i class="fa-solid fa-code mr-1"></i> HTML</button>
                        </div>
                        <div class="tf-rte-area" contenteditable="true" role="textbox" aria-multiline="true" aria-label="Full description"></div>
                        <textarea class="tf-rte-html" name="description" id="t-desc" spellcheck="false">{{ old('description', $tour->description) }}</textarea>
                    </div>
                    @error('description')<p class="st-error">{{ $message }}</p>@else<p class="st-help">Use headings and lists to make the text easy to scan. "HTML" shows the code behind it.</p>@enderror
                </div>
            </section>

            {{-- ── Highlights & inclusions ── --}}
            <section class="st-panel" data-panel="lists">
                <div class="st-head"><span class="st-head-ico"><i class="fa-solid fa-list-check"></i></span><div><h2>Highlights &amp; inclusions</h2><p>One entry per line. Press Enter in a line to add the next one.</p></div></div>
                <div class="st-body">
                    @foreach ($lists as $key => [$label, $help, $icon, $ph])
                        <div class="tf-block" data-list="{{ $key }}" data-placeholder="{{ $ph }}" data-icon="{{ $icon }}">
                            <div class="tf-block-head"><i class="{{ $icon }} {{ $key === 'excluded' ? 'text-rose-400' : ($key === 'included' ? 'text-emerald-500' : 'text-amber-400') }}"></i> {{ $label }} <span class="text-xs font-semibold text-slate-400" data-list-count></span></div>
                            <p class="mb-3 text-xs text-slate-400">{{ $help }}</p>
                            <div class="tf-list" data-list-items>
                                @foreach ($listValues[$key] as $v)
                                    <div class="tf-li" data-li>
                                        <input type="text" name="{{ $key }}[]" value="{{ $v }}" class="st-input" placeholder="{{ $ph }}">
                                        <button type="button" class="tf-mini" data-up title="Move up"><i class="fa-solid fa-arrow-up"></i></button>
                                        <button type="button" class="tf-mini" data-down title="Move down"><i class="fa-solid fa-arrow-down"></i></button>
                                        <button type="button" class="tf-mini is-danger" data-del title="Remove"><i class="fa-regular fa-trash-can"></i></button>
                                    </div>
                                @endforeach
                            </div>
                            <button type="button" class="tf-add" data-list-add><i class="fa-solid fa-plus"></i> Add entry</button>
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- ── FAQ ── --}}
            <section class="st-panel" data-panel="faq">
                <div class="st-head"><span class="st-head-ico"><i class="fa-solid fa-circle-question"></i></span><div><h2>FAQ</h2><p>Questions guests often ask about this tour. Also given to Google as FAQ data.</p></div></div>
                <div class="st-body">
                    <div id="t-faqs">
                        @foreach ($faqs as $i => $faq)
                            <div class="tf-faq" data-faq>
                                <div class="tf-faq-head">
                                    <span class="flex-1">Question <span data-faq-no>{{ $i + 1 }}</span></span>
                                    <button type="button" class="tf-mini" data-up title="Move up"><i class="fa-solid fa-arrow-up"></i></button>
                                    <button type="button" class="tf-mini" data-down title="Move down"><i class="fa-solid fa-arrow-down"></i></button>
                                    <button type="button" class="tf-mini is-danger" data-del title="Remove"><i class="fa-regular fa-trash-can"></i></button>
                                </div>
                                <div class="tf-faq-body">
                                    <input type="text" name="faqs[{{ $i }}][question]" value="{{ $faq['question'] ?? '' }}" class="st-input" placeholder="Question">
                                    <textarea name="faqs[{{ $i }}][answer]" rows="3" class="st-input tf-textarea" placeholder="Answer">{{ $faq['answer'] ?? '' }}</textarea>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <p class="text-sm text-slate-400 {{ count($faqs) ? 'hidden' : '' }}" id="t-faq-empty">No questions yet.</p>
                    <button type="button" class="tf-add" id="t-faq-add"><i class="fa-solid fa-plus"></i> Add question</button>
                    <template id="t-faq-tpl">
                        <div class="tf-faq" data-faq>
                            <div class="tf-faq-head">
                                <span class="flex-1">Question <span data-faq-no></span></span>
                                <button type="button" class="tf-mini" data-up title="Move up"><i class="fa-solid fa-arrow-up"></i></button>
                                <button type="button" class="tf-mini" data-down title="Move down"><i class="fa-solid fa-arrow-down"></i></button>
                                <button type="button" class="tf-mini is-danger" data-del title="Remove"><i class="fa-regular fa-trash-can"></i></button>
                            </div>
                            <div class="tf-faq-body">
                                <input type="text" name="faqs[__I__][question]" class="st-input" placeholder="Question">
                                <textarea name="faqs[__I__][answer]" rows="3" class="st-input tf-textarea" placeholder="Answer"></textarea>
                            </div>
                        </div>
                    </template>
                </div>
            </section>

            {{-- ── Availability & map ── --}}
            <section class="st-panel" data-panel="availability">
                <div class="st-head"><span class="st-head-ico"><i class="fa-solid fa-calendar-days"></i></span><div><h2>Availability &amp; map</h2><p>On which weekdays the tour runs and where it takes place.</p></div></div>
                <div class="st-body">
                    <div class="mb-2 flex flex-wrap items-center justify-between gap-2">
                        <p class="st-label mb-0">Runs on</p>
                        <div class="flex gap-1 text-xs font-semibold">
                            <button type="button" class="rounded-lg px-2.5 py-1.5 text-[var(--zw-blue-dark)] hover:bg-[var(--zw-blue-soft)]" data-days="all">Every day</button>
                            <button type="button" class="rounded-lg px-2.5 py-1.5 text-slate-500 hover:bg-slate-100" data-days="none">Clear</button>
                        </div>
                    </div>
                    <div class="tf-days">
                        @foreach ($weekdayLabels as $value => $label)
                            <label class="tf-day"><input type="checkbox" name="available_days[]" value="{{ $value }}" @checked(in_array($value, $selectedDays))><span>{{ $label }}</span></label>
                        @endforeach
                    </div>
                    <p class="st-help">Leave all empty if the tour runs on request.</p>

                    <div class="mt-5">
                        <label class="st-label" for="t-avnote">Availability note</label>
                        <input id="t-avnote" type="text" name="availability_note" value="{{ old('availability_note', $tour->availability_note) }}" class="st-input" placeholder="e.g. Täglich bei gutem Wetter, Start 8:00 Uhr">
                    </div>

                    <h3 class="st-sub">Map location</h3>
                    <div class="st-grid st-grid-2">
                        <div>
                            <label class="st-label" for="t-lat">Latitude</label>
                            <input id="t-lat" type="number" step="0.0000001" name="latitude" value="{{ old('latitude', $tour->latitude) }}" class="st-input @error('latitude') is-invalid @enderror" placeholder="-6.1659">
                            @error('latitude')<p class="st-error">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="st-label" for="t-lng">Longitude</label>
                            <input id="t-lng" type="number" step="0.0000001" name="longitude" value="{{ old('longitude', $tour->longitude) }}" class="st-input @error('longitude') is-invalid @enderror" placeholder="39.2026">
                            @error('longitude')<p class="st-error">{{ $message }}</p>@enderror
                        </div>
                    </div>
                    <p class="st-help">Tip: in Google Maps, right-click the place and click the numbers at the top to copy them. You can paste "-6.16, 39.20" into either field.</p>
                    <iframe class="tf-map mt-4" id="t-map" title="Map preview" loading="lazy" hidden></iframe>
                </div>
            </section>

            {{-- ── Photos ── --}}
            <section class="st-panel" data-panel="photos">
                <div class="st-head"><span class="st-head-ico"><i class="fa-solid fa-images"></i></span><div><h2>Photos</h2><p>The main photo and the gallery on the tour page.</p></div></div>
                <div class="st-body">
                    <x-admin.media-field name="featured_image" label="Main photo" :value="$isEdit ? $tour->featured_image : null" help="Shown on tour cards and at the top of the tour page. Landscape, at least 1200 px wide." />
                    @error('featured_image')<p class="st-error">{{ $message }}</p>@enderror

                    <h3 class="st-sub">Gallery @if ($isEdit && $tour->gallery->count())<span class="normal-case tracking-normal">({{ $tour->gallery->count() }})</span>@endif</h3>
                    @if ($isEdit && $tour->gallery->isNotEmpty())
                        <div class="tf-gallery mb-5">
                            @foreach ($tour->gallery as $image)
                                <figure>
                                    <img src="{{ $image->image_url }}" alt="" loading="lazy">
                                    {{-- remove form lives outside this form (see the end of the file) --}}
                                    <button type="submit" form="zw-gallery-del-{{ $image->id }}" title="Remove from gallery" aria-label="Remove image from gallery"><i class="fa-solid fa-xmark"></i></button>
                                </figure>
                            @endforeach
                        </div>
                    @endif
                    <x-admin.media-field name="gallery_images" :label="$isEdit ? 'Add photos to the gallery' : 'Gallery photos'" multiple />
                    @error('gallery_images.*')<p class="st-error">{{ $message }}</p>@enderror
                </div>
            </section>

            {{-- ── Destinations ── --}}
            <section class="st-panel" data-panel="destinations">
                <div class="st-head"><span class="st-head-ico"><i class="fa-solid fa-map-location-dot"></i></span><div class="min-w-0 flex-1"><h2>Destinations</h2><p>The tour is listed on the page of each selected destination.</p></div>
                    <a href="{{ route('admin.destinations.index') }}" class="st-btn st-btn-ghost hidden flex-none sm:inline-flex">Manage</a></div>
                <div class="st-body">
                    <div class="flex flex-wrap gap-2">
                        @forelse ($destinations ?? [] as $dest)
                            <label class="tf-dest"><input type="checkbox" name="destinations[]" value="{{ $dest->id }}" class="rounded border-slate-300" @checked(in_array($dest->id, $tourDest))> {{ $dest->name }}</label>
                        @empty
                            <p class="text-sm text-slate-400">No destinations yet. <a href="{{ route('admin.destinations.index') }}" class="font-semibold text-[var(--zw-blue-dark)]">Create one</a>.</p>
                        @endforelse
                    </div>
                </div>
            </section>

            {{-- ── SEO ── --}}
            <section class="st-panel" data-panel="seo">
                <div class="st-head"><span class="st-head-ico"><i class="fa-solid fa-magnifying-glass"></i></span><div><h2>Google (SEO)</h2><p>Optional. Leave empty to use the title and short description.</p></div></div>
                <div class="st-body">
                    <label class="st-label" for="t-mt">Page title <span class="tf-count" data-count-for="t-mt" data-max="60"></span></label>
                    <input id="t-mt" type="text" name="meta_title" value="{{ old('meta_title', $tour->meta_title) }}" class="st-input @error('meta_title') is-invalid @enderror" placeholder="Uses the tour title">
                    @error('meta_title')<p class="st-error">{{ $message }}</p>@enderror

                    <label class="st-label mt-5" for="t-md">Meta description <span class="tf-count" data-count-for="t-md" data-max="160"></span></label>
                    <textarea id="t-md" name="meta_description" rows="3" maxlength="255" class="st-input tf-textarea @error('meta_description') is-invalid @enderror" placeholder="Uses the short description">{{ old('meta_description', $tour->meta_description) }}</textarea>
                    @error('meta_description')<p class="st-error">{{ $message }}</p>@enderror

                    <p class="st-label mt-6">Preview in Google</p>
                    <div class="tf-serp">
                        <small>harrydeutscherreiseleiter.com › sansibar-touren</small>
                        <b id="t-serp-title"></b>
                        <p id="t-serp-desc"></p>
                    </div>
                </div>
            </section>

            <div class="st-save" id="st-save">
                <p class="st-save-msg"><i class="fa-solid fa-circle-check" id="st-save-ico"></i><span id="st-save-text">{{ $isEdit ? 'All changes saved' : 'New tour' }}</span></p>
                <a href="{{ route('admin.tours.index') }}" class="st-btn st-btn-ghost ml-auto">Cancel</a>
                <button type="submit" class="st-btn st-btn-primary"><i class="fa-solid fa-floppy-disk"></i> {{ $isEdit ? 'Save changes' : 'Create tour' }}</button>
            </div>
        </div>
    </div>
</form>

@if ($isEdit)
    @foreach ($tour->gallery as $image)
        <form id="zw-gallery-del-{{ $image->id }}" method="POST" action="{{ route('admin.tours.gallery.destroy', [$tour, $image]) }}" class="hidden"
              data-confirm-title="Remove image?" data-confirm="This photo will be removed from this tour's gallery. It stays in the Media Library.">
            @csrf @method('DELETE')
        </form>
    @endforeach
@endif

<script>
(function () {
    let initial = null, submitting = false;
    const form = document.getElementById('st-form');
    const $ = (sel, root = form) => root.querySelector(sel);
    const $$ = (sel, root = form) => Array.from(root.querySelectorAll(sel));

    /* ── section tabs ── */
    const tabs = $$('.st-tab'), panels = $$('.st-panel');
    const names = tabs.map(t => t.dataset.tab);
    function show(name, push) {
        if (!names.includes(name)) name = 'general';
        tabs.forEach(t => { const on = t.dataset.tab === name; t.classList.toggle('is-active', on); t.setAttribute('aria-selected', on); });
        panels.forEach(p => p.classList.toggle('is-active', p.dataset.panel === name));
        if (push) history.replaceState(null, '', '#' + name);
        $('.st-tab.is-active')?.scrollIntoView({ block: 'nearest', inline: 'center' });
        if (name === 'availability') updateMap();
    }
    tabs.forEach(t => t.addEventListener('click', () => show(t.dataset.tab, true)));
    show(@json(array_key_first($errorSections)) || location.hash.slice(1) || 'general', false);

    $('#t-title').addEventListener('input', e => { document.getElementById('tf-hero-title').textContent = e.target.value || 'New tour'; });

    /* ── character counters ── */
    $$('[data-count-for]').forEach(c => {
        const field = document.getElementById(c.dataset.countFor), max = +c.dataset.max;
        const upd = () => { const n = field.value.length; c.textContent = n + ' / ' + max; c.classList.toggle('is-over', n > max); };
        field.addEventListener('input', upd); upd();
    });

    /* ── price preview ── */
    const priceUpd = () => {
        const v = parseFloat($('#t-price').value || 0), cur = $('#t-cur').value;
        const sym = { EUR: '€', USD: '$', GBP: '£' }[cur] || cur;
        $('#t-price-preview').textContent = $('#t-hide').checked ? 'Preis auf Anfrage' : 'Ab ' + v.toLocaleString('de-DE', { maximumFractionDigits: 2 }) + ' ' + sym + ' p. P.';
    };
    ['#t-price', '#t-cur', '#t-hide'].forEach(s => $(s).addEventListener('input', priceUpd)); $('#t-hide').addEventListener('change', priceUpd); priceUpd();

    /* ── rich text description ── */
    const rte = $('#t-rte'), area = $('.tf-rte-area', rte), html = $('#t-desc');
    area.innerHTML = html.value;
    let rteEdited = false;   // keep the stored HTML byte-for-byte unless the text is actually edited
    const syncToHtml = () => { if (rteEdited && !rte.classList.contains('is-html')) { html.value = area.innerHTML.trim() === '<br>' ? '' : area.innerHTML; } };
    area.addEventListener('input', () => { rteEdited = true; syncToHtml(); dirty(); });
    $$('.tf-rte-bar [data-cmd]', rte).forEach(b => b.addEventListener('mousedown', e => {
        e.preventDefault();
        if (rte.classList.contains('is-html')) return;
        let val = b.dataset.val || null;
        if (b.dataset.cmd === 'createLink') { val = prompt('Link address (https://…)', 'https://'); if (!val) return; }
        document.execCommand(b.dataset.cmd, false, val);
        rteEdited = true; syncToHtml(); dirty();
    }));
    $('[data-html]', rte).addEventListener('click', e => {
        const toHtml = !rte.classList.contains('is-html');
        if (toHtml) { syncToHtml(); } else { area.innerHTML = html.value; rteEdited = false; }
        rte.classList.toggle('is-html', toHtml);
        e.currentTarget.classList.toggle('is-on', toHtml);
    });
    area.addEventListener('paste', e => {   // paste as plain text so foreign styles don't sneak in
        e.preventDefault();
        document.execCommand('insertText', false, (e.clipboardData || window.clipboardData).getData('text/plain'));
    });

    /* ── list editors (highlights / included / excluded) ── */
    $$('[data-list]').forEach(block => {
        const key = block.dataset.list, list = $('[data-list-items]', block);
        const row = (val = '') => {
            const d = document.createElement('div'); d.className = 'tf-li'; d.dataset.li = '';
            d.innerHTML = '<input type="text" class="st-input"><button type="button" class="tf-mini" data-up title="Move up"><i class="fa-solid fa-arrow-up"></i></button><button type="button" class="tf-mini" data-down title="Move down"><i class="fa-solid fa-arrow-down"></i></button><button type="button" class="tf-mini is-danger" data-del title="Remove"><i class="fa-regular fa-trash-can"></i></button>';
            const inp = d.querySelector('input'); inp.name = key + '[]'; inp.value = val; inp.placeholder = block.dataset.placeholder;
            return d;
        };
        const refresh = () => {
            const items = $$('[data-li]', list);
            items.forEach((li, i) => { li.querySelector('[data-up]').disabled = i === 0; li.querySelector('[data-down]').disabled = i === items.length - 1; });
            $('[data-list-count]', block).textContent = items.length ? '(' + items.length + ')' : '';
            dirty();
        };
        $('[data-list-add]', block).addEventListener('click', () => { const r = row(); list.appendChild(r); r.querySelector('input').focus(); refresh(); });
        list.addEventListener('click', e => {
            const li = e.target.closest('[data-li]'); if (!li) return;
            if (e.target.closest('[data-del]')) { li.remove(); refresh(); }
            else if (e.target.closest('[data-up]') && li.previousElementSibling) { li.previousElementSibling.before(li); refresh(); }
            else if (e.target.closest('[data-down]') && li.nextElementSibling) { li.nextElementSibling.after(li); refresh(); }
        });
        list.addEventListener('keydown', e => {
            const li = e.target.closest('[data-li]'); if (!li || e.target.tagName !== 'INPUT') return;
            if (e.key === 'Enter') { e.preventDefault(); const r = row(); li.after(r); r.querySelector('input').focus(); refresh(); }
            if (e.key === 'Backspace' && e.target.value === '' && $$('[data-li]', list).length > 1) {
                e.preventDefault(); const prev = li.previousElementSibling || li.nextElementSibling; li.remove(); prev?.querySelector('input').focus(); refresh();
            }
        });
        // paste several lines at once → one entry per line
        list.addEventListener('paste', e => {
            const text = (e.clipboardData || window.clipboardData).getData('text/plain');
            const lines = text.split(/\r?\n/).map(s => s.replace(/^[\s•\-*–]+/, '').trim()).filter(Boolean);
            if (lines.length < 2) return;
            e.preventDefault();
            const li = e.target.closest('[data-li]'); e.target.value = e.target.value + lines[0];
            let after = li; lines.slice(1).forEach(l => { const r = row(l); after.after(r); after = r; });
            refresh();
        });
        if (!$$('[data-li]', list).length) list.appendChild(row());
        refresh();
    });

    /* ── FAQ editor ── */
    const faqs = $('#t-faqs'), faqTpl = $('#t-faq-tpl');
    const faqRefresh = () => {
        const items = $$('[data-faq]', faqs);
        items.forEach((f, i) => {
            f.querySelector('[data-faq-no]').textContent = i + 1;
            f.querySelectorAll('[name]').forEach(el => { el.name = el.name.replace(/faqs\[[^\]]*\]/, 'faqs[' + i + ']'); });
            f.querySelector('[data-up]').disabled = i === 0; f.querySelector('[data-down]').disabled = i === items.length - 1;
        });
        $('#t-faq-empty').classList.toggle('hidden', items.length > 0);
        dirty();
    };
    $('#t-faq-add').addEventListener('click', () => { faqs.insertAdjacentHTML('beforeend', faqTpl.innerHTML); faqRefresh(); faqs.lastElementChild.querySelector('input').focus(); });
    faqs.addEventListener('click', e => {
        const f = e.target.closest('[data-faq]'); if (!f) return;
        if (e.target.closest('[data-del]')) { f.remove(); faqRefresh(); }
        else if (e.target.closest('[data-up]') && f.previousElementSibling) { f.previousElementSibling.before(f); faqRefresh(); }
        else if (e.target.closest('[data-down]') && f.nextElementSibling) { f.nextElementSibling.after(f); faqRefresh(); }
    });

    /* ── weekdays + map ── */
    $$('[data-days]').forEach(b => b.addEventListener('click', () => {
        $$('input[name="available_days[]"]').forEach(c => { c.checked = b.dataset.days === 'all'; }); dirty();
    }));
    const lat = $('#t-lat'), lng = $('#t-lng'), map = $('#t-map');
    [lat, lng].forEach(inp => inp.addEventListener('paste', e => {   // "-6.16, 39.20" pasted into one field
        const m = (e.clipboardData || window.clipboardData).getData('text').match(/(-?\d+(?:\.\d+)?)\s*[,;\s]\s*(-?\d+(?:\.\d+)?)/);
        if (m) { e.preventDefault(); lat.value = m[1]; lng.value = m[2]; updateMap(); dirty(); }
    }));
    let mapTimer;
    function updateMap() {
        clearTimeout(mapTimer);
        mapTimer = setTimeout(() => {
            const a = parseFloat(lat.value), o = parseFloat(lng.value);
            if (isNaN(a) || isNaN(o) || !map.closest('.st-panel').classList.contains('is-active')) { if (isNaN(a) || isNaN(o)) map.hidden = true; return; }
            const d = 0.03, src = 'https://www.openstreetmap.org/export/embed.html?bbox=' + (o - d) + ',' + (a - d) + ',' + (o + d) + ',' + (a + d) + '&marker=' + a + ',' + o + '&layer=mapnik';
            if (map.dataset.src !== src) { map.src = src; map.dataset.src = src; }
            map.hidden = false;
        }, 400);
    }
    [lat, lng].forEach(i => i.addEventListener('input', updateMap));

    /* ── Google preview ── */
    const serp = () => {
        $('#t-serp-title').textContent = ($('#t-mt').value || $('#t-title').value || 'Tour title') + ' | Harry Deutscher Reiseleiter Zanzibar';
        $('#t-serp-desc').textContent = $('#t-md').value || $('#t-excerpt').value || 'Short description of the tour…';
    };
    ['#t-mt', '#t-md', '#t-title', '#t-excerpt'].forEach(s => $(s).addEventListener('input', serp)); serp();

    /* ── unsaved changes ── */
    const bar = document.getElementById('st-save');
    const snapshot = () => { syncToHtml(); const out = []; for (const [k, v] of new FormData(form).entries()) out.push(k + '=' + (v instanceof File ? v.name : v)); return out.join('&'); };
    function dirty() {
        if (initial === null) return;
        const changed = snapshot() !== initial;
        bar.classList.toggle('is-dirty', changed);
        document.getElementById('st-save-text').textContent = changed ? 'You have unsaved changes' : @json($isEdit ? 'All changes saved' : 'New tour');
        document.getElementById('st-save-ico').className = changed ? 'fa-solid fa-circle-exclamation' : 'fa-solid fa-circle-check';
    }
    form.addEventListener('input', dirty);
    form.addEventListener('change', dirty);
    form.addEventListener('submit', e => {
        syncToHtml();
        // the browser can't focus hidden required fields, so check here and open the right section
        const missing = $$('[required]').find(el => !String(el.value).trim());
        const descEmpty = !html.value.replace(/<[^>]*>|&nbsp;|\s/g, '');
        if (missing || descEmpty) {
            e.preventDefault();
            const target = missing || area;
            show(target.closest('.st-panel').dataset.panel, true);
            target.classList?.add('is-invalid');
            setTimeout(() => target.focus(), 50);
            window.showToast?.(missing ? 'Please fill in: ' + (form.querySelector('label[for="' + missing.id + '"]')?.textContent.replace('*', '').trim() || 'required field') : 'Please write a description.', 'error');
            return;
        }
        submitting = true;
    });
    window.addEventListener('beforeunload', e => { if (!submitting && initial !== null && snapshot() !== initial) { e.preventDefault(); e.returnValue = ''; } });
    initial = snapshot();
})();
</script>
