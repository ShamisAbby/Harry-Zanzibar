@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-5">
    @php
        $cards = [
            ['label' => 'Touren aktiv', 'value' => $stats['active_tours'].' / '.$stats['total_tours'], 'icon' => 'fa-umbrella-beach', 'color' => 'text-[var(--zanzibar-secondary)]', 'border' => 'border-[var(--zanzibar-secondary)]'],
            ['label' => 'Buchungen gesamt', 'value' => $stats['total_bookings'], 'icon' => 'fa-calendar-check', 'color' => 'text-[var(--zanzibar-primary)]', 'border' => 'border-[var(--zanzibar-primary)]'],
            ['label' => 'Offene Buchungen', 'value' => $stats['pending_bookings'], 'icon' => 'fa-hourglass-half', 'color' => 'text-blue-500', 'border' => 'border-blue-500'],
            ['label' => 'Offene Anfragen', 'value' => $stats['pending_enquiries'], 'icon' => 'fa-envelope-open-text', 'color' => 'text-amber-500', 'border' => 'border-amber-500'],
            ['label' => 'Ungelesene Nachrichten', 'value' => $stats['unread_messages'], 'icon' => 'fa-envelope', 'color' => 'text-red-500', 'border' => 'border-red-500'],
        ];
    @endphp
    @foreach ($cards as $card)
        <div class="rounded-xl border-l-4 {{ $card['border'] }} bg-white p-4 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
            <i class="fa-solid {{ $card['icon'] }} {{ $card['color'] }} mb-2 text-xl"></i>
            <div class="font-admin-heading text-2xl font-bold text-slate-800">{{ $card['value'] }}</div>
            <div class="text-xs font-medium text-slate-500">{{ $card['label'] }}</div>
        </div>
    @endforeach
</div>

<div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
    <div class="rounded-xl bg-white p-4 shadow-sm">
        <div class="text-xs font-medium text-slate-500">Besuche (30 Tage)</div>
        <div class="font-admin-heading text-2xl font-bold text-slate-800">{{ number_format($visitorStats['real_visits']) }}</div>
    </div>
    <div class="rounded-xl bg-white p-4 shadow-sm">
        <div class="text-xs font-medium text-slate-500">Eindeutige Besucher</div>
        <div class="font-admin-heading text-2xl font-bold text-slate-800">{{ number_format($visitorStats['real_unique_visits']) }}</div>
    </div>
    <div class="rounded-xl bg-white p-4 shadow-sm">
        <div class="text-xs font-medium text-slate-500">Bot-Zugriffe</div>
        <div class="font-admin-heading text-2xl font-bold text-slate-800">{{ number_format($visitorStats['bot_visits']) }}</div>
    </div>
    <div class="rounded-xl bg-white p-4 shadow-sm">
        <div class="text-xs font-medium text-slate-500">Umsatz (bestätigt)</div>
        <div class="text-2xl font-bold text-slate-800">€ {{ number_format($stats['total_revenue'], 0) }}</div>
    </div>
</div>

<div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-2">
    <div class="rounded-xl bg-white p-5 shadow-sm">
        <h2 class="mb-3 text-sm font-bold text-slate-700"><i class="fa-solid fa-calendar-check mr-1 text-[var(--zanzibar-secondary)]"></i> Neueste Buchungen</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-100 text-left text-xs uppercase text-slate-400">
                        <th class="py-2">Referenz</th><th>Kunde</th><th>Tour</th><th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentBookings as $booking)
                        <tr class="border-b border-slate-50">
                            <td class="py-2"><a href="{{ route('admin.bookings.show', $booking) }}" class="text-[var(--zanzibar-primary)] hover:underline">{{ $booking->reference }}</a></td>
                            <td>{{ $booking->customer_name }}</td>
                            <td class="max-w-[140px] truncate">{{ $booking->tour?->title ?? '—' }}</td>
                            <td>@include('admin.partials.status-badge', ['status' => $booking->status])</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-4 text-center text-slate-400">Noch keine Buchungen.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="rounded-xl bg-white p-5 shadow-sm">
        <h2 class="mb-3 text-sm font-bold text-slate-700"><i class="fa-solid fa-envelope-open-text mr-1 text-[var(--zanzibar-secondary)]"></i> Neueste Anfragen</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-100 text-left text-xs uppercase text-slate-400">
                        <th class="py-2">Referenz</th><th>Kunde</th><th>Tour</th><th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentEnquiries as $enquiry)
                        <tr class="border-b border-slate-50">
                            <td class="py-2"><a href="{{ route('admin.enquiries.show', $enquiry) }}" class="text-[var(--zanzibar-primary)] hover:underline">{{ $enquiry->reference }}</a></td>
                            <td>{{ $enquiry->customer_name }}</td>
                            <td class="max-w-[140px] truncate">{{ $enquiry->tour?->title ?? '—' }}</td>
                            <td>@include('admin.partials.status-badge', ['status' => $enquiry->status])</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-4 text-center text-slate-400">Noch keine Anfragen.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-2">
    <div class="rounded-xl bg-white p-5 shadow-sm">
        <h2 class="mb-3 text-sm font-bold text-slate-700"><i class="fa-solid fa-star mr-1 text-amber-500"></i> Wartende Bewertungen</h2>
        @forelse ($recentReviews as $review)
            <div class="mb-2 rounded-lg border border-slate-100 p-3 text-sm">
                <div class="flex items-center justify-between">
                    <span class="font-semibold">{{ $review->author_name }}</span>
                    <span class="text-amber-500">{{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}</span>
                </div>
                <p class="mt-1 truncate text-slate-500">{{ $review->comment }}</p>
            </div>
        @empty
            <p class="text-sm text-slate-400">Keine wartenden Bewertungen.</p>
        @endforelse
        <a href="{{ route('admin.reviews.index') }}" class="mt-2 inline-block text-sm text-[var(--zanzibar-primary)] hover:underline">Alle Bewertungen ansehen &rarr;</a>
    </div>

    <div class="rounded-xl bg-white p-5 shadow-sm">
        <h2 class="mb-3 text-sm font-bold text-slate-700"><i class="fa-solid fa-trophy mr-1 text-[var(--zanzibar-secondary)]"></i> Top-Touren nach Buchungen</h2>
        <table class="w-full text-sm">
            <tbody>
                @forelse ($topTours as $tour)
                    <tr class="border-b border-slate-50">
                        <td class="py-2">{{ $tour->title }}</td>
                        <td class="py-2 text-right font-semibold">{{ $tour->bookings_count }}</td>
                    </tr>
                @empty
                    <tr><td class="py-4 text-center text-slate-400">Keine Daten.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
