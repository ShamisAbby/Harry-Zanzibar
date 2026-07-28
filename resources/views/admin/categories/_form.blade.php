@php $isEdit = $category->exists; @endphp
<form method="POST" action="{{ $isEdit ? route('admin.categories.update', $category) : route('admin.categories.store') }}" class="max-w-2xl space-y-4 rounded-xl bg-white p-5 shadow-sm">
    @csrf
    @if ($isEdit) @method('PUT') @endif

    <div>
        <label class="mb-1 block text-sm font-medium text-slate-700">Name *</label>
        <input type="text" name="name" value="{{ old('name', $category->name) }}" required
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[var(--zanzibar-primary)] focus:outline-none">
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium text-slate-700">Typ *</label>
        <select name="type" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="day-trip" @selected(old('type', $category->type) === 'day-trip')>Tagesausflug</option>
            <option value="multi-day" @selected(old('type', $category->type) === 'multi-day')>Mehrtägig</option>
        </select>
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium text-slate-700">Beschreibung</label>
        <textarea name="description" rows="3" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('description', $category->description) }}</textarea>
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium text-slate-700">Sortierung</label>
        <input type="number" name="order" value="{{ old('order', $category->order ?? 0) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
    </div>

    <div class="flex justify-end gap-3 pt-2">
        <a href="{{ route('admin.categories.index') }}" class="rounded-lg border border-slate-300 px-5 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-50">Abbrechen</a>
        <button type="submit" class="rounded-lg bg-[var(--zanzibar-primary)] px-6 py-2.5 text-sm font-semibold text-white hover:opacity-90">
            {{ $isEdit ? 'Speichern' : 'Erstellen' }}
        </button>
    </div>
</form>
