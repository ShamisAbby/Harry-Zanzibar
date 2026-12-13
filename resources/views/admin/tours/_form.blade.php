@php
    $isEdit = $tour->exists;
    $faqQuestions = old('faq_questions', collect($tour->faqs ?? [])->pluck('question')->implode("\n"));
    $faqAnswers = old('faq_answers', collect($tour->faqs ?? [])->pluck('answer')->implode("\n"));
    $weekdayLabels = ['mon' => 'Mo', 'tue' => 'Di', 'wed' => 'Mi', 'thu' => 'Do', 'fri' => 'Fr', 'sat' => 'Sa', 'sun' => 'So'];
    $selectedDays = old('available_days', $tour->available_days ?? []);
@endphp

<form method="POST" action="{{ $isEdit ? route('admin.tours.update', $tour) : route('admin.tours.store') }}" enctype="multipart/form-data" class="space-y-6">
    @csrf
    @if ($isEdit) @method('PUT') @endif

    <div class="rounded-xl bg-white p-5 shadow-sm">
        <h2 class="mb-4 text-sm font-bold text-slate-700">Basic details</h2>
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div class="md:col-span-2">
                <label class="mb-1 block text-sm font-medium text-slate-700">Title *</label>
                <input type="text" name="title" value="{{ old('title', $tour->title) }}" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[var(--zanzibar-primary)] focus:outline-none">
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Category *</label>
                <select name="tour_category_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="">– Select –</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('tour_category_id', $tour->tour_category_id) == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Location</label>
                <input type="text" name="location_name" value="{{ old('location_name', $tour->location_name) }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="md:col-span-2">
                <label class="mb-1 block text-sm font-medium text-slate-700">Short description (excerpt) *</label>
                <textarea name="excerpt" rows="2" required
                          class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('excerpt', $tour->excerpt) }}</textarea>
            </div>
            <div class="md:col-span-2">
                <label class="mb-1 block text-sm font-medium text-slate-700">Description (HTML) *</label>
                <textarea name="description" rows="8"
                          class="w-full rounded-lg border border-slate-300 px-3 py-2 font-mono text-xs">{{ old('description', $tour->description) }}</textarea>
                <p class="mt-1 text-xs text-slate-400">Simple HTML is allowed (e.g. &lt;p&gt;, &lt;h2&gt;, &lt;ul&gt;).</p>
            </div>
        </div>
    </div>

    <div class="rounded-xl bg-white p-5 shadow-sm">
        <h2 class="mb-4 text-sm font-bold text-slate-700">Duration & price</h2>
        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Duration label *</label>
                <input type="text" name="duration_label" value="{{ old('duration_label', $tour->duration_label) }}" required placeholder="e.g. Full day (approx. 8 hours)"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Duration (days)</label>
                <input type="number" name="duration_days" value="{{ old('duration_days', $tour->duration_days) }}" min="1"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div></div>
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Price from *</label>
                <input type="number" step="0.01" name="price_from" value="{{ old('price_from', $tour->price_from) }}" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Currency *</label>
                <input type="text" name="currency" value="{{ old('currency', $tour->currency ?? 'EUR') }}" maxlength="3" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="flex items-end gap-2">
                <label class="flex items-center gap-2 text-sm text-slate-700">
                    <input type="checkbox" name="price_hidden" value="1" @checked(old('price_hidden', $tour->price_hidden)) class="rounded border-slate-300">
                    Hide price (enquiry only)
                </label>
            </div>
        </div>
    </div>

    <div class="rounded-xl bg-white p-5 shadow-sm">
        <h2 class="mb-4 text-sm font-bold text-slate-700">Content (highlights / included / excluded)</h2>
        <p class="mb-3 text-xs text-slate-400">One entry per line (commas are also accepted as separators).</p>
        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Highlights</label>
                <textarea name="highlights_input" rows="6" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('highlights_input', implode("\n", $tour->highlights ?? [])) }}</textarea>
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Included</label>
                <textarea name="included_input" rows="6" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('included_input', implode("\n", $tour->included ?? [])) }}</textarea>
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Excluded</label>
                <textarea name="excluded_input" rows="6" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('excluded_input', implode("\n", $tour->excluded ?? [])) }}</textarea>
            </div>
        </div>
    </div>

    <div class="rounded-xl bg-white p-5 shadow-sm">
        <h2 class="mb-4 text-sm font-bold text-slate-700">FAQs</h2>
        <p class="mb-3 text-xs text-slate-400">Questions and answers live in two fields, matched line by line (line 1 question &harr; line 1 answer, and so on).</p>
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Questions (one per line)</label>
                <textarea name="faq_questions" rows="5" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ $faqQuestions }}</textarea>
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Answers (one per line)</label>
                <textarea name="faq_answers" rows="5" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ $faqAnswers }}</textarea>
            </div>
        </div>
    </div>

    <div class="rounded-xl bg-white p-5 shadow-sm">
        <h2 class="mb-4 text-sm font-bold text-slate-700">Availability</h2>
        <div class="mb-4 flex flex-wrap gap-3">
            @foreach ($weekdayLabels as $value => $label)
                <label class="flex items-center gap-1.5 rounded-lg border border-slate-200 px-3 py-1.5 text-sm">
                    <input type="checkbox" name="available_days[]" value="{{ $value }}" @checked(in_array($value, $selectedDays)) class="rounded border-slate-300">
                    {{ $label }}
                </label>
            @endforeach
        </div>
        <label class="mb-1 block text-sm font-medium text-slate-700">Availability note</label>
        <input type="text" name="availability_note" value="{{ old('availability_note', $tour->availability_note) }}"
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
    </div>

    <div class="rounded-xl bg-white p-5 shadow-sm">
        <h2 class="mb-4 text-sm font-bold text-slate-700">Location (map)</h2>
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Latitude</label>
                <input type="number" step="0.0000001" name="latitude" value="{{ old('latitude', $tour->latitude) }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Longitude</label>
                <input type="number" step="0.0000001" name="longitude" value="{{ old('longitude', $tour->longitude) }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
        </div>
    </div>

    <div class="rounded-xl bg-white p-5 shadow-sm">
        <h2 class="mb-4 text-sm font-bold text-slate-700">Images</h2>
        <div class="mb-6">
            <x-admin.media-field name="featured_image" label="Featured image" :value="$isEdit ? $tour->featured_image : null" help="Shown on tour cards and at the top of the tour page. Landscape photos (at least 1200 px wide) work best." />
        </div>
        @if ($isEdit)
            <div class="mb-4">
                <label class="mb-1 block text-sm font-medium text-slate-700">Current gallery</label>
                <div class="flex flex-wrap gap-3">
                    @foreach ($tour->gallery as $image)
                        <div class="relative">
                            <img src="{{ $image->image_url }}" class="h-20 w-28 rounded-lg object-cover">
                            {{-- The remove form lives outside the main tour form (see the end of
                                 this file): nested forms are invalid HTML and the browser would
                                 submit the *tour* form with _method=DELETE instead. --}}
                            <button type="submit" form="zw-gallery-del-{{ $image->id }}" class="absolute -right-1 -top-1 flex h-6 w-6 items-center justify-center rounded-full bg-red-500 text-xs text-white shadow" aria-label="Remove image from gallery">&times;</button>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <x-admin.media-field name="gallery_images" :label="$isEdit ? 'Add more gallery images' : 'Gallery images'" multiple />
    </div>

    <div class="rounded-xl bg-white p-5 shadow-sm">
        <div class="mb-3 flex items-center justify-between gap-3">
            <h2 class="text-sm font-bold text-slate-700">Destinations</h2>
            <a href="{{ route('admin.destinations.index') }}" class="text-xs font-semibold text-[var(--zanzibar-primary)]">Manage destinations</a>
        </div>
        <p class="mb-3 text-xs text-slate-400">The tour is listed on the page of each ticked destination.</p>
        <input type="hidden" name="destinations_present" value="1">
        @php $tourDest = array_map('intval', old('destinations', $tour->exists && $tour->relationLoaded('destinations') ? $tour->destinations->pluck('id')->all() : [])); @endphp
        <div class="flex flex-wrap gap-2">
            @forelse ($destinations ?? [] as $dest)
                <label class="inline-flex cursor-pointer items-center gap-2 rounded-full border border-slate-200 px-3 py-1.5 text-sm text-slate-600 hover:border-[var(--zanzibar-primary)] has-[:checked]:border-[var(--zanzibar-primary)] has-[:checked]:bg-sky-50 has-[:checked]:text-slate-800">
                    <input type="checkbox" name="destinations[]" value="{{ $dest->id }}" class="rounded border-slate-300" @checked(in_array($dest->id, $tourDest))>
                    {{ $dest->name }}
                </label>
            @empty
                <p class="text-sm text-slate-400">No destinations yet.</p>
            @endforelse
        </div>
    </div>

    <div class="rounded-xl bg-white p-5 shadow-sm">
        <h2 class="mb-4 text-sm font-bold text-slate-700">SEO & visibility</h2>
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Meta title</label>
                <input type="text" name="meta_title" value="{{ old('meta_title', $tour->meta_title) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Meta description</label>
                <input type="text" name="meta_description" value="{{ old('meta_description', $tour->meta_description) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Order</label>
                <input type="number" name="order" value="{{ old('order', $tour->order ?? 0) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="flex items-end gap-6">
                <label class="flex items-center gap-2 text-sm text-slate-700">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $tour->exists ? $tour->is_active : true)) class="rounded border-slate-300">
                    Active
                </label>
                <label class="flex items-center gap-2 text-sm text-slate-700">
                    <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $tour->is_featured)) class="rounded border-slate-300">
                    Highlight
                </label>
            </div>
        </div>
    </div>

    <div class="flex justify-end gap-3">
        <a href="{{ route('admin.tours.index') }}" class="rounded-lg border border-slate-300 px-5 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-50">Cancel</a>
        <button type="submit" class="rounded-lg bg-[var(--zanzibar-primary)] px-6 py-2.5 text-sm font-semibold text-white hover:opacity-90">
            {{ $isEdit ? 'Save changes' : 'Create tour' }}
        </button>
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
