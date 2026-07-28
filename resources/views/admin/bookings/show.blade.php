@extends('layouts.admin')

@section('title', 'Buchung '.$booking->reference)
@section('page-title', 'Buchung '.$booking->reference)

@section('content')
<div class="mb-4 flex justify-between">
    <a href="{{ route('admin.bookings.index') }}" class="text-sm text-slate-500 hover:underline"><i class="fa-solid fa-arrow-left mr-1"></i> Zurück zur Übersicht</a>
    <a href="{{ route('admin.bookings.pdf', $booking) }}" class="rounded-lg bg-slate-700 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">
        <i class="fa-solid fa-file-pdf mr-1"></i> PDF herunterladen
    </a>
</div>

<div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
    <div class="lg:col-span-2 space-y-6">
        <div class="rounded-xl bg-white p-5 shadow-sm">
            <h2 class="mb-3 text-sm font-bold text-slate-700">Kundendaten</h2>
            <dl class="grid grid-cols-2 gap-3 text-sm">
                <div><dt class="text-slate-400">Name</dt><dd class="font-medium">{{ $booking->customer_name }}</dd></div>
                <div><dt class="text-slate-400">E-Mail</dt><dd class="font-medium">{{ $booking->customer_email }}</dd></div>
                <div><dt class="text-slate-400">Telefon</dt><dd class="font-medium">{{ $booking->customer_phone ?? '—' }}</dd></div>
                <div><dt class="text-slate-400">Personen</dt><dd class="font-medium">{{ $booking->travelers_count ?? '—' }}</dd></div>
                <div><dt class="text-slate-400">Wunschdatum</dt><dd class="font-medium">{{ optional($booking->preferred_date)->format('d.m.Y') ?? '—' }}</dd></div>
                <div><dt class="text-slate-400">Quelle</dt><dd class="font-medium">{{ ucfirst($booking->source) }}</dd></div>
                <div><dt class="text-slate-400">Tour</dt><dd class="font-medium">{{ $booking->tour?->title ?? '—' }}</dd></div>
                <div><dt class="text-slate-400">Preis</dt><dd class="font-medium">{{ $booking->total_price ? number_format($booking->total_price, 2).' €' : '—' }}</dd></div>
                @if ($booking->coupon_code)
                    <div><dt class="text-slate-400">Gutscheincode</dt><dd class="font-medium">{{ $booking->coupon_code }}</dd></div>
                @endif
            </dl>
            @if ($booking->message)
                <div class="mt-4 border-t border-slate-100 pt-4">
                    <dt class="text-slate-400">Nachricht</dt>
                    <dd class="mt-1 text-sm">{{ $booking->message }}</dd>
                </div>
            @endif
        </div>
    </div>

    <div class="space-y-6">
        <div class="rounded-xl bg-white p-5 shadow-sm">
            <h2 class="mb-3 text-sm font-bold text-slate-700">Status aktualisieren</h2>
            <form method="POST" action="{{ route('admin.bookings.status', $booking) }}" class="space-y-3">
                @csrf @method('PATCH')
                <div>
                    <label class="mb-1 block text-xs font-medium text-slate-600">Status</label>
                    <select name="status" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        @foreach (['pending' => 'Offen', 'confirmed' => 'Bestätigt', 'completed' => 'Abgeschlossen', 'cancelled' => 'Storniert'] as $value => $label)
                            <option value="{{ $value }}" @selected($booking->status === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <p class="mt-1 text-xs text-slate-400">Bei Status "Bestätigt" wird automatisch eine Bestätigungs-E-Mail an den Kunden versendet.</p>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-medium text-slate-600">Interne Notizen</label>
                    <textarea name="admin_notes" rows="4" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ $booking->admin_notes }}</textarea>
                </div>
                <button type="submit" class="w-full rounded-lg bg-[var(--zanzibar-primary)] px-4 py-2.5 text-sm font-semibold text-white hover:opacity-90">Speichern</button>
            </form>
        </div>
    </div>
</div>
@endsection
