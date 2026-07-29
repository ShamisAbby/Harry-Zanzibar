@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@push('head')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<style>
    /* Hand-written asymmetric grids — Tailwind arbitrary-value column
       templates aren't in the compiled stylesheet and would collapse these
       to a single column. */
    .zw-adm-2-1, .zw-adm-1-2 { display: grid; grid-template-columns: 1fr; gap: 1.25rem; margin-bottom: 1.25rem; }
    @media (min-width: 1024px) {
        .zw-adm-2-1 { grid-template-columns: 2fr 1fr; }
        .zw-adm-1-2 { grid-template-columns: 1fr 2fr; }
    }
</style>
@endpush

@section('content')

{{-- ── WELCOME BANNER ─────────────────────────────────────────────────── --}}
<div style="background:linear-gradient(135deg, var(--zanzibar-primary), color-mix(in srgb, var(--zanzibar-primary) 70%, white)); border-radius:14px; padding:24px 32px; margin-bottom:24px; color:white; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px;">
    <div>
        <h2 class="font-admin-heading" style="font-size:20px; font-weight:700;">Willkommen zurück, {{ auth()->user()->name }}! 👋</h2>
        <p style="font-size:13px; opacity:.75; margin-top:3px;">{{ now()->translatedFormat('l, d. F Y') }} &mdash; hier ist Ihr {{ \App\Models\Setting::get('site_name', 'Harry Zanzibar') }} Überblick.</p>
    </div>
    <div style="display:flex; gap:10px; flex-wrap:wrap;">
        <a href="{{ route('admin.analytics') }}" class="inline-flex items-center gap-2 rounded-lg border px-4 py-2 text-sm font-semibold text-white transition hover:bg-white/10" style="border-color:rgba(255,255,255,.4);">
            <i class="fa-solid fa-chart-line"></i> Vollständige Analytics
        </a>
        <a href="{{ route('admin.tours.create') }}" class="inline-flex items-center gap-2 rounded-lg px-4 py-2 text-sm font-semibold" style="background-color:var(--zanzibar-secondary); color:var(--zanzibar-accent);">
            <i class="fa-solid fa-plus"></i> Tour hinzufügen
        </a>
    </div>
</div>

{{-- ── VISITOR STATS (Today / Week / Month / Year) ───────────────────── --}}
<div style="margin-bottom:8px; font-size:11px; font-weight:700; letter-spacing:2px; text-transform:uppercase; color:#94a3b8;">
    <i class="fa-solid fa-eye" style="margin-right:6px; color:var(--zanzibar-secondary);"></i> Besucherstatistik
</div>
<div class="grid grid-cols-2 gap-4 lg:grid-cols-4" style="margin-bottom:24px;">
    @php
        $periodCards = [
            ['label' => 'HEUTE', 'value' => $visitorStats['today'], 'unique' => $visitorStats['today_unique'], 'color' => '#D4A017'],
            ['label' => 'WOCHE', 'value' => $visitorStats['week'], 'unique' => $visitorStats['week_unique'], 'color' => '#3b82f6'],
            ['label' => 'MONAT', 'value' => $visitorStats['month'], 'unique' => $visitorStats['month_unique'], 'color' => '#10b981'],
            ['label' => 'JAHR', 'value' => $visitorStats['year'], 'unique' => $visitorStats['year_unique'], 'color' => '#8b5cf6'],
        ];
    @endphp
    @foreach ($periodCards as $card)
        <div class="zw-surface" style="border-radius:12px; padding:20px 22px; box-shadow:0 1px 3px rgba(0,0,0,.06); border-top:3px solid {{ $card['color'] }}; position:relative; overflow:hidden;">
            <div style="position:absolute; top:12px; right:16px; font-size:11px; font-weight:700; background:{{ $card['color'] }}1a; color:{{ $card['color'] }}; padding:3px 10px; border-radius:50px; letter-spacing:1px;">{{ $card['label'] }}</div>
            <div class="font-admin-heading" style="font-size:32px; font-weight:700; color:#1a1a1a; line-height:1; margin-bottom:6px;">{{ number_format($card['value']) }}</div>
            <div style="font-size:12px; color:#64748b; font-weight:500;">Gesamtbesuche</div>
            <div style="margin-top:10px; padding-top:10px; border-top:1px solid #f1f5f9; display:flex; align-items:center; gap:6px;">
                <i class="fa-solid fa-user" style="color:{{ $card['color'] }}; font-size:11px;"></i>
                <span style="font-size:12px; color:#64748b;">{{ number_format($card['unique']) }} eindeutige Besucher</span>
            </div>
        </div>
    @endforeach
</div>

