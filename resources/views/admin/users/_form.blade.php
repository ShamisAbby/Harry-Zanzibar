@php $isEdit = $user->exists; @endphp
<form method="POST" action="{{ $isEdit ? route('admin.users.update', $user) : route('admin.users.store') }}" class="max-w-2xl space-y-4 rounded-xl bg-white p-5 shadow-sm">
    @csrf
    @if ($isEdit) @method('PUT') @endif

    <div>
        <label class="mb-1 block text-sm font-medium text-slate-700">Name *</label>
        <input type="text" name="name" value="{{ old('name', $user->name) }}" required
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[var(--zanzibar-primary)] focus:outline-none">
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium text-slate-700">E-Mail *</label>
        <input type="email" name="email" value="{{ old('email', $user->email) }}" required
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[var(--zanzibar-primary)] focus:outline-none">
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium text-slate-700">Telefon</label>
        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[var(--zanzibar-primary)] focus:outline-none">
    </div>

    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="mb-1 block text-sm font-medium text-slate-700">Passwort {{ $isEdit ? '(leer lassen, um es beizubehalten)' : '*' }}</label>
            <input type="password" name="password" {{ $isEdit ? '' : 'required' }}
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[var(--zanzibar-primary)] focus:outline-none">
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium text-slate-700">Passwort bestätigen</label>
            <input type="password" name="password_confirmation" {{ $isEdit ? '' : 'required' }}
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[var(--zanzibar-primary)] focus:outline-none">
        </div>
    </div>

    <div>
        <label class="mb-1 block text-sm font-medium text-slate-700">Rollen *</label>
        <div class="flex flex-wrap gap-3 rounded-lg border border-slate-200 p-3">
            @php $userRoles = old('roles', $user->roles->pluck('name')->toArray()); @endphp
            @foreach ($roles as $role)
                <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                    <input type="checkbox" name="roles[]" value="{{ $role->name }}" @checked(in_array($role->name, $userRoles))
                           class="rounded border-slate-300 text-[var(--zanzibar-primary)] focus:ring-[var(--zanzibar-primary)]">
                    {{ $role->name }}
                </label>
            @endforeach
        </div>
    </div>

    <div>
        <label class="inline-flex items-center gap-2 text-sm text-slate-700">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $user->exists ? $user->is_active : true))
                   class="rounded border-slate-300 text-[var(--zanzibar-primary)] focus:ring-[var(--zanzibar-primary)]">
            Konto aktiv
        </label>
    </div>

    <div class="flex justify-end gap-3 pt-2">
        <a href="{{ route('admin.users.index') }}" class="rounded-lg border border-slate-300 px-5 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-50">Abbrechen</a>
        <button type="submit" class="rounded-lg bg-[var(--zanzibar-primary)] px-6 py-2.5 text-sm font-semibold text-white hover:opacity-90">
            {{ $isEdit ? 'Speichern' : 'Erstellen' }}
        </button>
    </div>
</form>
