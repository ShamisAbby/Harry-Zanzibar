@php $isEdit = $destination->exists; @endphp
<form method="POST" action="{{ $isEdit ? route('admin.destinations.update', $destination) : route('admin.destinations.store') }}" enctype="multipart/form-data" class="grid grid-cols-1 gap-6 xl:grid-cols-[minmax(0,1fr)_22rem]">
    @csrf
    @if ($isEdit) @method('PUT') @endif

    <div class="min-w-0 space-y-6">
        <div class="rounded-xl bg-white p-5 shadow-sm">
            <h2 class="mb-4 text-sm font-bold text-slate-700">Destination</h2>
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">Name *</label>
                    <input type="text" name="name" id="d-name" value="{{ old('name', $destination->name) }}" required placeholder="e.g. Nungwi"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[var(--zanzibar-primary)] focus:outline-none">
                    @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">Web address</label>
                    <div class="flex items-center rounded-lg border border-slate-300 text-sm focus-within:border-[var(--zanzibar-primary)]">
                        <span class="whitespace-nowrap pl-3 text-slate-400">/reiseziele/</span>
                        <input type="text" name="slug" id="d-slug" value="{{ old('slug', $destination->slug) }}" placeholder="filled from the name"
                               class="min-w-0 flex-1 rounded-lg border-0 px-1 py-2 text-sm focus:outline-none focus:ring-0" data-touched="{{ $isEdit ? '1' : '' }}">
                    </div>
                </div>
                <div class="md:col-span-2">
                    <label class="mb-1 block text-sm font-medium text-slate-700">Short line (on cards)</label>
                    <input type="text" name="tagline" value="{{ old('tagline', $destination->tagline) }}" placeholder="Weiße Strände · Sonnenuntergänge · Dhau-Boote"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div class="md:col-span-2">
                    <label class="mb-1 block text-sm font-medium text-slate-700">Intro (under the title on its page)</label>
                    <textarea name="intro" rows="2" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('intro', $destination->intro) }}</textarea>
                </div>
                <div class="md:col-span-2">
                    <label class="mb-1 block text-sm font-medium text-slate-700">Description</label>
                    <textarea name="description" rows="9" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm leading-relaxed">{{ old('description', $destination->description) }}</textarea>
                    <p class="mt-1 text-xs text-slate-400">Plain text. Leave an empty line between paragraphs.</p>
                </div>
            </div>
        </div>

        <div class="rounded-xl bg-white p-5 shadow-sm">
            <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                <h2 class="text-sm font-bold text-slate-700">Tours at this destination <span class="font-normal text-slate-400" id="d-tour-count"></span></h2>
                <input type="search" id="d-tour-filter" placeholder="Filter tours…" class="w-48 rounded-lg border border-slate-300 px-3 py-1.5 text-sm">
            </div>
            <p class="mb-3 text-xs text-slate-400">Ticked tours are listed on the destination page.</p>
            <div class="grid grid-cols-1 gap-2 md:grid-cols-2" id="d-tours">
                @forelse ($tours as $tour)
                    <label class="flex cursor-pointer items-start gap-3 rounded-lg border border-slate-200 px-3 py-2.5 text-sm hover:border-[var(--zanzibar-primary)] has-[:checked]:border-[var(--zanzibar-primary)] has-[:checked]:bg-sky-50/60" data-tour-name="{{ mb_strtolower($tour->title.' '.$tour->location_name) }}">
                        <input type="checkbox" name="tours[]" value="{{ $tour->id }}" class="mt-0.5 rounded border-slate-300" @checked(in_array($tour->id, array_map('intval', $selected)))>
                        <span class="min-w-0">
                            <span class="block font-medium text-slate-700">{{ $tour->title }} @unless ($tour->is_active)<span class="ml-1 text-xs font-normal text-slate-400">(inactive)</span>@endunless</span>
                            <span class="block truncate text-xs text-slate-400">{{ $tour->location_name ?: $tour->category?->name }}</span>
                        </span>
                    </label>
                @empty
                    <p class="text-sm text-slate-400">No tours yet.</p>
                @endforelse
            </div>
        </div>

        <div class="rounded-xl bg-white p-5 shadow-sm">
            <h2 class="mb-4 text-sm font-bold text-slate-700">Google (SEO)</h2>
            <div class="grid grid-cols-1 gap-4">
                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">Page title</label>
                    <input type="text" name="meta_title" value="{{ old('meta_title', $destination->meta_title) }}" placeholder="Leave empty to use: Name – Sansibar entdecken"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">Meta description</label>
                    <textarea name="meta_description" rows="2" placeholder="Leave empty to use the intro" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('meta_description', $destination->meta_description) }}</textarea>
                </div>
            </div>
        </div>
    </div>

    <aside class="min-w-0 space-y-6">
        <div class="rounded-xl bg-white p-5 shadow-sm">
            <h2 class="mb-4 text-sm font-bold text-slate-700">Photo</h2>
            <x-admin.media-field name="image" label="Destination photo" :value="$destination->image" :url="$destination->image ? $destination->image_url : null" help="Landscape, at least 1600 px wide." />
            @error('image')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div class="rounded-xl bg-white p-5 shadow-sm">
            <h2 class="mb-4 text-sm font-bold text-slate-700">Visibility</h2>
            <label class="mb-3 flex items-start gap-3 text-sm">
                <input type="checkbox" name="is_active" value="1" class="mt-0.5 rounded border-slate-300" @checked(old('is_active', $destination->is_active))>
                <span><b class="block text-slate-700">Active</b><span class="text-xs text-slate-400">Has its own page on the website.</span></span>
            </label>
            <label class="mb-4 flex items-start gap-3 text-sm">
                <input type="checkbox" name="show_on_home" value="1" class="mt-0.5 rounded border-slate-300" @checked(old('show_on_home', $destination->show_on_home))>
                <span><b class="block text-slate-700">Show on home page</b><span class="text-xs text-slate-400">In the "Sansibars schönste Orte" section.</span></span>
            </label>
            <label class="mb-1 block text-sm font-medium text-slate-700">Order</label>
            <input type="number" name="order" min="0" value="{{ old('order', $destination->order) }}" class="w-28 rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>

        <div class="flex gap-3">
            <a href="{{ route('admin.destinations.index') }}" class="flex-1 rounded-lg border border-slate-300 px-5 py-2.5 text-center text-sm font-medium text-slate-600 hover:bg-slate-50">Cancel</a>
            <button type="submit" class="flex-1 rounded-lg bg-[var(--zanzibar-primary)] px-6 py-2.5 text-sm font-semibold text-white hover:opacity-90">{{ $isEdit ? 'Save' : 'Create' }}</button>
        </div>
        @if ($isEdit)
            <a href="{{ route('destinations.show', $destination->slug) }}" target="_blank" rel="noopener" class="block text-center text-sm font-semibold text-[var(--zanzibar-primary)]"><i class="fa-solid fa-arrow-up-right-from-square mr-1"></i> View on website</a>
        @endif
    </aside>
</form>

<script>
(function () {
    const name = document.getElementById('d-name'), slug = document.getElementById('d-slug');
    const toSlug = v => v.toLowerCase().replace(/ä/g, 'ae').replace(/ö/g, 'oe').replace(/ü/g, 'ue').replace(/ß/g, 'ss')
        .normalize('NFD').replace(/[̀-ͯ]/g, '').replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    slug.addEventListener('input', () => { slug.dataset.touched = slug.value ? '1' : ''; });
    name.addEventListener('input', () => { if (!slug.dataset.touched) slug.value = toSlug(name.value); });

    const boxes = document.querySelectorAll('#d-tours input[type=checkbox]');
    const count = () => { document.getElementById('d-tour-count').textContent = '(' + [...boxes].filter(b => b.checked).length + ' selected)'; };
    boxes.forEach(b => b.addEventListener('change', count)); count();
    document.getElementById('d-tour-filter').addEventListener('input', e => {
        const q = e.target.value.trim().toLowerCase();
        document.querySelectorAll('#d-tours [data-tour-name]').forEach(l => { l.style.display = !q || l.dataset.tourName.includes(q) ? '' : 'none'; });
    });
})();
</script>