{{-- ── VISITOR TREND + BUSINESS KPIS ──────────────────────────────────── --}}
<div class="zw-adm-2-1">
    <div class="rounded-xl bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
            <h3 class="flex items-center gap-2 text-sm font-semibold text-slate-700"><i class="fa-solid fa-chart-area" style="color:var(--zanzibar-secondary);"></i> Besucher &mdash; Letzte 14 Tage</h3>
            <a href="{{ route('admin.analytics') }}" class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-600 transition hover:bg-slate-50">Vollständiger Bericht</a>
        </div>
        <div class="p-6">
            <canvas id="visitTrendChart" height="100"></canvas>
        </div>
    </div>

    <div class="rounded-xl bg-white shadow-sm">
        <div class="border-b border-slate-100 px-6 py-4">
            <h3 class="flex items-center gap-2 text-sm font-semibold text-slate-700"><i class="fa-solid fa-briefcase" style="color:var(--zanzibar-secondary);"></i> Business KPIs</h3>
        </div>
        <div>
            @php
                $kpis = [
                    ['label' => 'Touren gesamt', 'value' => $stats['total_tours'], 'sub' => $stats['active_tours'].' aktiv', 'icon' => 'fa-route', 'color' => '#D4A017'],
                    ['label' => 'Buchungen gesamt', 'value' => $stats['total_bookings'], 'sub' => $stats['pending_bookings'].' offen', 'icon' => 'fa-calendar-check', 'color' => 'var(--zanzibar-primary)'],
                    ['label' => 'Umsatz (bezahlt)', 'value' => '€ '.number_format($stats['total_revenue'], 0), 'sub' => 'aus bestätigten Buchungen', 'icon' => 'fa-euro-sign', 'color' => '#3b82f6'],
                    ['label' => 'Offene Anfragen', 'value' => $stats['pending_enquiries'], 'sub' => $stats['unread_messages'].' ungelesene Nachrichten', 'icon' => 'fa-envelope-open-text', 'color' => '#ef4444'],
                ];
            @endphp
            @foreach ($kpis as $kpi)
                <div class="flex items-center gap-3.5 border-b border-slate-100 px-6 py-3.5 last:border-b-0">
                    <div class="flex size-9 shrink-0 items-center justify-center rounded-[10px]" style="background-color:color-mix(in srgb, {{ $kpi['color'] }} 15%, white);">
                        <i class="fa-solid {{ $kpi['icon'] }}" style="color:{{ $kpi['color'] }}; font-size:14px;"></i>
                    </div>
                    <div class="flex-1">
                        <div class="text-xs text-slate-400">{{ $kpi['label'] }}</div>
                        <div style="font-size:11px; color:#cbd5e1;">{{ $kpi['sub'] }}</div>
                    </div>
                    <div class="text-lg font-bold text-slate-800">{{ $kpi['value'] }}</div>
                </div>
            @endforeach
        </div>
    </div>
</div>

{{-- ── TOP PAGES + REVENUE CHART ──────────────────────────────────────── --}}
<div class="zw-adm-1-2">
    <div class="rounded-xl bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
            <h3 class="flex items-center gap-2 text-sm font-semibold text-slate-700"><i class="fa-solid fa-fire" style="color:var(--zanzibar-secondary);"></i> Top-Seiten (30 Tage)</h3>
            <a href="{{ route('admin.analytics') }}" class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-600 transition hover:bg-slate-50">Alle</a>
        </div>
        @php $maxVisits = $topPagesQuick->max('visits') ?: 1; @endphp
        @forelse ($topPagesQuick as $page)
            <div class="border-b border-slate-50 px-6 py-3 last:border-b-0">
                <div class="mb-1.5 flex items-center justify-between gap-2">
                    <div class="max-w-[180px] truncate text-xs font-semibold text-slate-800">{{ $page->path ?: $page->url }}</div>
                    <div class="text-xs font-bold" style="color:var(--zanzibar-primary);">{{ number_format($page->visits) }}</div>
                </div>
                <div class="h-[5px] overflow-hidden rounded bg-slate-100">
                    <div class="h-full rounded transition-all" style="width:{{ round(($page->visits / $maxVisits) * 100) }}%; background:linear-gradient(to right, var(--zanzibar-primary), var(--zanzibar-secondary));"></div>
                </div>
                <div class="mt-1 text-[10px] text-slate-400">{{ number_format($page->unique_visits) }} eindeutig</div>
            </div>
        @empty
            <div class="px-6 py-8 text-center text-sm text-slate-400">Noch keine Besuche.</div>
        @endforelse
    </div>

    <div class="rounded-xl bg-white shadow-sm">
        <div class="border-b border-slate-100 px-6 py-4">
            <h3 class="flex items-center gap-2 text-sm font-semibold text-slate-700"><i class="fa-solid fa-chart-bar" style="color:var(--zanzibar-secondary);"></i> Umsatz (letzte 6 Monate)</h3>
        </div>
        <div class="p-6">
            <canvas id="revenueChart" height="100"></canvas>
        </div>
    </div>
