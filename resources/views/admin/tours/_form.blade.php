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
        <h2 class="mb-4 text-sm font-bold text-slate-700">Grunddaten</h2>
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div class="md:col-span-2">
                <label class="mb-1 block text-sm font-medium text-slate-700">Titel *</label>
                <input type="text" name="title" value="{{ old('title', $tour->title) }}" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[var(--zanzibar-primary)] focus:outline-none">
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Kategorie *</label>
                <select name="tour_category_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="">– Wählen –</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('tour_category_id', $tour->tour_category_id) == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Standort</label>
                <input type="text" name="location_name" value="{{ old('location_name', $tour->location_name) }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="md:col-span-2">
                <label class="mb-1 block text-sm font-medium text-slate-700">Kurzbeschreibung (Excerpt) *</label>
                <textarea name="excerpt" rows="2" required
                          class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('excerpt', $tour->excerpt) }}</textarea>
            </div>
            <div class="md:col-span-2">
                <label class="mb-1 block text-sm font-medium text-slate-700">Beschreibung (HTML) *</label>
                <textarea name="description" rows="8"
                          class="w-full rounded-lg border border-slate-300 px-3 py-2 font-mono text-xs">{{ old('description', $tour->description) }}</textarea>
                <p class="mt-1 text-xs text-slate-400">Einfaches HTML ist erlaubt (z. B. &lt;p&gt;, &lt;h2&gt;, &lt;ul&gt;). Kein WYSIWYG-Editor verbaut.</p>
            </div>
        </div>
    </div>

    <div class="rounded-xl bg-white p-5 shadow-sm">
        <h2 class="mb-4 text-sm font-bold text-slate-700">Dauer & Preis</h2>
        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Dauer (Label) *</label>
                <input type="text" name="duration_label" value="{{ old('duration_label', $tour->duration_label) }}" required placeholder="z. B. Ganztägig (ca. 8 Stunden)"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Dauer (Tage)</label>
                <input type="number" name="duration_days" value="{{ old('duration_days', $tour->duration_days) }}" min="1"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div></div>
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Preis ab *</label>
                <input type="number" step="0.01" name="price_from" value="{{ old('price_from', $tour->price_from) }}" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Währung *</label>
                <input type="text" name="currency" value="{{ old('currency', $tour->currency ?? 'EUR') }}" maxlength="3" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="flex items-end gap-2">
                <label class="flex items-center gap-2 text-sm text-slate-700">
                    <input type="checkbox" name="price_hidden" value="1" @checked(old('price_hidden', $tour->price_hidden)) class="rounded border-slate-300">
                    Preis verbergen (nur Anfrage)
                </label>
            </div>
        </div>
    </div>

    <div class="rounded-xl bg-white p-5 shadow-sm">
        <h2 class="mb-4 text-sm font-bold text-slate-700">Inhalte (Highlights / Inkl. / Exkl.)</h2>
        <p class="mb-3 text-xs text-slate-400">Ein Eintrag pro Zeile (Kommas werden ebenfalls als Trenner akzeptiert).</p>
        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Highlights</label>
                <textarea name="highlights_input" rows="6" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('highlights_input', implode("\n", $tour->highlights ?? [])) }}</textarea>
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Inklusive</label>
                <textarea name="included_input" rows="6" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('included_input', implode("\n", $tour->included ?? [])) }}</textarea>
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Exklusive</label>
                <textarea name="excluded_input" rows="6" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('excluded_input', implode("\n", $tour->excluded ?? [])) }}</textarea>
            </div>
        </div>
    </div>

    <div class="rounded-xl bg-white p-5 shadow-sm">
        <h2 class="mb-4 text-sm font-bold text-slate-700">FAQs</h2>
        <p class="mb-3 text-xs text-slate-400">Fragen und Antworten stehen in zwei Feldern, Zeile für Zeile einander zugeordnet (Zeile 1 Frage &harr; Zeile 1 Antwort usw.).</p>
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Fragen (eine pro Zeile)</label>
                <textarea name="faq_questions" rows="5" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ $faqQuestions }}</textarea>
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Antworten (eine pro Zeile)</label>
                <textarea name="faq_answers" rows="5" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ $faqAnswers }}</textarea>
            </div>
        </div>
    </div>

    <div class="rounded-xl bg-white p-5 shadow-sm">
        <h2 class="mb-4 text-sm font-bold text-slate-700">Verfügbarkeit</h2>
        <div class="mb-4 flex flex-wrap gap-3">
            @foreach ($weekdayLabels as $value => $label)
                <label class="flex items-center gap-1.5 rounded-lg border border-slate-200 px-3 py-1.5 text-sm">
                    <input type="checkbox" name="available_days[]" value="{{ $value }}" @checked(in_array($value, $selectedDays)) class="rounded border-slate-300">
                    {{ $label }}
                </label>
            @endforeach
        </div>
        <label class="mb-1 block text-sm font-medium text-slate-700">Hinweis zur Verfügbarkeit</label>
        <input type="text" name="availability_note" value="{{ old('availability_note', $tour->availability_note) }}"
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
    </div>

    <div class="rounded-xl bg-white p-5 shadow-sm">
        <h2 class="mb-4 text-sm font-bold text-slate-700">Standort (Karte)</h2>
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Breitengrad (Latitude)</label>
                <input type="number" step="0.0000001" name="latitude" value="{{ old('latitude', $tour->latitude) }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Längengrad (Longitude)</label>
                <input type="number" step="0.0000001" name="longitude" value="{{ old('longitude', $tour->longitude) }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
        </div>
    </div>

    <div class="rounded-xl bg-white p-5 shadow-sm">
        <h2 class="mb-4 text-sm font-bold text-slate-700">Bilder</h2>
        <div class="mb-4">
            <label class="mb-1 block text-sm font-medium text-slate-700">Titelbild</label>
            @if ($isEdit && $tour->featured_image)
                <img src="{{ $tour->featured_image_url }}" class="mb-2 h-24 w-36 rounded-lg object-cover">
            @endif
            <input type="file" name="featured_image" accept="image/*" class="w-full text-sm">
        </div>

        @if ($isEdit)
            <div class="mb-4">
                <label class="mb-1 block text-sm font-medium text-slate-700">Galerie</label>
                <div class="flex flex-wrap gap-3">
                    @foreach ($tour->gallery as $image)
                        <div class="relative">
                            <img src="{{ $image->image_url }}" class="h-20 w-28 rounded-lg object-cover">
                            <form method="POST" action="{{ route('admin.tours.gallery.destroy', [$tour, $image]) }}" onsubmit="return confirm('Bild entfernen?');" class="absolute -right-1 -top-1">
                                @csrf @method('DELETE')
                                <button type="submit" class="flex h-6 w-6 items-center justify-center rounded-full bg-red-500 text-xs text-white shadow">&times;</button>
                            </form>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <div>
            <label class="mb-1 block text-sm font-medium text-slate-700">{{ $isEdit ? 'Weitere Galeriebilder hinzufügen' : 'Galeriebilder' }}</label>
            <input type="file" name="gallery_images[]" accept="image/*" multiple class="w-full text-sm">
        </div>
    </div>

    <div class="rounded-xl bg-white p-5 shadow-sm">
        <h2 class="mb-4 text-sm font-bold text-slate-700">SEO & Sichtbarkeit</h2>
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Meta-Titel</label>
                <input type="text" name="meta_title" value="{{ old('meta_title', $tour->meta_title) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Meta-Beschreibung</label>
                <input type="text" name="meta_description" value="{{ old('meta_description', $tour->meta_description) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Sortierung</label>
                <input type="number" name="order" value="{{ old('order', $tour->order ?? 0) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="flex items-end gap-6">
                <label class="flex items-center gap-2 text-sm text-slate-700">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $tour->exists ? $tour->is_active : true)) class="rounded border-slate-300">
                    Aktiv
                </label>
                <label class="flex items-center gap-2 text-sm text-slate-700">
                    <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $tour->is_featured)) class="rounded border-slate-300">
                    Highlight
                </label>
            </div>
        </div>
    </div>

    <div class="flex justify-end gap-3">
        <a href="{{ route('admin.tours.index') }}" class="rounded-lg border border-slate-300 px-5 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-50">Abbrechen</a>
        <button type="submit" class="rounded-lg bg-[var(--zanzibar-primary)] px-6 py-2.5 text-sm font-semibold text-white hover:opacity-90">
            {{ $isEdit ? 'Änderungen speichern' : 'Tour erstellen' }}
        </button>
    </div>
</form>
