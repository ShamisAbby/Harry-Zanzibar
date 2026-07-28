@php
    $colors = [
        'pending' => 'bg-amber-100 text-amber-700',
        'confirmed' => 'bg-emerald-100 text-emerald-700',
        'completed' => 'bg-blue-100 text-blue-700',
        'cancelled' => 'bg-red-100 text-red-700',
        'contacted' => 'bg-blue-100 text-blue-700',
        'converted' => 'bg-emerald-100 text-emerald-700',
        'closed' => 'bg-slate-200 text-slate-600',
    ];
    $labels = [
        'pending' => 'Offen',
        'confirmed' => 'Bestätigt',
        'completed' => 'Abgeschlossen',
        'cancelled' => 'Storniert',
        'contacted' => 'Kontaktiert',
        'converted' => 'Konvertiert',
        'closed' => 'Geschlossen',
    ];
@endphp
<span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $colors[$status] ?? 'bg-slate-100 text-slate-600' }}">
    {{ $labels[$status] ?? ucfirst($status) }}
</span>