</div>

{{-- ── RECENT BOOKINGS + ENQUIRIES ─────────────────────────────────────── --}}
<div class="grid grid-cols-1 gap-5 lg:grid-cols-2" style="margin-bottom:20px;">
    <div class="rounded-xl bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
            <h3 class="flex items-center gap-2 text-sm font-semibold text-slate-700"><i class="fa-solid fa-calendar-check" style="color:var(--zanzibar-secondary);"></i> Neueste Buchungen</h3>
            <a href="{{ route('admin.bookings.index') }}" class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-600 transition hover:bg-slate-50">Alle ansehen</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-100 text-left text-[11px] uppercase tracking-wide text-slate-400">
                        <th class="px-6 py-2.5">Referenz</th><th>Kunde</th><th>Tour</th><th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentBookings as $booking)
                        <tr class="border-b border-slate-50 last:border-b-0">
                            <td class="px-6 py-2.5"><a href="{{ route('admin.bookings.show', $booking) }}" class="font-semibold hover:underline" style="color:var(--zanzibar-primary);">{{ $booking->reference }}</a></td>
                            <td>{{ $booking->customer_name }}</td>
                            <td class="max-w-[140px] truncate">{{ $booking->tour?->title ?? '—' }}</td>
                            <td>@include('admin.partials.status-badge', ['status' => $booking->status])</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-8 text-center text-slate-400">Noch keine Buchungen.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="rounded-xl bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
            <h3 class="flex items-center gap-2 text-sm font-semibold text-slate-700"><i class="fa-solid fa-envelope-open-text" style="color:var(--zanzibar-secondary);"></i> Neueste Anfragen</h3>
            <a href="{{ route('admin.enquiries.index') }}" class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-600 transition hover:bg-slate-50">Alle ansehen</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-100 text-left text-[11px] uppercase tracking-wide text-slate-400">
                        <th class="px-6 py-2.5">Referenz</th><th>Kunde</th><th>Tour</th><th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentEnquiries as $enquiry)
                        <tr class="border-b border-slate-50 last:border-b-0">
                            <td class="px-6 py-2.5"><a href="{{ route('admin.enquiries.show', $enquiry) }}" class="font-semibold hover:underline" style="color:var(--zanzibar-primary);">{{ $enquiry->reference }}</a></td>
                            <td>{{ $enquiry->customer_name }}</td>
                            <td class="max-w-[140px] truncate">{{ $enquiry->tour?->title ?? '—' }}</td>
                            <td>@include('admin.partials.status-badge', ['status' => $enquiry->status])</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-8 text-center text-slate-400">Noch keine Anfragen.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- ── PENDING REVIEWS + TOP TOURS ─────────────────────────────────────── --}}
