@extends('layouts.admin')

@section('title', 'Analytics')
@section('page-title', 'Analytics')

@push('head')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<style>
    /* Hand-written grids — Tailwind arbitrary-value column templates aren't in
       the compiled stylesheet and would collapse these to a single column. */
    .zw-an-2-1, .zw-an-1-1, .zw-an-3 { display: grid; grid-template-columns: 1fr; gap: 1.25rem; margin-bottom: 1.25rem; }
    @media (min-width: 768px)  { .zw-an-3 { grid-template-columns: repeat(2, 1fr); } }
    @media (min-width: 1024px) {
        .zw-an-2-1 { grid-template-columns: 2fr 1fr; }
        .zw-an-1-1 { grid-template-columns: 1fr 1fr; }
        .zw-an-3   { grid-template-columns: repeat(3, 1fr); }
    }
    .zw-an-kpis { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem; margin-bottom: 1.25rem; }
    @media (min-width: 768px)  { .zw-an-kpis { grid-template-columns: repeat(3, 1fr); } }
    @media (min-width: 1280px) { .zw-an-kpis { grid-template-columns: repeat(6, 1fr); } }

    .zw-kpi { border-radius: 12px; padding: 16px 18px; box-shadow: 0 1px 3px rgba(0,0,0,.06); }
    .zw-kpi-label { font-size: 11px; font-weight: 600; letter-spacing: .06em; text-transform: uppercase; color: #94a3b8; }
    .zw-kpi-value { font-size: 26px; font-weight: 700; line-height: 1.1; margin-top: 6px; color: #1a1a1a; }
    .zw-kpi-delta { display: inline-flex; align-items: center; gap: 3px; margin-top: 6px;
                    font-size: 11px; font-weight: 700; }
    .zw-kpi-up   { color: #10b981; }
    .zw-kpi-down { color: #ef4444; }
    .zw-kpi-flat { color: #94a3b8; }
    [data-theme="dark"] .zw-kpi-value { color: #f1f5f9 !important; }

    .zw-panel { border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,.06); overflow: hidden; }
    .zw-panel-head { display: flex; align-items: center; justify-content: space-between; gap: .75rem;
                     padding: 14px 20px; border-bottom: 1px solid rgb(241 245 249); }
    [data-theme="dark"] .zw-panel-head { border-color: #1e293b; }
    .zw-panel-title { display: flex; align-items: center; gap: .5rem; font-size: 13px; font-weight: 600; }
    .zw-panel-body { padding: 20px; }

    .zw-range { display: flex; gap: 4px; flex-wrap: wrap; }
    .zw-range a { padding: 6px 14px; border-radius: 999px; font-size: 12px; font-weight: 600;
                  border: 1px solid rgb(226 232 240); color: #64748b; text-decoration: none;
                  transition: all .2s ease; }
    .zw-range a:hover { border-color: var(--zanzibar-primary); color: var(--zanzibar-primary); }
    .zw-range a.is-active { background: var(--zanzibar-primary); border-color: var(--zanzibar-primary); color: #fff; }
    [data-theme="dark"] .zw-range a { border-color: #26324a; color: #94a3b8; }

    .zw-bar-row { padding: 10px 20px; border-bottom: 1px solid rgb(248 250 252); }
    [data-theme="dark"] .zw-bar-row { border-color: #1a2438; }
    .zw-bar-row:last-child { border-bottom: 0; }
    .zw-bar-track { height: 5px; border-radius: 4px; background: rgb(241 245 249); overflow: hidden; }
    [data-theme="dark"] .zw-bar-track { background: #1e293b; }
    .zw-bar-fill { height: 100%; border-radius: 4px;
                   background: linear-gradient(to right, var(--zanzibar-primary), var(--zanzibar-secondary)); }
    .zw-empty { padding: 34px 20px; text-align: center; font-size: 13px; color: #94a3b8; }
</style>
@endpush

@section('content')

@php
    $ranges = [7 => 'Last 7 days', 30 => 'Last 30 days', 90 => 'Last 90 days', 365 => 'Last 12 months'];

    $delta = function (?float $v) {
        if ($v === null) return ['—', 'zw-kpi-flat', ''];
        if ($v > 0)  return ['+'.$v.'%', 'zw-kpi-up', 'fa-arrow-trend-up'];
        if ($v < 0)  return [$v.'%', 'zw-kpi-down', 'fa-arrow-trend-down'];
        return ['0%', 'zw-kpi-flat', 'fa-minus'];
    };
    [$vTxt, $vCls, $vIcon] = $delta($visitsChange);
    [$bTxt, $bCls, $bIcon] = $delta($bookingsChange);

    $kpis = [
        ['label' => 'Visits',        'value' => number_format($visitorStats['real_visits']),        'delta' => [$vTxt, $vCls, $vIcon]],
        ['label' => 'Unique visitors','value' => number_format($visitorStats['real_unique_visits']), 'delta' => null],
        ['label' => 'Enquiries',     'value' => number_format($enquiriesInRange),                    'delta' => null],
        ['label' => 'Bookings',      'value' => number_format($bookingsInRange),                     'delta' => [$bTxt, $bCls, $bIcon]],
        ['label' => 'Revenue',       'value' => '€ '.number_format($revenueInRange, 0, ',', '.'),    'delta' => null],
        ['label' => 'Conversion',    'value' => number_format($conversionRate, 2).'%',               'delta' => null],
    ];
@endphp

{{-- ── RANGE PICKER ─────────────────────────────────────────────────── --}}
<div class="mb-5 flex flex-wrap items-center justify-between gap-3">
    <div>
        <h2 class="font-admin-heading text-lg font-bold text-slate-800">Performance overview</h2>
        <p class="mt-0.5 text-xs text-slate-400">
            {{ $ranges[$range] }} &middot; compared with the preceding {{ $range }} days
        </p>
    </div>
    <div class="zw-range">
        @foreach ($ranges as $days => $label)
            <a href="{{ route('admin.analytics', ['range' => $days]) }}" class="{{ $range === $days ? 'is-active' : '' }}">{{ $label }}</a>
        @endforeach
    </div>
</div>

{{-- ── KPI ROW ──────────────────────────────────────────────────────── --}}
<div class="zw-an-kpis">
    @foreach ($kpis as $k)
        <div class="zw-kpi bg-white">
            <div class="zw-kpi-label">{{ $k['label'] }}</div>
            <div class="zw-kpi-value font-admin-heading">{{ $k['value'] }}</div>
            @if ($k['delta'])
                <div class="zw-kpi-delta {{ $k['delta'][1] }}">
                    @if ($k['delta'][2])<i class="fa-solid {{ $k['delta'][2] }}"></i>@endif
                    {{ $k['delta'][0] }}
                </div>
            @else
                <div class="zw-kpi-delta zw-kpi-flat">&nbsp;</div>
            @endif
        </div>
    @endforeach
</div>

{{-- ── VISITS TREND + TRAFFIC SOURCES ───────────────────────────────── --}}
<div class="zw-an-2-1">
    <div class="zw-panel bg-white">
        <div class="zw-panel-head">
            <h3 class="zw-panel-title text-slate-700"><i class="fa-solid fa-chart-area" style="color:var(--zanzibar-secondary);"></i> Visits &amp; unique visitors</h3>
            <span class="text-xs text-slate-400">{{ $ranges[$range] }}</span>
        </div>
        <div class="zw-panel-body"><canvas id="anTrend" height="110"></canvas></div>
    </div>

    <div class="zw-panel bg-white">
        <div class="zw-panel-head">
            <h3 class="zw-panel-title text-slate-700"><i class="fa-solid fa-share-nodes" style="color:var(--zanzibar-secondary);"></i> Traffic sources</h3>
        </div>
        <div class="zw-panel-body">
            @if (($trafficSources['direct'] + $trafficSources['referral']) > 0)
                <canvas id="anSources" height="150"></canvas>
                <div class="mt-4 space-y-2 text-sm">
                    <div class="flex items-center justify-between"><span class="text-slate-500">Direct</span><span class="font-semibold text-slate-700">{{ number_format($trafficSources['direct']) }}</span></div>
                    <div class="flex items-center justify-between"><span class="text-slate-500">Referral</span><span class="font-semibold text-slate-700">{{ number_format($trafficSources['referral']) }}</span></div>
                </div>
            @else
                <div class="zw-empty">No traffic recorded yet.</div>
            @endif
        </div>
    </div>
</div>

{{-- ── REVENUE + HOURLY PROFILE ─────────────────────────────────────── --}}
<div class="zw-an-1-1">
    <div class="zw-panel bg-white">
        <div class="zw-panel-head">
            <h3 class="zw-panel-title text-slate-700"><i class="fa-solid fa-chart-column" style="color:var(--zanzibar-secondary);"></i> Revenue &amp; bookings</h3>
            <span class="text-xs text-slate-400">Last 12 months</span>
        </div>
        <div class="zw-panel-body"><canvas id="anRevenue" height="150"></canvas></div>
    </div>

    <div class="zw-panel bg-white">
        <div class="zw-panel-head">
            <h3 class="zw-panel-title text-slate-700"><i class="fa-solid fa-clock" style="color:var(--zanzibar-secondary);"></i> Visits by hour of day</h3>
            <span class="text-xs text-slate-400">{{ $ranges[$range] }}</span>
        </div>
        <div class="zw-panel-body"><canvas id="anHourly" height="150"></canvas></div>
    </div>
</div>

{{-- ── DEVICES / BROWSERS / BOOKING STATUS ──────────────────────────── --}}
<div class="zw-an-3">
    <div class="zw-panel bg-white">
        <div class="zw-panel-head"><h3 class="zw-panel-title text-slate-700"><i class="fa-solid fa-display" style="color:var(--zanzibar-secondary);"></i> Devices</h3></div>
        <div class="zw-panel-body">
            @if (array_sum($deviceBreakdown) > 0)
                <canvas id="anDevices" height="160"></canvas>
            @else
                <div class="zw-empty">No device data yet.</div>
            @endif
        </div>
    </div>

    <div class="zw-panel bg-white">
        <div class="zw-panel-head"><h3 class="zw-panel-title text-slate-700"><i class="fa-brands fa-chrome" style="color:var(--zanzibar-secondary);"></i> Browsers</h3></div>
        <div class="zw-panel-body">
            @if ($browserBreakdown->isNotEmpty())
                <canvas id="anBrowsers" height="160"></canvas>
            @else
                <div class="zw-empty">No browser data yet.</div>
            @endif
        </div>
    </div>

    <div class="zw-panel bg-white">
        <div class="zw-panel-head"><h3 class="zw-panel-title text-slate-700"><i class="fa-solid fa-calendar-check" style="color:var(--zanzibar-secondary);"></i> Bookings by status</h3></div>
        <div class="zw-panel-body">
            @forelse ($bookingsByStatus as $status => $count)
                <div class="mb-2.5 flex items-center justify-between gap-2 last:mb-0">
                    @include('admin.partials.status-badge', ['status' => $status])
                    <span class="text-sm font-bold text-slate-700">{{ $count }}</span>
                </div>
            @empty
                <div class="zw-empty">No bookings in this period.</div>
            @endforelse

            @if ($enquiriesByStatus->isNotEmpty())
                <div class="mt-4 border-t border-slate-100 pt-3">
                    <div class="zw-kpi-label mb-2">Enquiries</div>
                    @foreach ($enquiriesByStatus as $status => $count)
                        <div class="mb-2 flex items-center justify-between gap-2 last:mb-0">
                            @include('admin.partials.status-badge', ['status' => $status])
                            <span class="text-sm font-bold text-slate-700">{{ $count }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>

{{-- ── TOP PAGES + REFERRERS ────────────────────────────────────────── --}}
<div class="zw-an-1-1">
    <div class="zw-panel bg-white">
        <div class="zw-panel-head"><h3 class="zw-panel-title text-slate-700"><i class="fa-solid fa-fire" style="color:var(--zanzibar-secondary);"></i> Top pages</h3></div>
        @php $maxPage = $topPages->max('visits') ?: 1; @endphp
        @forelse ($topPages as $page)
            <div class="zw-bar-row">
                <div class="mb-1.5 flex items-center justify-between gap-3">
                    <span class="max-w-[240px] truncate text-xs font-semibold text-slate-700">{{ $page->path ?: $page->url }}</span>
                    <span class="text-xs font-bold" style="color:var(--zanzibar-primary);">{{ number_format($page->visits) }}</span>
                </div>
                <div class="zw-bar-track"><div class="zw-bar-fill" style="width:{{ round(($page->visits / $maxPage) * 100) }}%;"></div></div>
                <div class="mt-1 text-[10px] text-slate-400">{{ number_format($page->unique_visits) }} unique</div>
            </div>
        @empty
            <div class="zw-empty">No page views in this period.</div>
        @endforelse
    </div>

    <div class="zw-panel bg-white">
        <div class="zw-panel-head"><h3 class="zw-panel-title text-slate-700"><i class="fa-solid fa-arrow-right-to-bracket" style="color:var(--zanzibar-secondary);"></i> Top referrers</h3></div>
        @php $maxRef = $topReferrers->max('visits') ?: 1; @endphp
        @forelse ($topReferrers as $ref)
            <div class="zw-bar-row">
                <div class="mb-1.5 flex items-center justify-between gap-3">
                    <span class="max-w-[240px] truncate text-xs font-semibold text-slate-700">{{ parse_url($ref->referer, PHP_URL_HOST) ?: $ref->referer }}</span>
                    <span class="text-xs font-bold" style="color:var(--zanzibar-primary);">{{ number_format($ref->visits) }}</span>
                </div>
                <div class="zw-bar-track"><div class="zw-bar-fill" style="width:{{ round(($ref->visits / $maxRef) * 100) }}%;"></div></div>
            </div>
        @empty
            <div class="zw-empty">No referral traffic yet &mdash; visitors are arriving directly.</div>
        @endforelse
    </div>
</div>

{{-- ── TOP TOURS ────────────────────────────────────────────────────── --}}
<div class="zw-panel bg-white" style="margin-bottom:1.25rem;">
    <div class="zw-panel-head">
        <h3 class="zw-panel-title text-slate-700"><i class="fa-solid fa-trophy" style="color:var(--zanzibar-secondary);"></i> Top tours</h3>
        <span class="text-xs text-slate-400">{{ $ranges[$range] }}</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-slate-100 text-left text-[11px] uppercase tracking-wide text-slate-400">
                    <th class="px-5 py-2.5">Tour</th><th>Category</th><th class="text-right">Bookings</th><th class="px-5 text-right">Revenue</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($topTours as $tour)
                    <tr class="border-b border-slate-50 last:border-b-0">
                        <td class="max-w-[280px] truncate px-5 py-2.5 font-medium text-slate-700">{{ $tour->title }}</td>
                        <td class="text-slate-500">{{ $tour->category?->name ?? '—' }}</td>
                        <td class="text-right font-semibold text-slate-700">{{ $tour->bookings_count }}</td>
                        <td class="px-5 text-right font-semibold" style="color:var(--zanzibar-primary);">€ {{ number_format((float) ($tour->revenue ?? 0), 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="zw-empty">No tour data yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- ── SECONDARY STATS ──────────────────────────────────────────────── --}}
<div class="zw-an-3">
    <div class="zw-panel bg-white">
        <div class="zw-panel-head"><h3 class="zw-panel-title text-slate-700"><i class="fa-solid fa-filter" style="color:var(--zanzibar-secondary);"></i> Funnel</h3></div>
        <div class="zw-panel-body space-y-3 text-sm">
            <div class="flex items-center justify-between"><span class="text-slate-500">Unique visitors</span><span class="font-semibold text-slate-700">{{ number_format($visitorStats['real_unique_visits']) }}</span></div>
            <div class="flex items-center justify-between"><span class="text-slate-500">→ Enquiries</span><span class="font-semibold text-slate-700">{{ number_format($enquiriesInRange) }} <span class="text-xs font-normal text-slate-400">({{ number_format($enquiryRate, 2) }}%)</span></span></div>
            <div class="flex items-center justify-between"><span class="text-slate-500">→ Bookings</span><span class="font-semibold text-slate-700">{{ number_format($bookingsInRange) }} <span class="text-xs font-normal text-slate-400">({{ number_format($conversionRate, 2) }}%)</span></span></div>
            <div class="flex items-center justify-between border-t border-slate-100 pt-3"><span class="text-slate-500">Avg. booking value</span><span class="font-semibold text-slate-700">€ {{ number_format($avgBookingValue, 0, ',', '.') }}</span></div>
        </div>
    </div>

    <div class="zw-panel bg-white">
        <div class="zw-panel-head"><h3 class="zw-panel-title text-slate-700"><i class="fa-solid fa-tags" style="color:var(--zanzibar-secondary);"></i> Tours by category</h3></div>
        <div class="zw-panel-body space-y-2.5 text-sm">
            @forelse ($categoryStats as $cat)
                <div class="flex items-center justify-between"><span class="text-slate-500">{{ $cat->name }}</span><span class="font-semibold text-slate-700">{{ $cat->tours_count }}</span></div>
            @empty
                <div class="zw-empty">No categories yet.</div>
            @endforelse
        </div>
    </div>

    <div class="zw-panel bg-white">
        <div class="zw-panel-head"><h3 class="zw-panel-title text-slate-700"><i class="fa-solid fa-paper-plane" style="color:var(--zanzibar-secondary);"></i> Newsletter &amp; traffic quality</h3></div>
        <div class="zw-panel-body space-y-3 text-sm">
            <div class="flex items-center justify-between"><span class="text-slate-500">Active subscribers</span><span class="font-semibold text-slate-700">{{ number_format($newsletterTotal) }}</span></div>
            <div class="flex items-center justify-between"><span class="text-slate-500">New this period</span><span class="font-semibold text-slate-700">+{{ number_format($newsletterNew) }}</span></div>
            <div class="flex items-center justify-between border-t border-slate-100 pt-3"><span class="text-slate-500">Bot hits filtered</span><span class="font-semibold text-slate-700">{{ number_format($visitorStats['bot_visits']) }}</span></div>
            <div class="flex items-center justify-between"><span class="text-slate-500">Pages / visitor</span><span class="font-semibold text-slate-700">{{ $visitorStats['real_unique_visits'] > 0 ? number_format($visitorStats['real_visits'] / $visitorStats['real_unique_visits'], 1) : '—' }}</span></div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
(function () {
    if (typeof Chart === 'undefined') return;

    const dark      = () => document.documentElement.getAttribute('data-theme') === 'dark';
    const gridColor = () => (dark() ? 'rgba(148,163,184,.14)' : '#f1f5f9');
    const tickColor = () => (dark() ? '#94a3b8' : '#64748b');

    const GREEN = getComputedStyle(document.documentElement).getPropertyValue('--zanzibar-primary').trim() || '#1F4D3A';
    const GOLD  = getComputedStyle(document.documentElement).getPropertyValue('--zanzibar-secondary').trim() || '#D4A017';
    const PALETTE = [GOLD, GREEN, '#3b82f6', '#8b5cf6', '#ef4444', '#10b981', '#f59e0b'];

    const charts = [];
    const mk = (id, cfg) => {
        const el = document.getElementById(id);
        if (!el) return null;
        const c = new Chart(el, cfg);
        charts.push(c);
        return c;
    };

    const baseScales = () => ({
        y: { beginAtZero: true, ticks: { precision: 0, color: tickColor() }, grid: { color: gridColor() } },
        x: { grid: { display: false }, ticks: { color: tickColor(), font: { size: 10 }, maxRotation: 40 } }
    });

    // ── Visits trend ────────────────────────────────────────────────────
    const trend = @json($dailyTrend);
    mk('anTrend', {
        type: 'line',
        data: {
            labels: trend.map(d => new Date(d.date).toLocaleDateString('en-GB', { day: 'numeric', month: 'short' })),
            datasets: [
                { label: 'Visits', data: trend.map(d => d.visits), borderColor: GOLD,
                  backgroundColor: 'rgba(212,160,23,.10)', fill: true, tension: .4,
                  pointRadius: 0, pointHoverRadius: 4, borderWidth: 2 },
                { label: 'Unique', data: trend.map(d => d.unique_visits), borderColor: GREEN,
                  backgroundColor: 'rgba(31,77,58,.06)', fill: true, tension: .4,
                  pointRadius: 0, pointHoverRadius: 4, borderWidth: 2, borderDash: [4, 3] }
            ]
        },
        options: {
            responsive: true, maintainAspectRatio: true,
            interaction: { mode: 'index', intersect: false },
            plugins: { legend: { position: 'top', labels: { boxWidth: 12, color: tickColor(), font: { size: 11 } } } },
            scales: baseScales()
        }
    });

    // ── Traffic sources ─────────────────────────────────────────────────
    const src = @json($trafficSources);
    mk('anSources', {
        type: 'doughnut',
        data: { labels: ['Direct', 'Referral'], datasets: [{ data: [src.direct, src.referral], backgroundColor: [GREEN, GOLD], borderWidth: 0 }] },
        options: { responsive: true, cutout: '62%', plugins: { legend: { display: false } } }
    });

    // ── Revenue & bookings ──────────────────────────────────────────────
    const rev = @json($revenueByMonth);
    mk('anRevenue', {
        data: {
            labels: rev.map(d => { const [y, m] = d.month.split('-'); return new Date(y, m - 1).toLocaleDateString('en-GB', { month: 'short', year: '2-digit' }); }),
            datasets: [
                { type: 'bar', label: 'Revenue (€)', data: rev.map(d => parseFloat(d.revenue) || 0),
                  backgroundColor: GREEN, borderRadius: 5, borderSkipped: false, yAxisID: 'y' },
                { type: 'line', label: 'Bookings', data: rev.map(d => parseInt(d.bookings) || 0),
                  borderColor: GOLD, backgroundColor: GOLD, tension: .4, borderWidth: 2,
                  pointRadius: 3, yAxisID: 'y1' }
            ]
        },
        options: {
            responsive: true, interaction: { mode: 'index', intersect: false },
            plugins: { legend: { position: 'top', labels: { boxWidth: 12, color: tickColor(), font: { size: 11 } } } },
            scales: {
                y:  { beginAtZero: true, position: 'left',  ticks: { color: tickColor(), callback: v => '€' + v.toLocaleString('de-DE') }, grid: { color: gridColor() } },
                y1: { beginAtZero: true, position: 'right', ticks: { color: tickColor(), precision: 0 }, grid: { display: false } },
                x:  { grid: { display: false }, ticks: { color: tickColor(), font: { size: 10 } } }
            }
        }
    });

    // ── Hour-of-day profile ─────────────────────────────────────────────
    const hourly = @json(array_values($hourlyProfile));
    mk('anHourly', {
        type: 'bar',
        data: {
            labels: hourly.map((_, h) => String(h).padStart(2, '0')),
            datasets: [{ label: 'Visits', data: hourly, backgroundColor: GOLD, borderRadius: 3, borderSkipped: false }]
        },
        options: { responsive: true, plugins: { legend: { display: false } }, scales: baseScales() }
    });

    // ── Devices ─────────────────────────────────────────────────────────
    const dev = @json($deviceBreakdown);
    mk('anDevices', {
        type: 'doughnut',
        data: { labels: ['Desktop', 'Mobile', 'Tablet'], datasets: [{ data: [dev.desktop, dev.mobile, dev.tablet], backgroundColor: [GREEN, GOLD, '#3b82f6'], borderWidth: 0 }] },
        options: { responsive: true, cutout: '58%', plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, color: tickColor(), font: { size: 11 } } } } }
    });

    // ── Browsers ────────────────────────────────────────────────────────
    const br = @json($browserBreakdown);
    mk('anBrowsers', {
        type: 'bar',
        data: {
            labels: br.map(b => b.browser),
            datasets: [{ label: 'Visits', data: br.map(b => b.visits), backgroundColor: PALETTE, borderRadius: 4, borderSkipped: false }]
        },
        options: {
            indexAxis: 'y', responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                x: { beginAtZero: true, ticks: { precision: 0, color: tickColor() }, grid: { color: gridColor() } },
                y: { grid: { display: false }, ticks: { color: tickColor(), font: { size: 11 } } }
            }
        }
    });

    // Repaint on theme toggle
    document.getElementById('zw-theme-toggle')?.addEventListener('click', () => {
        setTimeout(() => charts.forEach(c => {
            const s = c.options.scales || {};
            Object.values(s).forEach(ax => {
                if (ax.ticks) ax.ticks.color = tickColor();
                if (ax.grid && ax.grid.color) ax.grid.color = gridColor();
            });
            if (c.options.plugins?.legend?.labels) c.options.plugins.legend.labels.color = tickColor();
            c.update('none');
        }), 0);
    });
})();
</script>
@endpush
