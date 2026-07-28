@php $isEdit = $heroSlide->exists; @endphp
<form method="POST" action="{{ $isEdit ? route('admin.hero-slides.update', $heroSlide) : route('admin.hero-slides.store') }}" enctype="multipart/form-data" class="max-w-2xl space-y-4 rounded-xl bg-white p-5 shadow-sm">
    @csrf
    @if ($isEdit) @method('PUT') @endif

    <div>
        <label class="mb-1 block text-sm font-medium text-slate-700">Titel</label>
        <input type="text" name="title" value="{{ old('title', $heroSlide->title) }}"
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[var(--zanzibar-primary)] focus:outline-none">
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium text-slate-700">Untertitel</label>
        <input type="text" name="subtitle" value="{{ old('subtitle', $heroSlide->subtitle) }}"
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[var(--zanzibar-primary)] focus:outline-none">
    </div>

    <div>
        <label class="mb-1 block text-sm font-medium text-slate-700">Bild hochladen</label>
        @if ($isEdit && $heroSlide->image_path)
            <img src="{{ asset('storage/'.$heroSlide->image_path) }}" class="mb-2 h-24 w-40 rounded-lg object-cover">
        @endif
        <input type="file" name="image_path" accept="image/*"
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <p class="mt-1 text-xs text-slate-400">Oder alternativ eine externe Bild-URL unten angeben (z. B. bereits gehostetes Bild). Eines der beiden Felder ist erforderlich.</p>
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium text-slate-700">Externe Bild-URL</label>
        <input type="url" name="external_url" value="{{ old('external_url', $heroSlide->external_url) }}"
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[var(--zanzibar-primary)] focus:outline-none">
    </div>

    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="mb-1 block text-sm font-medium text-slate-700">CTA-Text</label>
            <input type="text" name="cta_label" value="{{ old('cta_label', $heroSlide->cta_label) }}"
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[var(--zanzibar-primary)] focus:outline-none">
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium text-slate-700">CTA-Link</label>
            <input type="text" name="cta_url" value="{{ old('cta_url', $heroSlide->cta_url) }}"
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[var(--zanzibar-primary)] focus:outline-none">
        </div>
    </div>

    <div>
        <label class="mb-1 block text-sm font-medium text-slate-700">Sortierung</label>
        <input type="number" name="order" value="{{ old('order', $heroSlide->order) }}"
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[var(--zanzibar-primary)] focus:outline-none">
    </div>

    <div>
        <label class="inline-flex items-center gap-2 text-sm text-slate-700">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $heroSlide->exists ? $heroSlide->is_active : true))
                   class="rounded border-slate-300 text-[var(--zanzibar-primary)] focus:ring-[var(--zanzibar-primary)]">
            Slide aktiv
        </label>
    </div>

    <div class="flex justify-end gap-3 pt-2">
        <a href="{{ route('admin.hero-slides.index') }}" class="rounded-lg border border-slate-300 px-5 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-50">Abbrechen</a>
        <button type="submit" class="rounded-lg bg-[var(--zanzibar-primary)] px-6 py-2.5 text-sm font-semibold text-white hover:opacity-90">
            {{ $isEdit ? 'Speichern' : 'Erstellen' }}
        </button>
    </div>
</form>