<div class="grid grid-cols-1 gap-5 lg:grid-cols-2">
    <div class="rounded-xl bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
            <h3 class="flex items-center gap-2 text-sm font-semibold text-slate-700"><i class="fa-solid fa-star" style="color:var(--zanzibar-secondary);"></i> Wartende Bewertungen</h3>
            <a href="{{ route('admin.reviews.index') }}" class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-600 transition hover:bg-slate-50">Alle ansehen</a>
        </div>
        @forelse ($recentReviews as $review)
            <div class="border-b border-slate-100 px-6 py-3.5 last:border-b-0">
                <div class="mb-1 flex items-start justify-between gap-2">
                    <div class="text-sm font-semibold text-slate-800">{{ $review->author_name }}</div>
                    <div style="color:var(--zanzibar-secondary); font-size:11px;">{{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}</div>
                </div>
                <div class="mb-2.5 truncate text-xs text-slate-500">{{ $review->comment }}</div>
                <div class="flex gap-2">
                    <form action="{{ route('admin.reviews.approve', $review) }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="rounded-md px-3 py-1 text-xs font-semibold text-white" style="background-color:var(--zanzibar-primary);">Genehmigen</button>
                    </form>
                    <form action="{{ route('admin.reviews.destroy', $review) }}" method="POST" class="inline">
                        @csrf @method('DELETE')
                        <button type="submit" onclick="return confirm('Wirklich löschen?')" class="rounded-md bg-red-500 px-3 py-1 text-xs font-semibold text-white hover:bg-red-600">Löschen</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="px-6 py-10 text-center text-sm text-slate-400">
                <i class="fa-solid fa-circle-check mb-2 block text-2xl text-emerald-500"></i>
                Alle Bewertungen genehmigt!
            </div>
        @endforelse
    </div>

    <div class="rounded-xl bg-white shadow-sm">
        <div class="border-b border-slate-100 px-6 py-4">
            <h3 class="flex items-center gap-2 text-sm font-semibold text-slate-700"><i class="fa-solid fa-trophy" style="color:var(--zanzibar-secondary);"></i> Top-Touren nach Buchungen</h3>
        </div>
        <table class="w-full text-sm">
            <tbody>
                @forelse ($topTours as $tour)
                    <tr class="border-b border-slate-50 last:border-b-0">
                        <td class="px-6 py-2.5">{{ $tour->title }}</td>
                        <td class="px-6 py-2.5 text-right font-semibold">{{ $tour->bookings_count }}</td>
                    </tr>
                @empty
                    <tr><td class="py-8 text-center text-slate-400">Keine Daten.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection

@push('scripts')
<script>
// Theme-aware chart colours (re-read on toggle below)
const zwDark = () => document.documentElement.getAttribute('data-theme') === 'dark';
const gridColor = () => (zwDark() ? 'rgba(148,163,184,.14)' : '#f1f5f9');
const tickColor = () => (zwDark() ? '#94a3b8' : '#64748b');

// ── Visitor Trend Chart ─────────────────────────────────────────────────
const trendData = @json($visitTrend);
const trendLabels = trendData.map(d => {
    const dt = new Date(d.date);
    return dt.toLocaleDateString('de-DE', { weekday: 'short', day: 'numeric', month: 'short' });
});

const visitChart = new Chart(document.getElementById('visitTrendChart'), {
    type: 'line',
    data: {
        labels: trendLabels.length ? trendLabels : ['Keine Daten'],
        datasets: [
            {
                label: 'Gesamtbesuche',
                data: trendData.map(d => parseInt(d.visits) || 0),
                borderColor: '#D4A017',
                backgroundColor: 'rgba(212,160,23,0.08)',
                fill: true,
                tension: 0.45,
                pointRadius: 4,
                pointBackgroundColor: '#D4A017',
                pointBorderColor: 'white',
                pointBorderWidth: 2,
            },
            {
                label: 'Eindeutige Besucher',
                data: trendData.map(d => parseInt(d.unique_visits) || 0),
                borderColor: '#1F4D3A',
                backgroundColor: 'rgba(31,77,58,0.05)',
                fill: true,
                tension: 0.45,
                pointRadius: 3,
                pointBackgroundColor: '#1F4D3A',
                borderDash: [4, 3],
            }
        ]
    },
    options: {
        responsive: true,
        interaction: { mode: 'index', intersect: false },
        plugins: {
            legend: { position: 'top', labels: { boxWidth: 12, font: { size: 12 }, color: tickColor() } },
        },
        scales: {
            y: { beginAtZero: true, ticks: { precision: 0, color: tickColor() }, grid: { color: gridColor() } },
            x: { grid: { display: false }, ticks: { maxRotation: 30, font: { size: 10 }, color: tickColor() } }
        }
    }
});

// ── Revenue Chart ─────────────────────────────────────────────────────
const revenueData = @json($revenueByMonth);
const rLabels = revenueData.map(d => {
    const [y, m] = d.month.split('-');
    return new Date(y, m - 1).toLocaleDateString('de-DE', { month: 'short', year: '2-digit' });
});

const revChart = new Chart(document.getElementById('revenueChart'), {
    type: 'bar',
    data: {
        labels: rLabels.length ? rLabels : ['Keine Daten'],
        datasets: [{
            label: 'Umsatz (EUR)',
            data: revenueData.map(d => parseFloat(d.revenue) || 0),
            backgroundColor: 'rgba(31,77,58,0.85)',
            borderColor: '#1F4D3A',
            borderWidth: 0,
            borderRadius: 6,
            borderSkipped: false,
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false },
            tooltip: { callbacks: { label: ctx => '€ ' + ctx.raw.toLocaleString('de-DE') } }
        },
        scales: {
            y: { beginAtZero: true, ticks: { callback: v => '€ ' + v.toLocaleString('de-DE'), color: tickColor() }, grid: { color: gridColor() } },
            x: { grid: { display: false }, ticks: { color: tickColor() } }
        }
    }
});

// Repaint both charts when the theme toggle flips
document.getElementById('zw-theme-toggle')?.addEventListener('click', () => {
    setTimeout(() => {
        [visitChart, revChart].forEach(ch => {
            if (!ch) return;
            ch.options.scales.y.grid.color = gridColor();
            ch.options.scales.y.ticks.color = tickColor();
            ch.options.scales.x.ticks.color = tickColor();
            if (ch.options.plugins.legend.labels) ch.options.plugins.legend.labels.color = tickColor();
            ch.update('none');
        });
    }, 0);
});
</script>
@endpush
