@extends('layouts.admin')

@section('title', 'Anfrage '.$enquiry->reference)
@section('page-title', 'Anfrage '.$enquiry->reference)

@section('content')
<a href="{{ route('admin.enquiries.index') }}" class="mb-4 inline-block text-sm text-slate-500 hover:underline"><i class="fa-solid fa-arrow-left mr-1"></i> Zurück zur Übersicht</a>

<div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
    <div class="lg:col-span-2 space-y-6">
        <div class="rounded-xl bg-white p-5 shadow-sm">
            <h2 class="mb-3 text-sm font-bold text-slate-700">Kundendaten</h2>
            <dl class="grid grid-cols-2 gap-3 text-sm">
                <div><dt class="text-slate-400">Name</dt><dd class="font-medium">{{ $enquiry->customer_name }}</dd></div>
                <div><dt class="text-slate-400">E-Mail</dt><dd class="font-medium">{{ $enquiry->customer_email }}</dd></div>
                <div><dt class="text-slate-400">Telefon</dt><dd class="font-medium">{{ $enquiry->customer_phone ?? '—' }}</dd></div>
                <div><dt class="text-slate-400">Personen</dt><dd class="font-medium">{{ $enquiry->travelers_count ?? '—' }}</dd></div>
                <div><dt class="text-slate-400">Wunschdatum</dt><dd class="font-medium">{{ optional($enquiry->preferred_date)->format('d.m.Y') ?? '—' }}</dd></div>
                <div><dt class="text-slate-400">Tour</dt><dd class="font-medium">{{ $enquiry->tour?->title ?? '—' }}</dd></div>
            </dl>
            @if ($enquiry->message)
                <div class="mt-4 border-t border-slate-100 pt-4">
                    <dt class="text-slate-400">Nachricht</dt>
                    <dd class="mt-1 text-sm">{{ $enquiry->message }}</dd>
                </div>
            @endif
        </div>
    </div>

    <div class="space-y-6">
        <div class="rounded-xl bg-white p-5 shadow-sm">
            <h2 class="mb-3 text-sm font-bold text-slate-700">Status aktualisieren</h2>
            <form method="POST" action="{{ route('admin.enquiries.status', $enquiry) }}" class="space-y-3">
                @csrf @method('PATCH')
                <div>
                    <label class="mb-1 block text-xs font-medium text-slate-600">Status</label>
                    <select name="status" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        @foreach (['pending' => 'Offen', 'contacted' => 'Kontaktiert', 'converted' => 'Konvertiert', 'closed' => 'Geschlossen'] as $value => $label)
                            <option value="{{ $value }}" @selected($enquiry->status === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-medium text-slate-600">Interne Notizen</label>
                    <textarea name="admin_notes" rows="4" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ $enquiry->admin_notes }}</textarea>
                </div>
                <button type="submit" class="w-full rounded-lg bg-[var(--zanzibar-primary)] px-4 py-2.5 text-sm font-semibold text-white hover:opacity-90">Speichern</button>
            </form>
        </div>
    </div>
</div>
@endsection
